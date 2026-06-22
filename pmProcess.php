<?php
  
// Get the pda ID/Device ID 
$deviceID = $_REQUEST['deviceID'];
  
// Database connection
$con = mysqli_connect("localhost", "root", "", "masterlisttnb");
  
if ($deviceID !== "") {
      
    // Get corresponding staff no and 
    // staff name for device ID(pda id)  
    $query = mysqli_query($con, "SELECT pdaSN, name, 
    no, printerSN FROM list WHERE deviceID='$deviceID'");
  
    $row = mysqli_fetch_array($query);
  
	// Get the pda SN
    $pdaSN = $row["pdaSN"];
  
    // Get the staff name
    $name = $row["name"];
  
    // Get staff no.
    $no = $row["no"];
	
	//Get printer serial number
	$printerSN=$row["printerSN"];
	
}
  
// Store it in a array
$result = array("$pdaSN","$name", "$no","$printerSN" );
  
// Send in JSON encoded form
$myJSON = json_encode($result);
echo $myJSON;


?>