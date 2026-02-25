<?php
session_start();

// Destroy all admin session data
unset($_SESSION['admin']);  // Only remove admin session data
session_destroy();          // Optional: fully destroy session if only admins use this session

// Redirect to admin login page
header("Location: index.html");
exit();
?>
