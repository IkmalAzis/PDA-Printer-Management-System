<!DOCTYPE html>
<html>
<head>
</head>
<body>
<?php

//make connections
$con=mysqli_connect("localhost","root","","masterlisttnb") or die("Error due to ".mysqli_connect_error());

//get data from form
$deviceID=$_POST["deviceID"];
$no=$_POST["no"];
$name=$_POST["name"];
$pdaSN=$_POST["pdaSN"];
$date = date('Y-m-d', strtotime($_POST['date']));
$cleanBodyPDA=$_POST["cleanBodyPDA"];
$healthPDA=$_POST["healthPDA"];
$irPortPDA=$_POST["irPortPDA"];
$cleanScreenPDA=$_POST["cleanScreenPDA"];
$reformatPDA=$_POST["reformatPDA"];
$screenPDA=$_POST["screenPDA"];
$battPDA=$_POST["battPDA"];
$bodyPDA=$_POST["bodyPDA"];
$skeleton=$_POST["skeleton"];
$cradelAd=$_POST["cradelAd"];
$memorycard=$_POST["memorycard"];
$usbConn=$_POST["usbConn"];
$printerSN=$_POST["printerSN"];
$barSensor=$_POST["barSensor"];
$gapSensor=$_POST["gapSensor"];
$printHead=$_POST["printHead"];
$platernRoll=$_POST["platernRoll"];
$bodyPrinter=$_POST["bodyPrinter"];
$battHealth=$_POST["battHealth"];
$powerCycle=$_POST["powerCycle"];
$battCycleCount=$_POST["battCycleCount"];
$testPrint=$_POST["testPrint"];
$rollerPM=$_POST["rollerPM"];
$sensorPM=$_POST["sensorPM"];
$battPM=$_POST["battPM"];
$bodyPM=$_POST["bodyPM"];
$bagPM=$_POST["bagPM"];
$adaptPM=$_POST["adaptPM"];
$jTeknik=$_POST["jTeknik"];
$now = date("Y-m-d hh:ii:ss");

//insert data
$sql="INSERT INTO pmlist (deviceID,no,name,pdaSN,date,cleanBodyPDA, healthPDA, irPortPDA, cleanScreenPDA, 
reformatPDA, screenPDA, battPDA, bodyPDA, skeleton, cradelAd, memorycard, usbConn, 
printerSN, barSensor, gapSensor, printHead, platernRoll, bodyPrinter, 
battHealth, powerCycle, battCycleCount, testPrint, rollerPM, sensorPM, battPM, bodyPM,bagPM, 
adaptPM,jTeknik) 
values
('$deviceID','$no', '$name', '$pdaSN', '$date',  '$cleanBodyPDA', '$healthPDA', '$irPortPDA', '$cleanScreenPDA', 
'$reformatPDA', '$screenPDA','$battPDA', '$bodyPDA', '$skeleton', '$cradelAd', '$memorycard', '$usbConn', 
'$printerSN', '$barSensor', '$gapSensor', '$printHead', '$platernRoll', '$bodyPrinter', 
'$battHealth', '$powerCycle', '$battCycleCount', '$testPrint', '$rollerPM', '$sensorPM', '$battPM', '$bodyPM', '$bagPM', '$adaptPM', '$jTeknik')";

$sql2="INSERT INTO pmlistHistory 
(deviceID,no,name,pdaSN,date,cleanBodyPDA, healthPDA, irPortPDA, cleanScreenPDA, 
reformatPDA, screenPDA, battPDA, bodyPDA, skeleton, cradelAd, memorycard, usbConn, 
printerSN, barSensor, gapSensor, printHead, platernRoll, bodyPrinter, battHealth, 
powerCycle, battCycleCount, testPrint, rollerPM, sensorPM, battPM, bodyPM,bagPM, 
adaptPM,jTeknik, date_log, operation) 
values 
('$deviceID','$no','$name', '$pdaSN', '$date',  '$cleanBodyPDA', '$healthPDA', '$irPortPDA', '$cleanScreenPDA', 
'$reformatPDA', '$screenPDA','$battPDA', '$bodyPDA', '$skeleton', '$cradelAd', '$memorycard', '$usbConn', 
'$printerSN', '$barSensor', '$gapSensor', '$printHead', '$platernRoll', '$bodyPrinter', '$battHealth', 
'$powerCycle', '$battCycleCount', '$testPrint', '$rollerPM', '$sensorPM', '$battPM', '$bodyPM', '$bagPM', 
'$adaptPM', '$jTeknik', CURRENT_TIMESTAMP , 'INSERTION')";

$status=mysqli_query($con,$sql) or die ("error due to".mysqli_error($con));

$status2=mysqli_query($con,$sql2) or die ("error pmlistHistory due to".mysqli_error($con));



if($status)
	echo "Data has been successfully inserted into database ";
else
	echo "Data failed to be inserted ";
if($status2)
	echo "Data has been successfully inserted into history database ";
else
	echo "Data history pm list failed to be inserted ";
?>
<br/><br/>
<a href="pmMainPage.php" style="text-decoration:none; color: black"><button> Back</a></button>
</body>
</html>
