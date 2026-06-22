<!DOCTYPE html>
<html>
<head>
</head>
<body>
<?php

$con=mysqli_connect("localhost","root","","masterlisttnb") or die("Error due to ".mysqli_connect_error());

$no=$_POST["no"];
$name=$_POST["name"];
$stesenID=$_POST["stesenID"];
$stesenName=$_POST["stesenName"];
$deviceID=$_POST["deviceID"];
$nssTag=$_POST["nssTag"];
$abTag=$_POST["abTag"];
$pdaSN=$_POST["pdaSN"];
$pdabatt=$_POST["pdabatt"];
$cradel=$_POST["cradel"];
$printerSN=$_POST["printerSN"];
$printerbatt=$_POST["printerbatt"];
$countnum=$_POST["countnum"];
$remark=$_POST["remark"];

$sql="INSERT INTO list values ('$no', '$name', '$stesenID', '$stesenName', '$deviceID','
$nssTag', '$abTag', '$pdaSN', '$pdabatt', '$cradel', '$printerSN', '$printerbatt', '$countnum', '$remark' )";

$sql2="INSERT INTO listHistory (no, name, stesenID, stesenName, deviceID,nssTag, abTag, pdaSN, pdabatt, cradel, printerSN, printerbatt, countnum, remark , date_log, operation)
values ('$no', '$name', '$stesenID', '$stesenName', '$deviceID','
$nssTag', '$abTag', '$pdaSN', '$pdabatt', '$cradel', '$printerSN', '$printerbatt', '$countnum', '$remark' , CURRENT_TIMESTAMP, 'INSERTION' )";
$status=mysqli_query($con,$sql) or die ("error due to".mysqli_error($con));
$status2=mysqli_query($con,$sql2) or die ("error listHistory due to".mysqli_error($con));

if($status)
	echo "Data has been successfully inserted into database ";
else
	echo "Data failed to be inserted ";
	if($status)
	echo "Data has been successfully inserted into database ";
else
	echo "Data failed to be inserted ";
?>
<br/><br/>
<a href="pdaMainPage.php" style="text-decoration:none; color: black"><button> Back</a></button>
</body>
</html>
