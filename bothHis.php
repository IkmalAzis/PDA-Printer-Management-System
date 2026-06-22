<!DOCTYPE html>
<html lang="en">
  <head>
   <title>TNB Both - History</title>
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
              <h1> Both History Log</h1>
              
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
                    <option value="all">All</option>
					<option value="bothid">Order ID</option>
					<option value="orderD">Order Date</option>
					<option value="dMethod">Delivery Method</option>
					<option value="no">Staff ID</option>
					 <option value="name">Staff Name</option>
					 <option value="stesenName">Department</option>
					 <option value="add1">Delivery Address</option>
					 <option value="pdaSN">PDA ID (In Repair)</option>
					 <option value="pdaLoan">PDA ID (Loan)</option>
					 <option value="printerSN">Printer ID (In Repair)</option>
					 <option value="printerSN1">Printer ID (Loan)</option>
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
    $sql="SELECT * FROM bothhistory";
    if(isset($_GET['search'])){
        
        $search = mysqli_real_escape_string($con,$_GET["search"]);
        if(isset($_GET['filter'])){
          if($_GET['filter']=='all'){
            $sql = "SELECT * FROM bothhistory WHERE bothid LIKE '%$search%' OR orderD LIKE '%$search%' OR dMethod LIKE '%$search%' OR no LIKE '%$search%' OR name LIKE '%$search%' OR  stesenName LIKE '%$search%' OR add1 LIKE '%$search%' OR pdaSN LIKE '%$search%' OR pdaLoan LIKE '%$search%' OR printerSN LIKE '%$search%' OR printerSN1 LIKE '%$search%' OR date_log LIKE '%$search%' OR operation LIKE '%$search%' ";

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
            $sql = "SELECT * FROM bothhistory WHERE ".$_GET['filter']." LIKE '%$search%'";
          }
          
        }
    }
    
    if(isset($_GET['clear'])){
      unset($_GET['submit']);
      unset($_GET['search']);
    }
    echo '<form method="post" action="viewboth.php" name="form" id="form"><table border=1  ><thead> 
    <tr> 
        <th> </th>
		<th> </th>
        <th>Log date</th> 
        <th>Operation</th> 
        <th>Order ID</th> 
        <th>Order Date</th> 
        <th>Delivery Method</th> 
        <th>Staff ID</th> 
        <th>Staff Name</th> 
        <th>Department</th> 
        <th>Delivery Address</th>
		<th>Equipment Repair status</th>	
		<th>PDA ID (In Repair)</th>
        <th>Printer ID (In Repair)</th>
		<th>Equipment loaned status</th>
		<th>PDA ID (Loan)</th>
        <th>Printer ID (Loan)</th> 
		<th>View</th>
		 
    </tr><thead>';
    $count = 1;
    if ($result =  mysqli_query($con,$sql)) {
    echo '<tbody>';  
    while ($row = mysqli_fetch_array($result,MYSQLI_BOTH)) {
        $field12name = $row["bothid"];
        $field1name = $row["orderD"];
        $field2name = $row["dMethod"];
        $field3name = $row["no"];
        $field4name = $row["name"];
        $field5name = $row["stesenName"]; 
        $field6name = $row["add1"];
        $field7name = $row["printerSN"];
        $field8name = $row["printerSN1"];
		$field9name = $row["bothid"];
		$field10name = $row["repairOp"];
	   $field11name = $row["loanOp"];
	    $field13name = $row["pdaSN"];
        $field14name = $row["pdaLoan"];
		$date = new Datetime($row["date_log"]);


        echo '<tr id='.$count.'> 
					<td><input type="radio" name="bothid" value='.$field9name.' required></td>
                    <td>'.$count.'</td>
                    <td>'.$date->format('d-m-Y H:i:s').'</td>
                    <td><input type="text" name="no" placeholder = "no" id="no" class="input-field"  disabled value='.$row["operation"].' ></td>
                    <td><input type="text" name="bothid" placeholder = "Order ID" id="printerorderID" class="input-field"  disabled value='.$field12name.' ></td> 
                    <td><input type="text" name="orderD" placeholder = "Order Date" id="orderD" class="input-field"  disabled value='.$field1name.' ></td> 
                    <td><input type="text" name="dMethod" placeholder = "Delivery Method" id="dMethod" class="input-field" disabled value='.$field2name.'></td> 
					<td><input type="text" name="no" placeholder = "Staff ID" id="no" class="input-field" disabled value='.$field3name.'></td> 
					<td><textarea name="name" placeholder = "Staff Name" id="name" class="input-field" size="20" disabled>'.$field4name.'</textarea></td>
					<td><textarea name="stesenName" placeholder = "stesenName" id="stesenName" class="input-field" size="30" disabled>'.$field5name.'</textarea></td>
					<td><textarea name="add1" placeholder = "Address" id="add1" class="input-field" size="30" disabled>'.$field6name.'</textarea></td>
					<td><textarea name="repairOp"  id="repairOp" class="input-field" size="40" disabled>'.$field10name.'</textarea></td>
					<td><input type="text" name="pdaSN" placeholder = "PDA ID" id="pdaSN" class="input-field" disabled value='.$field13name.'></td>
					<td><input type="text" name="printerSN" placeholder = "Printer ID" id="printerSN" class="input-field" disabled value='.$field7name.'></td> 
					<td><textarea name="loanOp"  id="loanOp" class="input-field" size="40" disabled>'.$field11name.'</textarea></td>
					<td><input type="text" name="pdaLoan" placeholder = "PDA ID" id="pdaLoan" class="input-field" disabled value='.$field14name.'></td>
					<td><input type="text" name="printerLoan" placeholder = "Printer ID" id="printerLoan" class="input-field" disabled value='.$field8name.'></td> 
					<td><input type="Submit" value="View Statement"></td>
                    
                </tr>';
      $count= $count+1;
    
    }
    echo '</tbody></table></form>';
    $result->free();
}
?>

