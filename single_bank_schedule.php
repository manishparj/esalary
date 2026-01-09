<?php
include 'connections/mysqlconn.php';
session_start();
@$sqlquery="select * from institute_list where institute_id='".$_SESSION['institute_id']."'";
@$rss=mysqli_query($conn,$sqlquery);
@$institute=mysqli_fetch_assoc($rss);
$paymonth=$_SESSION['paymonth'];
$payyear=$_SESSION['payyear'];
$bcat=$_SESSION['billcat'];
$dbname = "salary_".$_SESSION['tablename']."";
$monthNum = $paymonth;
$monthName = date("F", mktime(0, 0, 0, $monthNum, 10));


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
	
$case = $_SESSION['case']	
	

?>
<html>
<head>

<title>Bank Schedule</title>
<style> 

<style type="text/css" media="print">
@page
{
size: landscape;
margin: 2cm;
}
</style>
 <script type="text/javascript">     
        function PrintDiv() {    
           var divToPrint = document.getElementById('divToPrint');
           var popupWin = window.open('', '_blank', 'width=300,height=300');
           popupWin.document.open();
           popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
            popupWin.document.close();
                }
     </script>
	 <script type="text/javascript">     
        function PrintDivv() {    
           var divToPrint = document.getElementById('dedPrintDiv');
           var popupWin = window.open('', '_blank', 'width=300,height=300');
           popupWin.document.open();
           popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
            popupWin.document.close();
                }
     </script>
<style type="text/css" media="print">
@page
{
size: landscape;
margin: 2cm;
}


</style>
<style>
table tbody thead tr td th {
  font-size: 50px;
}
</style>

</head>

<body style="font-family: 'Trebuchet MS',verdana;">

<table  width="100%" style="height: 50%;" cellpadding="10" cellspacing="0" border="0">

<script>
function myFunction() {
    window.print();
}
</script>
<tr>
<td style="text-align:center">
	<?php if($final=='Final') { ?>
<button onclick="PrintDiv();">Print Bank Schedule</button>
<?php } ?>

<a href="create_salary_bill_single_employee.php?salary_month=<?php echo $paymonth; ?>&billcat=<?php echo $bcat; ?>"><button>Back</button></a>
</td>
</tr>
  
<tr>
<td width="80%" valign="top" bgcolor="#fff">

<div id="divToPrint">

<table width="100%" height="72" border="1" align="left" cellspacing="0"  class="search-table">



			<thead>
			<tr>
<td colspan="15" bgcolor="#fff" align="center"><?php echo $institute['institute_full_name']?><br><?php echo $institute['address1']?><br><strong> Employees taking Salary through Bank For the Month: <?php echo $monthName;?> <?php echo $payyear;?> <br>Bill Category: <?php echo $bcat;?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  &nbsp;&nbsp;&nbsp; (<?php echo $final;?>)</strong></td>
</tr>

			<tr>
			<td align="center" colspan="20"><strong>Employee Salary Bill</strong></td>
			</tr>
				<tr Style="text-align:left">
				    <th>S.No</th>
					<th>E Code</th>
				    <th>Name</th>
					<th>Account No</th>
					<th>Net Pay</th>
				</tr>
			</thead>
			<tbody>
			
			<?php
			$i=1;
		$tot='0';
	foreach($case as $value)
	{		
		$sqlquery="select * from $dbname, employee_details where $dbname.e_code= employee_details.emp_code and paymonth='".$paymonth."' and payyear='".$payyear."' and payment_by='PPA' and $dbname.e_code='".$value."'";
		$rsss=mysqli_query($conn,$sqlquery);
		@$roww=mysqli_num_rows($rsss);
		
		while(@$salary=mysqli_fetch_assoc($rsss))
		{
			$tot+=$salary['net_salary'];
		
	?>
			
							<tr  Style="text-align:left">
							<td><?php echo $i?></td>
							<td><?php echo $salary['e_code']?></td>
							<td><?php echo $salary['e_name']?></td>
							<td><?php echo $salary['account_number']?></td>
							<td><?php echo $salary['net_salary']?></td>
							
					      </tr>

	<?php
	$i++;
	}
	}
	
	?>															
							
								
									
				<tr Style="text-align:left">
				<td align="right" colspan="4">Total</td>
				<td><strong><?php echo $tot;?> </strong></td>
				</tr>			
					
				
			</tbody>
			
		</table>
		
		<br>
