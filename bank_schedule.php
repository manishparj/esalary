<?php
include 'connections/mysqlconn.php';
@session_start();
@$sqlquery="select * from institute_list where institute_id='".$_SESSION['institute_id']."'";
@$rss=mysqli_query($conn,$sqlquery);
@$institute=mysqli_fetch_assoc($rss);
$paymonth=$_REQUEST['ded_month'];
$payyear=$_REQUEST['ded_year'];
$bcat=$_REQUEST['billcat'];
$dbname = "salary_".@$_SESSION['tablename']."";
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
	

?>
<html>
<head>

<title>Monthly Paybill</title>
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


</head>

<body style="margin: 0px; padding: 0px; font-family: 'Trebuchet MS',verdana;">

<table width="100%" style="height: 50%;" cellpadding="10" cellspacing="0" border="0">

<script>
function myFunction() {
    window.print();
}
</script>
<tr>
<td style="text-align:center">
<strong>Bill Category</strong>
<select onchange="location = this.options[this.selectedIndex].value;" name="billcat" id="billcat">
	<option  selected disabled>Select Bill Category</option>
	<?php
	$sqlquery="select DISTINCT BILLCAT as bill_category from $dbname  where paymonth='".$paymonth."' and payyear='".$payyear."' ";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);

	while(@$billcat=mysqli_fetch_assoc($rsss))
	{
		if($_GET['billcat']==$billcat['bill_category'])
		{
			$sel='selected';
		}
		else
		{
			$sel='';
		}
		echo'<option value="bank_schedule.php?ded_month='.$paymonth.'&billcat='.$billcat['bill_category'].'&ded_year='.$payyear.'" '.$sel.'>'.$billcat['bill_category'].'</option>';
		
		
			
	}
	?>
	
	
</select>
	<?php if($final=='Final') { ?>
<button onclick="PrintDiv();">Print Bank Schedule</button>
<?php } ?>

<a href="monthly_paybill.php"><button>Back</button></a>
</td>
</tr>


  
<tr>
<td width="80%" valign="top" bgcolor="#fff">

<div id="divToPrint">

<table width="100%" height="72" border="1" align="left" cellspacing="0"  class="search-table">



			<thead>
			<tr>
<td colspan="15" bgcolor="#fff" align="center"><?php echo $institute['institute_full_name']?><br><?php echo $institute['address1']?><br><strong> Employees taking Salary through Bank For the Month: <?php echo $monthName;?> <?php echo $payyear;?> <br>Bill Category: <?php echo $_REQUEST['billcat'];?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  &nbsp;&nbsp;&nbsp; (<?php echo $final;?>)</strong></td>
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
	$sqlquery="select * from $dbname, employee_details where $dbname.e_code= employee_details.emp_code and paymonth='".$paymonth."' and payyear='".$payyear."' and payment_by='PPA' and $dbname.BILLCAT='".$bcat."'";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);
	$i=1;
	$tot='0';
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
	
	?>															
							
								
									
				<tr Style="text-align:left">
				<td align="right" colspan="4">Total</td>
				<td><strong><?php echo $tot;?> </strong></td>
				</tr>			
					
				
			</tbody>
			
		</table>
	</div>

</td>


</tr>

<?php
	$sqlquery="select * from $dbname, employee_details where $dbname.e_code= employee_details.emp_code and paymonth='".$paymonth."' and payyear='".$payyear."' and payment_by='Cheque' and $dbname.BILLCAT='".$bcat."'";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);
	$i=1;
	$tot='0';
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
<td colspan="15" bgcolor="#fff" align="center"><?php echo $institute['institute_full_name']?><br><?php echo $institute['address1']?><br><strong> Employees taking Salary through the cheque For the Month: <?php echo $monthName;?> <?php echo $payyear;?> <br>Bill Category: <?php echo $_REQUEST['billcat'];?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  &nbsp;&nbsp;&nbsp; (<?php echo $final;?>)</strong></td>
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
	$sqlquery="select * from $dbname, employee_details where $dbname.e_code= employee_details.emp_code and paymonth='".$paymonth."' and payyear='".$payyear."' and payment_by='Cheque' and $dbname.BILLCAT='".$bcat."'";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);
	$i=1;
	$tot='0';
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
	
	?>															
							
								
									
				<tr Style="text-align:left">
				<td align="right" colspan="4">Total</td>
				<td><strong><?php echo $tot;?> </strong></td>
				</tr>			
					
				
			</tbody>
			
		</table>
	</div>

</td>


</tr>
	<?php
	}
	?>




</table>
</body>

<html>