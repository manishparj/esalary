<?php
include 'connections/mysqlconn.php';
@session_start();
$monthfrom=$_GET['mf'];
$monthto=$_GET['mto'];
$year=$_GET['year'];
$billcat=$_GET['billcat'];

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


		<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.3.2/jquery.min.js"></script>
	<SCRIPT language="javascript">
$(function(){

	// add multiple select / deselect functionality
	$("#selectall").click(function () {
		  $('.case').attr('checked', thihis.checked);
	});

	// if all checkbox are selected, check the selectall checkbox
	// and viceversa
	$(".case").click(function(){

		if($(".case").length == $(".case:checked").length) {
			$("#selectall").attr("checked", "checked");
		} else {
			$("#selectall").removeAttr("checked");
		}

	});
});
</SCRIPT>


</head>

<body style="margin: 0px; padding: 0px; font-family: 'Trebuchet MS',verdana;">
<br><br><br>
<p style="text-align:center">
<strong>Bill Category</strong>
<select onchange="location = this.options[this.selectedIndex].value;" name="billcat" id="billcat">
	<option selected disabled>Select Bill Category</option>
	<?php
	echo $sqlquery="select DISTINCT billcat as bill_category from da_arrears where monthf between ".$monthfrom." and ".$monthto." and year=".$year." order by billcat asc";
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
echo'<option value="view_da_ebill.php?billcat='.$billcat['bill_category'].'&mf='.$monthfrom.'&mto='.$monthto.'&year='.$year.'" '.$sel.'>'.$billcat['bill_category'].'</option>';
	}
	?>
	
	
</select>
</p>

<a href="create_ebill.php"><button>Back</button></a>
<button onClick="window.print()">Print  ebill</button>
<div id="divToPrint">
<table border="0" width="100%" cellpadding="3" cellspacing="0">
	<tr align="center">
	<td align="center" colspan="2"  style="font-weight:bold; font-size:20px;">Expenditure Bill</td>
	</tr>
	<tr>
	<td align="center" colspan="2">
	<strong>INDIAN COUNCIL OF MEDICAL RESEARCH</strong><br>
		<span style="font-size="9px">Financial Year : 2021-2022</span>
	</td>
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
<form name="newley_added_employee" method="POST" action="#">





<a href="create_da_arrears_ebill.php?monthfrom=<?php echo $monthfrom?>&monthto=<?php echo $monthto; ?>&billcat=<?php echo $_GET['billcat'];?>&year=<?php echo $year; ?>">Create ebill</a>

