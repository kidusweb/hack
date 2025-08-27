<?php
session_start();
include 'db.php';

$token = $_POST['credential'] ?? '';
if(!$token) die("No token received!");

// Verify token
$payload = json_decode(file_get_contents("https://oauth2.googleapis.com/tokeninfo?id_token=$token"), true);
if(!$payload || !isset($payload['sub'])) die("Invalid token!");

$google_id = $payload['sub'];
$email     = $payload['email'];
$name      = $payload['name'];

// Check if user exists
$stmt = $conn->prepare("SELECT * FROM users WHERE google_id=?");
$stmt->bind_param("s", $google_id);
$stmt->execute();
$result = $stmt->get_result();

if($result->num_rows === 0){
    // New user → save Google ID only
    $stmt2 = $conn->prepare("INSERT INTO users (email, google_id) VALUES (?, ?)");
    $stmt2->bind_param("ss", $email, $google_id);
    $stmt2->execute();

    // Store Google ID in session
    $_SESSION['google_id'] = $google_id;

    // Redirect server-side to complete signup
    header("Location: complete_signup.php");
    exit;
} else {
    // Existing user → log in normally
    $user = $result->fetch_assoc();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    header("Location: dashboard.php");
    exit;
}

