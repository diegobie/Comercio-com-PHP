<?php
$host     = 'sql110.infinityfree.com';
$port     = 3306;          // XAMPP: 3306 | MAMP: 8889
$dbname   = 'if0_43508538_comercio_com_php';
$username = 'if0_43508538';
$password = 'diluso123';            // XAMPP: vazia | MAMP: 'root'

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Não foi possível conectar ao banco de dados.");
}
