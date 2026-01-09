<?php
include 'top.php';
include 'connections/mysqlconn.php';
if ($_SESSION['uid']=='')
{

?>
<script>  window.location.href = "login.php"; </script>
<?php 
} 

if(@$_REQUEST['view']=='view increment')
{
	$salary_month=$_POST['salary_month1'];
	$payyear=$_POST['payyear'];
	$sqlquery="select * from emp_increament where add_year=".$payyear."";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);
		if($roww==0)
		{
			echo"<script>window.location='create_emp_increment.php?error=2&payyear=".$payyear."'</script>";
		}
		else
		{
		 echo"<script>window.location='view_increment.php?add_year=".$payyear."&billcat=999&verified=all'</script>";
		}

	}
if(@$_REQUEST['create']=='create new increment')
{
	
	$salary_month=$_POST['salary_month1'];
	$payyear=$_POST['payyear'];
	
$sqlquery="select * from emp_increament where add_year=".$payyear."";
$rsss=mysqli_query($conn,$sqlquery);
@$roww=mysqli_num_rows($rsss);
if($roww==0)
{
    echo"<script>window.location='increment_function.php?add_year=".$payyear."&billcat=999&verified=all'</script>";
}
else
{
  echo"<script>window.location='create_emp_increment.php?error=1&payyear=".$payyear."'</script>";
}
		

    echo"<script>window.location='function.php?add=create new salary&create_salary_month=".$salary_month."&payyear=".$payyear."'</script>";
}

//Start Show Error
$error='';
if(@$_GET['error']==1)
{
	$error= '<span style="color:red">'. $_GET['payyear'].' increment already created! </span>';
}
if(@$_GET['error']==2)
{
	$error= '<span style="color:red">'. $_GET['payyear'].' increment not created! </span>';
}
//End Show Error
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
<td colspan="4" align="center" ><strong>Create / View Employee Increment</strong></td>
</tr>
<tr>
<td colspan="4" align="center" id="salary"><strong><?php echo $error; ?></strong></td>
</tr>

<tr style="vertical-align: top">
<td width="10%"><strong>Month : </strong></td>
	    <td>
		
	
<select class="form-control"  name="salary_month1"   id="salary_month1"  style="width:250px;">
			  <option value="7">July</option>
			
         </select>			 
		 
		
		</td>
		<td ><strong>Year : </strong></td>
		<td>
		<select class="form-control" required name="payyear" id="payyear" style="width:250px;">
		   <?php
		   for($i=date('Y');$i>=2019; $i--)
		   {
			   echo'<option value='.$i.'>'.$i.'</option>';
		   }
		   ?>
           </select>	
		</td>
  </tr>
 
  <tr>
   <td colspan="4" align="center">
   <?php
   

		
		   	echo'<button name="view" id="submit" value="view increment" class="button button2"><strong>View</strong></button>';
			echo'<button name="create" id="submit" value="create new increment"  class="button button2"><strong>Create Increment for July</strong></button>';
	
			
   ?>

</td>
  </tr>
  
  
</table>
</form>
	</body>
		<script src="jquery.min.js"></script>
</html>	