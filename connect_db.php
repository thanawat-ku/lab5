<?php
$servername = "localhost";
$username = "thanawat";
$password = "goal452";
$db = "thanawat";
// Create connection
$conn = mysqli_connect($servername, $username, $password, $db);
// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
// echo "Connected successfully";
?>