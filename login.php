<!DOCTYPE HTML>
<html>
<head>
<title> TNB PDA & PRINTING PENANG</title>

<style>

body{
	background: url(photo6141176267295272240.jpg) no-repeat center center fixed; 
    -webkit-background-size: cover;
    -moz-background-size: cover;
    -o-background-size: cover;
    background-size: cover;
}

.img-container {
        position:relative;
		text-align: center;
		top:30px;
      }
	  
img{
	border-radius: 10px;
}
table
{
color:black;
border-radius:20px;
}

td {
	font-weight : bold;
}

#button
{
background-color:black;
color:white;
height:32px;
width:85px;
border-radius:25px;
}

#rcorners1 {
  margin-top : 80px;
  border-radius: 25px;
  background-color: grey;
  opacity : 0.8;
  padding: 20px; 
  width: 475px;
  height: 150px;  
}

.form-style-6
{
	font: 95% Arial, helvetica, sans-serif;
	margin: 10px auto;
	padding: 16px;
	background: #b1cbe6;
	border: 3px solid black;
	border-radius : 25px;
}

.form-style-6 h1
{
	background: #43D1AF;
	padding: 20px 0;
	font-size: 140%;
	font-weight: 300;
	text-align: center;
	color: #fff;
	margin: -16px -16px 16px -16px;
}

#errormsg{color:red;font-size:14;}
#iderror{color:red;font-size:14;}
</style>
<body>
<div class="img-container">
<img src="Untitled design.PNG" width=400px height=auto ></img>
</div>
<table align = "center" cellspacing = "20" id = "rcorners1">
<form name = "adminlogin" method = "post" action = "processPage.php">

<tr>
<td colspan = '2' align = "center">
<h1 class = "form-style-6" style = "font-size:30px"> <b> Login </b></h1></td>
</tr>

<tr>
<td> Username <td>
<input name = "username" type = "text" placeholder = "Username" id = "username"></td>
</tr>

<tr>
<td> Password <td>
<input name = "password" type = "password" placeholder = "Password" id = "password"></td>
</tr>

<tr>
<td colspan = '2' align = "center">
<input type = "submit" value = "Login" id = "button">
<input type="reset" value="Reset" id= "button"></td>
</tr>


</form>

</table>

</body>
</head>
</html>
