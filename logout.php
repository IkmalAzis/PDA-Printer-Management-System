<?php
session_start( );
if (isset($_SESSION["username"])){	//userid replace with according to variable $_SESSION[xxx] at login page
session_destroy( );
echo "<script> alert('You have successfully logged out'); window.location = 'login.php' </script>";
}
		else if(isset($_SESSION['username_admin'])){
			session_destroy( );
			echo "<script> alert('You have successfully logged out'); window.location = 'login.php' </script>";
		}
		else 
			echo "<script> alert('No session exists or session is expired. Please log in again'); window.location = 'login.php' </script>";
?>