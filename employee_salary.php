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
$fy=$_SESSION['fy'];

if(@$_REQUEST['view']=='view salary')
{
	$salary_month=$_POST['salary_month1'];
	$payyear=$_POST['payyear'];
	echo"<script>window.location='function.php?add=View Salary&salary_month=".$salary_month."&payyear=".$payyear."'</script>";
}
if(@$_REQUEST['create']=='create new salary')
{
	$salary_month=$_POST['salary_month'];
	$payyear=$_POST['payyear'];
	

    echo"<script>window.location='function.php?add=create new salary&create_salary_month=".$salary_month."&payyear=".$payyear."'</script>";
}
if(@$_REQUEST['create']=='Create Salary')
{
	$salary_month=$_POST['salary_month'];
	$payyear=$_POST['payyear'];

    echo"<script>window.location='function.php?add=Create Salary&create_salary_month=".$salary_month."&payyear=".$payyear."'</script>";
}
/*$time=strtotime(date('Y-m-d'));
$month=date("n",$time);
			$year=date("Y",$time);
            if ($month <= 3)
			{
                $financial_year['from'] = ($year - 1);
                $financial_year['to'] = $year;
            }
			else
			{
                $financial_year['from'] = $year;
                $financial_year['to'] = ($year + 1);
            }
            echo $financial_year;
			die;*/

$payyear=date('Y');
$dbname = "salary_".$_SESSION['tablename']."";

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
<td colspan="4" align="center" ><strong>Create / View Employee Salary</strong></td>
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
               echo'<option value="employee_salary.php?salary_month='.$i.'" '.$sel.'>' . date( 'F', strtotime( "$i/12/10" ) ) . '</option>';
			 }
			 ?>
         </select>-->

<select class="form-control"  name="salary_month1"   id="salary_month" onchange="checkmonth();" style="width:250px;">
			 <option selected disabled>Select Month</option>
			 <?php
			 	echo $sqlquery="select paymonth from $dbname where payyear=".$payyear." group by paymonth";

				$rsss=mysqli_query($conn,$sqlquery);
				@$roww=mysqli_num_rows($rsss);
				if($roww>0)
				{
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
				}
				else
				{
					$monthName = date("F", mktime(0, 0, 0, date('m'), 10));
					echo'<option value='.date('n').' '.$sel.'>'.$monthName.'</option>';
				}

			 ?>
         </select>


		</td>
		<td ><strong>Financial Year : </strong></td>
		<td>
		<select class="form-control" required name="payyear" id="payyear" style="width:250px;">
		<option value="2025">2025</option> 	
		<option value='2024'>2024</option>
				<!-- <option value='2022'>2022</option>
		    <option value='2021'>2021</option>
			<option value='2020'>2020</option> -->
           </select>
		</td>
  </tr>

  <tr>
   <td colspan="4" align="center">
   <?php
   $npaymonth=0;
    $sql="select paymonth from $dbname where payyear='".date('Y')."' order by paymonth desc limit 1";
	@$rss=mysqli_query($conn,$sql);
	@$salaryyy=mysqli_fetch_assoc($rss);
	@$roww=mysqli_num_rows($rss);


	if($salaryyy['paymonth']=='12')
	{
		$npaymonth=1;
	}
	else
	{
		$npaymonth=$salaryyy['paymonth']+1;
	}

			$curdate=date('d');
			$currentmonth = date('n');
			//$curdate=1;
			//$currentmonth = 4;
		    $monthName = date("F", mktime(0, 0, 0, $npaymonth, 10));

		   	echo'<button name="view" id="submit" value="view salary" class="button button2"><strong>View</strong></button>';

			if($_SESSION['prevelege1']=='admin')
			{

					echo'<input type="hidden" name="salary_month" value="'.$npaymonth.'">';
					if($roww>0)
					{
					echo'<button name="create" id="submit" value="create new salary"  class="button button2"><strong>Create Salary for '.$monthName.'</strong></button>';
					}
					else
					{
						echo'<button name="create" id="submit" value="Create Salary"  class="button button2"><strong>Create Salary for '.$monthName.'</strong></button>';
					}
			}
   ?>

</td>
  </tr>


</table>
</form>
	</body>
		<script src="jquery.min.js"></script>
</html>
