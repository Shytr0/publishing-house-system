<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) { header("Location: login.php"); exit(); }

$user = $_SESSION['username'];
$order_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$sql = "SELECT orders.*, books.title, books.price as single_price 
        FROM orders 
        JOIN books ON orders.book_id = books.id 
        WHERE orders.id = $order_id AND orders.customer_name = '$user'";

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "Замовлення не знайдено або у вас немає прав на його редагування.";
    exit();
}

$order = $result->fetch_assoc();

if ($order['status'] == 'Shipped' || $order['status'] == 'Completed' || $order['status'] == 'Cancelled') {
    echo "Це замовлення вже не можна редагувати.";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_quantity = (int)$_POST['quantity'];
    $new_address = $conn->real_escape_string($_POST['delivery_address']);
    
    $new_total_price = $new_quantity * $order['single_price'];

    if ($new_quantity > 0) {
        $update_sql = "UPDATE orders SET quantity = $new_quantity, delivery_address = '$new_address', total_price = $new_total_price WHERE id = $order_id";
        
        if ($conn->query($update_sql)) {
            header("Location: profile.php"); 
            exit();
        } else {
            $error = "Помилка при оновленні: " . $conn->error;
        }
    } else {
        $error = "Кількість має бути мінімум 1.";
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Редагування замовлення #<?php echo $order_id; ?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; padding-top: 50px; }
        .form-card { background: white; padding: 30px; border-radius: 10px; width: 400px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border-top: 5px solid #f39c12; }
        h2 { margin-top: 0; color: #2c3e50; }
        label { display: block; margin-top: 15px; font-weight: bold; color: #555; }
        input { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        
        .info-block { background: #f9f9f9; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-size: 0.9em; color: #666; }
        
        .btn-save { width: 100%; padding: 12px; background-color: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; margin-top: 20px; transition: 0.3s; }
        .btn-save:hover { background-color: #219150; }
        
        .back-link { display: block; text-align: center; margin-top: 15px; text-decoration: none; color: #7f8c8d; }
    </style>
</head>
<body>

<div class="form-card">
    <h2>✏️ Змінити замовлення</h2>
    
    <div class="info-block">
        <strong>Книга:</strong> <?php echo $order['title']; ?><br>
        <strong>Ціна за шт:</strong> <?php echo $order['single_price']; ?> грн
    </div>

    <?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

    <form method="POST">
        <label>Кількість (шт):</label>
        <input type="number" name="quantity" value="<?php echo $order['quantity']; ?>" min="1" required>

        <label>Адреса доставки / Відділення:</label>
        <input type="text" name="delivery_address" value="<?php echo htmlspecialchars($order['delivery_address']); ?>" required>

        <button type="submit" class="btn-save">💾 Зберегти зміни</button>
    </form>
    
    <a href="profile.php" class="back-link">Скасувати і повернутися</a>
</div>

</body>
</html>