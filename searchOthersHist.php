<!DOCTYPE html>
<html lang="en">
  <head>
   <title>TNB Others Loan History Log</title>
   
  </head>
  <body>
  
  <div class="container" id="con">
              <h1> Others Loan Unit Form History Log</h1>
              
			  <a href="loanHistoryMainpage.php" style="text-decoration:none; color: black"><button> Back</a></button>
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
					<option value="otherID">Order ID</option>
					<option value="orderD">Order Date</option>
					<option value="dMethod">Delivery Method</option>
					<option value="no">Staff ID</option>
					 <option value="name">staff Name</option>
					 <option value="stesenName">Department</option>
					 <option value="add1">Delivery address</option>
					 <option value="repairOp">Equipment repair status</option>
					  <option value="cradel">Cradel(in Repair)</option>
					  <option value="pdabatt">PDA Battery S/N(in Repair)</option>
					  <option value="printerbatt">Printer Battery S/N(in Repair)</option>
					   <option value="loanOp">Equipment loaned status</option>
					    <option value="cradel2">Cradel(Loan)</option>
					   <option value="pdabatt2">PDA Battery S/N(Loan)</option>
					  <option value="printerbatt2">PDA Battery S/N(Loan)</option>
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
	<b style="color:red">P/s click on the specific Radio button and view statement for correct data output</b>
	<br/>
	
	<br/>
 
</body>
</html>

<?php

$con=mysqli_connect("localhost", "root", "", "masterlisttnb") or die("Error due to ".mysqli_connect_error());

 mysqli_select_db($con,"masterlisttnb");
    $sql="SELECT * FROM otherhistory ";
    if(isset($_GET['search'])){
        echo $_GET['search'];
        $search = mysqli_real_escape_string($con,$_GET["search"]);
        if(isset($_GET['filter'])){
          if($_GET['filter']=='all'){
            $sql = "SELECT * FROM otherhistory WHERE otherID LIKE '%$search%' OR orderD LIKE '%$search%' OR
			dMethod LIKE '%$search%' OR name LIKE '%$search%' OR no LIKE '%$search%' OR  stesenName LIKE '%$search%' OR add1 LIKE '%$search%' OR repairOp LIKE '%$search%'
			OR cradel LIKE '%$search%' OR pdabatt LIKE '%$search%' OR printerbatt LIKE '%$search%' OR loanOp LIKE '%$search%' OR cradel2 LIKE '%$search%'  OR pdabatt2 LIKE '%$search%'
			 OR printerbatt2 LIKE '%$search%' OR  date_log LIKE '%$search%'" ;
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
			
            $sql = "SELECT * FROM otherhistory WHERE ".$_GET['filter']." LIKE '%$search%'";
          }
        }
    }
    
    if(isset($_GET['clear'])){
      unset($_GET['submit']);
      unset($_GET['search']);
    }
    echo '<form method="post" action="viewOtherHist.php" name="form" id="form"><table border=1 ><thead> 
    <tr> 
        <th> </th>
		<th> </th>
		 <th>Log Date</th> 
        <th>Operation</th> 
		<th>Order ID</th>
		<th>Order Date</th>
		<th>Delivery Method</th> 
        <th>Staff ID</th> 
		<th>Staff Name</th>
		<th>Department</th>
		<th>Delivery Address</th>
		<th>Equipment Repair status</th>
		<th>Cradel(in Repair)</th>
		<th>PDA Battery S/N (In Repair)</th>
		<th>Prunter Battery S/N (In Repair)</th>
		<th>Equipment loaned status</th>
		<th>Cradel S/N (Loan)</th>
		<th>PDA Battery S/N (Loan)</th>
		<th>Printer Battery S/N (Loan)</th>
		<th>View</th>
		 
    </tr><thead>';
    $count = 1;
    if ($result =  mysqli_query($con,$sql)) {
    echo '<tbody>';  
    while ($row = mysqli_fetch_array($result,MYSQLI_BOTH)) {
		$field12name = $row["otherID"];
        $field1name = $row["orderD"];
		$field2name = $row["dMethod"];
		$field3name = $row["no"];
		$field4name = $row["name"];
		$field5name = $row["stesenName"];
	    $field6name = $row["add1"];
		$field7name = $row["cradel"];
		$field8name = $row["pdabatt"];
		$field9name = $row["printerbatt"];
		$field10name = $row["cradel2"];
		$field11name = $row["pdabatt2"];
		$field13name = $row["printerbatt2"];
	   $field14name = $row["otherID"];
	   $field15name = $row["repairOp"];
	   $field16name = $row["loanOp"];
	     $date = new Datetime($row["date_log"]);
	$operation = $row["operation"];	
	   
        echo '<tr id='.$count.'> 
					<td><input type="radio" name="otherID" value='.$field14name.' required></td>
                    <td>'.$count.'</td>
					 <td>'.$date->format('d-m-Y H:i:s').'</td>
                    <td><input type="text" name="no" placeholder = "no" id="no" class="input-field"  disabled value='.$row["operation"].' ></td>
					<td><input type="text" name="otherID" placeholder = "otherID" id="otherID" class="input-field" disabled value='.$field12name.'></td>
					<td><input type="text" name="orderD" placeholder = "orderD" id="orderD" class="input-field" disabled value='.$field1name.'></td>
					<td><input type="text" name="dMethod" placeholder = "dMethod" id="dMethod" class="input-field" disabled value='.$field2name.'></td>
					<td><input type="text" name="no" placeholder = "no" id="no" class="input-field"  disabled value='.$field3name.' ></td> 
					<td><textarea name="name" placeholder = "name" id="name" class="input-field" size="20" disabled>'.$field4name.' </textarea></td> 
					<td><textarea name="stesenName" placeholder="stesenName" id="stesenName" class="input-field" size="40" disabled>'.$field5name.'</textarea></td>
                    <td><textarea name="add1" placeholder = "add1" id="add1" class="input-field" size="40" disabled>'.$field6name.' </textarea></td>
					<td><textarea name="repairOp"  id="repairOp" class="input-field" size="40" disabled>'.$field15name.'</textarea></td>
					<td><input type="text" name="cradel" placeholder = "cradel" id="cradel" class="input-field" disabled value='.$field7name.'></td>
					<td><input type="text" name="pdabatt" placeholder = "pdabatt" id="pdabatt" class="input-field" disabled value='.$field8name.'></td> 
					<td><input type="text" name="printerbatt" placeholder = "printerbatt" id="printerbatt" class="input-field" disabled value='.$field9name.'></td>
					<td><textarea name="loanOp"  id="loanOp" class="input-field" size="40" disabled>'.$field16name.'</textarea></td>
					<td><input type="text" name="cradel2" placeholder = "cradel2" id="cradel2" class="input-field" disabled value='.$field10name.'></td>
					<td><input type="text" name="pdabatt2" placeholder = "pdabatt2" id="pdabatt2" class="input-field" disabled value='.$field11name.'></td> 
					<td><input type="text" name="printerbatt2" placeholder = "printerbatt2" id="printerbatt2" class="input-field" disabled value='.$field13name.'></td> 
	
					<td><input type="Submit" value="View Statement"></td> 
                    
                </tr>';
      $count= $count+1;
    
    }
    echo '</tbody></table></form>';
    $result->free();
}
?>

