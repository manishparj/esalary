<?php
include 'top.php';
include 'connections/mysqlconn.php';
$payyear=$_SESSION['fy'];
@$dbname = "salary_".$_SESSION['tablename']."";
?>
<html>
	<head>
		<title>Salary Slip</title>
		<script src="jquery.min.js"></script>
		<script type="text/javascript">
		
function checkempcode()
{
 var payyear=document.getElementById("payyear").value;
 var paymonth=document.getElementById("paymonth").value;
 var genexcel=document.getElementById("genexcel").value;
 
   $.ajax({
	  type: 'post',
	  url: 'slipajax.php',
	  data:{
	   payyear:payyear,
	    paymonth:paymonth,
		genexcel:genexcel,
	  },
	  success: function (response) {

	   $( '#salaryy' ).html(response);

	   if(response=="OK")	
	   {
		   $('#submitt').prop('disabled', true);
		   
		return true;	

	   }

	   else

	   {

		return false;	

	   }

	  }

	  });

}
</script>

	</head>
	<body>
	<br>
		<table width="500px" align="center" border="1">
		<form name="salary slip" method="POST" action="gendaexcel.php">
		<input type="hidden" name="genexcel" id="genexcel" value="1">
			<tr>
			<td  align="center" style="background-color:#669933;color:#FFFF00;font-family: verdana" colspan="2"><strong>Please Select Year and Month for which you want to Generate Excel Sheet</strong></td>
			</tr>
			<tr>
			<strong><td id="salaryy" style="color:red" align="center" colspan="2"></strong></td>
			</tr>
			<tr>
			<td>Select Year</td>
			<td>
			<select name="payyear" id="payyear">
			<?php
			$sql="select distinct payyear from $dbname order by payyear desc limit 1";
			@$rs=mysqli_query($conn,$sql);
            @$row=mysqli_num_rows($rs);
			if($row>0)
			{
				while($result=mysqli_fetch_array($rs))
				{
					echo'<option value='.$result['payyear'].'>'.$result['payyear'].'</option>';
				}
			}
			?>
			</select>
			</td>
			</tr>
			<tr>
			<td>Select Month From</td>
			<td>
			<select name="paymonthfrom" required  id="paymonthfrom">
			<option selected disabled>Select Month</option>
			<option disabled value="1">January</option>
			<option disabled value="2">February</option>
			<option disabled value="3">March</option>
			<option disabled value="4">April</option>
			<option disabled value="5">May</option>
			<option disabled value="6">June</option>
			<option  value="7">July</option>
			<option disabled value="8">August</option>
			<option disabled value="9">September</option>
			<option  disabled value="10">October</option>
			<option disabled value="11">November</option>
			<option disabled value="12">December</option>
			</select>
			</td>
			</tr>
			
			<tr>
			<td>Select Month To</td>
			<td>
			<select name="paymonthto" required id="paymonthto">
			<option selected disabled>Select Month</option>
			<option disabled value="1">January</option>
			<option disabled value="2">February</option>
			<option disabled  value="3">March</option>
			<option disabled value="4">April</option>
			<option disabled value="5">May</option>
			<option disabled value="6">June</option>
			<option disabled value="7">July</option>
			<option disabled value="8">August</option>
			<option disabled value="9">September</option>
			<option  value="10">October</option>
			<option disabled value="11">November</option>
			<option disabled value="12">December</option>
			</select>
			</td>
			</tr>
			<tr>
			<td align="center" colspan="2"><input type="submit" name="submitt" id="submitt" value="Generate DA Excel File"></td>
			</tr>
		</form>	
		</table>
	
	</body>
</html>