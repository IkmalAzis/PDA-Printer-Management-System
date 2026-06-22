<!doctype html>
<html lang="en">
  <head>
    <title>Update Masterlist PDA & Printer Penang</title>
    
  </head>
  <body>
      
    
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js" integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js" integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js" integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous"></script>
    
    <div class="container" id="con">
              <div id="title"><h1>Edit Masterlist PDA & Printer</h1></div>
              </br>
              <form method="get" action=" <?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>" name="searchform" id="searchform">
                  
                  <div class="input-container">
				  <a href="pdaMainPage.php" style="text-decoration:none; color: black"><button> Back</a></button><br/><br/>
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
					<option value="countnum">Count</option>
					<option value="remark">Remarks</option>
                  </select>  
                  </div>
                  
                  
                  
              </form>
              <div >
			  <br/>
                  <button type="submit" name="submit" class="btn px-5"  id="submit" form="searchform">search</button>
                  <button type="submit" name="clear" class="btn px-5"  id="clear" form="searchform" onclick="document.getElementById('filter').required=false">clear</button>
				<br/><br/>
			  </div>
    </div>
 
  <script>
    
    $(document).ready(function(){
        $("#form :input").not("[class=btn],[name=num]").prop("disabled", true);
        
        $("[name=edit]").click(function() {
          $(this).closest("tr").find("input").attr("disabled", false);
          $(this).closest("tr").find("textarea").attr("disabled", false);
          $(this).closest("tr").find("#num").attr("readonly", true);
          $(this).closest('td').siblings('td').find('button').attr("disabled",false);
          
        });
      });
   
    
  </script>
  
</body>
</html>

