<?php
// This file handles the Database Connection
$host = "localhost";
$db_name = "freelance_db";
$username = "root"; 
$password = "";     

try {
    $conn = new PDO("mysql:host=$host;dbname=$db_name", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>