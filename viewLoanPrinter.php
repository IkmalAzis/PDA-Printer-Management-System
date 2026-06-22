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

$printerorderID = (isset($_POST['printerorderID']) ? $_POST['printerorderID'] : '');

$sql="SELECT * FROM loanprinter WHERE printerorderID = '".$printerorderID."'";

$result=mysqli_query($con,$sql) or die ("cannot execute sql.".mysqli_connect_error());

$output=mysqli_fetch_array($result,MYSQLI_BOTH);


?>

<form name=view method=POST action=viewLoanPrinter.php>
<div class="container">
<table border='0'>
	<tr>
		<td rowspan="5" width="30%" >
			<div class="img-container">
			<img src="logo formal.PNG" width=400px height=auto ></img>
			</div>
		</td>
		
		<td width="60%" align="right">
				<label>Order Date : &nbsp </label> 
		</td>
		
		<td>
		<div id="input0">
                    <input type='date' name="printerorderDate" 
                        id='printerorderDate' class='form-control'
						disabled value="<?php echo $output['printerorderDate'];?>"/></input>
		</div>
		</td>
	</tr>
	
		
	<tr>
		<td width="60%" align="right">
		<label>CMS# : &nbsp </label>
		</td>
		<td>
				<div id="input0">
				 <input type='text' name="printercms" 
                        id='printercms' class='form-control'
						disabled value="<?php echo $output['printercms'];?>"/></input>
				</div>
		</td>
	</tr>
		
		<tr>
		<td width="60%" align="right">
		<label>Delivery Note : &nbsp </label>
		</td>
		
		<td>
		<div id="input0">
				 <input type='text' name="printerdeliveryNote" 
                        id='printerdeliveryNote' class='form-control'
						disabled value="<?php echo $output['printerdeliveryNote'];?>"/></input>
				</div>
		</td>
		</tr>
		
		<tr>
		<td width="60%" align="right">
		<label>Despatch Date : &nbsp </label>
		</td>
		
		<td>
		<div id="input0">
				 <input type='text' name="printerdespatchDate" 
                        id='printerdespatchDate' class='form-control'
						disabled value="<?php echo $output['printerdespatchDate'];?>"/></input>
				</div>
		</td>
		
		</tr>
		
		<tr>
		<td width="60%"align="right">
		<label>Delivery Method : &nbsp </label>
		</td>
		<td>
		<div id="input0">
				 <input type='text' name="printerdeliveryMethod" 
                        id='printerdeliveryMethod' class='form-control'
						disabled value="<?php echo $output['printerdeliveryMethod'];?>"/></input>
				</div>
		
		</td>
		</tr>	
	
</table>
</div>
<div class="container">
<a href="loanPrinterSearch.php" style="text-decoration:none; color: black"><button id="back"> Back</a></button>
<br/>
<br/>
	<div class="row">
	 <p class="line"><b>&nbsp &nbsp &nbsp Staff Details</b></p>
	</div>
<table border='0'>
	<tr>
		<td>
		Staff ID
		</td>
		<td>
		&nbsp : &nbsp
		</td>
		<td>
		<div id="input1">
		<input type='text' name="no" 
                        id='no' class='form-control'
						disabled value="<?php echo $output['no'];?>"/></input>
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
		<input type='text' name="name" 
                        id='name' class='form-control'
						disabled value="<?php echo $output['name'];?>"/></input>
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
		<td style='vertical-align:top;'>
		Department 
		</td>
		<td style='vertical-align:top;'>
		&nbsp : &nbsp 
		</td>
		<td>
		<div id="input1">
		<input type='text' name="stesenName" 
                        id='stesenName' class='form-control'
						disabled value="<?php echo $output['stesenName'];?>"/></input>
		</div>
		</td>
	</tr>
	
	<tr>
		<td style='vertical-align:top;'>
		Address  
		</td>
		<td style='vertical-align:top;'>
		&nbsp : &nbsp
		</td>
		<td>
		<div id="input2">
		<textarea name="add1" class="form-control" rows="3" cols="30" 
		disabled> <?php echo $output['add1'];?></textarea>
		</div>
		</td>
	</tr>
	
	<tr>
		<td>
		Phone <br>
		</td>
		<td>
		&nbsp : &nbsp <br>
		</td>
		<td>
		<div id="input1">
		<input type='text' name="phone" 
                        id='phone' class='form-control'
						disabled value="<?php echo $output['phone'];?>"/></input>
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
                    Printer Serial Number :
                    <input type='text' name="printerSN" 
                        id='printerSN' class='form-control'
						disabled value="<?php echo $output['printerSN'];?>"/></input>
            </div>
		</td>
		<td style="width:160px">
			<div id="input1">
				<div class="left">
				Description:
				</div>
				
				<div class="left">
				ZEBRA ZQ520 ( 
				</div>
				
				
		</td>
		<td>
		<br><input type='text' name="nssTag" 
                        id='nssTag' class='form-control'
						disabled value="<?php echo $output['nssTag'];?>"/></input>
		</td>
		<td>
		<br>&nbsp )
		</td>
		</td>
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
		 <input type='text' name="printerquantityRepair" 
                        id='printerquantityRepair' class='form-control'
						disabled value="<?php echo $output['printerquantityRepair'];?>"/></input>
		</div>
		</td>
	</tr>
</table>

	
</br>
<div class="row">
	<div id="input1">
	 <p class="line2"><b><input type="text" name="loanOp" class="form-control" disabled value="<?php echo $output['loanOp'];?>"></</b></p>
	</div>
	
<table border="0">
	
	<tr>
		<td>
                <div id="input1">
                    Printer Serial Number :
                    <input type='text' name="printerLoan" 
                        id='printerLoan' class='form-control'
						disabled value="<?php echo $output['printerLoan'];?>"/></input>
            </div>
		</td>
		<td style="width:160px">
			<div id="input1">
				<div class="left">
				Description:
				</div>
				
				<div class="left">
				ZEBRA ZQ520 ( 
				</div>
				
				
		</td>
		<td>
		<br>		<input type='text' name="printernssLoan" 
                        id='printernssLoan' class='form-control'
						disabled value="<?php echo $output['printernssLoan'];?>"/></input> 
		</td>
		<td>
		<br>&nbsp )
		</td>
		</td>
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
		 <input type='text' name="printerquantityLoan" 
                        id='printerquantityLoan' class='form-control'
						disabled value="<?php echo $output['printerquantityLoan'];?>"/></input>
		</div>
		</td>
	</tr>
</table>
<br>
<table border="0">
	
	<tr>
		<td style="width:900px">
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
	
</div>
</form>
</body>
  
</html>