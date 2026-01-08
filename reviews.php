<?php
session_start();
include 'db.php';

// Отримуємо списки для вибору
$books_list = $conn->query("SELECT id, title FROM books");
$authors_list = $conn->query("SELECT id, full_name FROM authors");

// Обробка форми
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_review'])) {
    if (!isset($_SESSION['username'])) {
        header("Location: login.php"); exit();
    }
    
    $user = $_SESSION['username'];
    $rating = (int)$_POST['rating'];
    $comment = $conn->real_escape_string($_POST['comment']);
    $review_type = $_POST['review_type']; // 'book' або 'author'
    
    $book_id = "NULL";
    $author_id = "NULL";

    if ($review_type == 'book' && !empty($_POST['book_id'])) {
        $book_id = (int)$_POST['book_id'];
    } elseif ($review_type == 'author' && !empty($_POST['author_id'])) {
        $author_id = (int)$_POST['author_id'];
    }

    $sql = "INSERT INTO reviews (user_name, book_id, author_id, rating, comment) 
            VALUES ('$user', $book_id, $author_id, $rating, '$comment')";
    
    if ($conn->query($sql)) {
        echo "<script>alert('Дякуємо за відгук!'); window.location.href='reviews.php';</script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Відгуки</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; margin: 0; }
        .navbar { background-color: #2c3e50; overflow: hidden; padding: 0 20px; }
        .navbar a { float: left; display: block; color: white; text-align: center; padding: 15px 20px; text-decoration: none; }
        .container { max-width: 800px; margin: 40px auto; padding: 20px; }
        
        .review-card { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-left: 5px solid #f1c40f; }
        .form-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); margin-bottom: 40px; }
        
        select, textarea, input[type="number"] { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        .btn { background: #27ae60; color: white; padding: 10px 20px; border: none; cursor: pointer; border-radius: 5px; font-weight: bold; width: 100%; }
        
        .badge-book { background: #3498db; color: white; padding: 3px 8px; border-radius: 4px; font-size: 0.8em; }
        .badge-author { background: #e67e22; color: white; padding: 3px 8px; border-radius: 4px; font-size: 0.8em; }
    </style>
    <script>
        function toggleSelect() {
            var type = document.getElementById('review_type').value;
            if (type === 'book') {
                document.getElementById('book_select').style.display = 'block';
                document.getElementById('author_select').style.display = 'none';
            } else {
                document.getElementById('book_select').style.display = 'none';
                document.getElementById('author_select').style.display = 'block';
            }
        }
    </script>
</head>
<body>

<div class="navbar">
  <a href="index.php" class="active">🏠 Головна</a>
  <a href="authors.php">✍️ Автори</a>
  <a href="contacts.php">📞 Підтримка</a>
  <a href="reviews.php">⭐ Відгуки</a>
</div>

<div class="container">
    <div class="form-box">
        <h2>✍️ Залишити відгук</h2>
        <?php if(isset($_SESSION['username'])): ?>
            <form method="POST">
                <label>Про що відгук?</label>
                <select name="review_type" id="review_type" onchange="toggleSelect()">
                    <option value="book">Про книгу</option>
                    <option value="author">Про автора</option>
                </select>

                <div id="book_select">
                    <label>Оберіть книгу:</label>
                    <select name="book_id">
                        <option value="">-- Оберіть книгу --</option>
                        <?php while($b = $books_list->fetch_assoc()) echo "<option value='{$b['id']}'>{$b['title']}</option>"; ?>
                    </select>
                </div>

                <div id="author_select" style="display:none;">
                    <label>Оберіть автора:</label>
                    <select name="author_id">
                        <option value="">-- Оберіть автора --</option>
                        <?php 
                        $authors_list->data_seek(0); // Скидаємо курсор
                        while($a = $authors_list->fetch_assoc()) echo "<option value='{$a['id']}'>{$a['full_name']}</option>"; 
                        ?>
                    </select>
                </div>

                <label>Оцінка (1-5):</label>
                <input type="number" name="rating" min="1" max="5" value="5" required>
                
                <label>Ваш коментар:</label>
                <textarea name="comment" rows="4" required></textarea>
                
                <button type="submit" name="submit_review" class="btn">Надіслати</button>
            </form>
        <?php else: ?>
            <p><a href="login.php">Увійдіть</a>, щоб залишити відгук.</p>
        <?php endif; ?>
    </div>

    <h3>📢 Останні відгуки</h3>
    <?php
    // Складний запит: тягнемо і книгу, і автора
    $sql = "SELECT r.*, b.title as book_title, a.full_name as author_name 
            FROM reviews r 
            LEFT JOIN books b ON r.book_id = b.id 
            LEFT JOIN authors a ON r.author_id = a.id 
            ORDER BY r.id DESC";
    $res = $conn->query($sql);
    
    while($row = $res->fetch_assoc()):
    ?>
        <div class="review-card">
            <div style="float:right; color:#f1c40f; font-size:1.2em;">
                <?php for($i=0; $i<$row['rating']; $i++) echo '★'; ?>
            </div>
            <strong><?php echo $row['user_name']; ?></strong>
            
            <div style="margin: 5px 0;">
                <?php if($row['book_title']): ?>
                    <span class="badge-book">📖 Книга: <?php echo $row['book_title']; ?></span>
                <?php elseif($row['author_name']): ?>
                    <span class="badge-author">✍️ Автор: <?php echo $row['author_name']; ?></span>
                <?php else: ?>
                    <span style="color:#999;">Загальний відгук</span>
                <?php endif; ?>
            </div>
            
            <p><i>"<?php echo $row['comment']; ?>"</i></p>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>