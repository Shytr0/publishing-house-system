<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

$id = $_GET['id'];
$msg = $conn->query("SELECT * FROM support_messages WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $response = $conn->real_escape_string($_POST['response']);
    
    $conn->query("UPDATE support_messages SET response='$response', status='Replied' WHERE id=$id");
    
    echo "<script>alert('Відповідь успішно надіслано в особистий кабінет користувача!'); window.location.href='admin_messages.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Відповідь на повідомлення</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; padding-top: 50px; }
        .form-card { background: white; padding: 30px; border-radius: 10px; width: 500px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-top: 5px solid #3498db; }
        h2 { margin-top: 0; color: #2c3e50; }
        
        .client-msg { background: #f1f1f1; padding: 15px; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid #95a5a6; }
        .client-meta { font-size: 0.85em; color: #777; margin-bottom: 5px; }
        
        label { display: block; margin-top: 15px; font-weight: bold; color: #555; }
        textarea { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; font-family: inherit; }
        
        .btn-send { width: 100%; padding: 12px; background-color: #3498db; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 20px; transition: 0.3s; }
        .btn-send:hover { background-color: #2980b9; }
        
        .back-link { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #7f8c8d; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>↩️ Відповісти в кабінет</h2>
    
    <div class="client-msg">
        <div class="client-meta">Питання від: <strong><?php echo $msg['user_name']; ?></strong></div>
        <i>"<?php echo $msg['message']; ?>"</i>
    </div>

    <form method="POST">
        <label>Текст відповіді:</label>
        <textarea name="response" rows="6" placeholder="Доброго дня! Відповідаємо на ваше питання..." required><?php echo $msg['response']; ?></textarea>

        <button type="submit" class="btn-send">📤 Надіслати в профіль</button>
    </form>
    
    <a href="admin_messages.php" class="back-link">Скасувати</a>
</div>

</body>
</html>