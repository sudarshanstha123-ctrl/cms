<?php
session_start();
session_unset();    // Remove all session variables
session_destroy();  // Destroy the session

// Optional: delay or log activity here

header("Location: clientlogin.php");
exit();
?>