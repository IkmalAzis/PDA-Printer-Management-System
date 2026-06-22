<!DOCTYPE html>
<html lang="en">
  <head>
   <title>TNB Preventive Maintenance</title>
   <style>
    th {
      white-space: nowrap;
    }
	td {
      white-space: nowrap;
    }
   </style>
  </head>
  <body>
  
  <div class="container" id="con">
              <h1> Preventive Maintenance History Log</h1>
              
			  <a href="pmMainPage.php" style="text-decoration:none; color: black"><button> Back</a></button>
			  <br/><br/>
              <form method="get" action=" <?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" name="searchform" id="searchform">
                  
                  <div class="input-container">
				  
                  <span class="fa fa-search fa-lg icons p-2"></span>
				  
                  <input type="text" name="search" placeholder = "search" id="search" class="input-field" size="20"> 
                  <label for="filter" style="font-size:15px;">Filter : </label>
                  <select id="filter" name="filter" required>
                    <option value="" selected disabled hidden>
                      Select a filter
                    </option>
                    <option value="all">all</option>
					<option value="pmID">PM ID</option>
					<option value="date">Date</option>
					<option value="deviceID">Device ID</option>
					<option value="name">User name</option>
					 <option value="no">staff no.</option>
					 <option value="pdaSN">PDA S/N</option>
					 <option value="printerSN">Printer S/N</option>
					<option value="date_log">Log Date</option>
					
                  </select>  
                  </div>
                  
              </form>
              <div >
					<br/>
                  <button type="submit" name="submit" class="btn px-5"  id="submit" form="searchform">search</button>
                  <button type="submit" name="clear" class="btn px-5"  id="clear" form="searchform" onclick="document.getElementById('filter').required=false">clear</button>
              </div>
    </div><br/>
	<b style="color:red">P/s Klik pada butang Radio dan View Statement tertentu untuk output data yang betul</b><br/>
	<b style="color:red">P/s click on the same data of Radio button and view statement for correct data output</b>
	<br/>
	<br/>
	
 
</body>
</html>

<?php

$con=mysqli_connect("localhost", "root", "", "masterlisttnb") or die("Error due to ".mysqli_connect_error());

 mysqli_select_db($con,"masterlisttnb");
    $sql="SELECT * FROM pmlistHistory";
    if(isset($_GET['search'])){
        $search = mysqli_real_escape_string($con,$_GET["search"]);
        if(isset($_GET['filter'])){
          if($_GET['filter']=='all'){
            $sql = "SELECT * FROM pmlistHistory WHERE pmID LIKE '%$search%' OR date LIKE '%$search%' OR deviceID LIKE '%$search%' OR name LIKE '%$search%' OR no LIKE '%$search%' OR  pdaSN LIKE '%$search%' OR printerSN LIKE '%$search%' OR date_log LIKE '%$search' ";
          }
         // elseif($_GET['filter']=='deviceID'){
            //$sql = "SELECT * FROM list WHERE ".$_GET['filter']." LIKE '$search'";
          //}
          else{
            if($_GET['filter'] == "date_log"){
              $date = new Datetime($search);
              $date->format('Y-m-d');
              $search = $date->format('Y-m-d');
              echo $search;
            }
            $sql = "SELECT * FROM pmlistHistory WHERE ".$_GET['filter']." LIKE '%$search%'";
          }
        }
    }
    
    if(isset($_GET['clear'])){
      unset($_GET['submit']);
      unset($_GET['search']);
    }
    echo '<form method="post" action="viewHisStat.php" name="form" id="form"><table border=1 ><thead> 
    <tr> 
        <th> </th>
		<th> </th>
    <th>Log Date</th> 
    <th>Operation</th> 
		<th>PM ID</th>
		<th>Date</th>
		<th>Device ID</th> 
        <th>Username</th> 
		<th>Staff no.</th>
		<th>PDA S/N</th>
		<th>Printer S/N</th>
		<th>View</th>
		 
    </tr><thead>';
    $count = 1;
    if ($result =  mysqli_query($con,$sql)) {
    echo '<tbody>';  
    while ($row = mysqli_fetch_array($result,MYSQLI_BOTH)) {
		$field12name = $row["pmID"];
    $field1name = $row["date"];
		$field2name = $row["deviceID"];
		$field7name = $row["deviceID"];
		$field3name = $row["name"];
		$field4name = $row["no"];
		$field5name = $row["pdaSN"];
	  $field6name = $row["printerSN"];
    $date = new Datetime($row["date_log"]);
    $operation = $row["operation"];	   
        echo '<tr id='.$count.'> 
		<td><input type="radio" name="deviceID" value='.$field7name.' required></td>
          <td>'.$count.'</td>
					<td>'.$date->format('d-m-Y H:i:s').'</td>
          <td>'.$operation.'</td> 
          <td><input type="text" name="date" class="input-field" disabled value='.$field12name.'></td>
					<td><input type="text" name="date" placeholder = "date" id="date" class="input-field" disabled value='.$field1name.'></td>
					<td><input type="text" name="deviceID" placeholder = "deviceID" id="deviceID" class="input-field" disabled value='.$field2name.'></td>
                    <td><textarea name="name" placeholder = "name" id="name" class="input-field" size="20" disabled>'.$field3name.' </textarea></td> 					
                    <td><input type="text" name="no" placeholder = "no" id="no" class="input-field"  disabled value='.$field4name.' ></td> 
					<td><input type="text" name="pdaSN" placeholder = "pdaSN" id="pdaSN" class="input-field" disabled value='.$field5name.'></td> 
					<td><input type="text" name="printerSN" placeholder = "printerSN" id="printerSN" class="input-field" disabled value='.$field6name.'></td> 
					<td><input type="Submit" value="View Statement"></td>
                </tr>';
      $count= $count+1;
    
    }
    echo '</tbody></table></form>';
    $result->free();
}
?>

