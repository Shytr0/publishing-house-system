<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    if ($id != $_SESSION['user_id']) {
        $conn->query("DELETE FROM users WHERE id=$id");
        header("Location: admin_users.php");
    }
}

if (isset($_GET['make_admin'])) {
    $conn->query("UPDATE users SET role='admin' WHERE id=" . $_GET['make_admin']);
    header("Location: admin_users.php");
}

if (isset($_GET['make_client'])) {
    $conn->query("UPDATE users SET role='client' WHERE id=" . $_GET['make_client']);
    header("Location: admin_users.php");
}

$sort = isset($_GET['sort']) ? $_GET['sort'] : 'id';      
$order = isset($_GET['order']) ? $_GET['order'] : 'DESC'; 
$new_order = ($order == 'ASC') ? 'DESC' : 'ASC';          

$result = $conn->query("SELECT * FROM users ORDER BY $sort $order");
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Користувачі</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background-color: #f4f6f9; }
        .sidebar { height: 100vh; width: 250px; position: fixed; background-color: #2c3e50; padding-top: 20px; color: white; }
        .sidebar a { display: block; color: white; padding: 15px 25px; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover { background-color: #34495e; }
        .sidebar a.active { background-color: #27ae60; }
        .main { margin-left: 250px; padding: 20px; }
        
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; }
        th, td { padding: 12px 15px; border-bottom: 1px solid #ddd; text-align: left; vertical-align: middle; }
        th { background: #2c3e50; }
        th a { color: white; text-decoration: none; display: block; width: 100%; }
        th a:hover { color: #f1c40f; }
        
        .role-badge { padding: 4px 8px; border-radius: 4px; font-size: 0.85em; font-weight: bold; color: white; text-transform: uppercase; }
        .admin-badge { background: #e74c3c; } 
        .client-badge { background: #3498db; } 
        
        .btn-action { text-decoration: none; padding: 5px 10px; border-radius: 4px; font-size: 0.85em; margin-right: 5px; color: white; display: inline-block; }
        .btn-up { background: #f39c12; } 
        .btn-down { background: #95a5a6; } 
        .btn-del { background: #e74c3c; }
        .btn-del:hover { background: #c0392b; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>⚙️ Адмінка</h2>
    <a href="admin.php">📚 Книги</a>
    <a href="admin_authors.php">✍️ Автори</a>
    <a href="admin_genres.php">🏷️ Жанри</a>
    <a href="admin_orders.php">📦 Замовлення</a>
    <a href="admin_users.php" class="active">👥 Користувачі</a>
    <a href="admin_messages.php">📩 Повідомлення</a>
    <a href="reports.php" style="color: #f1c40f;">📊 Аналітика</a>
    <a href="admin_search.php">🔍 Глобальний пошук</a>
    <a href="admin_filter.php">⚡ Розширена фільтрація та статистика</a>
    <a href="index.php" style="margin-top: 50px; border-top: 1px solid #444;">🏠 На сайт</a>
    <a href="logout.php" style="background: #c0392b;">🚪 Вихід</a>
</div>

<div class="main">
    <h1>👥 Список користувачів</h1>
    
    <table>
        <thead>
            <tr>
                <th><a href="?sort=id&order=<?php echo $new_order; ?>">ID ⇅</a></th>
                <th><a href="?sort=username&order=<?php echo $new_order; ?>">Логін ⇅</a></th>
                <th><a href="?sort=role&order=<?php echo $new_order; ?>">Роль ⇅</a></th>
                <th><a href="?sort=created_at&order=<?php echo $new_order; ?>">Дата реєстрації ⇅</a></th>
                <th>Дії</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><b><?php echo $row['username']; ?></b></td>
                    <td>
                        <?php if($row['role'] == 'admin'): ?>
                            <span class="role-badge admin-badge">ADMIN</span>
                        <?php else: ?>
                            <span class="role-badge client-badge">CLIENT</span>
                        <?php endif; ?>
                    </td>
                    <td style="color:#666; font-size:0.9em;"><?php echo $row['created_at']; ?></td>
                    <td>
                        <?php if($row['id'] == $_SESSION['user_id']): ?>
                            <span style="color:gray; font-style:italic;">(Це ви)</span>
                        <?php else: ?>
                            
                            <?php if($row['role'] == 'client'): ?>
                                <a href="admin_users.php?make_admin=<?php echo $row['id']; ?>" class="btn-action btn-up" title="Підвищити до Адміна">⬆️ Адмін</a>
                            <?php else: ?>
                                <a href="admin_users.php?make_client=<?php echo $row['id']; ?>" class="btn-action btn-down" title="Понизити до Клієнта">⬇️ Клієнт</a>
                            <?php endif; ?>

                            <a href="admin_users.php?delete_id=<?php echo $row['id']; ?>" class="btn-action btn-del" onclick="return confirm('Видалити цього користувача?');">🗑</a>
                        
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

</body>
</html>