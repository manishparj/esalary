<?php
include 'top.php';
include 'connections/mysqlconn.php';

?>
<script type="text/JavaScript">
<!--
function MM_jumpMenu1(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;

//-->
</script>
<?php
$lastmonth=date('n'); 
@$dbname = "salary_".$_SESSION['tablename']."";
@$salary_id =$_GET["salary_id"];
@$e_code =$_GET["e_code"];
@$s= "select * from $dbname where salary_id='$salary_id' and e_code='$e_code'";
@$rs=mysqli_query($conn,$s);
@$row1=mysqli_fetch_assoc($rs);
?>
<?php
if(isset($_POST['update']))
{
	$s="update $dbname set ";
    $s.="verify='".$_POST['verify']."'";
	$s.="where e_code='".$_POST['e_code']."'";
	$s.=" and salary_id=".$_POST['salary_id'];
    $s."</br>";
		if(mysqli_query($conn, $s))
		{
		?>
			<script>  alert('Status Change Successfully') </script>
			<script>  window.location.href = "view_salary_verify.php?billcat=<?php echo $_POST['billcat'];?>"; </script>
			<?php
		}
		else
		{
			echo "Some Error";
		}
}
?>






          <!-------------------------------------------- Start Basic Details----------- ------------->

<table  height="250px" width="1000px" bgcolor="#e6ffcc"   border="1" align="center">
<form action="#" method="post" id="form1">
	<tr>
	<td colspan="2">Change Salary Status</td>
	</tr>
	<tr>
	<td>Employee Code</td>
	<td><?php echo $row1['e_code'];?></td>
	</tr>
	<tr>
	<td>Employee Name</td>
	<td><?php echo $row1['e_name'];?></td>
	</tr>
	<tr>
	<td>Desgination</td>
	<td><?php echo $row1['e_designation'];?></td>
	</tr>
	<tr>
	<td>Gross Amount</td>
	<td><?php echo $row1['gross_salary'];?></td>
	</tr>
	<tr>
	<td>Total Deduction</td>
    <td><?php echo $row1['alldudection'];?></td>
	</tr>
	<tr>
	<td>Net Amount</td>
     <td><?php echo $row1['net_salary'];?></td>
	</tr>
	<tr>
	<td>Verify</td>
	<input type="hidden" name="salary_id" value="<?php echo $salary_id;?>">
	<input type="hidden" name="e_code" value="<?php echo $e_code;?>">
	<input type="hidden" name="billcat" value="<?php echo $_GET['billcat'];?>">
	<td>
	<select required name="verify" id="verify">
	<option selected disabled>Change Status</option>
	<option <?php if($row1['verify']=='1') echo 'selected'  ?>  value="1">Verify</option>
	<option <?php if($row1['verify']=='0') echo 'selected'  ?> value="0">Unverified</option>
	</select>
	</td>
	</tr>
	<tr>
	<td colspan="2">
	<input type="submit" name="update" value="Update"/>
	<a style="text-decoration: none !important; font-size: 14px; color: #000;"  href="view_salary_verify.php"><input type='button'  value='Cancel'></a>
	</td>
	</tr>
	
</form>
</table>






