<?php
include 'connections/mysqlconn.php';
@session_start();
@$sqlquery="select * from institute_list where institute_id='".$_SESSION['institute_id']."'";
@$rss=mysqli_query($conn,$sqlquery);
@$institute=mysqli_fetch_assoc($rss);
$paymonth=$_REQUEST['ded_month'];
$payyear=$_REQUEST['ded_year'];
$bcat=$_REQUEST['billcat'];
@$dbname = "salary_".$_SESSION['fy']."";
$monthNum = $paymonth;
$monthName = date("F", mktime(0, 0, 0, $monthNum, 10));


	$sqlqueryy="select count(*) as cnt from $dbname where paymonth='".$paymonth."' and BILLCAT='".$bcat."' and verify=0";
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

table tbody tr td {
  font-size: 22px;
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
        function dedPrintDiv() {    
           var divToPrint = document.getElementById('deddivToPrint');
           var popupWin = window.open('', '_blank', 'width=300,height=300');
           popupWin.document.open();
           popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
            popupWin.document.close();
                }
     </script>


</head>

<body style="margin: 0px; padding: 0px; font-family: 'Trebuchet MS',verdana;">

<table width="100%" style="height: 50%;" cellpadding="10" cellspacing="0" border="0">





  
<tr>
<td width="80%" valign="top" bgcolor="#fff">

<div id="divToPrint">

<table width="100%" height="72" border="1" align="left" cellspacing="0"  class="search-table">



			<thead>

			<tr>
			<td align="center" colspan="20"><strong>Employee Salary Bill</strong></td>
			</tr>
				<tr Style="text-align:left">
				    <th>Txn Type</th>
					<th>Account No</th>
				    <th>Bank Name</th>
					<th>Amt LCY</th>
				</tr>
			</thead>
			<tbody>
			
			<?php
	$sqlquery="select * from $dbname where paymonth='8' and payyear=2019";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);
	$i=1;
	
	while(@$salary=mysqli_fetch_assoc($rsss))
	{
		header("content-type: application/xls");
		header("content-Disposition: attachment; filename=download.xls");
		
		
			$sqlquery1="select * from employee_details where emp_code='".$salary['e_code']."'";
			$rsss1=mysqli_query($conn,$sqlquery1);
			$result1=mysqli_fetch_assoc($rsss1)
		
		
	?>
			
							<tr  Style="text-align:left">
							<td><?php echo $i?></td>
							<td><?php echo $result1['account_number']?></td>
							<td><?php echo $salary['e_name']?></td>
							<td><?php echo $salary['net_amount']?></td>
					      </tr>

	<?php
	$i++;
	}
	
	?>															
							
								
			
				
			</tbody>
			
		</table>
		
<br>
<br>
<br>
<br>
<br>

	</div>

</td>





</tr>





</table>

</body>

<html>