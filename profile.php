<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }
$user = $_SESSION['username'];

// 1. ЛОГІКА ЗАМОВЛЕНЬ (Скасування/Видалення)
if (isset($_POST['cancel_order_id'])) {
    $conn->query("UPDATE orders SET status='Cancelled' WHERE id={$_POST['cancel_order_id']} AND status != 'Shipped' AND status != 'Completed'");
    header("Location: profile.php"); exit();
}
if (isset($_POST['delete_order_id'])) {
    $conn->query("DELETE FROM orders WHERE id={$_POST['delete_order_id']} AND status='Cancelled'");
    header("Location: profile.php"); exit();
}

// 2. ОТРИМАННЯ ЗАМОВЛЕНЬ
$sql = "SELECT orders.*, books.title FROM orders LEFT JOIN books ON orders.book_id = books.id WHERE customer_name = '$user' ORDER BY orders.id DESC";
$result = $conn->query($sql);

// 3. ОТРИМАННЯ ВІДПОВІДЕЙ ВІД ПІДТРИМКИ (Тікет-система)
// Шукаємо повідомлення від цього юзера, де Є ВІДПОВІДЬ (response IS NOT NULL)
$msgs_sql = "SELECT * FROM support_messages WHERE user_name = '$user' AND response IS NOT NULL ORDER BY id DESC";
$msgs_result = $conn->query($msgs_sql);

