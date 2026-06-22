<!DOCTYPE html>
<html lang="en">
  <head>
   <title>TNB PDA - History</title>
   <style>
    th{
      white-space: nowrap;
    }

    td{
      white-space: nowrap;
    }
   </style>
  </head>
  <body>
     
    
     
    <div class="container" id="con">
              <h1> Masterlist PDA and Printer History Log</h1>
              
			  <a href="pdaMainPage.php" style="text-decoration:none; color: black"><button> Back</a></button>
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
                    <option value="no">staff no.</option>
                    <option value="name">user name</option>
                    <option value="stesenID">stesen ID</option>
                    <option value="stesenName">stesen name</option>
                    <option value="deviceID">Device ID</option>
                    <option value="nssTag">NSS TAG</option>
                    <option value="abTag">AB TAG</option>
                    <option value="pdaSN">PDA S/N</option>
                    <option value="pdabatt">PDA Battery S/N</option>
                    <option value="cradel">Cradel S/N</option>
                    <option value="printerSN">Printer S/N</option>
                    <option value="printerbatt">Printer Battery S/N</option>
                    <option value="date_log">Log Date</option>
                    <option value="countnum">Count</option>
                    <option value="remark">Remarks</option>
                  </select>  
                  </div>
              </form>
              <div >
					<br/>
                  <button type="submit" name="submit" class="btn px-5"  id="submit" form="searchform">search</button>
                  <button type="submit" name="clear" class="btn px-5"  id="clear" form="searchform" onclick="document.getElementById('filter').required=false">clear</button>
              </div>
    </div><br/>
	
	<br/>
 
</body>
</html>

<?php


$con=mysqli_connect("localhost", "root", "", "masterlisttnb") or die("Error due to ".mysqli_connect_error());

 mysqli_select_db($con,"masterlisttnb");
    $sql="SELECT * FROM listHistory";
    if(isset($_GET['search'])){
        
        $search = mysqli_real_escape_string($con,$_GET["search"]);
        if(isset($_GET['filter'])){
          if($_GET['filter']=='all'){
            $sql = "SELECT * FROM listHistory WHERE no LIKE '%$search%' OR name LIKE '%$search%' OR stesenID LIKE '%$search%' OR stesenName LIKE '%$search%' OR deviceID LIKE '$search' 
			OR nssTag LIKE '%$search%' OR abTag LIKE '%$search%' OR pdaSN LIKE '%$search%' OR pdabatt LIKE '%$search%' OR cradel LIKE '%$search%' OR printerSN LIKE '%$search%' 
			OR printerbatt LIKE '%$search%' OR countnum LIKE '%$search%' OR remark LIKE '%$search' OR date_log LIKE '%$search' ";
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
            $sql = "SELECT * FROM listHistory WHERE ".$_GET['filter']." LIKE '%$search%'";
          }
          
        }
    }
    
    if(isset($_GET['clear'])){
      unset($_GET['submit']);
      unset($_GET['search']);
    }
    echo '<form method="get" action="search.php" name="form" id="form"><table border=1  ><thead> 
    <tr> 
        <th> </th>
        <th>Log date</th> 
        <th>Operation</th> 
        <th>Staff no.</th> 
        <th>Username</th> 
        <th>Stesen ID</th> 
        <th>Stesen Name</th> 
        <th>Device ID</th> 
        <th>NSS Tag</th> 
        <th>AB Tag</th> 
        <th>PDA S/N</th> 
        <th>PDA Battery S/N</th> 
        <th>Cradel S/N</th> 
        <th>Printer S/N</th> 
        <th>Printer Battery S/N</th>
        <th>Count</th>
		<th>Remarks</th>
		 
    </tr><thead>';
    $count = 1;
    if ($result =  mysqli_query($con,$sql)) {
    echo '<tbody>';  
    while ($row = mysqli_fetch_array($result,MYSQLI_BOTH)) {
        $field12name = $row["no"];
        $field1name = $row["name"];
        $field2name = $row["stesenID"];
        $field3name = $row["stesenName"];
        $field4name = $row["deviceID"];
        $field5name = $row["nssTag"]; 
        $field6name = $row["abTag"];
        $field7name = $row["pdaSN"];
        $field8name = $row["pdabatt"];
        $field9name = $row["cradel"];
        $field10name = $row["printerSN"]; 
        $field11name = $row["printerbatt"];
		$field13name = $row["countnum"];
		$field14name = $row["remark"];
    $date = new Datetime($row["date_log"]);


        echo '<tr id='.$count.'> 
                    <td>'.$count.'</td>
                    <td>'.$date->format('d-m-Y H:i:s').'</td>
                    <td><input type="text" name="no" placeholder = "no" id="no" class="input-field"  disabled value='.$row["operation"].' ></td>
                    <td><input type="text" name="no" placeholder = "no" id="no" class="input-field"  disabled value='.$field12name.' ></td> 
                    <td><textarea name="name" placeholder = "name" id="name" class="input-field" size="20" disabled>'.$field1name.' </textarea></td> 
                    <td><input type="text" name="stesenID" placeholder = "stesenID" id="stesenID" class="input-field" disabled value='.$field2name.'></td> 
                    <td><textarea name="stesenName" placeholder = "stesenName" id="stesenName" class="input-field" size="30" disabled>'.$field3name.'</textarea></td>
					<td><input type="text" name="deviceID" placeholder = "deviceID" id="deviceID" class="input-field" disabled value='.$field4name.'></td> 
                      <td><textarea name="text" placeholder = "nssTag" id="nssTag" class="input-field" size="20" disabled>'.$field5name.' </textarea></td>
					<td><input type="text" name="abTag" placeholder = "abTag" id="abTag" class="input-field" disabled value='.$field6name.'></td> 
					<td><input type="text" name="pdaSN" placeholder = "pdaSN" id="pdaSN" class="input-field" disabled value='.$field7name.'></td> 
					<td><input type="text" name="pdabatt" placeholder = "pdabatt" id="pdabatt" class="input-field" disabled value='.$field8name.'></td> 
					<td><input type="text" name="cradel" placeholder = "cradel" id="cradel" class="input-field" disabled value='.$field9name.'></td> 
					<td><input type="text" name="printerSN" placeholder = "printerSN" id="printerSN" class="input-field" disabled value='.$field10name.'></td> 
					<td><input type="text" name="printerbatt" placeholder = "printerbatt" id="printerbatt" class="input-field" disabled value='.$field11name.'></td> 
					<td><input type="text" name="countnum" placeholder = "countnum" id="countnum" class="input-field" disabled value='.$field13name.'></td> 
					<td><textarea name="remark" placeholder = "remark" id="remark" class="input-field" size="20" disabled>'.$field14name.' </textarea></td> 
					
                    
                </tr>';
      $count= $count+1;
    
    }
    echo '</tbody></table></form>';
    $result->free();
}
?>

