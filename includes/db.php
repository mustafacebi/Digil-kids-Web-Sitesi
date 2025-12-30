<?php
$host = 'localhost';
$dbname = 'digil_kids';
$username = 'root'; // XAMPP varsayılanı
$password = 'root';     // XAMPP varsayılanı (MAMP için 'root' olabilir)

try {
    $db = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Veritabanı bağlantı hatası: " . $e->getMessage());
}
?>