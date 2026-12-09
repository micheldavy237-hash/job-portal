<?php
// Connexion PDO centralisée à la base MySQL.
$host = '127.0.0.1';
$dbname = 'job_portal';
$user = 'root';
$password = '';
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password, $options);
} catch (PDOException $exception) {
    die('Connexion à la base de données impossible. Vérifiez XAMPP et importez database.sql.');
}
