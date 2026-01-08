<?php
$servername = "localhost";
$username = "root";
$password = ""; 
$dbname = "publishing_house";
$port = 3307; 

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    die("Помилка підключення: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>