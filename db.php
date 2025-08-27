<?php
$host = "localhost";
$db   = "ctf_gtst";
$user = "root";
$pass = "toor"; // your MySQL password

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

