<?php
session_start();
include 'db.php';
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

$id = $_GET['id'];
$genre = $conn->query("SELECT * FROM genres WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['genre_name']);
    $desc = $conn->real_escape_string($_POST['description']);
    
    $conn->query("UPDATE genres SET genre_name='$name', description='$desc' WHERE id=$id");
    header("Location: admin_genres.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Редагування жанру</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; padding-top: 50px; }
        .form-card { background: white; padding: 30px; border-radius: 10px; width: 400px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-top: 5px solid #f39c12; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #f39c12; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .back-link { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #7f8c8d; }
    </style>
</head>
<body>
<div class="form-card">
    <h2>✏️ Редагувати жанр</h2>
    <form method="POST">
        <label>Назва:</label>
        <input type="text" name="genre_name" value="<?php echo htmlspecialchars($genre['genre_name']); ?>" required>
        <label>Опис:</label>
        <input type="text" name="description" value="<?php echo htmlspecialchars($genre['description']); ?>">
        <button type="submit">Зберегти</button>
    </form>
    <a href="admin_genres.php" class="back-link">Скасувати</a>
</div>
</body>
</html>