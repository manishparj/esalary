<?php
include 'connections/mysqlconn.php';
@session_start();
@$sqlquery="select * from institute_list where institute_id='".$_SESSION['institute_id']."'";
@$rss=mysqli_query($conn,$sqlquery);
@$institute=mysqli_fetch_assoc($rss);
$monthfrom=$_REQUEST['salary_month_form'];
$monthto=$_REQUEST['salary_month_to'];
$payyear=$_REQUEST['ded_year'];
$bcat=$_REQUEST['billcat'];
$dbname = "salary_".@$_SESSION['tablename']."";
$monthNum = $paymonth;
$monthName = date("F", mktime(0, 0, 0, $monthNum, 10));
$dbname = "salary_".@$_SESSION['tablename']."";


    $sqlqueryy="select count(*) as cnt from $dbname where paymonth='".$paymonth."' and payyear='".$payyear."' and BILLCAT='".$bcat."' and verify=0";
	$rssss=mysqli_query($conn,$sqlqueryy);
	@$verify=mysqli_fetch_assoc($rssss);
	if($verify['cnt']>0)
	{
		$final='Draft';
	}
	else
	{
		$final='Final';
	}
	
header("content-type: application/xls");
header("content-Disposition: attachment; filename=download.xls");
?>
<html>
<head>

<style> 

<style type="text/css" media="print">
@page
{
size: landscape;
margin: 1cm;
}

table tbody tr td {
  font-size: 20px;
}
</style>



</head>

<body style="margin: 0px; padding: 0px; font-family: 'Trebuchet MS',verdana;">


<table width="100%" border="1" align="left" cellspacing="0"  class="search-table">



			<thead>
				<?php $j=4; for($i=$monthfrom; $i<=$monthto; $i++) { $j+=2; }?>
			<tr>
			
			<td align="center" colspan="<?php echo $j; ?>"><strong>Income Text Quarterly Statement</strong></td>
			</tr>
			
			<tr>
			<td colspan="4"></td>
			<?php  for($i=$monthfrom; $i<=$monthto; $i++) {
				$monthName = date("F", mktime(0, 0, 0, $i, 10));	
			?>
			<td colspan="2" Style="text-align:center"><?php echo $monthName; ?>(<?php echo $payyear; ?>)</td>
			<?php } ?>
			</tr>
				<tr Style="text-align:left">
				    <th>S.No</th>
					<th>E Code</th>
				    <th>Name</th>
					<th>Pan Card No</th>
					<?php 
					for($i=$monthfrom; $i<=$monthto; $i++)
					{
						
					?>
					<th>Amount</th>
					<th>Tax</th>
					<?php } ?>
				</tr>
			</thead>
			<tbody>
			
			<?php
			$gross_salary='';
	        $income_tax='';
	$sqlquery="select * from employee_details where emp_verified='1'";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);
	$i=1;
	while(@$employee=mysqli_fetch_assoc($rsss))
	{	
	?>
				<?php
							$sqlquery1="select * from $dbname where e_code='".$employee['emp_code']."' and paymonth BETWEEN '".$monthfrom."' AND '".$monthto."';";
							$rsss1=mysqli_query($conn,$sqlquery1);
							@$roww1=mysqli_num_rows($rsss1);
							if($roww1>0)
							{
				?>
							
							<tr  Style="text-align:left">
							<td><?php echo $i?></td>
							<td><?php echo $employee['emp_code']?></td>
							<td><?php echo $employee['employee_name']?></td>
							<td><?php echo $employee['pannumber']?></td>
						
							<?php while(@$salaryy=mysqli_fetch_assoc($rsss1)) 
							{ 
					    	@$gross_salary+=$salaryy['gross_salary'];
							@$income_tax+=$salaryy['income_tax'];
						    ?>
							<td style="text-align:right"><?php echo $salaryy['gross_salary']?></td>
							<td style="text-align:right"><?php echo $salaryy['income_tax'] + $salaryy['edu_cess'] + $salaryy['hedu_cess']; ?></td>
							<?php } }  ?>
							
						
					
							
							
					      </tr>

	<?php
	$i++;
	}
	?>			

			<tr Style="text-align:left; display:none">
				<td align="right" colspan="4">Total</td>
				<?php 
					for($i=$monthfrom; $i<=$monthto; $i++)
					{
						
					?>
				<td><strong><?php echo $gross_salary; ?> </strong></td>
				<td><strong><?php echo $income_tax; ?> </strong></td>
				<?php } ?>
			
				</tr>	
							
								
									
				
				
			</tbody>
			
		</table>
		

</body>

<html>