// 4. СУМА ВИТРАТ
$sum_result = $conn->query("SELECT SUM(total_price) FROM orders WHERE customer_name = '$user' AND status != 'Cancelled'")->fetch_row();
$total_spent = $sum_result[0] ? $sum_result[0] : 0;
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Мій кабінет</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f8f9fa; margin: 0; }
        .navbar { background-color: #2c3e50; overflow: hidden; }
        .navbar a { float: left; display: block; color: white; text-align: center; padding: 15px 20px; text-decoration: none; transition: 0.3s; }
        .navbar a:hover { background-color: #34495e; color: #f1c40f; }
        .navbar-right { float: right; }
        
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        
        .stat-card { background: linear-gradient(135deg, #27ae60, #2ecc71); color: white; padding: 20px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .stat-card h2 { margin: 0; font-size: 2em; }
        
        .section-box { background: white; padding: 25px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); margin-bottom: 30px; }
        h3 { border-bottom: 2px solid #eee; padding-bottom: 15px; margin-top: 0; color: #333; }

        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { padding: 15px; border-bottom: 1px solid #eee; text-align: left; vertical-align: middle; }
        th { background-color: #f8f9fa; color: #7f8c8d; }
        
        .status-badge { padding: 5px 12px; border-radius: 20px; font-weight: bold; font-size: 0.85em; }
        .st-New { color: #2980b9; background: #eaf2f8; }
        .st-Processing { color: #d35400; background: #fef5e7; }
        .st-Shipped { color: #27ae60; background: #e9f7ef; }
        .st-Completed { color: #fff; background: #27ae60; }
        .st-Cancelled { color: #c0392b; background: #fdedec; text-decoration: line-through; }

        .btn-cancel { background: #fff; border: 1px solid #e74c3c; color: #e74c3c; padding: 5px 10px; border-radius: 5px; cursor: pointer; }
        .btn-delete { background: #e74c3c; border: none; color: white; padding: 5px 10px; border-radius: 5px; cursor: pointer; }
        .btn-edit { background: #f1c40f; color: #333; padding: 5px 10px; border-radius: 5px; text-decoration: none; font-weight: bold; margin-right: 5px; }

        /* СТИЛІ ДЛЯ ПОВІДОМЛЕНЬ */
        .msg-card { border: 1px solid #e0e0e0; border-radius: 8px; padding: 15px; margin-bottom: 15px; background: #fff; border-left: 5px solid #3498db; }
        .msg-question { font-style: italic; color: #555; margin-bottom: 10px; padding-bottom: 10px; border-bottom: 1px dashed #eee; }
        .msg-answer { color: #2c3e50; font-weight: 500; }
        .msg-date { float: right; font-size: 0.8em; color: #999; }
    </style>
</head>
<body>

<div class="navbar">
  <a href="index.php">🏠 Головна</a>
  <a href="authors.php">✍️ Автори</a>
  <a href="contacts.php">📞 Підтримка</a>
  <a href="reviews.php">⭐ Відгуки</a>
  <?php if(isset($_SESSION['role']) && $_SESSION['role'] != 'client'): ?>
      <a href="admin.php" style="color: #f1c40f;">⚙️ Адмінка</a>
  <?php endif; ?>
  <div class="navbar-right">
    <span style="float:left; color:white; padding: 15px;">👤 <?php echo htmlspecialchars($user); ?></span>
    <a href="logout.php" style="background-color: #555;">Вихід</a>
  </div>
</div>

<div class="container">
    <div class="stat-card">
        <div><p>Всього витрачено на книги:</p><h2><?php echo $total_spent; ?> грн</h2></div>
        <div style="font-size: 3em;">📚</div>
    </div>

    <?php if($_SESSION['role'] == 'client'): ?>
        
        <div class="section-box">
            <h3>📦 Мої замовлення</h3>
            <?php if ($result->num_rows > 0): ?>
                <table>
                    <tr><th>№</th><th width="35%">Книга</th><th>Адреса</th><th>Сума</th><th>Статус</th><th>Дії</th></tr>
                    <?php while($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td>#<?php echo $row['id']; ?></td>
                            <td><b><?php echo $row['title']; ?></b> <div style="font-size:0.9em; color:#888;"><?php echo $row['quantity']; ?> шт.</div></td>
                            <td style="font-size:0.9em;"><?php echo $row['delivery_address'] ? $row['delivery_address'] : "—"; ?></td>
                            <td><b><?php echo $row['total_price']; ?> грн</b></td>
                            <td>
                                <span class="status-badge st-<?php echo $row['status']; ?>">
                                    <?php 
                                    if($row['status']=='New') echo 'Нове';
                                    elseif($row['status']=='Processing') echo 'В обробці';
                                    elseif($row['status']=='Shipped') echo 'Відправлено';
                                    elseif($row['status']=='Completed') echo '✅ Отримано';
                                    else echo 'Скасовано';
                                    ?>
                                </span>
                            </td>
                            <td>
                                <?php if($row['status'] == 'New' || $row['status'] == 'Processing'): ?>
                                    <a href="edit_order_client.php?id=<?php echo $row['id']; ?>" class="btn-edit">✏️</a>
                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Скасувати?');">
                                        <input type="hidden" name="cancel_order_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" class="btn-cancel">❌</button>
                                    </form>
                                <?php elseif($row['status'] == 'Cancelled'): ?>
                                    <form method="POST" onsubmit="return confirm('Видалити?');">
                                        <input type="hidden" name="delete_order_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" class="btn-delete">🗑</button>
                                    </form>
                                <?php else: ?>
                                    <span style="color:#27ae60;">😊</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            <?php else: ?>
                <p style="color: #7f8c8d;">У вас ще немає замовлень.</p>
            <?php endif; ?>
        </div>

        <div class="section-box">
            <h3>📩 Відповіді від підтримки</h3>
            <?php if ($msgs_result->num_rows > 0): ?>
                <?php while($msg = $msgs_result->fetch_assoc()): ?>
                    <div class="msg-card">
                        <span class="msg-date"><?php echo $msg['created_at']; ?></span>
                        <div class="msg-question">
                            <b>Ви запитували:</b> "<?php echo $msg['message']; ?>"
                        </div>
                        <div class="msg-answer">
                            <b>👮‍♂️ Адміністратор:</b> <?php echo $msg['response']; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p style="color: #7f8c8d;">Немає нових повідомлень від підтримки.</p>
            <?php endif; ?>
        </div>

    <?php else: ?>
        <div class="section-box" style="text-align:center; padding:40px;">
            <h3>👑 Ви — Адміністратор</h3>
            <a href="admin.php" style="background:#f1c40f; color:#2c3e50; padding:10px 20px; text-decoration:none; border-radius:5px; font-weight:bold;">⚙️ В Адмінку</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>