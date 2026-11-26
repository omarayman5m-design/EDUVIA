<?php
declare(strict_types=1);

$host = 'localhost';
$dbname = 'eduvia';
$username = 'root';
$password = '';
$conn = null;
$databaseError = null;

try {
    $conn = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $exception) {
    error_log('EDUVIA database connection failed: ' . $exception->getMessage());
    $databaseError = 'The learning library is not connected yet. Start MySQL and import database.sql to get started.';
}