<?php
include 'top.php';
include 'connections/mysqlconn.php';
if ($_SESSION['uid']=='')
{
	
?>
<script>  window.location.href = "login.php"; </script>
<?php 
} 
$nextyear         = @$_SESSION['fy']+1;
@$financial_year  = @$_SESSION['fy'].'-'.$nextyear;
$fy     		  = $_SESSION['fy'];
$currentyear      = date('Y');
$currentmonth    = date('n');
$nextmonth 		 = date('n')+1;
$lastmonth		 = date('n')-1;
$payyear=$_SESSION['fy'];
@$salary_month   = @$_GET['salary_month'];
$dbname = "salary_".$_SESSION['tablename']."";
 $sql="select * from $dbname where paybilldel='0' and paymonth='".$salary_month."'";
@$rss=mysqli_query($conn,$sql);
@$salary=mysqli_num_rows($rss); 

$sql="select paymonth from $dbname where payyear='".$payyear."' order by paymonth desc limit 1";
@$rss=mysqli_query($conn,$sql);
@$salaryyy=mysqli_fetch_assoc($rss);
$salnewmonth=$salaryyy['paymonth']+1;

if(@$_REQUEST['view']=='view salary')
{
	echo"<script>window.location='function.php?add=View Salary&salary_month=".$salary_month."&payyear=".$_POST['payyear']."'</script>";
}
if(@$_REQUEST['create']=='create new salary')
{
	
    echo"<script>window.location='function.php?add=create new salary&create_salary_month=".$salnewmonth."&payyear=".$_POST['payyear']."'</script>";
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
<td colspan="4" align="center" ><strong>Create / View Employee Salary</strong></td>
</tr>
<tr>
<td colspan="4" align="center" id="salary"><strong><div id="salary"></div></strong></td>
</tr>

<tr style="vertical-align: top">
<td width="10%"><strong>Month : </strong></td>
	    <td>
		
		<select class="form-control" required name="salary_month1" onchange="location = this.options[this.selectedIndex].value;"  id="salary_month" onchange="checkmonth();" style="width:250px;">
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
         </select>	
		
		</td>
		<td ><strong>Financial Year : </strong></td>
		<td>
		<select class="form-control" required name="payyear" id="payyear" style="width:250px;">
			<!--<option value='<?php echo $fy; ?>'><?php echo $financial_year; ?></option>-->
			<option value='2019'>2019</option>
			<option selected value='2020'>2020</option>
           </select>	
		</td>
  </tr>
  <?php
    $monthName = date("F", mktime(0, 0, 0, $salnewmonth, 10));
  ?>
  <tr>
   <td colspan="4" align="center">
   <?php
		if($currentmonth>3 && $currentyear>$fy )
		{
		   	echo'<button name="view" id="submit" value="view salary" class="button button2"><strong>View</strong></button>';
		}
		else
		{	
			if($salary>0)
		   {
			   
			   echo'<button name="view" id="submit" value="view salary" class="button button2"><strong>View</strong></button>';
			   if($_SESSION['prevelege1']=='admin')
			   {
			   echo'<button name="create" id="submit" value="create new salary"  class="button button2"><strong>Create Salary for '.$monthName.'</strong></button>';
			   }
		   }
		   else
		   {
			  if($_SESSION['prevelege1']=='admin')
			  {
			      echo'<button name="create" id="submit" value="create new salary"  class="button button2"><strong>Create Salary for '.$monthName.'</strong></button>';
			  }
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