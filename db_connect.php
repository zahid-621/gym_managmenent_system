<?php
$host = "localhost";
$user = "root";       // Default XAMPP username
$password = "";       // Default XAMPP password (empty)
$dbname = "gym_db";   // Step 3 তে দেওয়া ডেটাবেজ নাম

$conn = new mysqli($host, $user, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
 echo "Database Connected Successfully!";
?>