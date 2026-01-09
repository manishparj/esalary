<?php
include 'top.php';
include 'connections/mysqlconn.php';
if ($_SESSION['uid']=='')
{
	
?>
<script>  window.location.href = "login.php"; </script>
<?php 
} 
$financial_year=$_SESSION['financialyear'];
@$salary_month_form   = @$_POST['salary_month_form'];
@$salary_month_to   = @$_POST['salary_month_to'];
$dbname = "salary_".@$_SESSION['tablename']."";
$payyear=@$_SESSION['fy'];



 if(isset($_REQUEST['add']))
 {
	echo'<script>window.location="annual_statement_pay_bill.php?salary_month_form='.$salary_month_form.'&salary_month_to='.$salary_month_to.'&empcode=116&ded_year='.$financial_year.'&tyear=2021"</script>';
 }
 
 ?>
<html>
	<head>
	<style>
	.button {
  background-color: #008cba; /* Green */
  border: none;
  color: white;
  padding: 8px 32px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  margin: 4px 2px;
  cursor: pointer;
}

.button2 {background-color: #008cba;} /* Blue */
.button3 {background-color: #f44336;} /* Red */ 
.button4 {background-color: #669933; color: black;} /* Gray */ 
.button5 {background-color: #555555;} /* Black */
	</style>
</head>

<body>
<form action="#" method="post" id="form1">
<p style="text-align:center" ></p>
<table id="myModal" border="1" bgcolor="#daffb3" width="800px"   align="center">
<tr>
<td colspan="6" align="center" ><strong>Income Tax Annual Statement</strong></td>
</tr>
<tr>
<td colspan="6" align="center" id="salary"><strong><div id="salary"></div></strong></td>
</tr>

<tr style="vertical-align: top">
<td width="10%"><strong>Form Month : </strong></td>
	    <td>

<select class="form-control" required name="salary_month_form"   id="salary_month_form"  style="width:250px;">
			 <option selected disabled>Select Month</option>
			 <?php
			 	$sqlquery="select paymonth from $dbname where payyear=".$payyear." group by paymonth";
				$rsss=mysqli_query($conn,$sqlquery);
				@$roww=mysqli_num_rows($rsss);

				while(@$paymonth=mysqli_fetch_assoc($rsss))
				{
					 $currentmonth = date('n');
					 $monthName = date("F", mktime(0, 0, 0, $paymonth['paymonth'], 10));
					 if($currentmonth==$paymonth['paymonth'])
					 {
						 $sel='selected';
					 }
					 else{
						 $sel='';
					 }
					 echo'<option value='.$paymonth['paymonth'].' >'.$monthName.'</option>';
				}	
	
			 ?>
         </select>			 
		
		</td>
		<td width="10%"><strong>To Month : </strong></td>
		    <td>

<select class="form-control" required name="salary_month_to"   id="salary_month_to"  style="width:250px;">
			 <option selected disabled>Select Month</option>
			 <?php
			 	$sqlquery="select paymonth from $dbname where payyear=".$payyear." group by paymonth";
				$rsss=mysqli_query($conn,$sqlquery);
				@$roww=mysqli_num_rows($rsss);

				while(@$paymonth=mysqli_fetch_assoc($rsss))
				{
					 $currentmonth = date('n');
					 $monthName = date("F", mktime(0, 0, 0, $paymonth['paymonth'], 10));
					 if($currentmonth==$paymonth['paymonth'])
					 {
						 $sel='selected';
					 }
					 else{
						 $sel='';
					 }
					 echo'<option value='.$paymonth['paymonth'].' >'.$monthName.'</option>';
				}	
	
			 ?>
         </select>			 
		
		</td>
		<td ><strong>Financial Year : </strong></td>
		<td>
		<select class="form-control" required name="payyear" id="payyear" style="width:250px;">
			<option value='<?php echo $financial_year; ?>'><?php echo $financial_year; ?></option>
           </select>		
		</td>
  </tr>
 
  <tr>
   <td colspan="6" align="center">
   <?php
	
	   echo'<button name="add" id="submit" value="view salary" class="button button2"><strong>Income Tax Annual Statement</strong></button>';
   ?>

</td>
  </tr>
  
  
</table>
</form>
	</body>
		<script src="jquery.min.js"></script>
</html>	