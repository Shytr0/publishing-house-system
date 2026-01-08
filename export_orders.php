<?php
include 'db.php';

header('Content-Type: application/vnd.ms-excel; charset=utf-8');
header('Content-Disposition: attachment; filename="orders_report.xls"');

echo "\xEF\xBB\xBF";

echo "ID\tКлієнт\tКнига\tКількість\tСума\tДата\tСтатус\n"; 

$sql = "SELECT orders.id, orders.customer_name, books.title, orders.quantity, orders.total_price, orders.order_date, orders.status 
        FROM orders 
        LEFT JOIN books ON orders.book_id = books.id";
$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    echo "{$row['id']}\t{$row['customer_name']}\t{$row['title']}\t{$row['quantity']}\t{$row['total_price']}\t{$row['order_date']}\t{$row['status']}\n";
}
exit();
?>