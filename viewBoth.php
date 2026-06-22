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

$bothid = (isset($_POST['bothid']) ? $_POST['bothid'] : '');

$sql="SELECT * FROM bothhistory WHERE bothid = '".$bothid."'";

$result=mysqli_query($con,$sql) or die ("cannot execute sql.".mysqli_connect_error());

$output=mysqli_fetch_array($result,MYSQLI_BOTH);


?>

<form name=view method=POST action=viewBoth.php>
<div class="container">
<table>
	<tr>
		<td rowspan="5" width="40%" >
			<div class="img-container">
			<img src="logo formal.PNG" width=400px height=auto ></img>
			</div>
		</td>
		
		<td width="60%" align="right">
		
                <div class="form-group"></br></br>
				<label>Order Date:</label> 
				</div>
		</td>
		
		<td>
		</br><div class="col-sm-10">
		<input type='date' name="orderD" 
                        id='orderD' class='form-control'
						disabled value="<?php echo $output['orderD'];?>"/></input>
		</div>
		</td>
	</tr>
	
		
	<tr>
		<td width="60%" align="right">
		<label>MySSC:</label>
		</td>
		<td>
				<div class="col-sm-10">
				<input type='text' name="ssc" 
                        id='ssc' class='form-control'
						disabled value="<?php echo $output['ssc'];?>"/></input>
				</div>
		</td>
	</tr>
		
		<tr>
		<td width="60%" align="right">
		<label>Delivery Note:</label>
		</td>
		
		<td>
		<div class="col-sm-10">
				<input type='text' name="dNote" 
                        id='dNote' class='form-control'
						disabled value="<?php echo $output['dNote'];?>"/></input>
				</div>
		</td>
		</tr>
		
		<tr>
		<td width="60%" align="right">
		<label>Despatch Date:</label>
		</td>
		
		<td>
		<div class="col-sm-10">
				<input type='date' name="dDate" 
                        id='dDate' class='form-control'
						disabled value="<?php echo $output['dDate'];?>"/></input>
				</div>
		</td>
		
		</tr>
		
		<tr>
		<td width="60%"align="right">
		<label>Delivery Method:</label>
		</td>
		<td>
		<div class="col-sm-10">
				<input type='text' name="dMethod" 
                        id='dMethod' class='form-control'
						disabled value="<?php echo $output['dMethod'];?>"/></input>
				</div>
		
		</td>
		</tr>	
		
		<tr>
		<td>
		<a href="bothHis.php" id="linkBack" style="text-decoration:none; color: black" ><button id="back" style="line-height : 16px"> Back</a></button>
	</td>
		</tr>
</table>
</div>


<div class="container">


<div class="row">
	 <p class="line"><b>&nbsp &nbsp &nbsp Staff Details</b></p>
	</div>
<table border="0">
	<tr>
	    <td>		
		Staff name :
		</td>
		<td>
		<div id="input1">
		<input type='text' name="name" 
                        id='name' class='form-control'
						disabled value="<?php echo $output['name'];?>"/></input>
		</div>
		</td>
	</tr>
	
		<tr>
	    <td>		
		Staff id :
		</td>
		<td>
		<div id="input1">
		<input type='text' name="no" 
                        id='no' class='form-control'
						disabled value="<?php echo $output['no'];?>"/></input>
		</div>
		</td>
	
</table>

	<div class="row">
	 <p class="line"><b>&nbsp &nbsp &nbsp Delivery Address</b></p>
	</div>
	
<table border="0">
		
	<tr>
		<td>
		Department:
		</td>
		<td>
		<div id="input1">
		<input type='text' name="stesenName" 
                        id='stsenName' class='form-control'
						disabled value="<?php echo $output['stesenName'];?>"/></input>
		</div>
		</td>
	</tr>
	
	<tr>
	
	</tr>
	<tr>
		<td>
		Address:
		</td>
		<td>
		<div id="input2">
		<textarea name="add1" class="form-control" rows="2" cols="30" 
		disabled> <?php echo $output['add1'];?></textarea>
		</div>
		</td>
	</tr>
	
	
	
	<tr>
		<td>
		Phone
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
				PDA Serial Number :
				<input type='text' name="pdaSN" 
                        id='pdaSN' class='form-control'
						disabled value="<?php echo $output['pdaSN'];?>"/></input>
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
			<input type='text' name="nssTag" 
                        id='nssTag' class='form-control'
						disabled value="<?php echo $output['nssTag'];?>"/></input>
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
				<input type='text' name="pdaQuantityRepair" 
                        id='pdaQuantityRepair' class='form-control'
						disabled value="<?php echo $output['pdaQuantityRepair'];?>"/></input>
		</div>
		</td>
	</tr>
	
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
		<br><input type='text' name="nssTag1" 
                        id='nssTag1' class='form-control'
						disabled value="<?php echo $output['nssTag1'];?>"/></input>
		</td>
		<td>
		<br> )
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
	</div>
	<table border="0">
	<tr>
		<td>
			<div id="input1">
				PDA Serial Number :
				 <input type='text' name="pdaLoan" 
                        id='pdaLoan' class='form-control'
						disabled value="<?php echo $output['pdaLoan'];?>"/></input>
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
			<input type='text' name="nssLoanPDA" 
                        id='nssLoanPDA' class='form-control'
						disabled value="<?php echo $output['nssLoanPDA'];?>"/></input>  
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
<input type='text' name="pdaQuantityLoan" 
                        id='pdaQuantityLoan' class='form-control'
						disabled value="<?php echo $output['pdaQuantityLoan'];?>"/></input>
		</div>
		</td>
	</tr>

	
	
	
	
	<tr>
		<td>
                <div id="input1">
                    Printer Serial Number :
                    <input type='text' name="printerSN1" 
                        id='printerSN1' class='form-control'
						disabled value="<?php echo $output['printerSN1'];?>"/></input>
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
		<br>
		<input type='text' name="nssTag2" 
                        id='nssTag2' class='form-control'
						disabled value="<?php echo $output['nssTag2'];?>"/></input>
		</td>
		<td>
		<br> )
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
		 <input type='text' name="printerquantityRepair1" 
                        id='printerquantityrepair1' class='form-control'
						disabled value="<?php echo $output['printerquantityRepair1'];?>"/></input>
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