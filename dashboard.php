<?php
session_start();
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<style>
body { font-family: Arial, sans-serif; background: linear-gradient(to right, #667eea, #764ba2); height:100vh; margin:0; display:flex; justify-content:center; align-items:center; }
.container { background:white; padding:40px; border-radius:10px; box-shadow:0 10px 25px rgba(0,0,0,0.2); width:400px; text-align:center; }
h2 { color:#333; margin-bottom:20px; }
a { display:inline-block; margin-top:20px; padding:10px 20px; background:#667eea; color:white; text-decoration:none; border-radius:5px; }
a:hover { background:#5a67d8; }
</style>
</head>
<body>
<div class="container">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
    <p>This is your dashboard.</p>
    <a href="logout.php">Logout</a>
</div>
</body>
</html>
