<?php
session_start();
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        $_SESSION['user_id'] = $row['id'];
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $row['role']; 

        if ($row['role'] == 'client') {
            header("Location: index.php"); 
        } else {
            header("Location: admin.php"); 
        }
        exit();
    } else {
        $error = "❌ Невірний логін або пароль!";
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Вхід</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #e9ecef; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 350px; text-align: center; border-top: 5px solid #e74c3c; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #e74c3c; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; transition: 0.3s; }
        button:hover { background-color: #c0392b; }
        .error { color: red; margin-bottom: 10px; }
        a { color: #3498db; text-decoration: none; }
    </style>
</head>
<body>

<div class="login-card">
    <h2>🔐 Вхід у кабінет</h2>
    
    <?php if($error) { echo "<div class='error'>$error</div>"; } ?>

    <form method="POST">
        <input type="text" name="username" placeholder="Ваш логін" required>
        <input type="password" name="password" placeholder="Ваш пароль" required>
        <button type="submit">Увійти</button>
    </form>

    <p style="margin-top: 20px;">Немає акаунту? <a href="register.php">Зареєструватися</a></p>
    <a href="index.php" style="display: block; margin-top: 15px; color: #666;">← На головну</a>
</div>

</body>
</html>