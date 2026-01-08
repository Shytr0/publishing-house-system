<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

$query = isset($_GET['q']) ? $_GET['q'] : '';
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Глобальний пошук</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background-color: #f4f6f9; }
        .sidebar { height: 100vh; width: 250px; position: fixed; background-color: #2c3e50; padding-top: 20px; color: white; }
        .sidebar a { display: block; color: white; padding: 15px 25px; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover { background-color: #34495e; }
        .sidebar a.active { background-color: #e74c3c; } 
        .main { margin-left: 250px; padding: 20px; }

        .search-bar { display: flex; gap: 10px; margin-bottom: 30px; }
        .search-bar input { flex: 1; padding: 15px; border: 2px solid #ddd; border-radius: 5px; font-size: 1.1em; }
        .search-bar button { padding: 15px 30px; background: #2c3e50; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 1.1em; }
        
        .result-section { background: white; padding: 20px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .result-section h3 { margin-top: 0; border-bottom: 2px solid #eee; padding-bottom: 10px; color: #333; }
        .item { padding: 10px; border-bottom: 1px solid #f1f1f1; transition: background 0.2s; }
        .item:hover { background-color: #f9f9f9; }
        .item:last-child { border-bottom: none; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 0.8em; color: white; margin-right: 10px; }
        
        .search-link { text-decoration: none; color: inherit; display: block; width: 100%; height: 100%; }
        .external-icon { font-size: 0.8em; color: #999; margin-left: 5px; }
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
    <a href="admin_messages.php">📩 Повідомлення</a>
    <a href="reports.php" style="color: #f1c40f;">📊 Аналітика</a>
    <a href="admin_search.php" class="active">🔍 Глобальний пошук</a> 
    <a href="admin_filter.php">⚡ Розширена фільтрація та статистика</a>
    <a href="index.php" style="margin-top: 50px; border-top: 1px solid #444;">🏠 На сайт</a>
    <a href="logout.php" style="background: #c0392b;">🚪 Вихід</a>
</div>

<div class="main">
    <h1>🔍 Пошук по всій базі даних</h1>
    
    <form class="search-bar" method="GET">
        <input type="text" name="q" placeholder="Введіть що завгодно (ім'я, назву, email)..." value="<?php echo htmlspecialchars($query); ?>">
        <button type="submit">Шукати всюди</button>
    </form>

    <?php if($query): ?>
        
        <div class="result-section">
            <h3>📚 Книги (Веде на сайт)</h3>
            <?php
            $sql = "SELECT * FROM books WHERE title LIKE '%$query%'";
            $res = $conn->query($sql);
            if($res->num_rows > 0) {
                while($row = $res->fetch_assoc()) {
                    $search_url = "index.php?search=" . urlencode($row['title']);
                    echo "<div class='item'>
                            <a href='$search_url' class='search-link' target='_blank'>
                                <span class='badge' style='background:#27ae60'>BOOK</span> <b>{$row['title']}</b> <span class='external-icon'>↗ (на сайті)</span>
                            </a>
                          </div>";
                }
            } else { echo "<p style='color:gray'>Нічого не знайдено.</p>"; }
            ?>
        </div>

        <div class="result-section">
            <h3>✍️ Автори (Веде на сайт)</h3>
            <?php
            $sql = "SELECT * FROM authors WHERE full_name LIKE '%$query%'";
            $res = $conn->query($sql);
            if($res->num_rows > 0) {
                while($row = $res->fetch_assoc()) {
                    $author_url = "index.php?author_id=" . $row['id'];
                    echo "<div class='item'>
                            <a href='$author_url' class='search-link' target='_blank'>
                                <span class='badge' style='background:#f39c12'>AUTHOR</span> <b>{$row['full_name']}</b> <span class='external-icon'>↗ (фільтр книг)</span>
                            </a>
                          </div>";
                }
            } else { echo "<p style='color:gray'>Нічого не знайдено.</p>"; }
            ?>
        </div>

        <div class="result-section">
            <h3>👥 Користувачі (Адмінка)</h3>
            <?php
            $sql = "SELECT * FROM users WHERE username LIKE '%$query%'";
            $res = $conn->query($sql);
            if($res->num_rows > 0) {
                while($row = $res->fetch_assoc()) {
                    echo "<div class='item'>
                            <a href='edit_user.php?id={$row['id']}' class='search-link'>
                                <span class='badge' style='background:#3498db'>USER</span> <b>{$row['username']}</b> (Роль: {$row['role']})
                            </a>
                          </div>";
                }
            } else { echo "<p style='color:gray'>Нічого не знайдено.</p>"; }
            ?>
        </div>

        <div class="result-section">
            <h3>📦 Замовлення (Адмінка)</h3>
            <?php
            $sql = "SELECT * FROM orders WHERE customer_name LIKE '%$query%' OR id LIKE '$query'";
            $res = $conn->query($sql);
            if($res->num_rows > 0) {
                while($row = $res->fetch_assoc()) {
                    echo "<div class='item'>
                            <a href='edit_order.php?id={$row['id']}' class='search-link'>
                                <span class='badge' style='background:#9b59b6'>ORDER</span> Замовлення #{$row['id']} від <b>{$row['customer_name']}</b>
                            </a>
                          </div>";
                }
            } else { echo "<p style='color:gray'>Нічого не знайдено.</p>"; }
            ?>
        </div>

    <?php endif; ?>
</div>

</body>
</html>