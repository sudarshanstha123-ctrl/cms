<?php
session_start();
error_reporting(E_ALL);
include('includes/dbconnection.php');

echo "<h2>Admin Login Debug</h2>";

// Test database connection
if($con) {
    echo "<p style='color: green;'>✅ Database connection successful</p>";
} else {
    echo "<p style='color: red;'>❌ Database connection failed</p>";
    exit;
}

// Show all admin accounts
echo "<h3>Available Admin Accounts:</h3>";
$adminQuery = mysqli_query($con, "SELECT ID, UserName, Email, MobileNumber FROM tbladmin");
if($adminQuery) {
    echo "<table border='1' style='border-collapse: collapse; width: 100%;'>";
    echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Mobile</th></tr>";
    while($admin = mysqli_fetch_array($adminQuery)) {
        echo "<tr>";
        echo "<td>" . $admin['ID'] . "</td>";
        echo "<td>" . $admin['UserName'] . "</td>";
        echo "<td>" . $admin['Email'] . "</td>";
        echo "<td>" . $admin['MobileNumber'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>❌ Error querying admin table: " . mysqli_error($con) . "</p>";
}

// Test login process
if(isset($_POST['test_login'])) {
    $adminuser = $_POST['username'];
    $password = md5($_POST['password']);
    
    echo "<h3>Login Test Results:</h3>";
    echo "<p><strong>Username:</strong> " . $adminuser . "</p>";
    echo "<p><strong>Password (MD5):</strong> " . $password . "</p>";
    
    $query = mysqli_query($con, "SELECT ID, UserName FROM tbladmin WHERE UserName='$adminuser' AND Password='$password'");
    if($query) {
        $ret = mysqli_fetch_array($query);
        if($ret) {
            echo "<p style='color: green;'>✅ Login successful! Admin ID: " . $ret['ID'] . "</p>";
            $_SESSION['cmsaid'] = $ret['ID'];
            echo "<p style='color: blue;'>Session set: " . $_SESSION['cmsaid'] . "</p>";
        } else {
            echo "<p style='color: red;'>❌ Login failed - Invalid credentials</p>";
        }
    } else {
        echo "<p style='color: red;'>❌ Query error: " . mysqli_error($con) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login Test</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin: 10px 0; }
        input[type="text"], input[type="password"] { padding: 5px; width: 200px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h3>Test Admin Login:</h3>
    <form method="post">
        <div class="form-group">
            <label>Username:</label><br>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password:</label><br>
            <input type="password" name="password" required>
        </div>
        <button type="submit" name="test_login">Test Login</button>
    </form>
    
    <hr>
    <p><a href="index.php">← Back to Admin Login</a></p>
</body>
</html> 