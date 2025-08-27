<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// replace 'your_root_password' with your actual MySQL root password
$conn = new mysqli('localhost', 'root', 'toor', 'ctf_login');

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Database connected!";
}

