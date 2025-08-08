<?php
try {
    $pdo = new PDO(
        'mysql:host=localhost;dbname=portfolio_db;charset=utf8mb4',
        'root', // Replace with your MySQL username
        '',     // Replace with your MySQL password
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    die('Database connection failed: ' . $e->getMessage());
}
?>