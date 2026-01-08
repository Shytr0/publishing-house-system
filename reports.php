<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

$income_res = $conn->query("SELECT SUM(total_price) as total FROM orders WHERE status != 'Cancelled'");
$income = $income_res->fetch_assoc()['total'];
if (!$income) $income = 0;

$count_res = $conn->query("SELECT COUNT(id) as cnt FROM orders WHERE status != 'Cancelled'");
$orders_count = $count_res->fetch_assoc()['cnt'];

$top_book_res = $conn->query("
    SELECT books.title, SUM(orders.quantity) as sold 
    FROM orders 
    JOIN books ON orders.book_id = books.id 
    WHERE orders.status != 'Cancelled'
    GROUP BY books.id 
    ORDER BY sold DESC 
    LIMIT 1
");
$top_book = $top_book_res->fetch_assoc();

$top_author_res = $conn->query("
    SELECT authors.full_name, SUM(orders.total_price) as revenue 
    FROM orders 
    JOIN books ON orders.book_id = books.id 
    JOIN authors ON books.author_id = authors.id
    WHERE orders.status != 'Cancelled'
    GROUP BY authors.id 
    ORDER BY revenue DESC 
    LIMIT 1
");
$top_author = $top_author_res->fetch_assoc();

$chart_data = [['Жанр', 'Кількість книг']]; 
$genre_res = $conn->query("SELECT g.genre_name, COUNT(b.id) as count FROM genres g LEFT JOIN books b ON g.id = b.genre_id GROUP BY g.id");

while($row = $genre_res->fetch_assoc()) {
    $chart_data[] = [$row['genre_name'], (int)$row['count']];
}
$json_data = json_encode($chart_data);
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Аналітика магазину</title>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; background-color: #f4f6f9; }
        .sidebar { height: 100vh; width: 250px; position: fixed; background-color: #2c3e50; padding-top: 20px; color: white; }
        .sidebar a { display: block; color: white; padding: 15px 25px; text-decoration: none; transition: 0.3s; }
        .sidebar a:hover { background-color: #34495e; }
        .sidebar a.active { background-color: #8e44ad; } 
        .main { margin-left: 250px; padding: 20px; }

        .cards-container { display: flex; gap: 20px; margin-bottom: 30px; flex-wrap: wrap; }
        .card { flex: 1; min-width: 200px; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); border-top: 4px solid #333; }
        .card h3 { margin: 0 0 10px 0; color: #7f8c8d; font-size: 0.9em; text-transform: uppercase; letter-spacing: 1px; }
        .card .value { font-size: 1.6em; font-weight: bold; color: #2c3e50; }
        .card small { color: #27ae60; font-weight: bold; font-size: 0.85em; }
        
        .chart-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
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
    <a href="reports.php" class="active">📊 Аналітика</a>
    <a href="admin_search.php">🔍 Глобальний пошук</a>
    <a href="admin_filter.php">⚡ Розширена фільтрація та статистика</a>
    <a href="index.php" style="margin-top: 50px; border-top: 1px solid #444;">🏠 На сайт</a>
    <a href="logout.php" style="background: #c0392b;">🚪 Вихід</a>
</div>

<div class="main">
    <h1>📊 Аналітика бізнесу</h1>
    
    <div class="cards-container">
        <div class="card" style="border-top-color: #27ae60;">
            <h3>💰 Загальний дохід</h3>
            <div class="value"><?php echo number_format($income, 0, '.', ' '); ?> грн</div>
            <small>Успішних угод: <?php echo $orders_count; ?></small>
        </div>
        
        <div class="card" style="border-top-color: #e67e22;">
            <h3>🏆 Хіт продажів (Книга)</h3>
            <div class="value">
                <?php echo $top_book ? $top_book['title'] : "—"; ?>
            </div>
            <small style="color: #e67e22;">Продано шт: <?php echo $top_book ? $top_book['sold'] : 0; ?></small>
        </div>

        <div class="card" style="border-top-color: #3498db;">
            <h3>✍️ Топ Автор (Дохід)</h3>
            <div class="value">
                <?php echo $top_author ? $top_author['full_name'] : "—"; ?>
            </div>
            <small style="color: #2980b9;">Приніс: <?php echo $top_author ? number_format($top_author['revenue'], 0, '.', ' ') : 0; ?> грн</small>
        </div>
    </div>

    <div class="chart-box">
        <h2 style="margin-top:0;">📚 Структура каталогу за жанрами</h2>
        <div id="piechart" style="width: 100%; height: 500px;"></div>
    </div>
</div>

<script type="text/javascript">
  google.charts.load('current', {'packages':['corechart']});
  google.charts.setOnLoadCallback(drawChart);

  function drawChart() {
    var data = google.visualization.arrayToDataTable(<?php echo $json_data; ?>);

    var options = {
      title: '', 
      is3D: true,
      pieHole: 0.4, 
      colors: ['#3498db', '#e74c3c', '#f1c40f', '#2ecc71', '#9b59b6', '#34495e'],
      chartArea: {width: '90%', height: '85%'},
      fontSize: 14
    };

    var chart = new google.visualization.PieChart(document.getElementById('piechart'));
    chart.draw(data, options);
  }
</script>

</body>
</html>