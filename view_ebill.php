<?php
include 'connections/mysqlconn.php';
@session_start();
@$sqlquery="select * from institute_list where institute_id='".$_SESSION['institute_id']."'";
@$rss=mysqli_query($conn,$sqlquery);
@$institute=mysqli_fetch_assoc($rss);
$paymonth=$_REQUEST['ded_month'];
$payyear=$_REQUEST['ded_year'];
$bcat=$_REQUEST['billcat'];
$dbname = "salary_".$_SESSION['tablename']."";
$monthNum = $paymonth;
$monthName = date("F", mktime(0, 0, 0, $monthNum, 10));

$sqlquery="select * from $dbname where paymonth='".$paymonth."' and payyear='".$payyear."' and BILLCAT='".$bcat."' and ebill_uid!=''";
$rsss=mysqli_query($conn,$sqlquery);
@$roww=mysqli_num_rows($rsss);
$ebilluid=mysqli_fetch_array($rsss);

?>
<html>
<head>

<title>Monthly Paybill</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>


</head>

<body style="margin: 0px; padding: 0px; font-family: 'Trebuchet MS',verdana;">

<table border="0" width="100%" cellpadding="3" cellspacing="0">
	<tr align="center">
	<td align="center" colspan="2"  style="font-weight:bold; font-size:20px;">Expenditure Bill</td>
	</tr>
	<tr>
	<td align="center" colspan="2">
	<strong>INDIAN COUNCIL OF MEDICAL RESEARCH</strong><br>
		<span style="font-size="9px">Financial Year : 2019-2020</span>
	</td>
	</tr>
	<tr>
	<td align="right">&nbsp;
		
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
	$sqlquery="select * from $dbname where paymonth='".$paymonth."' and payyear='".$payyear."' and BILLCAT='".$bcat."' and ebill_uid!=''";
	//$sqlquery="select * from $dbname where paymonth='".$paymonth."' and BILLCAT='".$bcat."'";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);
	if(@$roww==0)
	{
?>

<button onClick="window.print()">Print  ebill</button>



<button><a href="create_salary_ebill.php?paymonth=<?php echo $paymonth; ?>&payyear=<?php echo $payyear; ?>&billcat=<?php echo $bcat; ?>">Create ebill</a></button>
	<?php } ?>
</td>
</tr>


  
<tr>
<td width="80%" valign="top" bgcolor="#fff">
<div id="result_ebill"></div>
<div id="divToPrint">

<table border="1" align="center" width="95%" cellpadding="3" cellspacing="0">

			<thead>

				<tr Style="text-align:left">
				    <th><strong>S.no</strong></th>
				    <?php 
				    if($ebilluid['ebill_uid']!="")
				    {
				    	?>
				    	<th><strong>eBill UID</strong></th>
				    	<?php
				    }
				     ?>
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
			<script type="text/javascript">
				function create_ebill()
				{
					
					var vendorcode = [];
					var accountholdername = []; 
					var account_number = []; 
					var ifsc_code = []; 
					var bankvalid = []; 
					var employee_name = []; 
					var compcode = [];
					var gross_salary = []; 
					var alldudection = []; 
					var net_salary = [];
					var paymonth="<?php echo $_REQUEST['ded_month'];?>";
					var ded_year="<?php echo $_REQUEST['ded_year'];?>";
					
					$('.vendorcode').each(function(){
					vendorcode.push($(this).text());
				});
				$('.employee_name').each(function(){
					employee_name.push($(this).text());
				});
				$('.accountholdername').each(function(){
					accountholdername.push($(this).text());
				});
					$('.account_number').each(function(){
					account_number.push($(this).text());
				});
					$('.ifsc_code').each(function(){
					ifsc_code.push($(this).text());
				});
					$('.gross_salary').each(function(){
					gross_salary.push($(this).text());
				});
					$('.alldudection').each(function(){
					alldudection.push($(this).text());
				});
					$('.net_salary').each(function(){
					net_salary.push($(this).text());
				});
	
			
if(confirm('Are you sure want to create eBill?'))
	{
	 $.ajax({
				type:'POST',
				url:'http://10.1.60.142/ebill2019/salary_sync.php',
				data: {'vendorcode':vendorcode, 'accountholdername':accountholdername, 'account_number':account_number, 'employee_name':employee_name, 'ifsc_code':ifsc_code, 'gross_salary':gross_salary, 'alldudection':alldudection, 'net_salary':net_salary, 'paymonth':paymonth, 'ded_year':ded_year},
				success:function(html)
				{
					$('#result_ebill').html(html);
				
				
					/* var ebill_uid_update = document.getElementById("result_ebill").innerHTML;
					alert(ebill_uid_update);
					var billcat = "<?php echo $_GET['billcat'];?>";
					var ded_month = "<?php echo  $_GET['ded_month'];?>";
					var ded_year = "<?php echo  $_GET['ded_year'];?>";
				
					if(ebill_uid_update)
					{
					
						$.ajax({
							type:'POST',
							url:'ebill_uid_update.php',
							data:{'ebill_uid_update':ebill_uid_update, 'billcat':billcat, 'ded_month':ded_month, 'ded_year':ded_year},
							success:function(html)
							{
							$('#result_ebill').html(html);
							}
							
						});
						
					} 
					*/
					
				}
			});
			
			
		}
	else
	{
		return false;
	}

				}
			</script>
			<?php
			$i=1;
	$sqlquery="select * from $dbname where paymonth='".$paymonth."' and BILLCAT='".$bcat."'";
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
							 <?php 
				    if($ebilluid['ebill_uid']!="")
				    {
				    	?>
				    	<td><?php echo $ebilluid['ebill_uid']; ?></td>
				    	<?php
				    }
				     ?>
							<td class="vendorcode"><?php echo $employee['vendorcode']?></td>
							<td class="accountholdername"><?php echo $employee['accountholdername']?></td>
							<td class="account_number"><?php echo $employee['account_number']?></td>
							<td class="ifsc_code"><?php echo $employee['ifsc_code']?></td>
							<td class="bankvalid">Success In Bank</td>
							<td class="employee_name"><?php echo $employee['employee_name']?></td>
							<td class="compcode">3.01</td>	
							<td>1</td>
							<td class="gross_salary"><?php echo $salary['gross_salary']?></td>
							<td class="alldudection"><?php echo $salary['alldudection']?></td>
							<td class="net_salary"><?php echo $salary['net_salary']?></td>
					      </tr>

	<?php
	$i++;
	}
	
	?>															
			<tr Style="text-align:left">
				<td align="right" colspan="10"><strong>Total</strong></td>
			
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

	</div>

</body>

<html>