<?php
session_start();
include 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $check = $conn->query("SELECT * FROM users WHERE username='$username'");
    if ($check->num_rows > 0) {
        $message = "❌ Цей логін вже зайнятий!";
    } else {
        $sql = "INSERT INTO users (username, password, role) VALUES ('$username', '$password', 'client')";
        if ($conn->query($sql) === TRUE) {
            $_SESSION['username'] = $username;
            $_SESSION['role'] = 'client';
            header("Location: index.php"); 
            exit();
        } else {
            $message = "Помилка: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Реєстрація</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 350px; text-align: center; border-top: 5px solid #3498db; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #3498db; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; transition: 0.3s; }
        button:hover { background-color: #2980b9; }
        .error { color: red; margin-bottom: 10px; }
        a { color: #3498db; text-decoration: none; }
    </style>
</head>
<body>

<div class="card">
    <h2>📝 Реєстрація читача</h2>
    <?php if($message) echo "<p class='error'>$message</p>"; ?>
    
    <form method="POST">
        <input type="text" name="username" placeholder="Придумайте логін" required>
        <input type="password" name="password" placeholder="Придумайте пароль" required>
        <button type="submit">Зареєструватися</button>
    </form>
    
    <p style="margin-top: 20px;">Вже є акаунт? <a href="login.php">Увійти</a></p>
    <a href="index.php" style="color: gray; font-size: 0.9em;">← На головну</a>
</div>

</body>
</html>