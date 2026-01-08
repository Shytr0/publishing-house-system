<?php
session_start();
include 'db.php';

// Перевірка адміна
if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

// Логіка видалення
if (isset($_GET['delete_id'])) {
    $id = (int)$_GET['delete_id'];
    $conn->query("DELETE FROM support_messages WHERE id=$id");
    header("Location: admin_messages.php");
    exit();
}

// --- ЛОГІКА СОРТУВАННЯ ---
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';
$order = isset($_GET['order']) ? $_GET['order'] : 'DESC';

// Список дозволених полів (ДОДАВ 'message')
$allowed_sorts = ['id', 'user_name', 'email', 'created_at', 'status', 'message'];

if (!in_array($sort, $allowed_sorts)) {
    $sort = 'id';
}

// Функція посилань
function sortLink($column, $currentSort, $currentOrder) {
    $newOrder = ($currentSort == $column && $currentOrder == 'ASC') ? 'DESC' : 'ASC';
    return "?sort=$column&order=$newOrder";
}

$sql = "SELECT * FROM support_messages ORDER BY $sort $order";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Повідомлення підтримки</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background-color: #f4f6f9; }
        .sidebar { height: 100vh; width: 250px; position: fixed; background-color: #2c3e50; padding-top: 20px; color: white; }
        .sidebar a { display: block; color: white; padding: 15px 25px; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover { background-color: #34495e; }
        .sidebar a.active { background-color: #8e44ad; } 
        .main { margin-left: 250px; padding: 20px; }
        
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; }
        th, td { padding: 12px 15px; border-bottom: 1px solid #ddd; text-align: left; vertical-align: middle; }
        th { background: #2c3e50; color: white; }
        th a { color: white; text-decoration: none; display: flex; align-items: center; justify-content: space-between; }
        th a:hover { color: #f1c40f; }
        
        .btn-reply { background: #3498db; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 0.9em; margin-right: 5px; }
        .btn-reply:hover { background: #2980b9; }
        .btn-del { background: #e74c3c; color: white; padding: 5px 10px; border-radius: 4px; text-decoration: none; font-size: 0.9em; }
        
        .status-new { color: #e74c3c; font-weight: bold; background: #fadbd8; padding: 3px 8px; border-radius: 10px; font-size: 0.8em; }
        .status-replied { color: #27ae60; font-weight: bold; background: #d5f5e3; padding: 3px 8px; border-radius: 10px; font-size: 0.8em; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>⚙️ Адмінка</h2>
    <a href="admin.php">📚 Книги</a>
    <a href="admin_authors.php">✍️ Автори</a>
    <a href="admin_genres.php">🏷️ Жанри</a>
    <a href="admin_orders.php">📦 Замовлення</a>
    <a href="admin_users.php">👥 Користувачі</a>
    <a href="admin_messages.php" class="active">📩 Повідомлення</a>
    <a href="reports.php" style="color: #f1c40f;">📊 Аналітика</a>
    <a href="admin_search.php">🔍 Глобальний пошук</a>
    <a href="admin_filter.php">⚡ Розширена фільтрація та статистика</a>
    <a href="index.php" style="margin-top: 50px; border-top: 1px solid #444;">🏠 На сайт</a>
    <a href="logout.php" style="background: #c0392b;">🚪 Вихід</a>
</div>

<div class="main">
    <h1>📩 Служба підтримки</h1>
    
    <table>
        <thead>
            <tr>
                <th><a href="<?php echo sortLink('id', $sort, $order); ?>">ID ⇅</a></th>
                <th><a href="<?php echo sortLink('user_name', $sort, $order); ?>">Користувач ⇅</a></th>
                <th><a href="<?php echo sortLink('email', $sort, $order); ?>">Email (Логін) ⇅</a></th>
                <th><a href="<?php echo sortLink('message', $sort, $order); ?>">Повідомлення ⇅</a></th>
                <th><a href="<?php echo sortLink('created_at', $sort, $order); ?>">Дата ⇅</a></th>
                <th><a href="<?php echo sortLink('status', $sort, $order); ?>">Статус ⇅</a></th>
                <th>Дії</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><b><?php echo $row['user_name']; ?></b></td>
                    <td><small style="color:#777;"><?php echo $row['email']; ?></small></td>
                    <td>
                        <?php 
                        $msg_text = htmlspecialchars($row['message']);
                        echo (mb_strlen($msg_text) > 40) ? mb_substr($msg_text, 0, 40) . "..." : $msg_text; 
                        ?>
                    </td>
                    <td style="font-size: 0.85em; color: #555;"><?php echo $row['created_at']; ?></td>
                    <td>
                        <?php if($row['status'] == 'Replied'): ?>
                            <span class="status-replied">✅ Відповіли</span>
                        <?php else: ?>
                            <span class="status-new">🔥 Нове</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="admin_reply.php?id=<?php echo $row['id']; ?>" class="btn-reply">↩️ Відповісти</a>
                        <a href="admin_messages.php?delete_id=<?php echo $row['id']; ?>" class="btn-del" onclick="return confirm('Видалити?')">🗑</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>