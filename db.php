<?php
$server = 'localhost';
$username = 'root';
$password = '';
$database = 'herald_db';

// $server = 'localhost';
// $username = 'np03cs4a240259';
// $password = 'nluPZuf3Ji';
// $database = 'herald_db'; 

try {
    $pdo = new PDO(
        "mysql:host=$server;dbname=$database;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Connection Failed: " . $e->getMessage());
}
?>

