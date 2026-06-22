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
	.line {
		
		 -webkit-print-color-adjust: exact;
	}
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
	
	<script>
  
        // onkeyup event will occur when the user 
        // release the key and calls the function
        // assigned to this event
        function GetDetail(str) {
            if (str.length == 0) {
                document.getElementById("name").value = "";
				document.getElementById("pdaSN").value = "";
				document.getElementById("printerSN").value = "";
				document.getElementById("nssTag").value = "";
				document.getElementById("stesenName").value = "";
                return;
            }
            else {
  
                // Creates a new XMLHttpRequest object
                var xmlhttp = new XMLHttpRequest();
                xmlhttp.onreadystatechange = function () {
  
                    // Defines a function to be called when
                    // the readyState property changes
                    if (this.readyState == 4 && 
                            this.status == 200) {
                          
                        // Typical action to be performed
                        // when the document is ready
                        var myObj = JSON.parse(this.responseText);
  
                        // Returns the response data as a
                        // string and store this array in
                        // a variable assign the value 
                        // received to pda SN input field
                          
						  document.getElementById
                            ("name").value = myObj[0];
                          
                        // Assign the value received to
                        // staff no. input field
                        document.getElementById(
                            "pdaSN").value = myObj[1];
							
						document.getElementById(
                            "printerSN").value = myObj[2];
						
						 document.getElementById(
                            "nssTag").value = myObj[3];
							
							document.getElementById(
                            "stesenName").value = myObj[4];
                    }
                };
  
                // xhttp.open("GET", "filename", true);
                xmlhttp.open("GET", "BothProcess.php?no=" + str, true);
                  
                // Sends the request to the server
                xmlhttp.send();
            }
        }
    </script>
	
</head>

<body>
<form class="form-inline" name=register method=POST action=bothregister.php>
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
		<input type="date" name="orderD" class="form-control" >
		</div>
		</td>
	</tr>
	
		
	<tr>
		<td width="60%" align="right">
		<label>MySSC:</label>
		</td>
		<td>
				<div class="col-sm-10">
				<input type="text" name="ssc" class="form-control" placeholder='MySSC'>
				</div>
		</td>
	</tr>
		
		<tr>
		<td width="60%" align="right">
		<label>Delivery Note:</label>
		</td>
		
		<td>
		<div class="col-sm-10">
				<input type="text" name="dNote" id="dNote" class="form-control" placeholder='Delivery Note'>
				</div>
		</td>
		</tr>
		
		<tr>
		<td width="60%" align="right">
		<label>Despatch Date:</label>
		</td>
		
		<td>
		<div class="col-sm-10">
				<input type="text" name="dDate" id="dDate" class="form-control" placeholder='Despatch Date'>
				</div>
		</td>
		
		</tr>
		
		<tr>
		<td width="60%"align="right">
		<label>Delivery Method:</label>
		</td>
		<td>
		<div class="col-sm-10">
				<input type="text" name="dMethod" id="dMethod" class="form-control" placeholder='Delivery Method'>
				</div>
		
		</td>
		</tr>	
	
</table>
</div>
</br>

<div class="container">
<a href="newLoanMainpage.php" style="text-decoration:none; color: black"><button id="back"> Back</a></button>
<br/>
<br/>
<div class="row">
	 <p class="line"><b>&nbsp &nbsp &nbsp Staff Details</b></p>
	</div>
<table border="0">
	<tr>
	    <td>		
		Staff id :
		</td>
		<td>
		<div id="input1">
		<input type="text" name="no" class="form-control" 
		id="no" placeholder='Staff ID' 
		onkeyup="GetDetail(this.value)" value="">
		</div>
		</td>
	</tr>
	<tr>
	    <td>		
		Staff name :
		</td>
		<td>
		<div id="input1">
		<input type="varchar" name="name" id="name" class="form-control" placeholder="Staff name" required value="">
		</div>
		</td>
	</tr>
	
</table> <br>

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
		<input type="text" name="stesenName" class="form-control"
		id="stesenName" placeholder='Department' value="">
		</div>
		</td>
	</tr>
	
	<tr>
	<br>
	</tr>
	<tr>
		<td>
		Address:
		</td>
		<td>
		<div id="input2">
		<textarea name="add1" rows="5" cols="40" class="form-control"></textarea> 
		</div>
		</td>
	</tr>
	
	
	
	<tr>
		<td>
		Phone
		</td>
		<td>
		<div id="input1">
		<input type="text" name="phone" class="form-control" placeholder="Phone">
		</div>
		</td>
	</tr>
