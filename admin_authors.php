<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_author'])) {
    $name = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $country = $conn->real_escape_string($_POST['country']);
    $bio = $conn->real_escape_string($_POST['bio']);
    
    $photo_path = ""; 
    if (isset($_FILES['author_photo']) && $_FILES['author_photo']['error'] == 0) {
        $upload_dir = "uploads/";
        $file_name = time() . "_" . basename($_FILES["author_photo"]["name"]);
        if (move_uploaded_file($_FILES["author_photo"]["tmp_name"], $upload_dir . $file_name)) {
            $photo_path = $file_name;
        }
    }

    if(!empty($name)) {
        $sql = "INSERT INTO authors (full_name, contact_email, country, bio, photo) VALUES ('$name', '$email', '$country', '$bio', '$photo_path')";
        $conn->query($sql);
        header("Location: admin_authors.php");
    }
}

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $conn->query("DELETE FROM authors WHERE id=$id");
    header("Location: admin_authors.php");
}

$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';
$order = isset($_GET['order']) ? $_GET['order'] : 'DESC';
$new_order = ($order == 'ASC') ? 'DESC' : 'ASC';
$result = $conn->query("SELECT * FROM authors ORDER BY $sort $order");
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Автори</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background-color: #f4f6f9; }
        .sidebar { height: 100vh; width: 250px; position: fixed; background-color: #2c3e50; padding-top: 20px; color: white; }
        .sidebar a { display: block; color: white; padding: 15px 25px; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover { background-color: #34495e; }
        .sidebar a.active { background-color: #27ae60; }
        .main { margin-left: 250px; padding: 20px; }
        
        .add-form { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-left: 5px solid #27ae60; }
        .add-form input, .add-form textarea { padding: 10px; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 10px; width: 100%; box-sizing: border-box; }
        .btn-add { background: #27ae60; color: white; border: none; padding: 10px 20px; cursor: pointer; border-radius: 4px; font-weight: bold; }
        
        table { width: 100%; border-collapse: collapse; background: white; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; vertical-align: middle; }
        th { background: #ecf0f1; color: #333; }
        th a { color: #333; text-decoration: none; display: block; width: 100%; }
        
        .btn-edit { background: #f39c12; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 0.8em; margin-right: 5px; }
        .btn-del { background: #e74c3c; color: white; padding: 5px 10px; text-decoration: none; border-radius: 4px; font-size: 0.8em; }
        .mini-photo { width: 40px; height: 40px; object-fit: cover; border-radius: 50%; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>⚙️ Адмінка</h2>
    <a href="admin.php">📚 Книги</a>
    <a href="admin_authors.php" class="active">✍️ Автори</a>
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
    <h1>✍️ Керування Авторами</h1>
    
    <div class="add-form">
        <h3>+ Додати нового автора</h3>
        <form method="POST" action="" enctype="multipart/form-data">
            <input type="text" name="full_name" placeholder="ПІБ Автора" required>
            <input type="text" name="country" placeholder="Країна">
            <input type="text" name="email" placeholder="Email">
            <textarea name="bio" rows="2" placeholder="Коротка біографія..."></textarea>
            
            <label>Фото:</label>
            <input type="file" name="author_photo" accept="image/*">
            
            <button type="submit" name="add_author" class="btn-add">Зберегти</button>
        </form>
    </div>

    <table>
        <tr>
            <th>Фото</th>
            <th><a href="?sort=full_name&order=<?php echo $new_order; ?>">Ім'я ⇅</a></th>
            <th><a href="?sort=country&order=<?php echo $new_order; ?>">Країна ⇅</a></th>
            <th><a href="?sort=bio&order=<?php echo $new_order; ?>">Біографія ⇅</a></th>
            <th>Дії</th>
        </tr>
        <?php while($row = $result->fetch_assoc()) {
            $img = $row['photo'] ? "uploads/" . $row['photo'] : "https://via.placeholder.com/40";
            
            echo "<tr>
                    <td><img src='$img' class='mini-photo'></td>
                    <td><b>{$row['full_name']}</b></td>
                    <td>{$row['country']}</td>
                    <td style='font-size:0.9em; color:#666;'>" . substr($row['bio'], 0, 50) . "...</td>
                    <td>
                        <a href='edit_author.php?id={$row['id']}' class='btn-edit'>Ред.</a>
                        <a href='admin_authors.php?delete_id={$row['id']}' class='btn-del' onclick='return confirm(\"Видалити?\")'>Вид.</a>
                    </td>
                  </tr>";
        } ?>
    </table>
</div>

</body>
</html>