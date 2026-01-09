<?php
include 'top.php';
include 'connections/mysqlconn.php';
@session_start();
$arrears_id=$_REQUEST['rid'];
$monthform=$_REQUEST['monthf'];
$emp_code=$_REQUEST['emp_code'];
$year=$_REQUEST['year'];
$old_da_rate=28;
$new_da_rate=31;
if(isset($_REQUEST['submit']))
{
$sqlll="select * from da_arrears where monthf='".$_GET['newmonth']."' and year='".$year."' and emp_code='".$emp_code."'";
@$res11=mysqli_query($conn,$sqlll);
$rowcount=mysqli_num_rows($res11);

if($rowcount=='0')
{
$sql="select * from da_arrears where arrears_id='".$arrears_id."' and monthfrom='".$monthform."' and year='".$year."' and emp_code='".$emp_code."'";
@$res=mysqli_query($conn,$sql);
$result=mysqli_fetch_assoc($res);
$s="insert into da_arrears set ";
    $s.="monthf='".$_GET['newmonth']."',";
	$s.="year='".$result['year']."',";
	$s.="emp_code='".$result['emp_code']."',";
	$s.="bp='".$result['bp']."',";
	$s.="npa='".$result['npa']."',";
	$s.="da_drawn_old='".$result['da_drawn_old']."',";
	$s.="da_due_new='".$result['da_due_new']."',";
	$s.="due_ta='".$result['due_ta']."',";
	$s.="drawn_ta='".$result['drawn_ta']."',";
	$s.="ta_diffrance='".$result['ta_diffrance']."',";
	$s.="due_hta='".$result['due_hta']."',";
	$s.="drawn_hta='".$result['drawn_hta']."',";
	$s.="icmrempass='".$result['icmrempass']."',";
	$s.="income_tax='".$result['income_tax']."',";
	$s.="educess='".$result['educess']."',";
	$s.="heducess='".$result['heducess']."',";
	$s.="gpf_sub='".$result['gpf_sub']."',";
	$s.="cpf_sub='".$result['cpf_sub']."',";
	$s.="monthfrom='".$result['monthfrom']."',";
	$s.="monthto='".$result['monthto']."',";
	$s.="added_date='".$result['added_date']."',";
	$s.="da_diffrance='".$result['da_diffrance']."',";
	$s.="billcat='".$result['billcat']."',";
	$s.="ta='".$result['ta']."',";
	$s.="emp_nps='".$result['emp_nps']."',";
	$s.="emp_nps_share='".$result['emp_nps_share']."',";
	$s.="emp_nps_ded='".$result['emp_nps_ded']."',";
	$s.="emp_nps_share_ded='".$result['emp_nps_share_ded']."',";
	$s.="nps='".$result['nps']."'";
    $s."</br>";
	
		
	if(mysqli_query($conn, $s))
	{
		$sql="select * from da_arrear_calculator where monthfrom='".$monthform."' and year='".$year."' and emp_code='".$emp_code."'";
		@$res=mysqli_query($conn,$sql);
		$result1=mysqli_fetch_assoc($res);
		$ss="insert into da_arrear_calculator set ";
		$ss.="month='".$_GET['newmonth']."',";
		$ss.="year='".$result1['year']."',";
		$ss.="emp_code='".$result1['emp_code']."',";
		$ss.="old_da_rate='".$old_da_rate."',";
		$ss.="new_da_rate='".$new_da_rate."',";
		$ss.="bp='".$result1['bp']."',";
		$ss.="npa='".$result1['npa']."',";
		$ss.="old_da='".$result1['old_da']."',";
		$ss.="new_da='".$result1['new_da']."',";
		$ss.="total_salary='".$result1['total_salary']."',";
		$ss.="due_ta='".$result1['due_ta']."',";
		$ss.="drawn_ta='".$result1['drawn_ta']."',";
		$ss.="ta_diffrance='".$result1['ta_diffrance']."',";
		$ss.="due_hta='".$result1['due_hta']."',";
		$ss.="drawn_hta='".$result1['drawn_hta']."',";
		$ss.="icmrempass='".$result1['icmrempass']."',";
		$ss.="income_tax='".$result1['income_tax']."',";
		$ss.="educess='".$result1['educess']."',";
		$ss.="heducess='".$result1['heducess']."',";
		$ss.="gpf_sub='".$result1['gpf_sub']."',";
		$ss.="cpf_sub='".$result1['cpf_sub']."',";
		$ss.="monthfrom='".$result1['monthfrom']."',";
		$ss.="monthto='".$result1['monthto']."',";
		$ss.="da_diffrance='".$result1['da_diffrance']."',";
		$ss.="billcat='".$result1['billcat']."',";
		$ss.="ta='".$result1['ta']."',";
		$ss.="nps='".$result1['nps']."',";
		$ss.="emp_nps='".$result1['emp_nps']."',";
		$ss.="emp_nps_share='".$result1['emp_nps_share']."',";
		$ss.="emp_nps_ded='".$result1['emp_nps_ded']."',";
		$ss.="emp_nps_share_ded='".$result1['emp_nps_share_ded']."',";
		$ss.="status='".$result1['status']."'";
		$ss."</br>";

				mysqli_query($conn, $ss);
				
				
				echo'<script>window.location.href="da_arrears_paybill_category_wise.php?mf='.$result1['month'].'&mt='.$result1['monthto'].'&billcat='.$result1['billcat'].'&year='.$_GET['year'].'"</script>';
	}
}
else
{
	
	echo'<script>alert("Month allready exits");window.location.href="add_da_arrears.php?rid='.$_GET['rid'].'&monthf='.$_GET['monthf'].'&year='.$_GET['year'].'&emp_code='.$_GET['emp_code'].'&newmonth='.$_GET['newmonth'].'&page=1"</script>';
		
}
	
}
?>
<html>
	<head>

	</head>
	
	<body>
<br>
	
<p style="text-align:center">
<a style="text-decoration: none !important; font-size: 14px; color: #000;" href="da_arrears_paybill.php"><input type="button" name="edit" value="Back"/></a></p>
	<br>
	<?php


?>						
	
		<table align="center"  border="1" bgcolor="#bedf9e">

			
		<tr>
	
	
				<form name="add_da_arrears" action="add_da_arrears.php" method="GET">
				<input type="hidden" name="rid" value="<?php echo $_GET['rid'];?>">
				<input type="hidden" name="monthf" value="<?php echo $_GET['monthf'];?>">
				<input type="hidden" name="year" value="<?php echo $_GET['year'];?>">
				<input type="hidden" name="emp_code" value="<?php echo $_GET['emp_code'];?>">
				<input type="hidden" name="page" value="1">
				<tr>
				    <td>Month</td>
					<td>
					<select name="newmonth">
					<?php
					for($i=7; $i<=10; $i++)
					{
						if($i==$_GET['newmonth'])
						{
							$sel='selected';
						}
						else{
							$sel='';
						}
					$monthf = date("F", mktime(0, 0, 0, $i, 10));
					echo'<option value='.$i.' '.$sel.'>'.$monthf.'</option>';
					}
					?>
					</select>
					</td>
				
					<td align="center" colspan="6"><input type="submit" name="submit" value="Submit"></td>
					
				</tr>
				
			   </form>
		
							
		</table>
		
		
				


	</body>
<html>

