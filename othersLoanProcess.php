<?php
  
// Get the staff ID
$no = $_REQUEST['no'];
  
// Database connection
$con = mysqli_connect("localhost", "root", "", "masterlisttnb");
  
if ($no!== "") {
    $query = mysqli_query($con, "SELECT name,stesenName FROM list WHERE no='$no'");
  
    $row = mysqli_fetch_array($query);
  
	// Get name
    $name = $row["name"];
	
	$stesenName=$row["stesenName"];
	
}
  
// Store it in a array
$result = array("$name","$stesenName" );
  
// Send in JSON encoded form
$myJSON = json_encode($result);
echo $myJSON;


?>