<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $conn->query("DELETE FROM books WHERE id=$id");
    header("Location: admin.php");
}

$sort = isset($_GET['sort']) ? $_GET['sort'] : 'books.id'; 
$order = isset($_GET['order']) ? $_GET['order'] : 'DESC';  
$new_order = ($order == 'ASC') ? 'DESC' : 'ASC';           

$allowed = ['books.id', 'books.title', 'authors.full_name', 'genres.genre_name', 'books.price'];
if (!in_array($sort, $allowed)) $sort = 'books.id';

$sql = "SELECT books.*, authors.full_name, genres.genre_name 
        FROM books 
        LEFT JOIN authors ON books.author_id = authors.id
        LEFT JOIN genres ON books.genre_id = genres.id
        ORDER BY $sort $order";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Керування книгами</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background-color: #f4f6f9; }
        .sidebar { height: 100vh; width: 250px; position: fixed; background-color: #2c3e50; padding-top: 20px; color: white; }
        .sidebar a { display: block; color: white; padding: 15px 25px; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover { background-color: #34495e; }
        .sidebar a.active { background-color: #27ae60; }
        .main { margin-left: 250px; padding: 20px; }
        
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #ddd; padding-bottom: 10px; margin-bottom: 20px; }
        .btn-add { background-color: #27ae60; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-edit { background-color: #f39c12; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 0.9em; margin-right: 5px; }
        .btn-delete { background-color: #e74c3c; color: white; padding: 6px 12px; text-decoration: none; border-radius: 4px; font-size: 0.9em; }

        table { width: 100%; border-collapse: collapse; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; }
        th, td { padding: 12px 15px; border-bottom: 1px solid #ddd; text-align: left; vertical-align: middle; }
        th { background: #2c3e50; }
        
        th a { color: white; text-decoration: none; display: block; width: 100%; }
        th a:hover { color: #f1c40f; }
        
        tr:hover { background-color: #f1f1f1; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>⚙️ Адмінка</h2>
    <a href="admin.php" class="active">📚 Книги</a>
    <a href="admin_authors.php">✍️ Автори</a>
    <a href="admin_genres.php">🏷️ Жанри</a>
    <a href="admin_orders.php">📦 Замовлення</a>
    <a href="admin_users.php">👥 Користувачі</a>
    <a href="admin_messages.php">📩 Повідомлення</a>
    <a href="reports.php" style="color: #f1c40f;">📊 Аналітика</a>
    <a href="admin_search.php">🔍 Глобальний пошук</a>
    <a href="admin_filter.php">⚡ Розширена фільтрація та статистика</a>
    <a href="index.php" style="margin-top: 50px; border-top: 1px solid #444;">🏠 На сайт</a>
    <a href="logout.php" style="background: #c0392b;">🚪 Вихід</a>
</div>

<div class="main">
    <div class="header">
        <h1>📚 Список книг</h1>
        <a href="add_book.php" class="btn-add">+ Додати книгу</a>
    </div>

    <table>
        <thead>
            <tr>
                <th><a href="?sort=books.id&order=<?php echo $new_order; ?>">ID ⇅</a></th>
                <th><a href="?sort=books.title&order=<?php echo $new_order; ?>">Назва ⇅</a></th>
                <th><a href="?sort=authors.full_name&order=<?php echo $new_order; ?>">Автор ⇅</a></th>
                <th><a href="?sort=genres.genre_name&order=<?php echo $new_order; ?>">Жанр ⇅</a></th>
                <th><a href="?sort=books.price&order=<?php echo $new_order; ?>">Ціна ⇅</a></th>
                <th>Дії</th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . $row['id'] . "</td>";
                    echo "<td><b>" . $row['title'] . "</b></td>";
                    echo "<td>" . $row['full_name'] . "</td>";
                    echo "<td>" . $row['genre_name'] . "</td>";
                    echo "<td>" . $row['price'] . " грн</td>";
                    echo "<td>
                            <a href='edit_book.php?id={$row['id']}' class='btn-edit'>Ред.</a>
                            <a href='admin.php?delete_id=" . $row['id'] . "' class='btn-delete' onclick='return confirm(\"Видалити цю книгу?\")'>Вид.</a>
                          </td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6' style='text-align:center; padding:20px;'>Книг немає.</td></tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>