</td>
</tr>


  
<tr>
<td width="80%" valign="top" bgcolor="#fff">
<div id="result_ebill"></div>
<div id="divToPrint">
<form name="newley_added_employee" method="POST" action="#">
<table border="1" align="center" width="95%" cellpadding="3" cellspacing="0">

			<thead>

				<tr Style="text-align:left">
				    <th><strong>S.no</strong></th>
					<th><strong>Ebill Uid</strong></th> 
				    <th><strong>Emp Code</strong></th> 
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
			$totar=''; 
			$totar1='';
				@$da_due='';
				@$da_drawn='';
				@$da_diffrance='';
				@$ta_diffrance='';
				@$totalarrears='';
				@$netpayable='';
				@$totalgross='';
				$totgross=0;
				$totnet=0;
				$totded=0;
			$i=1;
	//$sqlquery="select * from da_arrears where paymonth='".$paymonth."' and BILLCAT='".$bcat."'";
	//$sqlquery="select sum(da_due_new) as da_due_new, sum(da_drawn_old) as da_drawn_old , sum(da_diffrance) as da_diffrance,emp_code from da_arrears where monthf  between '".$monthfrom."' and '".$monthto."' and year='".$year."' and billcat='".$_GET['billcat']."' GROUP BY emp_code order by cast(emp_code as unsigned)";
	//$sqlquery="select sum(da_due_new) as da_due_new, sum(da_drawn_old) as da_drawn_old , sum(da_diffrance) as da_diffrance,sum(ta_diffrance) as ta_diffrance, sum(hta_diffrance) as hta_diffrance,sum(nps) as nps,emp_code from da_arrears where monthf  between '".$monthfrom."' and '".$monthto."' and year='".$year."' and billcat='".$_GET['billcat']."' GROUP BY emp_code order by cast(emp_code as unsigned)";
	
	
	$sqlquery="select sum(emp_nps) as emp_nps, sum(da_due_new) as da_due_new, sum(da_drawn_old) as da_drawn_old , sum(da_diffrance) as da_diffrance,sum(ta_diffrance) as ta_diffrance, sum(hta_diffrance) as hta_diffrance,sum(nps) as nps, sum(cpf_sub) as cpf_sub, sum(emp_nps_share) as emp_nps_share,emp_code from da_arrears where monthf  between '".$monthfrom."' and '".$monthto."' and year='".$year."' and billcat='".$_GET['billcat']."' GROUP BY emp_code order by emp_code";
	

	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);
	$Gross='';
	$Deduction='';
	$netamount='';
	$npstotal='';
	while(@$arrears=mysqli_fetch_assoc($rsss))
	{
		$rs=mysqli_query($conn,"select * from employee_details where emp_code=".$arrears['emp_code']);
		$employee=mysqli_fetch_assoc($rs);
		
		$sqlnew="SELECT DISTINCT ebill_uid  as ebill_uid  FROM `da_arrears` where monthf  between '".$monthfrom."' and '".$monthto."' and year='".$year."' and billcat='".$_GET['billcat']."'";
		$rsnew=mysqli_query($conn,$sqlnew);
		$ebilluid=mysqli_fetch_assoc($rsnew);
		
		
						
					
			@$da_diffrance+=$arrears['da_diffrance'];
			@$ta_diffrance+=$arrears['ta_diffrance'];
			@$da_drawn+=$arrears['da_drawn_old'];
			@$da_due+=$arrears['da_due_new'];
			@$nps+=$arrears['nps'];

			
			
			@$totalarrears = ($arrears['ta_diffrance']+$arrears['da_diffrance']+$arrears['hta_diffrance']+$arrears['emp_nps']);
			@$total_deduction = ($arrears['cpf_sub']+$arrears['emp_nps_share']+$arrears['nps']);
			@$netarrears = ($totalarrears-$total_deduction);
			
			@$npstotal +=$arrears['nps'];
			@$totalgross = $arrears['ta_diffrance']+$arrears['da_diffrance']+$arrears['hta_diffrance'];
			@$npstotal +=$arrears['nps'];
			@$emp_nps_sharetotal +=$arrears['emp_nps_share'];
			
			$totgross=$totgross+$totalarrears;
			$totded=$totded+$total_deduction;
			$totnet=$totnet+$netarrears;


	?>
			
							<tr  Style="text-align:left; font-size:17px;">
							<td><?php echo $i; ?></td>
							<td><?php echo $ebilluid['ebill_uid']; ?></td>
							<td><?php echo $arrears['emp_code']; ?></td> 
							<td class="vendorcode"><?php echo $employee['vendorcode']?></td>
							<td class="accountholdername"><?php echo $employee['accountholdername']?></td>
							<td class="account_number"><?php echo $employee['account_number']?></td>
							<td class="ifsc_code"><?php echo $employee['ifsc_code']?></td>
							<td class="bankvalid">Success In Bank</td>
							<td class="employee_name"><?php echo $employee['employee_name']?></td>
							<td class="compcode">3.01</td>	
							<td>1</td>
							<td align="right"><?php echo round($totalarrears) ;?></td> 
							<td class="alldudection"><?php echo $total_deduction ;?></td>
							<td align="right"><?php echo  round($netarrears) ;?></td> 
					      </tr>

	<?php
	//$totar = $totar + round($totalarrears);
	//$totar1 = $totar1 + round($totalgross);
	
		
	$i++;
	}
	?>															
			<tr Style="text-align:left">
				<td align="right" colspan="11"><strong>Total</strong></td>
			
				<td align="right"><strong><?php echo $totgross; ?> </strong></td>
				<td><strong><?php echo  round($totded) ;?></strong></td>
				<td align="right"><strong><?php echo $totnet;?> </strong></td>
				</tr>					
								
									
						
					
				
			</tbody>
			
		</table>

</td>

</tr>
</table>
<table width="95%" align="center">
	<tr>
	<td style="padding-left:3%" align="right">
	<strong>Rs.  <?php echo numToText1($totar); ?></strong>
	</td>
	</tr>
	<tr>
	<td style="padding-left:3%">
	<br><br>
	Prepared By : DA Arrears Ebill
	<br>
	Dated: <?php echo  date('Y-m-d'); ?>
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
	</div>

</body>

<html>