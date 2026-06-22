<html>
<head>
<title> Main Page </title>
<style>
body{
	background: url(test1.jpg);
	background-repeat: no-repeat;
	background-size: cover;
}
table
{
color:white;
border-radius:20px;
}

h1{
	font-size : 50px;;
	text-align : center;
	color : white;
	margin-top: 150px;
}
#button
{
background-color:cyan;
color:black;
height:50px;
width:200px;
border-radius:25px;
}

#rcorners1 {
  border-radius: 25px;
  background-color: grey;
  opacity : 0.9;
  padding: 20px; 
  width: 300px;
  height: 200px;  
}

</style>
<body>
<?php

//call this function to check if session exists
session_start();
$username = $_SESSION["username_admin"];
	echo "<h1>Welcome $username</h1>";
//if session exists
if (isset ($username))
{
?>


<table align = "center" cellspacing = "20" id = "rcorners1">
	<tr>
		<td align="center"><button onclick="location.href='pdaMainPage.php'" id = "button">Masterlist PDA and Printer</button></td>
	</tr>

	<tr>
		<td align="center"><button onclick="location.href='pmMainPage.php'" id = "button">Preventive Maintanence</button></td>
	</tr>
	
	<tr>
		<td align="center"><button onclick="location.href='loanMainPage.php'" id = "button">Loan Unit Form</button></td>
	</tr>
	
	
</table>
<?php
}
else 
	echo "<script> alert('PLEASE LOGIN TO VIEW'); window.location = 'login.php' </script>";
?>

<p style = "text-align:center"> <button onclick = "location.href = 'logout.php'" id = "button"> Logout </button> </p>
<br/>

</body>

</head>
</html>