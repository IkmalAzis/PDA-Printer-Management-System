<html>
<head>

<body>
<?php

 
 $masterlisttnb=mysqli_connect("localhost","root","","masterlisttnb") or die("Error due to".mysqli_connect_error());
 
 $orderD= "";
 $ssc= "";
 $dNote= "";
 $dDate= "";
 $dMethod= "";
 $name="";
 $no= "";
 $department="";
 $add1="";
 $phone="";
 $pdaSN="";
 $nssTag="";
 $pdaQuantityRepair="";
 $printerSN="";
 $nssTag1="";
 $printerquantityRepair="";
 $pdaLoan="";
 $nssLoanPDA="";
 $pdaQuantityLoan="";
 $printerSN1="";
 $nssTag2="";
 $printerquantityRepair1="";
 
 if (isset($_POST['submit']))
 {
	$orderD=$_POST["orderD"];
	$ssc=$_POST["ssc"];
	$dNote=$_POST["dNote"];
	$dDate=$_POST["dDate"];
	$dMethod=$_POST["dMethod"];
	$name=$_POST["name"];
	$no=$_POST["no"];
	$stesenName=$_POST["stesenName"];
	$add1=$_POST["add1"];
	$phone=$_POST["phone"];
	$pdaSN=$_POST["pdaSN"];
	$nssTag=$_POST["nssTag"];
	$pdaQuantityRepair=$_POST["pdaQuantityRepair"];
	$printerSN=$_POST["printerSN"];
	$nssTag1=$_POST["nssTag1"];
	$printerquantityRepair=$_POST["printerquantityRepair"];
	$pdaLoan=$_POST["pdaLoan"];
	$nssLoanPDA=$_POST["nssLoanPDA"];
	$pdaQuantityLoan=$_POST["pdaQuantityLoan"];
	$printerSN1=$_POST["printerSN1"];
	$nssTag2=$_POST["nssTag2"];
	$printerquantityRepair1=$_POST["printerquantityRepair1"];
	$repairOp=$_POST["repairOp"];
	$loanOp=$_POST["loanOp"];
	$now = date("Y-m-d hh:ii:ss");
	
	{
		mysqli_query($masterlisttnb, "INSERT INTO both2 (orderD,ssc, dNote,dDate,dMethod,name,no,stesenName,add1,phone,pdaSN,nssTag,pdaQuantityRepair,printerSN,nssTag1,printerquantityRepair,pdaLoan,nssLoanPDA,pdaQuantityLoan,printerSN1,nssTag2,printerquantityRepair1, repairOp, loanOP,date_log, operation) VALUES ('$orderD','$ssc', '$dNote','$dDate','$dMethod','$name','$no','$stesenName','$add1','$phone','$pdaSN','$nssTag','$pdaQuantityRepair','$printerSN','$nssTag1','$printerquantityRepair','$pdaLoan','$nssLoanPDA','$pdaQuantityLoan','$printerSN1','$nssTag2','$printerquantityRepair1','$repairOp', '$loanOp', CURRENT_TIMESTAMP, 'INSERTION')") or die("Error in inserting data due to ".mysqli_error($masterlisttnb));
		mysqli_query($masterlisttnb, "INSERT INTO bothhistory (orderD,ssc, dNote,dDate,dMethod,name,no,stesenName,add1,phone,pdaSN,nssTag,pdaQuantityRepair,printerSN,nssTag1,printerquantityRepair,pdaLoan,nssLoanPDA,pdaQuantityLoan,printerSN1,nssTag2,printerquantityRepair1, repairOp, loanOP,date_log, operation) VALUES ('$orderD','$ssc', '$dNote','$dDate','$dMethod','$name','$no','$stesenName','$add1','$phone','$pdaSN','$nssTag','$pdaQuantityRepair','$printerSN','$nssTag1','$printerquantityRepair','$pdaLoan','$nssLoanPDA','$pdaQuantityLoan','$printerSN1','$nssTag2','$printerquantityRepair1','$repairOp', '$loanOp', CURRENT_TIMESTAMP, 'INSERTION')") or die("Error in inserting data due to ".mysqli_error($masterlisttnb));

		echo "<h2> New Loan Form Registered<br> Redirecting back to new loan main page... <h2>";
		header ("refresh:3; url=newLoanMainPage.php");
	}
 }
 
 ?>
 </html>