<?php
include 'connections/mysqlconn.php';
@session_start();


@$sqlquery="select * from institute_list where institute_id='".$_SESSION['institute_id']."'";
@$rss=mysqli_query($conn,$sqlquery);
@$institute=mysqli_fetch_assoc($rss);
$month_from=$_REQUEST['mf'];
$month_to=$_REQUEST['mt'];
$year=$_REQUEST['year'];
$billcat=$_REQUEST['billcat'];
@$dbname = "salary_".$_SESSION['fy']."";
@$monthNum_from = $month_from;
@$monthNum_to = $month_to;
@$monthName_from = date("F", mktime(0, 0, 0, $monthNum_from, 10));
@$monthName_to = date("F", mktime(0, 0, 0, $monthNum_to, 10));

$daarrears='';
						$da_drawn='';
						$da_due='';
						$taarrears='';
						$ta_drawn='';
						$ta_due='';
						$htaarrears='';
						$hta_drawn='';
						$hta_due='';
						$totalarrears='';
						$icmrempass='';
						$itax='';
						$educess='';
						$heducess='';
						$gpf_sub='';
						$cpf_sub='';
						$empasso='';
						
$sql="select * from da_arrears where monthf  between '".$month_from."' and '".$month_to."' and year='".$year."' and billcat='".$billcat."'";
	@$rss=mysqli_query($conn,$sql);
							while($arrears=mysqli_fetch_assoc($rss))
							{
								@$daarrears+=$arrears['da_diffrance'];
								@$da_drawn+=$arrears['da_drawn_old'];
								@$da_due+=$arrears['da_due_new'];
								@$taarrears+=$arrears['ta_diffrance'];
								@$ta_drawn+=$arrears['drawn_ta'];
								@$ta_due+=$arrears['due_ta'];
								@$htaarrears+=$arrears['hta_diffrance'];
								@$hta_drawn+=$arrears['drawn_hta'];
								@$hta_due+=$arrears['due_hta'];
								@$icmrempass+=$arrears['icmrempass'];
								@$itax+=$arrears['income_tax'];
								@$educess+=$arrears['educess'];
								@$heducess+=$arrears['heducess'];
								@$gpf_sub+=$arrears['gpf_sub'];
								@$cpf_sub+=$arrears['cpf_sub'];
								@$empasso+=$arrears['nps'];
								
							
								
								@$emp_nps_share+=$arrears['emp_nps_share'];
								
								@$monthName = date("F", mktime(0, 0, 0, $arrears['monthf'], 10));
									 if(@$arrears['da_due_new']!='0')
									 {
										  @$da_arrears = $arrears['ta_diffrance']+$arrears['da_diffrance']+$arrears['hta_diffrance'];
										  @$totalarrears += $arrears['ta_diffrance']+$arrears['da_diffrance']+$arrears['hta_diffrance'];
										  @$totalded= $arrears['icmrempass']+$arrears['income_tax']+$arrears['educess']
										  +$arrears['heducess']+$arrears['gpf_sub']+$arrears['cpf_sub'];

										  @$netarrear= $da_arrears - $totalded;
									}
							}
							
							


$sqlquery="select * from da_arrears where monthf  between '".$month_from."' and '".$month_to."' and year='".$year."' and billcat='".$billcat."'";
$rsss=mysqli_query($conn,$sqlquery);
@$nos_cheque_payment=0;
@$net_cheque_payment=0;
while(@$salaryyy=mysqli_fetch_assoc($rsss))
	{
		$rss=mysqli_query($conn,"select * from employee_details where emp_code=".$salaryyy['emp_code']);
							$row11=mysqli_fetch_assoc($rss);
							if($row11['payment_by']=='PPA')
							{
								$net_cheque_payment+=($salaryyy['da_diffrance']+$salaryyy['ta_diffrance'])-$salaryyy['nps'];
							}
							else
							{
								$nos_cheque_payment+=($salaryyy['da_diffrance']+$salaryyy['ta_diffrance'])-$salaryyy['nps'];
							}
		
	}	

?>


<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">




<title>Monthly Paybill</title>
<style> 

<style type="text/css" media="print">
@page
{
size: landscape;
margin: 2cm;
}
table tbody tr td 
{
  font-size: 25px;
}
</style>
 <script>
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
	 <style>
.deductions {
    font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
    border-collapse: collapse;
    width: 80%;
}

.deductions td, #deductions th {
    border: 1px solid #ddd;
    padding: 8px;
}

