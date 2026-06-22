<!DOCTYPE html>
<html>
<head>
</head>
<body>
<?php

$con=mysqli_connect("localhost","root","","masterlisttnb") or die("Error due to ".mysqli_connect_error());

$orderD=date('Y-m-d', strtotime($_POST['orderD']));
$ssc=$_POST["ssc"];
$deliveryNote=$_POST["deliveryNote"];
$despatchD=$_POST["despatchD"];
$dMethod=$_POST["dMethod"];
$stesenName=$_POST["stesenName"];
$add1=$_POST["add1"];
$phone=$_POST["phone"];
$no=$_POST["no"];
$name=$_POST["name"];
$pdaSN=$_POST["pdaSN"];
$nssTag=$_POST["nssTag"];
$pdaQuantityRepair=$_POST["pdaQuantityRepair"];
$pdaLoan=$_POST["pdaLoan"];
$nssLoanPDA=$_POST["nssLoanPDA"];
$pdaQuantityLoan=$_POST["pdaQuantityLoan"];
$repairOp=$_POST["repairOp"];
$loanOp=$_POST["loanOp"];
$now = date("Y-m-d hh:ii:ss");

$sql="INSERT INTO loanpdalist (orderD, ssc, deliveryNote,despatchD,dMethod,stesenName,add1,phone,
no,name,pdaSN,nssTag,pdaQuantityRepair,pdaLoan,nssLoanPDA,pdaQuantityLoan,repairOp,loanOp)
values
('$orderD', '$ssc', '$deliveryNote', '$despatchD', '$dMethod', '$stesenName', '$add1',
 '$phone', '$no', '$name', '$pdaSN', '$nssTag', '$pdaQuantityRepair', '$pdaLoan', '$nssLoanPDA', '$pdaQuantityLoan', '$repairOp', '$loanOp')";

$sql3="INSERT INTO LoanPDAHistory
(orderD, ssc, deliveryNote,despatchD,dMethod,stesenName,add1,phone,
no,name,pdaSN,nssTag,pdaQuantityRepair,pdaLoan,nssLoanPDA,pdaQuantityLoan, repairOp, loanOP,date_log, operation)
values
('$orderD', '$ssc', '$deliveryNote', '$despatchD', '$dMethod', '$stesenName', '$add1',
 '$phone', '$no', '$name', '$pdaSN', '$nssTag', '$pdaQuantityRepair', '$pdaLoan', '$nssLoanPDA', '$pdaQuantityLoan','$repairOp', '$loanOp', CURRENT_TIMESTAMP, 'INSERTION')";

$status=mysqli_query($con,$sql) or die ("error due to" .mysqli_error($con));

$status3=mysqli_query($con,$sql3) or die ("error LoanPDAHistory due to" .mysqli_error($con));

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
