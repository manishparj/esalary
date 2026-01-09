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
@$salary_month   = @$_POST['salary_month1'];
$dbname = "salary_".@$_SESSION['tablename']."";
$payyear=@$_REQUEST['payyear'];



 if(isset($_REQUEST['add']))
 {
	echo'<script>window.location="pay_bill.php?ded_month='.$salary_month.'&billcat=15&ded_year='.$payyear.'"</script>';
 }
 if(isset($_REQUEST['bank']))
 {
	echo'<script>window.location="bank_schedule.php?ded_month='.$salary_month.'&billcat=15&ded_year='.$payyear.'"</script>';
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
<td colspan="4" align="center" ><strong>Monthly Paybill & Bank schedule</strong></td>
</tr>
<tr>
<td colspan="4" align="center" id="salary"><strong><div id="salary"></div></strong></td>
</tr>

<tr style="vertical-align: top">
<td width="10%"><strong>Month : </strong></td>
	    <td>

		<!--<select class="form-control" required name="salary_month1" onchange="location = this.options[this.selectedIndex].value;"  id="salary_month" onchange="checkmonth();" style="width:250px;">
			 <option selected disabled>Select Month</option>
			 <?php
			 for ( $i = 1; $i <= 12;  $i++)
			 {
			 if(@$salary_month == $i)
				{
					$sel='selected';
				}
				else
				{
					$sel='';
				}
               echo'<option value="monthly_paybill.php?salary_month='.$i.'" '.$sel.'>' . date( 'F', strtotime( "$i/12/10" ) ) . '</option>';
			 }
			 ?>

         </select>-->


<select class="form-control" required name="salary_month1"   id="salary_month" onchange="checkmonth();" style="width:250px;">
			 <option selected disabled>Select Month</option>
			 <?php
			 	$sqlquery="select paymonth from $dbname group by paymonth";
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
					 echo'<option value='.$paymonth['paymonth'].' '.$sel.'>'.$monthName.'</option>';
				}

			 ?>
         </select>

		</td>
		<td ><strong>Financial Year : </strong></td>
		<td>
		<select class="form-control" required name="payyear" id="payyear" style="width:250px;">
		<option value="2025">2025</option>
		<option value="2024">2024</option>
		<option value="2023">2023</option> 
		  <option value="2022">2022</option>
	    <option value="2021">2021</option>
	    <option value="2020">2020</option>
        </select>
		</td>
  </tr>

  <tr>
   <td colspan="4" align="center">
   <?php


	   echo'<button name="add" id="submit" value="view salary" class="button button2"><strong>Monthly Paybill</strong></button>';
	   echo'<button name="bank" id="submit" value="create new salary"  class="button button2"><strong>Bank Schedule</strong></button>';


   ?>

</td>
  </tr>


</table>
</form>
	</body>
		<script src="jquery.min.js"></script>
</html>
