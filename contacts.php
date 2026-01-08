<?php
session_start();
include 'db.php';

// 1. ПЕРЕВІРКА: Тільки для авторизованих
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

// Отримуємо списки
$books_list = $conn->query("SELECT id, title FROM books");
$authors_list = $conn->query("SELECT id, full_name FROM authors");

// Обробка форми
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    
    $user_name = $_SESSION['username'];
    $message = $conn->real_escape_string($_POST['message']);
    
    $topic_type = $_POST['topic_type'];
    $book_id = "NULL";
    $author_id = "NULL";

    if ($topic_type == 'book' && !empty($_POST['book_id'])) {
        $book_id = (int)$_POST['book_id'];
    } elseif ($topic_type == 'author' && !empty($_POST['author_id'])) {
        $author_id = (int)$_POST['author_id'];
    }

    // Вставляємо в базу
    $sql = "INSERT INTO support_messages (user_name, message, book_id, author_id, status, created_at) 
            VALUES ('$user_name', '$message', $book_id, $author_id, 'New', NOW())";

    if ($conn->query($sql)) {
        // === ВИПРАВЛЕННЯ ТУТ ===
        // Використовуємо $_SERVER['PHP_SELF'], щоб точно знати правильний шлях до файлу
        $current_page = $_SERVER['PHP_SELF'];
        echo "<script>
                alert('Повідомлення надіслано! Відповідь буде у вашому Кабінеті.'); 
                window.location.href = '$current_page';
              </script>";
    } else {
        echo "Помилка: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Підтримка</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; margin: 0; }
        .navbar { background-color: #2c3e50; overflow: hidden; padding: 0 20px; }
        .navbar a { float: left; display: block; color: white; text-align: center; padding: 15px 20px; text-decoration: none; }
        
        .container { max-width: 600px; margin: 50px auto; padding: 20px; }
        .form-box { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); border-top: 5px solid #e74c3c; }
        
        h2 { text-align: center; color: #2c3e50; margin-bottom: 10px; }
        .subtitle { text-align: center; color: #777; font-size: 0.9em; margin-bottom: 25px; }
        
        label { display: block; margin: 15px 0 5px; font-weight: bold; color: #333; }
        select, textarea { width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; font-size: 16px; background: #fafafa; }
        
        button { width: 100%; background: #e74c3c; color: white; padding: 12px; border: none; border-radius: 5px; cursor: pointer; font-size: 18px; font-weight: bold; transition: 0.3s; margin-top: 20px; }
        button:hover { background: #c0392b; }

        .hidden { display: none; }
        
        .user-badge {
            background: #e1ecf4; color: #2c3e50; padding: 10px; border-radius: 5px;
            text-align: center; font-weight: bold; border: 1px solid #dae0e5;
        }
    </style>
    
    <script>
        function toggleTopic() {
            var type = document.getElementById('topic_type').value;
            
            document.getElementById('book_select_div').style.display = 'none';
            document.getElementById('author_select_div').style.display = 'none';
            
            if (type === 'book') {
                document.getElementById('book_select_div').style.display = 'block';
            } else if (type === 'author') {
                document.getElementById('author_select_div').style.display = 'block';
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
        <h2>📩 Служба підтримки</h2>
        <p class="subtitle">Ми відповімо вам в особистому кабінеті</p>
        
        <div class="user-badge">
            Ви увійшли як: <?php echo htmlspecialchars($_SESSION['username']); ?>
        </div>
        
        <form method="POST">
            
            <label>Чого стосується питання?</label>
            <select name="topic_type" id="topic_type" onchange="toggleTopic()">
                <option value="general">🔹 Загальне запитання</option>
                <option value="book">📚 Питання по конкретній книзі</option>
                <option value="author">✍️ Питання про автора</option>
            </select>

            <div id="book_select_div" class="hidden">
                <label>Оберіть книгу зі списку:</label>
                <select name="book_id">
                    <?php while($b = $books_list->fetch_assoc()) echo "<option value='{$b['id']}'>{$b['title']}</option>"; ?>
                </select>
            </div>

            <div id="author_select_div" class="hidden">
                <label>Оберіть автора:</label>
                <select name="author_id">
                    <?php 
                    $authors_list->data_seek(0);
                    while($a = $authors_list->fetch_assoc()) echo "<option value='{$a['id']}'>{$a['full_name']}</option>"; 
                    ?>
                </select>
            </div>

            <label>Текст повідомлення:</label>
            <textarea name="message" rows="5" required placeholder="Опишіть вашу проблему..."></textarea>

            <button type="submit" name="send_message">Надіслати</button>
        </form>
    </div>
</div>

</body>
</html>