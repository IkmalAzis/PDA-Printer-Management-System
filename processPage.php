<html>
<body>
<?php
$con = mysqli_connect("localhost", "root", "ikmal", "masterlisttnb") or die("Cannot due to ".mysqli_connect_error());

$username = $_POST["username"];
$password = $_POST["password"];

$sql = "SELECT * FROM admin where username = '$username'";

$result = mysqli_query($con,$sql);

	if(mysqli_num_rows($result) == 0)
		echo "<script> alert('Username does not exist'); window.location = 'login.php' </script>";
	else
	{
		$data = mysqli_fetch_array($result,MYSQLI_BOTH);

		if($data["password"] == $password)
		{
			session_start();
			$_SESSION["username_admin"] = $username; 
			header("Location:mainPage.php");
		}
		else
			echo "<script> alert('Wrong Password'); window.location = 'login.php' </script>";
}
?>
</body>
</html>