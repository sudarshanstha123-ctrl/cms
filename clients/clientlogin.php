
<?php
session_start();
include('includes/dbconnection.php');

if (isset($_POST['login'])) {
  $email = mysqli_real_escape_string($con, $_POST['email']);
  $password = $_POST['password'];

  $query = mysqli_query($con, "SELECT * FROM tblclients WHERE email='$email'");
  $row = mysqli_fetch_array($query);

 if ($row && password_verify($password, $row['password'])) {
  $_SESSION['clientid'] = $row['id'];                  
  $_SESSION['clientname'] = $row['fullname'];          
  $_SESSION['clientPhone'] = $row['phone'];     // ✅ Fixed: Changed from MobileNumber to phone
  $_SESSION['clientEmail'] = $row['email'];            

  header("Location: clientdashboard.php");
  exit();
  } else {
    echo "<script>alert('Invalid credentials');</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Client Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fff8f0;
      color: #333;
    }
    .custom-container {
      max-width: 500px;
      margin: 100px auto;
      padding: 30px;
      background-color: #ffffff;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }
    .btn-orange {
      background-color: #ff9800;
      color: #fff;
    }
    .btn-orange:hover {
      background-color: #0288d1;
      color: #fff;
    }
  </style>
</head>
<body>
<div class="custom-container">
  <h2 class="text-center mb-4">Client Login</h2>
  <form method="POST">
    <input name="email" class="form-control mb-3" required type="email" placeholder="Email">
    <input name="password" class="form-control mb-3" required type="password" placeholder="Password">
    <button name="login" class="btn btn-orange w-100">Login</button>
  </form>
</div>
</body>
</html>
