<?php
session_start();
include 'connections/mysqlconn.php';
@$dbname = "salary_".$_SESSION['tablename']."";

if(isset($_POST['submitt']))
{
	$month_from=$_REQUEST['paymonthfrom'];
     $month_to=$_REQUEST['paymonthto'];
      $year=$_REQUEST['payyear'];
	  @$monthName_from = date("F", mktime(0, 0, 0, $month_from, 10));
@$monthName_to = date("F", mktime(0, 0, 0, $month_to, 10));
	//$sql = "SELECT * FROM da_arrears LEFT JOIN employee_details ON da_arrears.emp_code = employee_details.emp_code where paymonth='$month' and payyear = '$year' order by $dbname.BILLCAT";
	$sql="select sum(da_due_new) as da_due_new, sum(da_drawn_old) as da_drawn_old , sum(da_diffrance) as da_diffrance,sum(ta_diffrance) as ta_diffrance, sum(hta_diffrance) as hta_diffrance,sum(nps) as nps, emp_code, billcat from da_arrears where monthf  between '".$month_from."' and '".$month_to."' and year='".$year."'  GROUP BY emp_code,billcat order by billcat,emp_code";
	$result = mysqli_query($conn, $sql);
	if(mysqli_num_rows($result)>0)
	{
		header("content-type: application/xls");
		header("content-Disposition: attachment; filename=download.xls");
		?>
		<table border = "1">
	<tr>
	<td>Paybill Number</td>
	<td>Employee Code</td>
	<td>Receiving Party Code</td>
	<td>Receiving Party Name</td>
	<td>A/c Holder Name</td>
	<td>Transaction Code</td>
	<td>Transaction Key</td>
	<td>Component Code</td>
	<td>Expense Type</td>
	<td>Total Arrears</td>
	<td>Remarks</td>
	<td>Action Type</td>
	<td>Account Number</td>
	<td>Payment Method</td>
	<td>NarrationForPassBook</td>
	<td>Total Arrears Deductions</td>
	<td>Net Payable</td>
	</tr>
	<?php
	$grossamount = 0;
	$TotalDeduction = 0;
	$netPayble =0;
	$grossamount2 = 0;
	$TotalDeduction2 = 0;
	$netPayble2 =0;
	while($row = mysqli_fetch_array($result))
	{
		$rs=mysqli_query($conn,"select * from employee_details where emp_code=".$row['emp_code']);
		$row1=mysqli_fetch_assoc($rs);
		
		
		
		$grossamount2 = $row['ta_diffrance']+$row['da_diffrance']+$row['hta_diffrance'];
		$TotalDeduction2 =  $row["nps"];
		@$netPayble2 = ($row['ta_diffrance']+$row['da_diffrance']+$row['hta_diffrance'])-$row['nps'];
		
	    $grossamount += $row['ta_diffrance']+$row['da_diffrance']+$row['hta_diffrance']+$row['nps'];
		$TotalDeduction +=$row["nps"];
	?>
		<tr style="font-weight:bold;">
		<td> <?php echo $row["billcat"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td> <?php echo $row1["vendorcode"]; ?></td>
		<td> <?php echo $row1["employee_name"]; ?></td>
		<td> <?php echo $row1["accountholdername"]; ?></td>
		<td>DA Arrears</td>
		<td></td>
		<td>1.03.01</td>
		<td>R</td>
		<td> <?php echo round($grossamount2); ?></td>
		<td></td>
		<td>A</td>
		<td><?php echo "'".$row1["account_number"]; ?></td>
		<td>A</td>
		<td>Arrears <?php echo $monthName_from; ?> To <?php echo $monthName_to; ?></td>
		<td> <?php echo round($TotalDeduction2); ?></td>
		<td><?php echo round($netPayble2); ?></td>
		</tr>
		
		<?php
		if($row["nps"]!='0')
		{
			?>
			<tr>
		<td><?php echo $row["billcat"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td><?php echo $row1["vendorcode"]; ?></td>
		<td><?php echo $row1["employee_name"]; ?></td>
		<td> <?php echo $row1["accountholdername"]; ?></td>
		<td>NPS</td>
		<td></td>
		<td></td>
		<td></td>
		<td><?php echo round($TotalDeduction2); ?></td>
		<td></td>
		<td></td>
		<td><?php echo "'".$row1["account_number"]; ?></td>
		<td></td>
		<td>Arrears <?php echo $monthName_from; ?> To <?php echo $monthName_to; ?></td>
		<td></td>
		<td></td>
		</tr>
			<?php
		}
		else
		{
		}
		?>
		
		<?php
		@$grossamount = round($grossamount);
		@$TotalDeduction = round($TotalDeduction) ;
		@$netPayble = $grossamount - $TotalDeduction;
	}
	?>
		<tr>
		<td >gross_salary Amount</td>
		<td colspan="9"><?php echo round($grossamount); ?></td>
		<td colspan="6"><?php echo round($TotalDeduction); ?></td>
		<td> <?php echo round($netPayble); ?></td>
		</tr>
		<?php
	}
}
?>