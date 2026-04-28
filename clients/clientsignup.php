
<?php
include('includes/dbconnection.php');

if (isset($_POST['submit'])) {
  $name = mysqli_real_escape_string($con, $_POST['name']);
  $email = mysqli_real_escape_string($con, $_POST['email']);
  $phone = mysqli_real_escape_string($con, $_POST['phone']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $check = mysqli_query($con, "SELECT email FROM tblclients WHERE email='$email'");
  if (mysqli_num_rows($check) > 0) {
    echo "<script>alert('Email already exists');</script>";
  } else {
    $query = mysqli_query($con, "INSERT INTO tblclients(fullname, email, phone, password) 
      VALUES('$name', '$email', '$phone', '$password')");

    if ($query) {
      echo "<script>alert('Signup successful!');window.location='clientlogin.php';</script>";
    } else {
      echo "<script>alert('Signup failed.');</script>";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Client Signup</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fff8f0;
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
  <h2 class="text-center mb-4">Client Signup</h2>
  <form method="POST">
    <input name="name" class="form-control mb-3" required placeholder="Full Name">
    <input name="email" class="form-control mb-3" type="email" required placeholder="Email">
    <input name="phone" class="form-control mb-3" required placeholder="Phone">
    <input name="password" class="form-control mb-3" type="password" required placeholder="Password">
    <button name="submit" class="btn btn-orange w-100">Signup</button>
  </form>
</div>
</body>
</html>