</table>

</br>


</br>
<div class="row">
	 <p class="line2"><b>&nbsp &nbsp &nbsp 
	 <select name="repairOp">
			<option disabled selected value> -- select an option -- </option>
			<option value="Equipment for Repair ">Equipment for Repair</option>
			<option value="Equipment for Return">Equipment for Return</option>
			</select></b></p>
	</div>
	

	
	<table border="0">
	
	<table border="0">
	<tr>
		<td>
			<div id="input1">
				PDA Serial Number :
				<input type="text" name="pdaSN" 
                        id="pdaSN" class="form-control"
                        placeholder='PDA Serial Number'
                        value="">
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
                placeholder='NSS Tag' value="" > 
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
		<br/>
			<div class="left">
				Quantity &nbsp &nbsp:
			</div>
		</td>
		<td>
		<br/>
			<div id="input3">
				<input type="text" name="pdaQuantityRepair" 
				id="pdaQuantityRepair" class="form-control"
                placeholder='Quantity' value="" >
		</div>
		</td>
	</tr>
	
	<tr>
		<td>
                <div id="input1">
                    Printer Serial Number :
                    <input type="text" name="printerSN" 
                        id="printerSN" class="form-control"
                        placeholder='Printer Serial Number'
                        value="">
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
		<br><input type="text" name="nssTag1" 
				id="nssTag1" class="form-control"
                placeholder='NSS Tag' value="" >
		</td>
		<td>
		<br>&nbsp )
		</td>
		</td>
	</tr>
	<tr>
		<td>
		<br><br>&nbsp
		</td>
		<td>
		<div class="left">
				Quantity &nbsp &nbsp:
			</div> 
		</td>
		<td>
		<div id="input3">
		 <input type="text" name="printerquantityRepair" 
				id="printerquantityRepair" class="form-control"
                placeholder='Quantity' value="0" > 
		</div>
		</td>
	</tr>
	
</table>

</table>

	
</br>
<div class="row">
	 <p class="line2"><b>&nbsp &nbsp &nbsp 
	  <select name="loanOp">
			<option disabled selected value> -- select an option -- </option>
			<option value="Equipment Loaned">Equipment Loaned</option>
			<option value="Equipment loaned for return">Equipment loaned for return</option>
			</select></b></p>
	</div>
	<table border="0">
	<tr>
		<td>
			<div id="input1">
				PDA Serial Number :
				 <input type="text" name="pdaLoan" 
                        id="pdaLoan" class="form-control"
                        placeholder='PDA Serial Number'
                        >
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
                placeholder='NSS Tag' >  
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
		<br/>
			<div class="left">
				Quantity &nbsp &nbsp:
			</div>
		</td>
		<td>
		<br/>
			<div id="input3">
				<input type="text" name="pdaQuantityLoan" 
				id="pdaQuantityLoan" class="form-control"
                placeholder='Quantity' value="" >
		</div>
		</td>
	</tr>

	
	
	
	
	<tr>
		<td>
                <div id="input1">
                    Printer Serial Number :
                    <input type="text" name="printerSN1" 
                        id="printerSN1" class="form-control"
                        placeholder='Printer Serial Number'
                        value="">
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
		<br><input type="text" name="nssTag2" 
				id="nssTag2" class="form-control"
                placeholder='NSS Tag' value="" >
		</td>
		<td>
		<br>&nbsp )
		</td>
		</td>
	</tr>
	<tr>
		<td>
		<br><br>&nbsp
		</td>
		<td>
		<div class="left">
				Quantity &nbsp &nbsp:
			</div> 
		</td>
		<td>
		<div id="input3">
		 <input type="text" name="printerquantityRepair1" 
				id="printerquantityRepair1" class="form-control"
                placeholder='Quantity' value="" >
		</div>
		</td>
	</tr>
	
</table>
	
<table>
	<tr>
		<td>
		<input type = "submit" value="submit" name="submit" id="submit">
	<input type = "reset" value = "Reset">
	<br/>
	<br/>
		</td>
	</tr>
	</form>
</table>
	
</div>
	
</body>

</html>