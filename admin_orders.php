<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $order_id = $_POST['order_id'];
    $new_status = $_POST['status'];
    $conn->query("UPDATE orders SET status='$new_status' WHERE id=$order_id");
    header("Location: admin_orders.php");
}

if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $conn->query("DELETE FROM orders WHERE id=$id");
    header("Location: admin_orders.php");
}

$sort = isset($_GET['sort']) ? $_GET['sort'] : 'orders.id';
$order = isset($_GET['order']) ? $_GET['order'] : 'DESC';
$new_order = ($order == 'ASC') ? 'DESC' : 'ASC';

$sql_sort = $sort;
if ($sort == 'title') { $sql_sort = 'books.title'; }

$sql = "SELECT orders.*, books.title 
        FROM orders 
        LEFT JOIN books ON orders.book_id = books.id 
        ORDER BY $sql_sort $order"; 
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Замовлення</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background-color: #f4f6f9; }
        .sidebar { height: 100vh; width: 250px; position: fixed; background-color: #2c3e50; padding-top: 20px; color: white; }
        .sidebar a { display: block; color: white; padding: 15px 25px; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover { background-color: #34495e; }
        .sidebar a.active { background-color: #27ae60; }
        .main { margin-left: 250px; padding: 20px; }
        
        table { width: 100%; border-collapse: collapse; background: white; margin-top: 20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; }
        th, td { padding: 12px 15px; border-bottom: 1px solid #ddd; text-align: left; vertical-align: middle; }
        th { background: #2c3e50; color: white; }
        th a { color: white; text-decoration: none; display: block; width: 100%; }
        
        select { padding: 6px; border-radius: 4px; border: 1px solid #ccc; cursor: pointer; }
        .btn-save { background: #2980b9; color: white; border: none; padding: 7px 12px; border-radius: 4px; cursor: pointer; margin-left: 5px; }
        .btn-del { background: #e74c3c; color: white; border: none; padding: 7px 12px; border-radius: 4px; cursor: pointer; text-decoration: none; display: inline-block; }
        
        .btn-excel { 
            display: inline-block; background-color: #219150; color: white; padding: 10px 20px; 
            text-decoration: none; border-radius: 5px; font-weight: bold; margin-bottom: 10px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .btn-excel:hover { background-color: #1e8449; }

        option[value="New"] { color: blue; }
        option[value="Processing"] { color: orange; }
        option[value="Shipped"] { color: green; }
        option[value="Completed"] { color: darkgreen; font-weight: bold; }
        option[value="Cancelled"] { color: red; }
    </style>
</head>
<body>
<div class="sidebar">
    <h2>⚙️ Адмінка</h2>
    <a href="admin.php">📚 Книги</a>
    <a href="admin_authors.php">✍️ Автори</a>
    <a href="admin_genres.php">🏷️ Жанри</a>
    <a href="admin_orders.php" class="active">📦 Замовлення</a>
    <a href="admin_users.php">👥 Користувачі</a>
    <a href="admin_messages.php">📩 Повідомлення</a>
    <a href="reports.php" style="color: #f1c40f;">📊 Аналітика</a>
    <a href="admin_search.php">🔍 Глобальний пошук</a>
    <a href="admin_filter.php">⚡ Розширена фільтрація та статистика</a>
    <a href="index.php" style="margin-top: 50px; border-top: 1px solid #444;">🏠 На сайт</a>
    <a href="logout.php" style="background: #c0392b;">🚪 Вихід</a>
</div>
<div class="main">
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>📦 Керування Замовленнями</h1>
        <a href="export_orders.php" class="btn-excel">📥 Завантажити звіт (Excel)</a>
    </div>

    <table>
        <thead>
            <tr>
                <th><a href="?sort=id&order=<?php echo $new_order; ?>">ID ⇅</a></th>
                <th><a href="?sort=customer_name&order=<?php echo $new_order; ?>">Клієнт ⇅</a></th>
                <th><a href="?sort=title&order=<?php echo $new_order; ?>">Книга ⇅</a></th>
                <th><a href="?sort=quantity&order=<?php echo $new_order; ?>">К-сть ⇅</a></th>
                <th><a href="?sort=total_price&order=<?php echo $new_order; ?>">Сума ⇅</a></th>
                <th><a href="?sort=status&order=<?php echo $new_order; ?>">Статус ⇅</a></th>
                <th>Дія</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()) {
                $s = $row['status'];
                echo "<tr>
                        <td>{$row['id']}</td>
                        <td><b>{$row['customer_name']}</b></td>
                        <td>{$row['title']}</td>
                        <td>{$row['quantity']}</td>
                        <td>{$row['total_price']} грн</td>
                        <td>
                            <form method='POST' style='display:flex; align-items:center;'>
                                <input type='hidden' name='order_id' value='{$row['id']}'>
                                <select name='status'>
                                    <option value='New' " . ($s=='New'?'selected':'') . ">🆕 Нове</option>
                                    <option value='Processing' " . ($s=='Processing'?'selected':'') . ">⏳ В обробці</option>
                                    <option value='Shipped' " . ($s=='Shipped'?'selected':'') . ">🚚 Відправлено</option>
                                    <option value='Completed' " . ($s=='Completed'?'selected':'') . ">✅ Отримано</option>
                                    <option value='Cancelled' " . ($s=='Cancelled'?'selected':'') . ">❌ Скасовано</option>
                                </select>
                                <button type='submit' name='update_status' class='btn-save'>💾</button>
                            </form>
                        </td>
                        <td>
                            <a href='admin_orders.php?delete_id={$row['id']}' class='btn-del' onclick='return confirm(\"Видалити?\")'>🗑</a>
                        </td>
                      </tr>";
            } ?>
        </tbody>
    </table>
</div>
</body>
</html>