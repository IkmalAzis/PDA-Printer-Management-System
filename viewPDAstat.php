<!DOCTYPE html>
 <html lang="en">
<head>
<style>
.img-container {
       position:relative;
		top:30px;
      }
	  
.line{
color:white;
background-color:#2D6DED;
}

.line2{
background-color:#2D6DED;
}


.table{
border:1px solid black;
}

td{
	vertical-align:middle;
	
}
th{
	color:white;
}

div#input1 input {
    width: 250px;
}

div#input2 input {
    width: 400px;
}

div#input3 input {
    width: 100px;
}

div.left{
	text-indent:30%;
}


@media print {
    .line {
        background-color: #2D6DED !important;
		color: white !important;
		-webkit-print-color-adjust: exact;
    }
	.line2{
	background-color:#2D6DED !important;
	-webkit-print-color-adjust: exact;
}
}

@media print {
  #back {
    display: none;
  }

  #linkBack {
    display: none;
  }
  
}

@media print {
	.line {
		
		 -webkit-print-color-adjust: exact;
	}
}

@media print {
    @page {
        margin-top: 0;
        margin-bottom: 0;
    }
   
}

@media print {
      .img-container,
      .img-wrapper,
      img {
		  width:320px !important;
        height: 100% !important;
}
</style>
 <script src=
        "https://code.jquery.com/jquery-3.2.1.min.js">
    </script>
  
    <script src=
"https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"
        type="text/javascript">
    </script>
      
    <link rel="stylesheet" href=
"https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
  
    <script src=
"https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js">
    </script>
	
</head>

<body>
<?php
$con=mysqli_connect("localhost","root","","masterlisttnb") or die("Error due to ".mysqli_connect_error());

$loanpdaID = (isset($_POST['loanpdaID']) ? $_POST['loanpdaID'] : '');

$sql="SELECT * FROM loanpdalist WHERE loanpdaID = '".$loanpdaID."'";

$result=mysqli_query($con,$sql) or die ("cannot execute sql.".mysqli_connect_error());

$output=mysqli_fetch_array($result,MYSQLI_BOTH);


?>


<form name=view method=POST action=viewPDAstat.php>
<div class="container">

<table>
	<tr>
		<td rowspan="5" width="30%" >
			<div class="img-container">
			<img src="logo formal.PNG" width=400px height=auto ></img>
			</div>
		</td>
		
		<td width="70%" align="right">
		
                <div class="form-group"></br></br><br/>
				<label>Order Date:</label> 
				</div>
		</td>
		
		<td>
		</br><br/><div class="col-sm-11">
		<input type="date" name="orderD" class="form-control" 
		disabled value="<?php echo $output['orderD'];?>"/></input>
		</div>
		</td>
	</tr>
	
		
	<tr>
		<td width="60%" align="right">
		<label>MySSC:</label>
		</td>
		<td>
				<div class="col-sm-11">
				<input type="text" name="ssc" class="form-control" 
				disabled value="<?php echo $output['ssc'];?>">
				</div>
		</td>
	</tr>
		
		<tr>
		<td width="60%" align="right">
		<label>Delivery Note:</label>
		</td>
		
		<td>
		<div class="col-sm-11">
				<input type="text" name="deliveryNote" class="form-control" 
				disabled value="<?php echo $output['deliveryNote'];?>">
				</div>
		</td>
		</tr>
		
		<tr>
		<td width="60%" align="right">
		<label>Despatch Date:</label>
		</td>
		
		<td>
		<div class="col-sm-11">
				<input type="text" name="despatchD" class="form-control" 
				disabled value="<?php echo $output['despatchD'];?>">
				</div>
		</td>
		
		</tr>
		
		<tr>
		<td width="60%"align="right">
		<label>Delivery Method:</label>
		</td>
		<td>
		<div class="col-sm-11">
				<input type="text" name="dMethod" class="form-control"
				disabled value="<?php echo $output['dMethod'];?>">
				</div>
		
		</td>
		</tr>	
	
</table>
</div>

<div class="container">
<a href="searchPDAloan.php" id="linkBack" style="text-decoration:none; color: black" ><button id="back" style="line-height : 16px"> Back</a></button>
&nbsp

	<div class="row">
	 <p class="line"><b>&nbsp &nbsp &nbsp Staff Details</b></p>
	</div>
	<table border="0">
	<tr>
		<td>
		Staff ID
		</td>
		<td>
		&nbsp : &nbsp
		</td>
		<td>
		<div id="input1">
		<input type="text" name="no" class="form-control" 
		id="no"disabled value="<?php echo $output['no'];?>">
		</div>
		</td>
	</tr>
	
	<tr>
		<td>
		Staff Name
		</td >
		<td>
		&nbsp : &nbsp
		</td>
		<td>
		<div id="input2">
		<input type="text" name="name" class="form-control" 
		id="name"disabled value="<?php echo $output['name'];?>">
		</div>
		</td>
	</tr>
	
</table>
</br>
	<div class="row">
	 <p class="line"><b>&nbsp &nbsp &nbsp Delivery Address</b></p>
	</div>
	
<table border="0">
	
	<tr>
		<td>
		Department 
		</td>
		<td>
		&nbsp : &nbsp
		</td>
		<td>
		<div id="input1">
		<input type="text" name="stesenName" class="form-control"
		id="stesenName" disabled value="<?php echo $output['stesenName'];?>">
		</div>
		</td>
	</tr>
	
	<tr>
		<td style="vertical-align:top;">
		Address 
		</td>
		<td style="vertical-align:top;">
		&nbsp : &nbsp
		</td>
		<td >
		<div id="input2">
		<textarea name="add1" class="form-control" rows="4" cols="50" 
		disabled> <?php echo $output['add1'];?></textarea>
		
		</div>
		</td>
	</tr>
	
	
	<tr>
		<td>
		Phone
		</td>
		<td>
		&nbsp : &nbsp
		</td>
		<td>
		<div id="input1">
		<input type="text" name="phone" class="form-control" 
		disabled value="<?php echo $output['phone'];?>">
		</div>
		</td>
	</tr>
</table>


</br>
<div class="row">
	<div id="input1">
	 <p class="line2"><b><input type="text" name="repairOp" class="form-control" disabled value="<?php echo $output['repairOp'];?>"></</b></p>
	</div>
	</div>
	
<table border="0">
	<tr>
		<td>
			<div id="input1">
				PDA Serial Number :
				<input type="text" name="pdaSN" 
                        id="pdaSN" class="form-control"
                        disabled value="<?php echo $output['pdaSN'];?>">
			</div>
		</td>
			
		<td style="width:130px">
			<div id="input1">
				<div class="left">
				Description:
				</div>
				
				<div class="left">
				ZEBRA TC56( 
				</div>
				
				
		</td>
			
		<td>
			<br/>
			<input type="text" name="nssTag" 
				id="nssTag" class="form-control"
               disabled value="<?php echo $output['nssTag'];?>">
		</td>
		<td>
		<br/>
		)
		</td>
			</div>
		
	</tr>
	<tr>
		<td>
		&nbsp
		</td>
		<td>
		
			<div class="left">
				Quantity &nbsp &nbsp:
			</div>
		</td>
		<td>
		
			<div id="input3">
				<input type="text" name="pdaQuantityRepair" 
				id="pdaQuantityRepair" class="form-control"
               disabled value="<?php echo $output['pdaQuantityRepair'];?>">
			</div>
		</td>
	</tr>

</table>

	
</br>
<div class="row">
	<div id="input1">
	 <p class="line2"><b><input type="text" name="loanOp" class="form-control" disabled value="<?php echo $output['loanOp'];?>"></</b></p>
	</div>
	</div>
	
	
	<table border="0">
	<tr>
		<td>
			<div id="input1">
				PDA Serial Number :
				 <input type="text" name="pdaLoan" 
                        id="pdaLoan" class="form-control"
                        disabled value="<?php echo $output['pdaLoan'];?>">
			</div>
		</td>
			
		<td style="width:130px">
			<div id="input1">
				<div class="left">
				Description:
				</div>
				
				<div class="left">
				ZEBRA TC56( 
				</div>
				
				
		</td>
			
		<td>
			<br/>
			<input type="text" name="nssLoanPDA" 
				id="nssLoanPDA" class="form-control"
               disabled value="<?php echo $output['nssLoanPDA'];?>">
		</td>
		<td>
		<br/>
		)
		</td>
			</div>
		
	</tr>
	<tr>
		<td>
		&nbsp
		</td>
		<td>
		
			<div class="left">
				Quantity &nbsp &nbsp:
			</div>
		</td>
		<td>
		
			<div id="input3">
				<input type="text" name="pdaQuantityLoan" 
				id="pdaQuantityLoan" class="form-control"
                 disabled value="<?php echo $output['pdaQuantityLoan'];?>">
		</div>
		</td>
	</tr>

	</table>
	
	<br/>
	<table border="0">
	
	<tr>
		<td style="width:700px">
                Authorised ICT Signature <br/>
	Name: <br/>
	T/Tangan:  <br/><br/>
	 <p >_______________________________</p> <br/>
	<br/>
		</td>
		<td>
			Authorised Customer Signature<br/>
	Name: <br/>
	T/Tangan:  <br/><br/>
	 <p >_______________________________</p> <br/>
	<br/>
				
		</td>

	</tr>
	</table>
	
	<br/>
	
</div>
	
</form>
</body>

</html>