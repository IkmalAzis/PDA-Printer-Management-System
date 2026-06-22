<!DOCTYPE html>
<html>
<head>
</head>
<body>
<?php

$con=mysqli_connect("localhost","root","","masterlisttnb") or die("Error due to ".mysqli_connect_error());

$printerorderDate=date('Y-m-d', strtotime($_POST['printerorderDate']));
$printercms=$_POST["printercms"];
$printerdeliveryNote=$_POST["printerdeliveryNote"];
$printerdespatchDate=$_POST["printerdespatchDate"];
$printerdeliveryMethod=$_POST["printerdeliveryMethod"];
$no=$_POST["no"];
$name=$_POST["name"];
$stesenName=$_POST["stesenName"];
$add1=$_POST["add1"];

$phone=$_POST["phone"];
$printerSN=$_POST["printerSN"];
$nssTag=$_POST["nssTag"];
$printerquantityRepair=$_POST["printerquantityRepair"];
$printerLoan=$_POST["printerLoan"];
$printernssLoan=$_POST["printernssLoan"];
$printerquantityLoan=$_POST["printerquantityLoan"];
$repairOp=$_POST["repairOp"];
$loanOp=$_POST["loanOp"];

$sql="INSERT INTO loanprinter (printerorderDate, printercms, printerdeliveryNote,
printerdespatchDate, printerdeliveryMethod, no, name, stesenName, add1, phone, printerSN, nssTag, printerquantityRepair, printerLoan, printernssLoan, printerquantityLoan,repairOp,loanOp )
values 
('$printerorderDate', '$printercms', '$printerdeliveryNote','
$printerdespatchDate', '$printerdeliveryMethod', '$no', '$name', '$stesenName', '$add1', '$phone', '$printerSN', '$nssTag', '$printerquantityRepair', '$printerLoan', '$printernssLoan', '$printerquantityLoan', '$repairOp', '$loanOp' )";

$sql2="INSERT INTO loanprinterhistory (printerorderDate, printercms, printerdeliveryNote,
printerdespatchDate, printerdeliveryMethod, no, name, stesenName, add1, phone, printerSN, nssTag, printerquantityRepair, printerLoan, printernssLoan, printerquantityLoan,repairOp, loanOP, date_log, operation )
values 
('$printerorderDate', '$printercms', '$printerdeliveryNote','
$printerdespatchDate', '$printerdeliveryMethod', '$no', '$name', '$stesenName', '$add1', '$phone', '$printerSN', '$nssTag', '$printerquantityRepair', '$printerLoan', '$printernssLoan', '$printerquantityLoan','$repairOp', '$loanOp', CURRENT_TIMESTAMP, 'INSERTION' )";

$status=mysqli_query($con,$sql) or die ("error due to".mysqli_error($con));
$status2=mysqli_query($con,$sql2) or die ("error listprinterhistory due to".mysqli_error($con));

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
<a href="newLoanMainPage.php" style="text-decoration:none; color: black"><button> Back</a></button>
</body>
</html>
