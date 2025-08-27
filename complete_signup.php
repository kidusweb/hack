<?php
session_start();
include 'db.php';

if(!isset($_SESSION['google_id'])){
    header("Location: login.php");
    exit;
}

if(isset($_POST['submit'])){
    $username = $_POST['username'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if($password !== $confirm){
        $error = "Passwords do not match!";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("UPDATE users SET username=?, password=? WHERE google_id=?");
        $stmt->bind_param("sss", $username, $hash, $_SESSION['google_id']);
        $stmt->execute();

        // Fetch user ID for session
        $stmt2 = $conn->prepare("SELECT id FROM users WHERE google_id=?");
        $stmt2->bind_param("s", $_SESSION['google_id']);
        $stmt2->execute();
        $result = $stmt2->get_result();
        $user = $result->fetch_assoc();

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $username;
        unset($_SESSION['google_id']);

        header("Location: dashboard.php");
        exit;
    }
}
?>

<h2>Complete Signup</h2>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    Confirm Password: <input type="password" name="confirm_password" required><br><br>
    <button type="submit" name="submit">Complete Signup</button>
</form>

