<?php
session_start();
error_reporting(E_ALL);
include('includes/dbconnection.php');

$msg = "";

if(isset($_POST['login'])) {
    $adminuser = $_POST['username'];
    $password = md5($_POST['password']);
    
    echo "<p>Debug: Username = $adminuser, Password MD5 = $password</p>";
    
    $query = mysqli_query($con, "SELECT ID FROM tbladmin WHERE UserName='$adminuser' AND Password='$password'");
    if($query) {
        $ret = mysqli_fetch_array($query);
        if($ret) {
            $_SESSION['cmsaid'] = $ret['ID'];
            echo "<p style='color: green;'>Login successful! Redirecting...</p>";
            header('location:dashboard.php');
            exit();
        } else {
            $msg = "Invalid Details.";
        }
    } else {
        $msg = "Database error: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple Admin Login</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; }
        .login-form { max-width: 400px; margin: 0 auto; padding: 20px; border: 1px solid #ccc; }
        input { width: 100%; padding: 10px; margin: 10px 0; }
        button { width: 100%; padding: 10px; background: #007bff; color: white; border: none; cursor: pointer; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="login-form">
        <h2>Simple Admin Login</h2>
        
        <?php if($msg): ?>
            <p class="error"><?php echo $msg; ?></p>
        <?php endif; ?>
        
        <form method="post">
            <input type="text" name="username" placeholder="Username" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login">Login</button>
        </form>
        
        <p><a href="index.php">← Back to Main Login</a></p>
        <p><a href="debug-simple.php">→ Debug Tool</a></p>
    </div>
</body>
</html> 