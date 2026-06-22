<!DOCTYPE html>
<html lang="en">
  <head>
   <title>TNB Preventive Maintenance Form</title>
   <style>
	table,td{
	border:1px solid black;
	height:50px;
	
	}
	
	td span{
	 -ms-writing-mode: tb-rl;
	-webkit-writing-mode: vertical-rl;
	writing-mode: vertical-rl;
	transform: rotate(180deg);
	white-space: nowrap;
	padding:30px;
	}
	
	input[type=checkbox] {
    transform: scale(2.0);
	}
	
	@media print {
    @page {
        margin-top: 0;
        margin-bottom: 0;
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

$deviceID = (isset($_POST['deviceID']) ? $_POST['deviceID'] : '');

$sql="SELECT * FROM pmlist WHERE deviceID = '".$deviceID."'";

$result=mysqli_query($con,$sql) or die ("cannot execute sql.".mysqli_connect_error());

$output=mysqli_fetch_array($result,MYSQLI_BOTH);


?>

<form name=view method=POST action=view.php>
<div class="container">
<br/><br/>
        <h1>Preventive Maintenance Checklist Form </h1>
		<br/>
		<a href="pmSearch.php" id="linkBack" style="text-decoration:none; color: black"><button id="back" style="line-height : 16px"> Back</a></button>
		<br/><br/>
		
				
		<div class="row">
            <div class="col-xs-3">
				<div class="form-group">
                    <label>PDA ID</label>
                    <input type='text' name="deviceID" 
                        id='deviceID' class='form-control'
						disabled value="<?php echo $output['deviceID'];?>"/></input>
						
                </div>
			</div>
			
			<div class="col-xs-3">
                <div class="form-group">
                    <label> Staff ID:</label>
                    <input type="text" name="no" 
                        id="no" class="form-control"
                        disabled value="<?php echo $output[2];?>">
                </div>
            </div>
        </div>
		
		 <div class="row">
            <div class="col-xs-5">
                <div class="form-group">
                    <label>Staff Name:</label>
                    <input type="text" name="name" 
                        id="name" class="form-control"
                        disabled value="<?php echo $output[3];?>">
                </div>
            </div>
        </div>
		
		<div class="row">
            <div class="col-xs-3">
                <div class="form-group">
                    <label>PDA Serial Number:</label>
                    <input type="text" name="pdaSN" 
                        id="pdaSN" class="form-control"
                        disabled value="<?php echo $output[4];?>">
                </div>
            </div>
		
					
			<div class="col-xs-3">
                <div class="form-group">
				<label>Date</label>
				<input type="date" name="date"
				class="form-control"				
				disabled value="<?php echo $output['date'];?>">
				 </div>
            </div>
			
		
			
			
        </div>
		
    


	
	<table>
	<tr>
	<td> <span> Screen </span></td>
	<td> <span> Battery PDA </span></td>
	<td> <span> Body PDA </span></td>
	<td> <span> Exsoskeleton </span></td>
	<td> <span> Cradel/Adepter </span></td>
	<td> <span> Memory Card </span></td>
	<td> <span> USB Connector </span></td>
	</tr>
	
	<tr>
	<td align="center"><input type="text" name="screenPDA" disabled value="<?php echo $output[11];?>"></td>
	<td align="center"><input type="text" name="battPDA" disabled value="<?php echo $output[12];?>"></td>
	<td align="center"><input type="text" name="bodyPDA" disabled value="<?php echo $output[13];?>"></td>
	<td align="center"><input type="text" name="skeleton" disabled value="<?php echo $output[14];?>"></td>
	<td align="center"><input type="text" name="cradelAd" disabled value="<?php echo $output[15];?>"></td>
	<td align="center"><input type="text" name="memorycard" disabled value="<?php echo $output[16];?>"></td>
	<td align="center"><input type="text" name="usbConn" disabled value="<?php echo $output[17];?>"></td>
	</tr>
	</table>
	
	<br/>
	<b>Printer:</b>
	
	 <div class="row">
            <div class="col-xs-5">
                <div class="form-group">
                    <label> Printer Serial Number: </label>
                    <input type="text" name="printerSN" 
                        id="printerSN" class="form-control"
                       disabled value="<?php echo $output[18];?>">
                </div>
            </div>
        </div>
	<br/>
	

	
	<table>
	<tr>
	<td> <span> Roller </span></td>
	<td> <span> Sensor </span></td>
	<td> <span> Battery</span></td>
	<td> <span> Body </span></td>
	<td> <span> Bag</span></td>
	<td> <span> Adapter</span></td>
	</tr>
	
	<tr>
	<td align="center"><input type="number" name="rollerPM" disabled value="<?php echo $output[28];?>"></td>
	<td align="center"><input type="number" name="sensorPM" disabled value="<?php echo $output[29];?>"></td>
	<td align="center"><input type="number" name="battPM" disabled value="<?php echo $output[30];?>"></td>
	<td align="center"><input type="number" name="bodyPM" disabled value="<?php echo $output[31];?>"></td>
	<td align="center"><input type="number" name="bagPM" disabled value="<?php echo $output[32];?>"></td>
	<td align="center"><input type="number" name="adaptPM" disabled value="<?php echo $output[33];?>"></td>
	</tr>
	</table>
	
	
	<br/>
	
	Juruteknik(NSS) <br/> 
	<div class="row">
		<div class="col-xs-3">
			<div class="form-group">
			Name: <input type="text" name="jTeknik" class="form-control" disabled value="<?php echo $output[34];?>">
			</div>
		</div>
	</div>
	T/Tangan:  <br/><br/>
	 <p >_______________________________</p> <br/>
	
	Penyelia (NSS) <br/>
	Name: En. Mohd Hanif b. Abu Bakar <br/>
	T/Tangan:  <br/><br/>
	 <p >_______________________________</p> <br/>
	 
	Disemark(MRE) <br/>
	Name: <br/>
	ID: <br/>
	Station: <br/>
	Code Station: <br/>
	Date: <br/>
	T/Tangan:  <br/><br/>
	 <p >_______________________________</p> <br/>
	
</div>
</form>
</body>
  
</html>