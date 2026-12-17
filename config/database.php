<?php
// Create the single PDO connection used by the application.
$databaseHost = 'localhost';
$databaseName = 'internship_finder';
$databaseUser = 'root';
$databasePassword = '';

$dsn = "mysql:host={$databaseHost};dbname={$databaseName};charset=utf8mb4";
$pdo = new PDO($dsn, $databaseUser, $databasePassword, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
