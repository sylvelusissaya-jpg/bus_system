<?php
// ====== MIPANGILIO YA DATABASE (badilisha hapa kama inahitajika) ======
$DB_HOST = 'localhost';
$DB_NAME = 'bus_system';
$DB_USER = 'root';
$DB_PASS = '';
// =====================================================================
if (session_status() === PHP_SESSION_NONE) session_start();
try {
    $pdo = new PDO("mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4", $DB_USER, $DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Imeshindwa kuunganisha database. Hakikisha umeimport database.sql. ' . $e->getMessage());
}
