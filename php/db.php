<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = 'prival_motel';

try {
    // Создание подключения с использованием PDO
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    // Установка режима ошибок для PDO
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
