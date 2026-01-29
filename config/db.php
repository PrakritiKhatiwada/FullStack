<?php
$host = "localhost";
$db   = "hostel_booking";
$user = "root";
$pass = "";

try {
  $pdo = new PDO(
    "mysql:host=$host;dbname=$db;charset=utf8mb4",
    $user,
    $pass
  );
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  session_start();
} catch (PDOException $e) {
  die("DB Error: ".$e->getMessage());
}
