<?php
// MAMP default settings
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "crowdfunding";
$port = 8889; // Change to 3306 if you changed MAMP settings

$conn = new mysqli($servername, $username, $password, $dbname, $port);

if($conn->connect_error){
    die("Database connection failed: " . $conn->connect_error);
}
?>