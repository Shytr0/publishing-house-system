<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST['title'];
    $author_id = $_POST['author_id'];
    $genre_id = $_POST['genre_id'];
    $price = $_POST['price'];
    $year = $_POST['year'];

    $sql = "INSERT INTO books (title, author_id, genre_id, publication_year, price) 
            VALUES ('$title', '$author_id', '$genre_id', '$year', '$price')";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: admin.php"); 
    } else {
        echo "Помилка: " . $conn->error;
    }
}

$authors = $conn->query("SELECT * FROM authors");
$genres = $conn->query("SELECT * FROM genres");
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Додати нову книгу</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; padding: 50px; }
        .form-container { background: white; width: 400px; padding: 30px; margin: auto; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); border-top: 5px solid #27ae60; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        label { font-weight: bold; color: #333; }
        button { width: 100%; padding: 12px; background-color: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; margin-top: 10px; }
        button:hover { background-color: #219150; }
        .back { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #7f8c8d; }
    </style>
</head>
<body>

<div class="form-container">
    <h2 style="text-align: center; margin-top: 0;">➕ Нова книга</h2>
    
    <form method="POST" action="">
        <label>Назва книги:</label>
        <input type="text" name="title" required placeholder="Наприклад: Тигролови">

        <label>Автор:</label>
        <select name="author_id" required>
            <?php while($row = $authors->fetch_assoc()) {
                echo "<option value='" . $row['id'] . "'>" . $row['full_name'] . "</option>";
            } ?>
        </select>

        <label>Жанр:</label>
        <select name="genre_id" required>
            <?php while($row = $genres->fetch_assoc()) {
                echo "<option value='" . $row['id'] . "'>" . $row['genre_name'] . "</option>";
            } ?>
        </select>

        <label>Рік видання:</label>
        <input type="number" name="year" value="2024">

        <label>Ціна (грн):</label>
        <input type="number" step="0.01" name="price" required placeholder="0.00">

        <button type="submit">Зберегти книгу</button>
    </form>

    <a href="admin.php" class="back">Скасувати</a>
</div>

</body>
</html>