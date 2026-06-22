<!DOCTYPE html>
<html lang="en">
  <head>
   <title>TNB PDA Loan Search/View</title>
   
  </head>
  <body>
  
  <div class="container" id="con">
              <h1> PDA Loan Unit Form Search/View</h1>
              
			  <a href="loanSearch.php" style="text-decoration:none; color: black"><button> Back</a></button>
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
					<option value="loanpdaID">Order ID</option>
					<option value="orderD">Order Date</option>
					<option value="dMethod">Delivery Method</option>
					<option value="no">Staff ID</option>
					 <option value="name">staff Name</option>
					 <option value="stesenName">Department</option>
					 <option value="add1">Delivery address</option>
					 <option value="repairOp">Equipment repair status</option>
					  <option value="pdaSN">PDA S/N(in Repair)</option>
					   <option value="loanOp">Equipment loaned status</option>
					   <option value="pdaLoan">PDA S/N(Loan)</option>
					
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
    $sql="SELECT * FROM loanpdalist ";
    if(isset($_GET['search'])){
        echo $_GET['search'];
        $search = mysqli_real_escape_string($con,$_GET["search"]);
        if(isset($_GET['filter'])){
          if($_GET['filter']=='all'){
            $sql = "SELECT * FROM loanpdalist WHERE loanpdaID LIKE '%$search%' OR orderD LIKE '%$search%' OR
			dMethod LIKE '%$search%' OR name LIKE '%$search%' OR no LIKE '%$search%' OR  stesenName LIKE '%$search%' OR add1 LIKE '%$search%' 
			pdaSN LIKE '%$search%' OR pdaLoan LIKE '%$search%'";
          }
         // elseif($_GET['filter']=='deviceID'){
            //$sql = "SELECT * FROM list WHERE ".$_GET['filter']." LIKE '$search'";
          //}
          else{
            $sql = "SELECT * FROM loanpdalist WHERE ".$_GET['filter']." LIKE '%$search%'";
          }
        }
    }
    
    if(isset($_GET['clear'])){
      unset($_GET['submit']);
      unset($_GET['search']);
    }
    echo '<form method="post" action="viewPDAstat.php" name="form" id="form"><table border=1 ><thead> 
    <tr> 
        <th> </th>
		<th> </th>
		<th>Order ID</th>
		<th>Order Date</th>
		<th>Delivery Method</th> 
        <th>Staff ID</th> 
		<th>Staff Name</th>
		<th>Department</th>
		<th>Delivery Address</th>
		<th>Equipment Repair status</th>
		<th>PDA S/N (In Repair)</th>
		<th>Equipment loaned status</th>
		<th>PDA S/N (Loan)</th>
		<th>View</th>
		 
    </tr><thead>';
    $count = 1;
    if ($result =  mysqli_query($con,$sql)) {
    echo '<tbody>';  
    while ($row = mysqli_fetch_array($result,MYSQLI_BOTH)) {
		$field12name = $row["loanpdaID"];
        $field1name = $row["orderD"];
		$field2name = $row["dMethod"];
		$field3name = $row["no"];
		$field4name = $row["name"];
		$field5name = $row["stesenName"];
	    $field6name = $row["add1"];
		$field7name = $row["pdaSN"];
		$field8name = $row["pdaLoan"];
	   $field9name = $row["loanpdaID"];
	   $field10name = $row["repairOp"];
	   $field11name = $row["loanOp"];
	   
        echo '<tr id='.$count.'> 
					<td><input type="radio" name="loanpdaID" value='.$field9name.' required></td>
                    <td>'.$count.'</td>
					<td><input type="text" name="loanpdaID" placeholder = "loanpdaID" id="loanpdaID" class="input-field" disabled value='.$field12name.'></td>
					<td><input type="text" name="orderD" placeholder = "orderD" id="orderD" class="input-field" disabled value='.$field1name.'></td>
					<td><input type="text" name="dMethod" placeholder = "dMethod" id="dMethod" class="input-field" disabled value='.$field2name.'></td>
					<td><input type="text" name="no" placeholder = "no" id="no" class="input-field"  disabled value='.$field3name.' ></td> 
					<td><textarea name="name" placeholder = "name" id="name" class="input-field" size="20" disabled>'.$field4name.' </textarea></td> 
					<td><textarea name="stesenName" placeholder="stesenName" id="stesenName" class="input-field" size="40" disabled>'.$field5name.'</textarea></td>
                    <td><textarea name="add1" placeholder = "add1" id="add1" class="input-field" size="40" disabled>'.$field6name.' </textarea></td>
					<td><textarea name="repairOp"  id="repairOp" class="input-field" size="40" disabled>'.$field10name.'</textarea></td>
					<td><input type="text" name="pdaSN" placeholder = "pdaSN" id="pdaSN" class="input-field" disabled value='.$field7name.'></td> 
					<td><textarea name="loanOp"  id="loanOp" class="input-field" size="40" disabled>'.$field11name.'</textarea></td>
					<td><input type="text" name="pdaLoan" placeholder = "pdaLoan" id="pdaLoan" class="input-field" disabled value='.$field8name.'></td> 
					<td><input type="Submit" value="View Statement"></td> 
                    
                </tr>';
      $count= $count+1;
    
    }
    echo '</tbody></table></form>';
    $result->free();
}
?>

