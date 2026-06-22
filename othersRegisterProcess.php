<!DOCTYPE html>
<html>
<head>
</head>
<body>
<?php

$con=mysqli_connect("localhost","root","","masterlisttnb") or die("Error due to ".mysqli_connect_error());

$orderD=date('Y-m-d', strtotime($_POST['orderD']));
$ssc=$_POST["ssc"];
$dNote=$_POST["dNote"];
$dDate=$_POST["dDate"];
$dMethod=$_POST["dMethod"];
$stesenName=$_POST["stesenName"];
$add1=$_POST["add1"];
$phone=$_POST["phone"];
$no=$_POST["no"];
$name=$_POST["name"];
$cradel=$_POST["cradel"];
$pdabatt=$_POST["pdabatt"];
$printerbatt=$_POST["printerbatt"];
$otherSpecRepair=$_POST["otherSpecRepair"];
$cradel2=$_POST["cradel2"];
$pdabatt2=$_POST["pdabatt2"];
$printerbatt2=$_POST["printerbatt2"];
$otherSpecLoan=$_POST["otherSpecLoan"];
$repairOp=$_POST["repairOp"];
$loanOp=$_POST["loanOp"];
$now = date("Y-m-d hh:ii:ss");

$sql="INSERT INTO other2 (orderD, ssc,dNote,dDate,dMethod,stesenName,add1,phone,
no,name,cradel,pdabatt,printerbatt,otherSpecRepair,cradel2,pdabatt2,printerbatt2,otherSpecLoan,repairOp,loanOp)
values
('$orderD', '$ssc', '$dNote', '$dDate', '$dMethod', '$stesenName', '$add1',
 '$phone', '$no', '$name', '$cradel', '$pdabatt', '$printerbatt', '$otherSpecRepair', '$cradel2', '$pdabatt2', '$printerbatt2','$otherSpecLoan', '$repairOp', '$loanOp')";

$sql3="INSERT INTO otherHistory
(orderD, ssc,dNote,dDate,dMethod,stesenName,add1,phone,
no,name,cradel,pdabatt,printerbatt,otherSpecRepair,cradel2,pdabatt2,printerbatt2,otherSpecLoan,repairOp,loanOp,date_log, operation)
values
('$orderD', '$ssc', '$dNote', '$dDate', '$dMethod', '$stesenName', '$add1',
 '$phone', '$no', '$name', '$cradel', '$pdabatt', '$printerbatt', '$otherSpecRepair', '$cradel2', '$pdabatt2', '$printerbatt2','$otherSpecLoan', '$repairOp', '$loanOp', CURRENT_TIMESTAMP, 'INSERTION')";

$status=mysqli_query($con,$sql) or die ("error due to" .mysqli_error($con));

$status3=mysqli_query($con,$sql3) or die ("error otherHistory due to" .mysqli_error($con));

if($status)
	echo "Data has been successfully inserted into database ";
else
	echo "Data failed to be inserted ";
if($status3)
	echo "Data has been successfully inserted into history database ";
else
	echo "Data history loan PDA failed to be inserted ";
?>
<br/><br/>
<a href="newloanMainPage.php" style="text-decoration:none; color: black"><button> Back</a></button>
</body>
</html>