<br>
<table width="95%" align="center">
	
	<tr>
	<td style="padding-left:3%">
	<br>
	Prepared By : Salary
	<br>
	Dated: <?php echo date('m-d-Y')?>
	</td>
	</tr>
		<tr>
	<td style="padding-left:3%">
	<br><br>
	Checked By : ..........................................<br><br>
	Section Officer / Division Head
	</td>
	</tr>
	<tr>
	<td style="padding-left:3%">
	<br><br>
	Second Checked By : ..........................................<br><br>
	DDO
	</td>
	</tr>

	</table>
	</div>

</td>


</tr>

<?php
	$i=1;
	$tot='0';
	foreach($case as $value)
	{
	$sqlquery="select * from $dbname, employee_details where $dbname.e_code= employee_details.emp_code and paymonth='".$paymonth."' and payyear='".$payyear."' and payment_by='Cheque' and $dbname.e_code='".$value."'";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);
	}
	if($roww>0)
	{
		
?>
<tr>

<td width="80%" valign="top" bgcolor="#fff">
<?php if($final=='Final') { ?>
<button onclick="PrintDivv();">Print Bank Schedule with Cheque</button>
<?php } ?>

<div id="dedPrintDiv">

<table width="100%" height="72" border="1" align="left" cellspacing="0"  class="search-table">



			<thead>
			<tr>
<td colspan="15" bgcolor="#fff" align="center"><?php echo $institute['institute_full_name']?><br><?php echo $institute['address1']?><br><strong> Employees taking Salary through the cheque For the Month: <?php echo $monthName;?> <?php echo $payyear;?> <br>Bill Category: <?php echo $bcat;?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  &nbsp;&nbsp;&nbsp; (<?php echo $final;?>)</strong></td>
</tr>

			<tr>
			<td align="center" colspan="20"><strong>Employee Salary Bill</strong></td>
			</tr>
				<tr Style="text-align:left">
				    <th>S.No</th>
					<th>E Code</th>
				    <th>Name</th>
					<th>Account No</th>
					<th>Net Pay</th>
				</tr>
			</thead>
			<tbody>
			
	<?php
		$i=1;
	   $tot='0';
		foreach($case as $value)
		{
	$sqlquery="select * from $dbname, employee_details where $dbname.e_code= employee_details.emp_code and paymonth='".$paymonth."' and payyear='".$payyear."' and payment_by='Cheque' and $dbname.e_code='".$value."'";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);
	
	while(@$salary=mysqli_fetch_assoc($rsss))
	{
		
		
	
		$tot+=$salary['net_salary'];
		
		
	?>
			
							<tr  Style="text-align:left">
							<td><?php echo $i?></td>
							<td><?php echo $salary['e_code']?></td>
							<td><?php echo $salary['e_name']?></td>
							<td><?php echo $salary['account_number']?></td>
							<td><?php echo $salary['net_salary']?></td>
							
					      </tr>

	<?php
	$i++;
	}
		}	
	
	?>															
							
									
				<tr Style="text-align:left">
				<td align="right" colspan="4">Total</td>
				<td><strong><?php echo $tot;?> </strong></td>
				</tr>			
					
				
			</tbody>
			
		</table>
</td>


</tr>
</table>
<br>
<br>
<table width="95%" align="center">
	
	<tr>
	<td style="padding-left:3%">
	<br>
	Prepared By : Salary
	<br>
	Dated: <?php echo date('m-d-Y')?>
	</td>
	</tr>
		<tr>
	<td style="padding-left:3%">
	<br><br>
	Checked By : ..........................................<br><br>
	Section Officer / Division Head
	</td>
	</tr>
	<tr>
	<td style="padding-left:3%">
	<br><br>
	Second Checked By : ..........................................<br><br>
	DDO
	</td>
	</tr>

	</table>
		</div>
	<?php
	}
	?>
	
</body>

<html>