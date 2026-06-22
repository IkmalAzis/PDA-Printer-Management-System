<html>
<head>
<title>History Loan Unit Main Page </title>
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
	margin-top: 70px;
}
h2{
	font-size : 50px;;
	text-align : center;
	color : white;
	margin-top: -20px;
	margin-bottom: 10px;
}
#button
{
background-color:cyan;
color:black;
height:45px;
width:200px;
border-radius:25px;
}

#rcorners1 {
  border-radius: 25px;
  background-color: grey;
  opacity : 0.9;
  padding: 20px; 
  width: 300px;
  height: 150px;  
}

</style>
<body>
<?php

//call this function to check if session exists
session_start();
$username = $_SESSION["username_admin"];
	echo "<h1>Welcome $username</h1>";
	echo "<h2>History Loan Unit</h2>";
	echo "<h2> Main Menu</h2>";
//if session exists
if (isset ($username))
{
?>


<table align = "center" cellspacing = "20" id = "rcorners1">
	<tr>
		<td align="center"><button onclick="location.href='loanPDAhistory.php'" id = "button">History PDA Loan</button></td>
	</tr>
	
	<tr>
		<td align="center"><button onclick="location.href='loanprinterHistory.php'" id = "button">History Printer Loan</button></td>
	</tr>
	
	<tr>
		<td align="center"><button onclick="location.href='bothHis.php'" id = "button">History Both Loan</button></td>
	</tr>
	
		<tr>
		<td align="center"><button onclick="location.href='searchOthersHist.php'" id = "button">History Others Loan</button></td>
	</tr>
	
	
</table>
<?php
}
else 
	echo "<script> alert('PLEASE LOGIN TO VIEW'); window.location = 'login.php' </script>";
?>
<p style = "text-align:center"> <button onclick = "location.href = 'loanMainPage.php'" id = "button"> Back </button> </p>
<p style = "text-align:center"> <button onclick = "location.href = 'logout.php'" id = "button"> Logout </button> </p>

</body>

</head>
</html>