.deductions tr:nth-child(odd){background-color: #f2f2f2;}

.deductions tr:hover {background-color: #ddd;}

.deductions th {
    padding-top: 12px;
    padding-bottom: 12px;
    text-align: left;
    background-color: #4CAF50;
    color: white;
}
</style>
</head>

<body>
<br>
<p align="center">
<strong>Bill Category</strong>
<select onChange="location = this.options[this.selectedIndex].value;" name="billcat" id="billcat">
	<option>Select Bill Category</option>
	<?php
	//$sqlquery="select * from bill_category where del1='0'";
	$sqlquery="select * from bill_category where  del1='0' and bill_category in ('14','15','16','17','22','24','25','26')";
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
		echo'<option value="da_arrear_forwarding_letter_view.php?mf='.$_REQUEST['mf'].'&mt='.$_REQUEST['mt'].'&billcat='.$billcat['bill_category'].'&year='.$_REQUEST['year'].'" '.$sel.'>'.$billcat['bill_category'].'</option>';
	}
			
			$netamount1_2 = $taarrears+$emp_nps_share+$daarrears;
			$totded_recovery = round($empasso)+round($emp_nps_share)+$cpf_sub ;
								
			
	?>
	
	
</select>

<button onClick="PrintDiv();">Print Forwarding</button>

<a href="da_arrears_paybill.php"><button>Back</button></a>
<a href = 'da_arrear_forwarding_letter_viewdown.php?mf=<? echo $_REQUEST["mf"]?>&mt=<? echo $_REQUEST["mt"]?>&billcat=<? echo $_REQUEST["billcat"]?>&year=<? echo $_REQUEST["year"]?>'><i class="fa fa-file-word-o" style="font-size:36px"></i></a>
<p>
<br><br>

<div id="divToPrint">
<table align="center" width="70%" style="height:10%;" border="1" class="deductions">

<tr>
<td colspan="2" align="center"><?php echo $institute['institute_full_name']?><br>PAY BILL CENTRAL(DA Arrears Paybill, Pau Bill Category <?php echo $_GET['billcat']?> Bill <?php echo $_GET['billcat']?>)<br> TR-<?php echo $_GET['billcat']?> See Rule(26) Bill Date <?php echo date('d')?>/<?php echo $_GET['mf'];?>/2021 <br> GAR 13(Outer) See Rule 66(1)<br>Abstract of Claims / Other Particulars for <?php echo $monthName_from?>, <?php echo $_REQUEST['year']?> Bill No: 2021-2022</td>
</tr>

<tr>
	<td style="text-align:center">Description</td>
	<td style="text-align:center">Amount(Rs.)</td>
</tr>
<tr>
	     
		    <tr>
				<td>Salaries(Basic Pay)</td>
				<td align="right"><?php echo 0;?></td>
			</tr>
			
			<tr>
				<td>Dearness Allowance</td>
					<td align="right"><?php echo round($daarrears);?></td>
			</tr>
			
			<tr>
				<td>DA on TA</td>
				<td align="right"><?php echo $taarrears;?></td>
			</tr>
			
			
			<tr>
				<td>NPS employer share</td>
				<td align="right"><?php echo $emp_nps_share;?></td>
			</tr>
			
			
			<tr>
				<td>I Grand Total</td>
					<td align="right"><?php echo $taarrears+$emp_nps_share+$daarrears //@$_SESSION['tot_da'] ;?></td>
			</tr>
			
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(-)Festival Addvance</td>
					<td align="right"></td>
			</tr>
			
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(-)Pay & Allowance Recovery</td>
					<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(-)Unspent LTC Advance</td>
					<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(-)Unspent Ta Advance</td>
					<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(-)Staff Car Expenditure</td>
					<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(-)Natural Calamity Advance</td>
					<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(-)Warm Clothing Advance</td>
					<td align="right"></td>
			</tr>
			<tr>
				<td>Total:</td>
					<td align="right"><?php echo  ($taarrears+$emp_nps_share+$daarrears); //@$_SESSION['tot_da'];?></td>
			</tr>
			<tr>
				<td>(a)Less/deductions/Recoveries Adjustable to Pay and Accounts Officers as per details in the margin(a)</td>
					<td align="right"><?php echo round($empasso)+round($emp_nps_share)+$cpf_sub;?></td>
			</tr>
			<tr>
				<td>(b)Less/deductions/Recoveries Adjustable to other Accounts Offices</td>
					<td align="right"></td>
			</tr>
			<tr>
				<td>8658 Suspense Accounts</td>
					<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Pay and Accounts office Suspense</td>
					<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Transactions adjustable with</td>
					<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;1. A.G.</td>
					<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;2. P.A.O.</td>
					<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;3. LIC</td>
					<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;4. PM RELF</td>
					<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total</td>
					<td align="right"></td>
			</tr>
			<tr>
				<td>(C)Deduct - Undisbursed Ammount</td>
					<td align="right"></td>
			</tr>
			<tr>
				<td>(Please see instruction No.5)</td>
					<td align="right"></td>
			</tr>
			<tr>
				<td>II Total Deductions/Recoveries</td>
					<td align="right"><?php echo round($empasso)+round($emp_nps_share)+$cpf_sub ;?></td>
			</tr>
			<tr>
			<?php
			
				//echo $empasso;
				//			die;
								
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
			@$rettxt=$ones[$num-$num%10];
			@$rettxt.=" ".$ones[$num%10];
		}
	
	return $rettxt;
	}

	$netammt= $daarrears+$taarrears;
	$netammount = $netammt - $empasso;
	
	//$netamount1_2 = $taarrears+$emp_nps_share+$daarrears-$cpf_sub;
