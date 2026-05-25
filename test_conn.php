<?php
$host = 'localhost';
$port = '3306';
$user = 'root';
$pass = '';

try {
    $dsn = "mysql:host=$host;port=$port";
    $testPdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_TIMEOUT => 2,
    ]);
    echo "PDO Connected successfully!\n";
} catch (PDOException $e) {
    echo "PDO Error Code: " . $e->getCode() . "\n";
    echo "PDO Message: " . $e->getMessage() . "\n";
}
