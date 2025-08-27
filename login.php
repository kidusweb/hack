<?php
session_start();
include 'db.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows === 1){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login</title>
<style>
body { font-family: Arial, sans-serif; background: linear-gradient(to right, #667eea, #764ba2); height:100vh; display:flex; justify-content:center; align-items:center; margin:0;}
.container { background:white; padding:40px; border-radius:10px; box-shadow:0 10px 25px rgba(0,0,0,0.2); width:350px; text-align:center; }
h2 { margin-bottom:20px; color:#333; }
input[type="text"], input[type="password"] { width:100%; padding:12px; margin:8px 0 20px 0; border:1px solid #ccc; border-radius:5px; box-sizing:border-box; }
button { width:100%; padding:12px; background:#667eea; color:white; border:none; border-radius:5px; font-size:16px; cursor:pointer; transition:background 0.3s; }
button:hover { background:#5a67d8; }
p { margin-top:15px; }
p a { color:#667eea; text-decoration:none; }
p a:hover { text-decoration:underline; }
.error { color:red; margin-bottom:10px; }
</style>
</head>
<body>
<div class="container">
    <h2>Login</h2>
    <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php">Register here</a></p>
</div>
</body>
</html>