?>
				<td>III Net Ammount (I-II) required for Payment</td>
					<td align="right"><?php echo ($netamount1_2)-$totded_recovery+$htaarrears;//@$_SESSION['tot_da'];?>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(1) Cheque in favour of Officers</td>
					<td align="right"><?php echo round($nos_cheque_payment)-$cpf_sub; ?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(2) Cheque in favour of Bank(Without ECS)<br>(As Per List Enclosed)</td>
					<td align="right"><?php echo ($taarrears+$emp_nps_share+$daarrears+$htaarrears) - round($nos_cheque_payment) - round($empasso)-$emp_nps_share; ?></td>
			</tr>
			<tr>
		
		
		
		
		
		
			<?php $netammount = ($taarrears+$emp_nps_share+$daarrears+$htaarrears) - (round($empasso)+round($emp_nps_share))-$cpf_sub	;
			?>
            <td colspan="3"><strong> <?php echo "Rs.".$netammount;?>/-(<?php echo numToText1("$netammount"); ?>)</strong></td>
		
			</tr>
			
			
			
		
			
		
				
</tr>			



</table>
<br>
				<br>
				
					<table width="95%" align="center">
	
	<tr>
	<td style="padding-left:3%">
	<br>
	Prepared By :  DA Arrears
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
<br><br>

<p style="text-align:center"><button onClick="dedPrintDiv();">Print Forwarding</button></p>

<div id="deddivToPrint">
<table align="center" width="70%" style="height:10%;" border="1" class="deductions">

<tr>
<td colspan="2" align="center"><?php echo $institute['institute_full_name']?><br>PAY BILL CENTRAL(DA Arrears Paybill, Pau Bill Category <?php echo $_GET['billcat']?> Bill <?php echo $_GET['billcat']?>)<br>Deducation / Recoveries Adjustable in the Books of PAO :- </td>
</tr>
<?php $tot_ded=0; ?>

<tr>
	<td><strong>Description</strong></td>
	<td><strong>Amount(Rs.)</strong></td>
