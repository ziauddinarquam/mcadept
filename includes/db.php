<?php
// includes/db.php - change credentials for your environment
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'mca';

function pdo_connect() {
    global $DB_HOST, $DB_USER, $DB_PASS, $DB_NAME;
    try {
        $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);
        return $pdo;
    } catch (PDOException $e) {
        die('DB connect error: '.$e->getMessage());
    }
}
session_start();
?>