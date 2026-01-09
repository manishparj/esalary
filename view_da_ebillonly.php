<?php
include 'connections/mysqlconn.php';
@session_start();
@$sqlquery="select * from institute_list where institute_id='".$_SESSION['institute_id']."'";
@$rss=mysqli_query($conn,$sqlquery);
@$institute=mysqli_fetch_assoc($rss);
$paymonth=$_REQUEST['ded_month'];
$payyear=$_REQUEST['ded_year'];
$bcat=$_REQUEST['billcat'];

//$dbname = "salary_".$_SESSION['tablename']."";
$dbname = "da_arrears";

$monthNum = $paymonth;
$monthName = date("F", mktime(0, 0, 0, $monthNum, 10));
echo $sqlquery="select * from $dbname where paymonth='".$paymonth."' and  payyear='".$payyear."' and BILLCAT='".$bcat."' and ebill_uid!=''";
$rsss=mysqli_query($conn,$sqlquery);
@$roww=mysqli_num_rows($rsss);
$ebilluid=mysqli_fetch_array($rsss);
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
	


</head>

<body style="margin: 0px; padding: 0px; font-family: 'Trebuchet MS',verdana;">

<table border="0" width="100%" cellpadding="3" cellspacing="0">
	<tr align="center">
	<td align="center" colspan="2"  style="font-weight:bold; font-size:20px;">Expenditure Bill</td>
	</tr>
	<tr>
	<td align="center" colspan="2">
	<strong>INDIAN COUNCIL OF MEDICAL RESEARCH</strong><br>
		<span style="font-size="9px">Financial Year : <?php echo $_SESSION['financialyear']; ?></span>
	</td>
	</tr>
	<tr>
	<td align="right">
	&nbsp;	
	</td>
	<?php
	if(@$roww>0)
	{
		echo'<td align="right">
	         <strong>eBill No.: '.$ebilluid['ebill_uid'].'</strong>
	         </td>';
	}
	else{
		
	}
	?>

	</tr>
</table>

<table width="100%" style="height: 50%;" cellpadding="10" cellspacing="0" border="0">

<script>
function myFunction() {
    window.print();
}
</script>
<tr>
<td style="text-align:center">
<a href="create_ebill.php"><button>Back</button></a>

<?php
	$sqlquery="select * from $dbname where paymonth='".$paymonth."' and  payyear='".$payyear."' and BILLCAT='".$bcat."' and ebill_uid!=''";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);
	if(@$roww!=0)
	{
?>

<button onclick="window.print()">Print  ebill</button>
	<?php } ?>
</tr>


  
<tr>
<td width="80%" valign="top" bgcolor="#fff">

<div id="divToPrint">

<table border="1" align="center" width="95%" cellpadding="3" cellspacing="0">

			<thead>

				<tr Style="text-align:left">
				    <th><strong>S.no</strong></th>
					<th><strong>Vendor Code</strong></th>
				    <th><strong>Account Holdername</strong></th>
					<th><strong>Account No</strong></th>
					<th><strong>IFSC</strong></th>
					<th><strong>Bank Validation</strong></th>
					<th><strong>Beneficiery</strong></th>
					<th><strong>Component</strong></th>
					<th><strong>Head Name</strong></th>
					<th><strong>Gross</strong></th>
					<th><strong>Deduction</strong></th>
					<th><strong>Net Amount</strong></th>
				</tr>
			
			<tbody>
			
			<?php
			$i=1;
	//$sqlquery="select * from $dbname where paymonth='".$paymonth."' and  payyear='".$payyear."' and BILLCAT='".$bcat."'";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);
	$Gross='';
	$Deduction='';
	$netamount='';
	while(@$salary=mysqli_fetch_assoc($rsss))
	{
		
		@$Gross+=$salary['gross_salary'];
		@$Deduction+=$salary['alldudection'];
		@$netamount+=$salary['net_salary'];
		
		$sqlemployee = "select * from employee_details where emp_code='".$salary['e_code']."'";
		$result=mysqli_query($conn,$sqlemployee);
		$employee=mysqli_fetch_array($result);
		
		
		
		
	?>
			
							<tr  Style="text-align:left; font-size:17px;">
							<td><?php echo $i; ?></td>
							<td><?php echo $employee['vendorcode']?></td>
							<td><?php echo $employee['accountholdername']?></td>
							<td><?php echo $employee['account_number']?></td>
							<td><?php echo $employee['ifsc_code']?></td>
							<td>Success In Bank</td>
							<td><?php echo $employee['employee_name']?></td>
							<td>3.01</td>	
							<td>1</td>
							<td><?php echo $salary['gross_salary']?></td>
							<td><?php echo $salary['alldudection']?></td>
							<td><?php echo $salary['net_salary']?></td>
					      </tr>

	<?php
	$i++;
	}
	
	?>															
			<tr Style="text-align:left">
				<td align="right" colspan="9"><strong>Total</strong></td>
			
				<td><strong><?php echo $Gross; ?> </strong></td>
				<td><strong><?php echo $Deduction;?> </strong></td>
				<td><strong><?php echo $netamount;?> </strong></td>
				</tr>					
								
									
						
					
				
			</tbody>
			
		</table>

</td>

</tr>
</table>
<table width="95%" align="center">
	<tr>
	<td style="padding-left:3%" align="right">
	<strong>Rs.  <?php echo numToText1($netamount); ?></strong>
	</td>
	</tr>
	<tr>
	<td style="padding-left:3%">
	<br><br>
	Prepared By : Salary
	<br>
	Dated: <?php echo date('Y-m-d'); ?>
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
	<br><br><br>
	Second Checked By : ..........................................<br><br>
	Administrative Officer
	</td>
	</tr>

	</table>
		</div>
	
<?php
function numToText1($n)
{
$n1=$n%100;
$n2=($n%1000-$n%100)/100;
$n3=($n%100000-$n%1000)/1000;
$n4=($n%10000000-$n%100000)/100000;
$n5=($n%1000000000-$n%10000000)/10000000;

$s="";
if ($n5>0) $s.=numToText($n5)." Crores ";
if ($n4>0) $s.=numToText($n4)." Lakhs ";
if ($n3>0) $s.=numToText($n3)." Thousand ";
if ($n2>0) $s.=numToText($n2)." Hundred ";
if ($n1>0) $s.=numToText($n1);
$s.=" Only";

return $s;
}

	function numToText($num)
	{
	$ones = array(1 => "One",2 => "Two",3 => "Three",4 => "Four",5 => "Five",6 => "Six",7 => "Seven",8 => "Eight",9 => "Nine",10 => "Ten",11 => "Eleven",12 => "Twelve",13 => "Thirteen",14 => "Fourteen",15 => "Fifteen",16 => "Sixteen",17 => "Seventeen",18 => "Eighteen",19 => "Nineteen",20 => "Twenty",30 => "Thirty",40 => "Forty",50 => "Fifty",60 => "Sixty",70 => "Seventy",80 => "Eighty",90 => "Ninety");
	
	$rettxt="";
	
		if ($num<20)
		$rettxt=$ones[$num];
		else
		{
			$rettxt=$ones[$num-$num%10];
			@$rettxt.=" ".$ones[$num%10];
		}
	
	return $rettxt;
	}
?>

	

</body>

<html>