</tr>
<tr align="center">
	    
		   

			<tr>
				<td>(0021) Taxes On Income Other Than Corporation Tax Changed</td>
				<td align="right"></td>
			</tr>
			
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Income Tax</td>
				<td align="right"></td>
			</tr>
			
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Educational Cess</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Higher Education Cess</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>(0036) EHS</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>(0037) GSLI/ICMR Emp Ass</td>
				<td align="right"></td>
			</tr>
			
			<tr>
				<td>(0038) Income Tax New</td>
				<td align="right"></td>
			</tr>
			
			<tr>
				<td>(0039) Tax</td>
				<td align="right"></td>
			</tr>
			
			<tr>
				<td>(0040) EHS</td>
				<td align="right"></td>
			</tr>
			
			<tr>
				<td>(0049) GL</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;House Buliding Interest</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Scooter Interest</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Cycle Interest</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Computer Interest</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Car Interest</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Fan Interest</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;festival Interest</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;General Provident Fund Interest</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>(0075) Miscellaneous Recoveries</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Miscellaneous</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Offcial Recoveries</td>
				<td align="right"></td>
			</tr>
			
			<tr>
				<td>(00210)CGHS Contributions</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;CGHS</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;CGHS(MANUAL)</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>(00216)Housing</td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Licence Fee</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>(00235)CGEIS(Old)</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;CGEIS(Old Scheme)</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>(2071)Employee Tier-I Cobtribution</td>
				<td align="right"></td>
			</tr>

			
		
		<tr>
				<td>(7610)Loan To Government Servants, etc.</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;House Buliding Advance</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Scooter Advance</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Cycle Advance</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Computer Advance</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Car Advance</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Fan Advance</td>
				<td align="right"></td>
			</tr>
				
			<tr>
				<td>(8005)State Provident Fund</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;CPF Subsciption</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;CPF Advance</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>(8009)GPF(Others)</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;GPF Subsciption</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;GPF Advance</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>(8011)CGEGIS</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;CGEGIS</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Postal Life Insurance</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;GIS</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>(8342)Other Deposits</td>
				<td align="right"></td>
			</tr>
			
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Contribution CPF</td>
				<td align="right"><?php echo $cpf_sub ;?></td>
			</tr>
			
			
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Govt Contribution Under Tier 1</td>
				<td align="right"><?php echo $emp_nps_share //$empasso+$cpf_sub;?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;EMP Pension Cont(Tier 1)</td>
				<td align="right"><?php echo $empasso ;?></td>
			</tr>
			</tr>
			<tr>
				<td><span style="padding-left:5%;"><strong>Total</strong></span></td>
				<td align="right"><strong><?php echo $empasso+round($emp_nps_share)+$cpf_sub ;?></strong></td>
			</tr>
			</table>
			</td>
			</tr>
			
			
		
</table>

<br>
<br>
<table border="0" align="center" width="70%" style="height:10%;" >

		<tr>
<td colspan="2">
<ol type="a">
Certified that I have satisfied myself that, 
<li>The amounts claimed in the bill are actually due to the persons concerned and the conditions attached to the payment of various allowances have been duly complied with in all cases.</li>
<li>The claims have been made against sanctioned posts (Details of cases, if any, where claims have been made in anticipation of sanctions may be mentioned ) and wherever necessary, sanction of competent authority have been obtained as regards to grant of increment, crossing of efficiency bar fixation of pay, grant of leave, etc. and that those events, have been properly noted in the related service book.</li>
<li>The particulars of the various deductions / recoveries have been fully noted in attached schedules and the total shown in these schedules agree with those given in the bill.</li>
<li>All emoluments included in bills drawn 1 month / 2 months / 3 months previous to this date with the exception of these details in the bill have been disbursed to the proper persons and that their acquaintances have been taken and filed in my office with receipt
Stamps duly cancelled for very payment in excess of Rs. 20/-</li>
<li>All persons whose names are omitted from, but whose pay has been drawn in this bill have
Actually been employed during the month, that full details of the emoluments drawn for them working up to the total included in this bill have been duly shown in the Pay Bill Register and that the emoluments are according to the rules and orders.</li>
<li>Certified that all the necessary entries have been made in relevant pages of Pay bill Register.</li>
<li> Certified that no arrears of Pay and allowances was drawn earlier in any shape.</li>
</ol>
</td>
</tr>
<tr style="border-color:#fff">
<td width="100%" colspan="2">&nbsp;&nbsp;&nbsp;
Station :
</td>
</tr> 
<tr>
<td width="70%">&nbsp;&nbsp;&nbsp;
Date :  <?php echo date('d-m-Y');?>
</td>

<td width="30%">
Signature	
</td>
</tr> 
<tr>
<td width="70%">
&nbsp;&nbsp;&nbsp;
DATE :
</td>
<td width="30%">
Designation of Drawing Officer


</td>

</tr> 

</table>



