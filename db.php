<?php
$host = "localhost";
$username = "uccum1oo9ko4y";
$password = "ahad@server";
$dbname = "dbjpq2wxy2zmqk";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>