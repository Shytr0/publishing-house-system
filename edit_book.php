<?php
session_start();
include 'db.php';
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

$id = $_GET['id'];
if (!isset($id)) { header("Location: admin.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = $conn->real_escape_string($_POST['title']);
    $author_id = $_POST['author_id'];
    $genre_id = $_POST['genre_id'];
    $price = $_POST['price'];
    $pages = $_POST['pages']; 
    $year = $_POST['publication_year'];
    $isbn = $_POST['isbn'];

    $sql = "UPDATE books SET title='$title', author_id='$author_id', genre_id='$genre_id', price='$price', pages='$pages', publication_year='$year', isbn='$isbn' WHERE id=$id";
    
    if ($conn->query($sql)) {
        header("Location: admin.php");
        exit();
    }
}

$book = $conn->query("SELECT * FROM books WHERE id=$id")->fetch_assoc();
$authors = $conn->query("SELECT * FROM authors");
$genres = $conn->query("SELECT * FROM genres");
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Редагування книги</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; padding-top: 50px; }
        .form-card { background: white; padding: 30px; border-radius: 10px; width: 400px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-top: 5px solid #f39c12; }
        h2 { margin-top: 0; color: #2c3e50; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background-color: #f39c12; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
        .back-link { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #7f8c8d; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>✏️ Редагувати книгу</h2>
    <form method="POST">
        <label>Назва книги:</label>
        <input type="text" name="title" value="<?php echo htmlspecialchars($book['title']); ?>" required>

        <label>Автор:</label>
        <select name="author_id">
            <?php while($a = $authors->fetch_assoc()): ?>
                <option value="<?php echo $a['id']; ?>" <?php if($a['id'] == $book['author_id']) echo 'selected'; ?>>
                    <?php echo $a['full_name']; ?>
                </option>
            <?php endwhile; ?>
        </select>

        <label>Жанр:</label>
        <select name="genre_id">
            <?php while($g = $genres->fetch_assoc()): ?>
                <option value="<?php echo $g['id']; ?>" <?php if($g['id'] == $book['genre_id']) echo 'selected'; ?>>
                    <?php echo $g['genre_name']; ?>
                </option>
            <?php endwhile; ?>
        </select>
        
        <div style="display:flex; gap:10px;">
            <div style="flex:1">
                <label>Ціна (грн):</label>
                <input type="number" step="0.01" name="price" value="<?php echo $book['price']; ?>" required>
            </div>
            <div style="flex:1">
                <label>Сторінок:</label> <input type="number" name="pages" value="<?php echo $book['pages']; ?>" required>
            </div>
        </div>

        <label>Рік видання:</label>
        <input type="number" name="publication_year" value="<?php echo $book['publication_year']; ?>">

        <label>ISBN:</label>
        <input type="text" name="isbn" value="<?php echo $book['isbn']; ?>">

        <button type="submit">Зберегти зміни</button>
    </form>
    <a href="admin.php" class="back-link">Скасувати</a>
</div>

</body>
</html>