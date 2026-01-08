<?php
session_start();
include 'db.php';

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $book_id = $_GET['id'];
    $book = $conn->query("SELECT * FROM books WHERE id=$book_id")->fetch_assoc();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $book_id = $_POST['book_id'];
    $price = $_POST['price'];
    $qty = $_POST['quantity'];
    
    $city = $_POST['city'];
    $branch = $_POST['branch'];
    $full_address = $city . ", " . $branch;

    $total = $price * $qty;
    $user = $_SESSION['username'];
    $date = date('Y-m-d');

    $sql = "INSERT INTO orders (book_id, customer_name, quantity, total_price, order_date, status, delivery_address) 
            VALUES ('$book_id', '$user', '$qty', '$total', '$date', 'New', '$full_address')";

    if ($conn->query($sql) === TRUE) {
        header("Location: profile.php"); 
        exit();
    } else {
        echo "Помилка: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Оформлення замовлення</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background-color: #f4f6f9; display: flex; justify-content: center; padding-top: 50px; margin: 0; }
        .order-card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 450px; }
        h2 { margin-top: 0; color: #2c3e50; border-bottom: 2px solid #27ae60; padding-bottom: 15px; }
        
        .book-summary { background: #f8f9fa; padding: 15px; border-radius: 8px; margin-bottom: 20px; border: 1px solid #eee; display: flex; align-items: center; }
        .book-icon { font-size: 2em; margin-right: 15px; }
        
        label { display: block; margin-top: 15px; font-weight: bold; color: #555; margin-bottom: 5px; }
        input, select { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; font-size: 1em; }
        input:focus { border-color: #27ae60; outline: none; }

        .total-price { text-align: right; font-size: 1.2em; font-weight: bold; color: #2c3e50; margin: 20px 0; }
        
        button { width: 100%; padding: 14px; background-color: #27ae60; color: white; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; font-weight: bold; transition: 0.3s; }
        button:hover { background-color: #219150; }
        
        .cancel-btn { display: block; text-align: center; margin-top: 15px; color: #7f8c8d; text-decoration: none; }
        .cancel-btn:hover { color: #333; }
    </style>
</head>
<body>

<div class="order-card">
    <h2>🛍️ Замовлення</h2>
    
    <div class="book-summary">
        <div class="book-icon">📖</div>
        <div>
            <div style="font-weight:bold; font-size: 1.1em;"><?php echo $book['title']; ?></div>
            <div style="color: green;"><?php echo $book['price']; ?> грн/шт.</div>
        </div>
    </div>

    <form method="POST">
        <input type="hidden" name="book_id" value="<?php echo $book['id']; ?>">
        <input type="hidden" name="price" value="<?php echo $book['price']; ?>">

        <label>Кількість:</label>
        <input type="number" id="qty" name="quantity" value="1" min="1" required oninput="calcTotal()">

        <label>Місто доставки:</label>
        <input list="cities" name="city" placeholder="Почніть писати назву міста..." required>
        <datalist id="cities">
            <option value="Київ">
            <option value="Львів">
            <option value="Харків">
            <option value="Одеса">
            <option value="Дніпро">
            <option value="Івано-Франківськ">
            <option value="Тернопіль">
            <option value="Вінниця">
            <option value="Луцьк">
            <option value="Ужгород">
            <option value="Рівне">
            <option value="Чернівці">
            <option value="Житомир">
            <option value="Хмельницький">
        </datalist>

        <label>Відділення Нової Пошти / Вулиця:</label>
        <input type="text" name="branch" placeholder="Напр: Відділення №5 або вул. Бандери 12" required>

        <div class="total-price">
            До сплати: <span id="total"><?php echo $book['price']; ?></span> грн
        </div>

        <button type="submit">✅ Підтвердити замовлення</button>
    </form>

    <a href="index.php" class="cancel-btn">Скасувати</a>
</div>

<script>
    function calcTotal() {
        let price = <?php echo $book['price']; ?>;
        let qty = document.getElementById('qty').value;
        let total = (price * qty).toFixed(2);
        document.getElementById('total').innerText = total;
    }
</script>

</body>
</html>