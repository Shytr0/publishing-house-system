<?php
session_start();
include 'db.php';
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_genre'])) {
    $name = $conn->real_escape_string($_POST['genre_name']);
    $desc = $conn->real_escape_string($_POST['description']);
    if(!empty($name)) {
        $conn->query("INSERT INTO genres (genre_name, description) VALUES ('$name', '$desc')");
        header("Location: admin_genres.php");
    }
}
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $conn->query("DELETE FROM genres WHERE id=$id");
    header("Location: admin_genres.php");
}

$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';
$order = isset($_GET['order']) ? $_GET['order'] : 'DESC';
$new_order = ($order == 'ASC') ? 'DESC' : 'ASC';
$result = $conn->query("SELECT * FROM genres ORDER BY $sort $order");
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Керування жанрами</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background-color: #f4f6f9; }
        .sidebar { height: 100vh; width: 250px; position: fixed; background-color: #2c3e50; padding-top: 20px; color: white; }
        .sidebar a { display: block; color: white; padding: 15px 25px; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover { background-color: #34495e; }
        .sidebar a.active { background-color: #27ae60; }
        .main { margin-left: 250px; padding: 20px; }
        .add-form { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-left: 5px solid #f39c12; }
        .add-form input { padding: 10px; border: 1px solid #ddd; border-radius: 4px; margin-right: 10px; width: 250px; }
        .btn-add { background: #f39c12; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 4px; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; }
        th, td { padding: 12px 15px; border-bottom: 1px solid #ddd; text-align: left; vertical-align: middle; }
        th { background: #2c3e50; color: white; }
        th a { color: white; text-decoration: none; display: block; width: 100%; }
        .btn-del { color: white; background: #e74c3c; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 0.8em; }
        .btn-edit { color: white; background: #f39c12; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 0.8em; margin-right: 5px; }
    </style>
</head>
<body>
<div class="sidebar">
    <h2>⚙️ Адмінка</h2>
    <a href="admin.php">📚 Книги</a>
    <a href="admin_authors.php">✍️ Автори</a>
    <a href="admin_genres.php" class="active">🏷️ Жанри</a>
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
    <h1>🏷️ Керування Жанрами</h1>
    <div class="add-form">
        <h3>+ Додати новий жанр</h3>
        <form method="POST">
            <input type="text" name="genre_name" placeholder="Назва жанру" required>
            <input type="text" name="description" placeholder="Опис">
            <button type="submit" name="add_genre" class="btn-add">Зберегти</button>
        </form>
    </div>
    <table>
        <thead>
            <tr>
                <th><a href="?sort=id&order=<?php echo $new_order; ?>">ID ⇅</a></th>
                <th><a href="?sort=genre_name&order=<?php echo $new_order; ?>">Назва ⇅</a></th>
                <th><a href="?sort=description&order=<?php echo $new_order; ?>">Опис ⇅</a></th>
                <th>Дії</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td><b>{$row['genre_name']}</b></td>
                        <td>{$row['description']}</td>
                        <td>
                            <a href='edit_genre.php?id={$row['id']}' class='btn-edit'>Ред.</a>
                            <a href='admin_genres.php?delete_id={$row['id']}' class='btn-del' onclick='return confirm(\"Видалити?\")'>Вид.</a>
                        </td>
                      </tr>";
            } ?>
        </tbody>
    </table>
</div>
</body>
</html>