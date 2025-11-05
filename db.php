<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "todo_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) { die("Bağlantı hatası: " . $conn->connect_error); }

// Güvenlik için karakter setini ayarla
$conn->set_charset("utf8mb4");

session_start();
?>
