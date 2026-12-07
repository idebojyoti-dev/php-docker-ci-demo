<?php
$host = "db"; // Docker Compose service name acts as hostname!
$db   = "testdb";
$user = "appuser";
$pass = "apppass";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $version = $pdo->query("SELECT VERSION()")->fetchColumn();
    echo "Connected to MySQL! Version: " . $version;
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
