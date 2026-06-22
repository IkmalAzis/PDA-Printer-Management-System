<?php
  
// Get the  staff ID
$no = $_REQUEST['no'];
  
// Database connection
$con = mysqli_connect("localhost", "root", "", "masterlisttnb");
  
if ($no !== "") {
        
    $query = mysqli_query($con, "SELECT name , pdaSN , printerSN, nssTag, 
	stesenName FROM list WHERE no='$no'");
  
    $row = mysqli_fetch_array($query);
  
  
    // Get the staff name
    $name = $row["name"];
	
	$pdaSN=$row["pdaSN"];
  
	//Get printer serial number
	$printerSN=$row["printerSN"];
	
	$nssTag=$row["nssTag"];
	
	$stesenName=$row["stesenName"];
	
}
  
// Store it in a array
$result = array("$name","$pdaSN","$printerSN","$nssTag","$stesenName" );
  
// Send in JSON encoded form
$myJSON = json_encode($result);
echo $myJSON;


?>