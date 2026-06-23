<?php
// Database Configuration Template
// Copy this file to config.php and fill in your actual credentials

define('DB_HOST', 'localhost');
define('DB_USER', 'your_db_username');
define('DB_PASS', 'your_db_password');
define('DB_NAME', 'masterlisttnb');

$con = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME) or die("Cannot connect: " . mysqli_connect_error());
?>
