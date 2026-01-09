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
 var e_code=document.getElementById("e_code").value;
 var payyear=document.getElementById("payyear").value;
 var paymonth=document.getElementById("paymonth").value;

   $.ajax({
	  type: 'post',
	  url: 'slipajax.php',
	  data:{
	   ecode:e_code,
	   payyear:payyear,
	   paymonth:paymonth,
	  },
	  success: function (response) {

	   $( '#salary' ).html(response);

	   if(response=="OK")
	   {
		   $('#submit').prop('disabled', true);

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
		<form name="salary slip" method="POST" action="pay_slip.php">

			<tr>
			<td  align="center" style="background-color:#669933;color:#FFFF00;font-family: verdana" colspan="2"><strong>Enter Your Details</strong></td>
			</tr>
			<tr>
			<strong><td id="salary" style="color:red" align="center" colspan="2"></strong></td>
			</tr>
			<tr>
			<td>Employee Code</td>
			<td><input type="text" required onkeyup="checkempcode();" name="e_code" id="e_code" value=""></td>
			</tr>
			<tr>
			<td>Select Year</td>
			<td>
			<select name="payyear" onchange="checkempcode();" id="payyear">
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
			<td>Select Month</td>
			<td>
			<select name="paymonth" onchange="checkempcode();" id="paymonth">
			<option value="1">January</option>
			<option value="2">February</option>
			<option value="3">March</option>
			<option value="4">April</option>
			<option value="5">May</option>
			<option value="6">June</option>
			<option value="7">July</option>
			<option value="8">August</option>
			<option value="9">September</option>
			<option value="10">October</option>
			<option value="11">November</option>
			<option value="12">December</option>
			</select>
			</td>
			</tr>
			<tr>
			<td align="center" colspan="2"><input type="submit" name="submit" id="submit" value="Submit"></td>
			</tr>
		</form>
		</table>

	</body>
</html>