<?php

    $conn=mysqli_connect("localhost","root","","masterlisttnb") or die("Error due to ".mysqli_connect_error());
    
    mysqli_select_db($conn,"masterlisttnb");
    $sql="SELECT * FROM list ";
    if(isset($_GET['search'])){
        
        $search = mysqli_real_escape_string($conn,$_GET["search"]);
        if(isset($_GET['filter'])){
          if($_GET['filter']=='all'){
            $sql = "SELECT * FROM list WHERE no LIKE '%$search%' OR name LIKE '%$search%' OR stesenID LIKE '%$search%' OR stesenName LIKE '%$search%' OR deviceID LIKE '$search' 
			OR nssTag LIKE '%$search%' OR abTag LIKE '%$search%' OR pdaSN LIKE '%$search%' OR pdabatt LIKE '%$search%' OR cradel LIKE '%$search%' OR printerSN LIKE '%$search%' 
			OR printerbatt LIKE '%$search%' OR countnum LIKE '%$search%' OR remark LIKE '%$search' ";
          }
          elseif($_GET['filter']=='gender'){
            $sql = "SELECT * FROM participants WHERE ".$_GET['filter']." LIKE '$search'";
          }
          else{
            $sql = "SELECT * FROM list WHERE ".$_GET['filter']." LIKE '%$search%'";
          }
          
        }
       
        
        
    }
    if(isset($_GET['save'])){
      $no = mysqli_real_escape_string($conn,$_GET["no"]);
      $name = mysqli_real_escape_string($conn,$_GET["name"]);
      $stesenID = mysqli_real_escape_string($conn,$_GET["stesenID"]);
      
      $stesenName = mysqli_real_escape_string($conn,$_GET["stesenName"]);
      $deviceID = mysqli_real_escape_string($conn,$_GET["deviceID"]);
      $nssTag = mysqli_real_escape_string($conn,$_GET["nssTag"]);
      $abTag = mysqli_real_escape_string($conn,$_GET["abTag"]);
      $pdaSN = mysqli_real_escape_string($conn,$_GET["pdaSN"]);
      $pdabatt = mysqli_real_escape_string($conn,$_GET["pdabatt"]);
      $cradel = mysqli_real_escape_string($conn,$_GET["cradel"]);
      $printerSN = mysqli_real_escape_string($conn,$_GET["printerSN"]);
      $printerbatt = mysqli_real_escape_string($conn,$_GET["printerbatt"]);
	  $countnum = mysqli_real_escape_string($conn,$_GET["countnum"]);
	  $remark = mysqli_real_escape_string($conn,$_GET["remark"]);
    $sql2="INSERT INTO listHistory (no,name,stesenID,stesenName, deviceID,nssTag,abTag, pdaSN, pdabatt, cradel, printerSN, printerbatt, countnum, remark , date_log, operation ) values ('$no', '$name', '$stesenID', '$stesenName', '$deviceID','
    $nssTag', '$abTag', '$pdaSN', '$pdabatt', '$cradel', '$printerSN', '$printerbatt', '$countnum', '$remark' , CURRENT_TIMESTAMP, 'EDIT' )";
    $status2=mysqli_query($conn,$sql2) or die ("error listHistory due to".mysqli_error($conn));
      $mysql = "UPDATE list SET no = '$no', name = '$name', stesenID = '$stesenID', stesenName = '$stesenName', nssTag = '$nssTag', abTag = '$abTag', pdaSN = '$pdaSN', pdabatt = '$pdabatt', cradel = '$cradel', printerSN = '$printerSN', printerbatt='$printerbatt', countnum='$countnum', remark='$remark'  WHERE deviceID = '$deviceID' LIMIT 1";
	  $res=mysqli_query($conn,$mysql);

 
      
    }
    if(isset($_GET['clear'])){
      unset($_GET['submit']);
      unset($_GET['search']);
    }
    echo '<form method="get" action="update.php" name="form" id="form"><table border="1" ><thead> 
    <tr> 
         <th> </th>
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
		<th>edit</th>
        <th>save</th>
         
    </tr><thead>';
    $count = 1;
    if ($result =  mysqli_query($conn,$sql)) {
    echo '<tbody>';  
    while ($row = mysqli_fetch_assoc($result)) {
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
		
        echo '<tr id='.$count.'> 
                    <td>'.$count.'</td>
                   <td><input type="text" name="no" placeholder = "no" id="no" class="input-field"  required value='.$field12name.' ></td> 
					<td><textarea name="name" placeholder = "name" id="name" class="input-field" size="20" required>'.$field1name.' </textarea></td>                     
					<td><input type="text" name="stesenID" placeholder = "stesenID" id="stesenID" class="input-field" required value='.$field2name.'></td> 
                    <td><textarea name="stesenName" placeholder = "stesenName" id="stesenName" class="input-field" size="30" required>'.$field3name.'</textarea></td>
					<td><input type="text" name="deviceID" placeholder = "deviceID" id="deviceID" class="input-field" required value='.$field4name.'></td> 
                     <td><textarea name="text" placeholder = "nssTag" id="nssTag" class="input-field" size="20" disabled>'.$field5name.' </textarea></td>
					<td><input type="text" name="abTag" placeholder = "abTag" id="abTag" class="input-field" required value='.$field6name.'></td> 
					<td><input type="text" name="pdaSN" placeholder = "pdaSN" id="pdaSN" class="input-field" required value='.$field7name.'></td> 
					<td><input type="text" name="pdabatt" placeholder = "pdabatt" id="pdabatt" class="input-field" required value='.$field8name.'></td> 
					<td><input type="text" name="cradel" placeholder = "cradel" id="cradel" class="input-field" required value='.$field9name.'></td> 
					<td><input type="text" name="printerSN" placeholder = "printerSN" id="printerSN" class="input-field" required value='.$field10name.'></td> 
					<td><input type="text" name="printerbatt" placeholder = "printerbatt" id="printerbatt" class="input-field" required value='.$field11name.'></td> 
					<td><input type="text" name="countnum" placeholder = "countnum" id="countnum" class="input-field" required value='.$field13name.'></td> 
					<td><textarea name="remark" placeholder = "remark" id="remark" class="input-field" size="20" required>'.$field14name.' </textarea></td> 
					<td><button type="button" name="edit" class="btn" form="form">edit</button></td>
                    <td><button type="submit" name="save" class="btn" form="form" required>save</button></td>
                    
                </tr>';
      $count= $count+1;
    }
    echo '</tbody></table></form>';
    $result->free();
}
?>
