<?php
// Simple debug file for admin login
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Admin Login Debug - Simple Test</h1>";

// Test 1: Check if we can include the database connection
echo "<h2>Test 1: Database Connection</h2>";
try {
    include('includes/dbconnection.php');
    if(isset($con)) {
        echo "✅ Database connection variable exists<br>";
        
        // Test if we can query the database
        $test_query = mysqli_query($con, "SELECT 1");
        if($test_query) {
            echo "✅ Database query test successful<br>";
        } else {
            echo "❌ Database query test failed: " . mysqli_error($con) . "<br>";
        }
    } else {
        echo "❌ Database connection variable not found<br>";
    }
} catch (Exception $e) {
    echo "❌ Error including database connection: " . $e->getMessage() . "<br>";
}

// Test 2: Check admin table
echo "<h2>Test 2: Admin Table Check</h2>";
if(isset($con)) {
    $admin_check = mysqli_query($con, "SHOW TABLES LIKE 'tbladmin'");
    if(mysqli_num_rows($admin_check) > 0) {
        echo "✅ tbladmin table exists<br>";
        
        // Count admin records
        $count_query = mysqli_query($con, "SELECT COUNT(*) as count FROM tbladmin");
        if($count_query) {
            $count = mysqli_fetch_array($count_query)['count'];
            echo "✅ Found $count admin record(s)<br>";
        } else {
            echo "❌ Error counting admin records: " . mysqli_error($con) . "<br>";
        }
    } else {
        echo "❌ tbladmin table does not exist<br>";
    }
}

// Test 3: Show admin accounts
echo "<h2>Test 3: Available Admin Accounts</h2>";
if(isset($con)) {
    $admin_query = mysqli_query($con, "SELECT ID, UserName, Email FROM tbladmin");
    if($admin_query) {
        echo "<table border='1' style='border-collapse: collapse;'>";
        echo "<tr><th>ID</th><th>Username</th><th>Email</th></tr>";
        while($admin = mysqli_fetch_array($admin_query)) {
            echo "<tr>";
            echo "<td>" . $admin['ID'] . "</td>";
            echo "<td>" . $admin['UserName'] . "</td>";
            echo "<td>" . $admin['Email'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "❌ Error querying admin table: " . mysqli_error($con) . "<br>";
    }
}

// Test 4: Test login logic
echo "<h2>Test 4: Login Logic Test</h2>";
if(isset($_POST['test_username']) && isset($_POST['test_password'])) {
    $username = $_POST['test_username'];
    $password = md5($_POST['test_password']);
    
    echo "Testing login with:<br>";
    echo "Username: $username<br>";
    echo "Password (MD5): $password<br>";
    
    $login_query = mysqli_query($con, "SELECT ID, UserName FROM tbladmin WHERE UserName='$username' AND Password='$password'");
    if($login_query) {
        $result = mysqli_fetch_array($login_query);
        if($result) {
            echo "✅ Login successful! Admin ID: " . $result['ID'] . "<br>";
        } else {
            echo "❌ Login failed - No matching credentials found<br>";
        }
    } else {
        echo "❌ Login query failed: " . mysqli_error($con) . "<br>";
    }
}

// Test 5: Session test
echo "<h2>Test 5: Session Test</h2>";
session_start();
if(session_status() == PHP_SESSION_ACTIVE) {
    echo "✅ Sessions are working<br>";
    echo "Session ID: " . session_id() . "<br>";
} else {
    echo "❌ Sessions are not working<br>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login Debug</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .test-section { margin: 20px 0; padding: 15px; border: 1px solid #ccc; }
        input, button { margin: 5px; padding: 5px; }
    </style>
</head>
<body>
    <div class="test-section">
        <h3>Test Login:</h3>
        <form method="post">
            <input type="text" name="test_username" placeholder="Username" required><br>
            <input type="password" name="test_password" placeholder="Password" required><br>
            <button type="submit">Test Login</button>
        </form>
    </div>
    
    <div class="test-section">
        <h3>Quick Links:</h3>
        <a href="index.php">← Back to Admin Login</a><br>
        <a href="test-login.php">→ Full Debug Tool</a>
    </div>
</body>
</html> 