<br>
<br>
<table border="0" align="center" width="70%" >
<tr>
<td align="center" colspan="5"><strong>For Use in Pay and Accounts Office<strong></td>
</tr>
<tr>
<td align="center" height="5" colspan="5">&nbsp;</td>
</tr>
<tr>
<td align="left" colspan="5">I. Certified that the classifications of both payments and recoveries have been checked and corrections made, where necessary.</td>
</tr>
<tr>
<td align="center" height="5" colspan="5">&nbsp;</td>
</tr>
<tr>
<td align="center" colspan="5" >J.A.O &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; P.A.O</td>
</tr>
<tr>
<td align="center" height="100" colspan="5">&nbsp;</td>
</tr>
<tr>
<td align="center" colspan="5">S.O. (Bill & cash / DDO / COA)</td>
</tr>
<tr>
<td align="left" colspan="5">II. PAY ORDER<br><br>Cheque No. and Date to be indicated<br>After delivery<br><br>
PAY Rs.<strong> <?php echo round($netammount) ;?>/-(<?php echo numToText1("$netammount"); ?>)</strong><br><br>
No...............(DDO by designaion / vide details given in the bill) by ....................Cheque / Bank Draft<br><br>at.........................<br>
<br>
III. &nbsp;&nbsp;&nbsp; Post check of vouchers received from cheque drawing DDOs. &nbsp;&nbsp;&nbsp;&nbsp; Pay and Accounts Officer/FAO<br><br>
Admitted Rs.......................<br><br>
Objected Rs....................... &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Post-check &nbsp;&nbsp;&nbsp;&nbsp;Pre-checked vouchers of <br><br>
(with brief reasons)
 <br><br> <br><br> <br><br>
 &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; J.A.O.  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; P.A.O.  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; J.A.O.  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; P.A.O. &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; <br>
 <br>
 <br> <br>
 <br> <br>
 <br>
  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Sign DH  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Sigh DDO&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Printed On:
</td>
</tr>











</table>
</div>



</body>

<html>
<?php
function convert_number_to_words($number) 
{
    $hyphen      = '-';
    $conjunction = ' and ';
    $separator   = ', ';
    $negative    = 'negative ';
    $decimal     = ' point ';
    $dictionary  = array(
        0                   => 'zero',
        1                   => 'one',
        2                   => 'two',
        3                   => 'three',
        4                   => 'four',
        5                   => 'five',
        6                   => 'six',
        7                   => 'seven',
        8                   => 'eight',
        9                   => 'nine',
        10                  => 'ten',
        11                  => 'eleven',
        12                  => 'twelve',
        13                  => 'thirteen',
        14                  => 'fourteen',
        15                  => 'fifteen',
        16                  => 'sixteen',
        17                  => 'seventeen',
        18                  => 'eighteen',
        19                  => 'nineteen',
        20                  => 'twenty',
        30                  => 'thirty',
        40                  => 'fourty',
        50                  => 'fifty',
        60                  => 'sixty',
        70                  => 'seventy',
        80                  => 'eighty',
        90                  => 'ninety',
        100                 => 'hundred',
        1000                => 'thousand',
        1000000             => 'million',
        1000000000          => 'billion',
        1000000000000       => 'trillion',
        1000000000000000    => 'quadrillion',
        1000000000000000000 => 'quintillion'
    );
    if (!is_numeric($number)) {
        return false;
    }
    if (($number >= 0 && (int) $number < 0) || (int) $number < 0 - PHP_INT_MAX) {
        // overflow
        trigger_error(
            'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
            E_USER_WARNING
        );
        return false;
    }
    if ($number < 0) {
        return $negative . convert_number_to_words(abs($number));
    }
    $string = $fraction = null;
    if (strpos($number, '.') !== false) {
        list($number, $fraction) = explode('.', $number);
    }
    switch (true) {
        case $number < 21:
            $string = $dictionary[$number];
            break;
        case $number < 100:
            $tens   = ((int) ($number / 10)) * 10;
            $units  = $number % 10;
            $string = $dictionary[$tens];
            if ($units) {
                $string .= $hyphen . $dictionary[$units];
            }
            break;
        case $number < 1000:
            $hundreds  = $number / 100;
            $remainder = $number % 100;
            $string = $dictionary[$hundreds] . ' ' . $dictionary[100];
            if ($remainder) {
                $string .= $conjunction . convert_number_to_words($remainder);
            }
            break;
        default:
            $baseUnit = pow(1000, floor(log($number, 1000)));
            $numBaseUnits = (int) ($number / $baseUnit);
            $remainder = $number % $baseUnit;
            $string = convert_number_to_words($numBaseUnits) . ' ' . $dictionary[$baseUnit];
            if ($remainder) {
                $string .= $remainder < 100 ? $conjunction : $separator;
                $string .= convert_number_to_words($remainder);
            }
            break;
    }
    if (null !== $fraction && is_numeric($fraction)) {
        $string .= $decimal;
        $words = array();
        foreach (str_split((string) $fraction) as $number) {
            $words[] = $dictionary[$number];
        }
        $string .= implode(' ', $words);
    }
    return $string;
}
?>
