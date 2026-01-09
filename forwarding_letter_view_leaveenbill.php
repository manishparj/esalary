<?php
error_reporting(0);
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

//*********************************	
$sqlquery="select * from  $dbname, employee_details  where $dbname.e_code= employee_details.emp_code and payment_by='cheque' and $dbname.BILLCAT='".$bcat."' and $dbname.paymonth='".$paymonth."' and $dbname.payyear='".$payyear."'";
echo "<br>";
$rsss=mysqli_query($conn,$sqlquery);
@$nos_cheque_payment=mysqli_num_rows($rsss);
$net_cheque_payment=0;
$str2="<br>";
while(@$salaryy=mysqli_fetch_assoc($rsss))
	{
		$net_cheque_payment+=$salaryy['net_salary'];
 		$str2.=$salaryy['e_code'].". ".$salaryy['e_name']." Net Salary going out : ".$salaryy['net_salary']."<br>";	
	}	
$str2.="<b> Total Net Salary going out : ".$net_cheque_payment."</b><br>";	
	

//*********************************	
//$sqlquery="select * from $dbname where paymonth='".$paymonth."' and BILLCAT='".$bcat."'";
$sqlquery="select * from  $dbname, employee_details  where $dbname.e_code= employee_details.emp_code and $dbname.BILLCAT='".$bcat."' and $dbname.paymonth='".$paymonth."' and $dbname.payyear='".$payyear."'";
$rsss=mysqli_query($conn,$sqlquery);
@$roww=mysqli_num_rows($rsss);
$bpsalary='0';
$da='0';
$lic='0';
$parecovery='0';
$Un_ltc_advance='0';
$Un_ta_advance='0';
$Staff_Car_Expenditure='0';
$pm_relf='0';
$nca='0';
$wca='0';

$incometax="0";
$hedu_cess="0";
$edu_cess="0";
$ehs='0';
$gsli='0';
$misc_ded='0';
$cghs='0';
$license_fee='0';
$nps='0';
$subs_gpf='0';
$subs_cpf='0';
$CGEGIS='0';
$hba_int='0';
$scooter_int='0';
$cycle_int='0';
$festival_int='0';
$computer_int='0';
$car_int='0';
$fan_int='0';
$gpf_int='0';
$hba_add='0';
$scooter_add='0';
$cycle_add='0';
$festival_add='0';
$computer_add='0';
$car_add='0';
$fan_add='0';
$gpf_add='0';
$pli='0';
$gcut='0';
$gross='0';
$ded='0';
$icmrempass='0';
$EAT='0';
$off_recovery='0';
$MONSBCATC='0';
		$ehs_out=0;
		$gsli_out=0;
		$misc_ded_out=0;
		$cghs_out=0;
	  //$license_fee_out=0;
		$nps_out=0;
		$subs_cpf_out=0;
		$subs_gpf_out=0;
		$CGEGIS_out=0;
		$lic_out=0;
		$icmrempass_out=0;
		$EAT_out=0;
		$tot_out=0;
$str1='';

while(@$salary=mysqli_fetch_assoc($rsss))
	{
		$bpsalary+=$salary['bp'];
		$da+=$salary['da'];
		$incometax+=$salary['income_tax'];
		$hedu_cess+=$salary['hedu_cess'];
		$edu_cess+=$salary['edu_cess'];
		if($salary['chk_ehs']=='0') $ehs+=$salary['EHS']; else {$ehs_out+=$salary['EHS']; $str1.=$salary['e_code'].". ".$salary['e_name']." EHS : ".$salary['EHS']."<br>";}
			if($salary['chk_gsli']=='0') $ehs+=$salary['GSLI']; else {$gsli_out+=$salary['GSLI']; $str1.=$salary['e_code'].". ".$salary['e_name']." GSLI : ".$salary['GSLI']."<br>";}
			if($salary['chk_cghs']=='0') $cghs+=$salary['CGHS']; else {$cghs_out+=$salary['CGHS']; $str1.=$salary['e_code'].". ".$salary['e_name']." CGHS : ".$salary['CGHS']."<br>";}
			$license_fee+=$salary['license_fee']; 
			if($salary['chk_nps']=='0') $nps+=$salary['nps']; else {$nps_out+=$salary['nps']; $str1.=$salary['e_code'].". ".$salary['e_name']." nps : ".$salary['nps']."<br>";}
			if($salary['chk_cpf']=='0') $subs_cpf+=$salary['subs_cpf']; else {$subs_cpf_out+=$salary['subs_cpf']; $str1.=$salary['e_code'].". ".$salary['e_name']." cpf : ".$salary['subs_cpf']."<br>";}
			if($salary['chk_gpf']=='0') $subs_gpf+=$salary['subs_gpf']; else {$subs_gpf_out+=$salary['subs_gpf']; $str1.=$salary['e_code'].". ".$salary['e_name']." gpf : ".$salary['subs_gpf']."<br>";}
			if($salary['chk_cgehis']=='0') $CGEGIS+=$salary['CGEGIS']; else {$CGEGIS_out+=$salary['CGEGIS']; $str1.=$salary['e_code'].". ".$salary['e_name']." CGEGIS : ".$salary['CGEGIS']."<br>";}
			if($salary['chk_lic']=='0') $lic+=$salary['lic']; else {$lic_out+=$salary['lic']; $str1.=$salary['e_code'].". ".$salary['e_name']." lic : ".$salary['lic']."<br>";}
			if($salary['chk_icmrpass']=='0') $icmrempass+=$salary['icmrempass']; else {$icmrempass_out+=$salary['icmrempass']; $str1.=$salary['e_code'].". ".$salary['e_name']." icmrempass : ".$salary['icmrempass']."<br>";}
			if($salary['chk_eat']=='0') $EAT+=$salary['EAT']; else {$EAT_out+=$salary['EAT']; $str1.=$salary['e_code'].". ".$salary['e_name']." EAT : ".$salary['EAT']."<br>";}
			if($salary['chk_misc_ded']=='0') $misc_ded+=$salary['recovery']; else {$misc_ded_out+=$salary['recovery']; $str1.=$salary['e_code'].". ".$salary['e_name']." MISC DED : ".$salary['recovery']."<br>";}
//		$tot_out+=$ehs_out+$gsli_out+$misc_ded_out+$cghs_out+$nps_out+$subs_cpf_out+$subs_gpf_out+$CGEGIS_out+$lic_out+$icmrempass_out+$EAT_out;

		$gross+=$salary['gross_salary'];
		$ded+=$salary['alldudection'];
		
	
		
		if($salary['loan_hba']=='Interest'){$hba_int+=$salary['ihba_amount'];}else{$hba_add+=$salary['ihba_amount'];}
		if($salary['loan_scooter']=='Interest'){$scooter_int+=$salary['iscooter_amount'];}else{$scooter_add+=$salary['iscooter_amount'];}
		if($salary['loan_cycle']=='Interest'){$cycle_int+=$salary['icycle_amount'];}else{$cycle_add+=$salary['icycle_amount'];}
		if($salary['loan_festival']=='Interest'){$festival_int+=$salary['ifestival_amount'];}else{$festival_add+=$salary['ifestival_amount'];}
		if($salary['loan_computer']=='Interest'){$computer_int+=$salary['icomputer_amount'];}else{$computer_add+=$salary['icomputer_amount'];}
		if($salary['loan_car']=='Interest'){$car_int+=$salary['icar_amount'];}else{$car_add+=$salary['icar_amount'];}
		if($salary['loan_fan']=='Interest'){$fan_int+=$salary['ifan_amount'];}else{$fan_add+=$salary['ifan_amount'];}
		if($salary['loan_gpf']=='Interest'){$gpf_int+=$salary['igpf_amount'];}else{$gpf_add+=$salary['igpf_amount'];}
		if($salary['other_ded1']=='PA Recovery'){$parecovery+=$salary['other_ded_amt1'];}else if($salary['other_ded2']=='PA Recovery'){$parecovery+=$salary['other_ded_amt2'];}else if($salary['other_ded3']=='PA Recovery'){$parecovery+=$salary['other_ded_amt3'];}else if($salary['other_ded4']=='PA Recovery'){$parecovery+=$salary['other_ded_amt4'];}else{$parecovery+=$salary['other_ded_amt5'];}
		if($salary['other_ded1']=='Unspent LTC Advance'){$Un_ltc_advance+=$salary['other_ded_amt1'];}else if($salary['other_ded2']=='Unspent LTC Advance'){$Un_ltc_advance+=$salary['other_ded_amt2'];}else if($salary['other_ded3']=='Unspent LTC Advance'){$Un_ltc_advance+=$salary['other_ded_amt3'];}else if($salary['other_ded4']=='Unspent LTC Advance'){$Un_ltc_advance+=$salary['other_ded_amt4'];}else{$Un_ltc_advance+=$salary['other_ded_amt5'];}
		if($salary['other_ded1']=='Unspent TA Advance'){$Un_ta_advance+=$salary['other_ded_amt1'];}else if($salary['other_ded2']=='Unspent TA Advance'){$Un_ta_advance+=$salary['other_ded_amt2'];}else if($salary['other_ded3']=='Unspent TA Advance'){$Un_ta_advance+=$salary['other_ded_amt3'];}else if($salary['other_ded4']=='Unspent TA Advance'){$Un_ta_advance+=$salary['other_ded_amt4'];}else{$Un_ta_advance+=$salary['other_ded_amt5'];}
		if($salary['other_ded1']=='Staff Car Expenditure'){$Staff_Car_Expenditure+=$salary['other_ded_amt1'];}else if($salary['other_ded2']=='Staff Car Expenditure'){$Staff_Car_Expenditure+=$salary['other_ded_amt2'];}else if($salary['other_ded3']=='Staff Car Expenditure'){$Staff_Car_Expenditure+=$salary['other_ded_amt3'];}else if($salary['other_ded4']=='Staff Car Expenditure'){$Staff_Car_Expenditure+=$salary['other_ded_amt4'];}else{$Staff_Car_Expenditure+=$salary['other_ded_amt5'];}
		if($salary['other_ded1']=='Prime Minister Relief Fund'){$pm_relf+=$salary['other_ded_amt1'];}else if($salary['other_ded2']=='Prime Minister Relief Fund'){$pm_relf+=$salary['other_ded_amt2'];}else if($salary['other_ded3']=='Prime Minister Relief Fund'){$pm_relf+=$salary['other_ded_amt3'];}else if($salary['other_ded4']=='Prime Minister Relief Fund'){$pm_relf+=$salary['other_ded_amt4'];}else{$pm_relf+=$salary['other_ded_amt5'];}
		if($salary['other_ded1']=='Natural Calamity Advance'){$nca+=$salary['other_ded_amt1'];}else if($salary['other_ded2']=='Natural Calamity Advance'){$nca+=$salary['other_ded_amt2'];}else if($salary['other_ded3']=='Natural Calamity Advance'){$nca+=$salary['other_ded_amt3'];}else if($salary['other_ded4']=='Natural Calamity Advance'){$nca+=$salary['other_ded_amt4'];}else{$nca+=$salary['other_ded_amt5'];}
		if($salary['other_ded1']=='Warm Clothing Advance'){$wca+=$salary['other_ded_amt1'];}else if($salary['other_ded2']=='Warm Clothing Advance'){$wca+=$salary['other_ded_amt2'];}else if($salary['other_ded3']=='Warm Clothing Advance'){$wca+=$salary['other_ded_amt3'];}else if($salary['other_ded4']=='Warm Clothing Advance'){$wca+=$salary['other_ded_amt4'];}else{$wca+=$salary['other_ded_amt5'];}
		if($salary['other_ded1']=='Postal Life Insurance'){$pli+=$salary['other_ded_amt1'];}else if($salary['other_ded2']=='Postal Life Insurance'){$pli+=$salary['other_ded_amt2'];}else if($salary['other_ded3']=='Postal Life Insurance'){$pli+=$salary['other_ded_amt3'];}else if($salary['other_ded4']=='Postal Life Insurance'){$pli+=$salary['other_ded_amt4'];}else{$pli+=$salary['other_ded_amt5'];}
		if($salary['other_ded1']=='Govt Contribution Under Tier 1'){$gcut+=$salary['other_ded_amt1'];}else if($salary['other_ded2']=='Govt Contribution Under Tier 1'){$gcut+=$salary['other_ded_amt2'];}else if($salary['other_ded3']=='Govt Contribution Under Tier 1'){$gcut+=$salary['other_ded_amt3'];}else if($salary['other_ded4']=='Govt Contribution Under Tier 1'){$gcut+=$salary['other_ded_amt4'];}else{$gcut+=$salary['other_ded_amt5'];}
		if($salary['other_ded1']=='Official Recovery'){$off_recovery+=$salary['other_ded_amt1'];}else if($salary['other_ded2']=='Official Recovery'){$off_recovery+=$salary['other_ded_amt2'];}else if($salary['other_ded3']=='Official Recovery'){$off_recovery+=$salary['other_ded_amt3'];}else if($salary['other_ded4']=='Official Recovery'){$off_recovery+=$salary['other_ded_amt4'];}else{$off_recovery+=$salary['other_ded_amt5'];}
		if($salary['other_ded1']=='MONSBCATC'){$MONSBCATC+=$salary['other_ded_amt1'];}else if($salary['other_ded2']=='MONSBCATC'){$MONSBCATC+=$salary['other_ded_amt2'];}else if($salary['other_ded3']=='MONSBCATC'){$MONSBCATC+=$salary['other_ded_amt3'];}else if($salary['other_ded4']=='MONSBCATC'){$MONSBCATC+=$salary['other_ded_amt4'];}else{$MONSBCATC+=$salary['other_ded_amt5'];}
	}	
//$ded=$incometax+$hedu_cess+$edu_cess+$ehs+$gsli+$misc_ded+$cghs+$license_fee+$nps+$subs_gpf+$subs_cpf+
//$CGEGIS+$hba_int+$scooter_int+$cycle_int+$festival_int+$computer_int+$car_int+$fan_int+$gpf_int+
//$hba_add+$scooter_add+$cycle_add+$computer_add+$car_add+$fan_add+$gpf_add+$pli+$gcut+$pm_relf+$lic;

$newded=$ded-$pm_relf;

//$gross=$bpsalary+$da+$parecovery+$Un_ltc_advance+$Un_ta_advance+$Staff_Car_Expenditure+$nca+$wca+$festival_add;
$netsalary=$gross-$newded;
// convert number to string

$tot_out=$ehs_out+$gsli_out+$misc_ded_out+$cghs_out+$nps_out+$subs_cpf_out+$subs_gpf_out+$CGEGIS_out+$lic_out+$icmrempass+$EAT_out;

echo $str1;
echo "ICMR EMP Association : ".$icmrempass;
echo "<br><b>Total Outgoing Deductions : ".$tot_out."</b>";
echo $str2;

//echo	"<br>ehs ".	$ehs_out;
//echo		"<br>glsi ".$gsli_out;
//echo		"<br>misc ".$misc_ded_out;
//echo		"<br>cghs ".$cghs_out;
//echo		"<br>nps ".$nps_out;
//echo		"<br>cpf ".$subs_cpf_out;
//echo		"<br>gpf ".$subs_gpf_out;
//echo		"<br>gis ".$CGEGIS_out;
//echo		"<br>lic ".$lic_out;
//echo		"<br>ass ".$icmrempass;
//echo		"<br>eat ".$EAT_out;
//echo		"<br>tot ".$tot_out;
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

table tbody tr td {
  font-size: 22px;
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
$sqlquery="select DISTINCT BILLCAT as bill_category from $dbname  where paymonth='".$_REQUEST['ded_month']."' and payyear='".$_REQUEST['ded_year']."'";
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
		echo'<option value="forwarding_letter_view.php?ded_month='.$_REQUEST['ded_month'].'&billcat='.$billcat['bill_category'].'&ded_year='.$_REQUEST['ded_year'].'" '.$sel.'>'.$billcat['bill_category'].'</option>';
	}
	?>
	
	
</select>
	<?php if($final=='Final') { ?>
<button onClick="PrintDiv();">Print Forwarding</button>
	<?php } ?>
<a href="forwarding_letter.php"><button>Back</button></a>
<p>
<br><br>

<div id="divToPrint">
<table align="center" width="70%" style="height:10%;" border="1" class="deductions">

<tr>
<td colspan="2" align="center"><?php echo $institute['institute_full_name']?><br>PAY BILL CENTRAL(Regular Paybill, Pau Bill Category <?php echo $_GET['billcat']?> Bill <?php echo $_GET['billcat']?>)<br> TR-<?php echo $_GET['billcat']?> See Rule(26) Bill Date <?php echo date('d')?>/<?php echo $_GET['ded_month'];?>/2018 <br> GAR 13(Outer) See Rule 66(1)<br>Abstract of Claims / Other Particulars for <?php echo $monthName?>, <?php echo date('Y');?> Bill No: 2018-2019/1536/pb  &nbsp;&nbsp;&nbsp;&nbsp;(<?php echo $final?>)</td>
</tr>

<tr>
	<td style="text-align:center">Description</td>
	<td style="text-align:center">Amount(Rs.)</td>
</tr>
<tr>
	     
		    <!--
			<tr>
				<td>Salaries(Basic Pay)</td>
				<td align="right"><?php echo $gross-$da;?></td>
			</tr>
			
			<tr>
				<td>Dearness Allowance</td>
					<td align="right"><?php if ($da!=0) echo $da; ?></td>
			</tr>
			
			-->




			<tr>
				<td>Leave Encashment</td>
					<td align="right">
					
							
		<?php
$npaymenttution=0;
$sqltution="select sum(camount) as npaymenttution from leaveenbill where del!='y' and month(sandate)='".$_REQUEST['ded_month']."' and year(sandate)='".$_REQUEST['ded_year']."'";
//echo $sqltution="select sum(npayment) as npayment from tutionbill";
$result = $conn->query($sqltution);
if ($result->num_rows > 0) 
{
while($rowtution = $result->fetch_assoc()) 
{
	if($rowtution["npaymenttution"]!="")
	$npaymenttution= $rowtution["npaymenttution"]; else $npaymenttution=0;
	echo $npaymenttution;
}}	
	?>
		</td>
			</tr>
			
	
<!--		
				
				<tr>
				<td>
				Leave Encashment</td>
				<td align="right">
		<?php
		/*
$npaymentleaveen=0;
$sqlleaveen="select sum(camount) as npaymentleaveen from leaveenbill where del!='y' and month(sandate)='".$_REQUEST['ded_month']."' and year(sandate)='".$_REQUEST['ded_year']."'";
$result = $conn->query($sqlleaveen);
if ($result->num_rows > 0) 
{
while($rowleaveen = $result->fetch_assoc()) 
{
	if($rowleaveen["npaymentleaveen"]!="")
	$npaymentleaveen= $rowleaveen["npaymentleaveen"]; else $npaymentleaveen=0;
	echo $npaymentleaveen;
}}	
	*/
	?>
</td>
			</tr>
			
	-->		
			
		
<!--
				<td>Advance drawn</td>
				<td align="right">
-->	
	<?php
	/*
$npaymentadv=0;
$sqladv="select sum(totaladv) as npaymentadv from comp_car_adv where del!='y' and month(sandate)='".$_REQUEST['ded_month']."' and year(sandate)='".$_REQUEST['ded_year']."'";
$result = $conn->query($sqladv);
if ($result->num_rows > 0) 
{
while($rowadv = $result->fetch_assoc()) 
{
	if($rowadv["npaymentadv"]!="")
	$npaymentadv= $rowadv["npaymentadv"]; else $npaymentadv=0;
	echo $npaymentadv;
}}	
	*/
	?>
</td>
			</tr>








		
			
			<tr>
				<td>I Grand Total</td>
					<td align="right"><?php 
					//echo $gross;
					//echo "<BR>";
					$gross=$gross+$npaymenttution+$npaymentleaveen+$npaymentadv;
					echo $gross;
					
					?></td>
			</tr>
			
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(-)Festival Addvance</td>
					<td align="right"></td>
			</tr>
			
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(-)Pay & Allowance Recovery</td>
					<td align="right"><?php if ($parecovery!=0) echo $parecovery; ?></td>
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
					<td align="right"><?php echo $gross-$parecovery;?></td>
			</tr>
			<tr>
				<td>(a)Less/deductions/Recoveries Adjustable to Pay and Accounts Officers as per details in the margin(a)</td>
					<td align="right"><?php echo $newded-$parecovery-$tot_out?></td>
			</tr>
			<tr>
				<td>(b)Less/deductions/Recoveries Adjustable to other Accounts Offices</td>
					<td align="right"><?php echo $tot_out;?></td>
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
					<td align="right"><?php if ($pm_relf!=0) echo $pm_relf; ?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Total</td>
					<td align="right"><?php  echo $pm_relf ?></td>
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
					<td align="right"><?php echo $newded+$pm_relf-$parecovery;?></td>
			</tr>
			<tr>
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
			$rettxt.=" ".$ones[$num%10];
		}
	
	return $rettxt;
	}

?>
				<td>III Net Ammount (I-II) required for Payment</td>
					<td align="right"><?php 
							$netsalary=$gross-$newded;
					echo $netsalary-$pm_relf;?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(1) Cheque in favour of Officers</td>
					<td align="right"><?php echo $net_cheque_payment;?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;(2) Cheque in favour of Bank(Without ECS)<br>(As Per List Enclosed)</td>
					<td align="right"><?php echo $netsalary-$pm_relf-$net_cheque_payment;?></td>
			</tr>
			<tr>
			<?php
			if($pm_relf!=0)
			{
				$netsal = $netsalary - $pm_relf
			?>
			<td colspan="3"><strong> <?php echo "Rs.".$netsal;?>/-(<?php echo numToText1("$netsal"); ?>)</strong></td>
				
			<?php } else  { $netsal = $netsalary ?>	
            <td colspan="3"><strong> <?php echo "Rs.".$netsalary;?>/-(<?php echo numToText1("$netsalary"); ?>)</strong></td>
			<?php } ?>	
			</tr>
			
			
			
		
			
		
				
</tr>			










</table>

<br>
<br>
<br>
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
<br><br>
<?php if($final=='Final') { ?>
<p style="text-align:center"><button onClick="dedPrintDiv();">Print Forwarding</button></p>
<?php } ?>
<div id="deddivToPrint">
<table align="center" width="70%" style="height:10%;" border="1" class="deductions">

<tr>
<td colspan="2" align="center"><?php echo $institute['institute_full_name']?><br>PAY BILL CENTRAL(Regular Paybill, Pau Bill Category <?php echo $_GET['billcat']?> Bill <?php echo $_GET['billcat']?>)<br>Deducation / Recoveries Adjustable in the Books of PAO :-  &nbsp;&nbsp;&nbsp; (<?php echo $final?>)</td>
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
				<td align="right"><?php if ($incometax!=0) {echo $incometax; $tot_ded+=$incometax; }?></td>
			</tr>
			
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Educational Cess</td>
				<td align="right"><?php if ($edu_cess!=0) {echo $edu_cess;  $tot_ded+=$edu_cess; }?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Higher Education Cess</td>
				<td align="right"><?php if ($hedu_cess!=0) {echo $hedu_cess;  $tot_ded+=$hedu_cess; } ?></td>
			</tr>
			<tr>
				<td>(0036) EHS</td>
				<td align="right"><?php if ($ehs!=0) {echo $ehs;  $tot_ded+=$ehs; } ?></td>
			</tr>
			<tr>
				<td>(0037) GSLI/ICMR Emp Ass</td>
				<td align="right"><?php if ($gsli!=0) {echo $gsli;   $tot_ded+=$gsli; }?></td>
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
				<td align="right"><?php if ($hba_int!=0) {echo $hba_int;   $tot_ded+=$hba_int; } ?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Scooter Interest</td>
				<td align="right"><?php if ($scooter_int!=0) {echo $scooter_int; $tot_ded+=$scooter_int; }?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Cycle Interest</td>
				<td align="right"><?php if ($cycle_int!=0) {echo $cycle_int; $tot_ded+=$cycle_int; } ?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Computer Interest</td>
				<td align="right"><?php if ($computer_int!=0) {echo $computer_int; $tot_ded+=$computer_int; } ?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Car Interest</td>
				<td align="right"><?php if ($car_int!=0) {echo $car_int; $tot_ded+=$car_int; } ?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Fan Interest</td>
				<td align="right"><?php if ($fan_int!=0) {echo $fan_int; $tot_ded+=$fan_int; } ?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;festival Interest</td>
				<td align="right"><?php if ($festival_int!=0) {echo $festival_int; $tot_ded+=$festival_int; } ?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;General Provident Fund Interest</td>
				<td align="right"><?php if ($gpf_int!=0) {echo $gpf_int; $tot_ded+=$gpf_int; } ?></td>
			</tr>
			<tr>
				<td>(0075) Miscellaneous Recoveries</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Miscellaneous</td>
				<td align="right"><?php if ($misc_ded!=0) {echo $misc_ded; $tot_ded+=$misc_ded; } ?></td>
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
				<td align="right"><?php if ($cghs!=0) {echo $cghs; $tot_ded+=$cghs; } ?></td>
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
				<td align="right"><?php if ($license_fee!=0) {echo $license_fee; $tot_ded+=$license_fee; } ?></td>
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
				<td align="right"><?php if ($nps!=0) {echo $nps; $tot_ded+=$nps; } ?></td>
			</tr>

			<?php if ($lic!=0) { ?> <tr> <td>LIC</td> <td align="right"><?php echo $lic;  $tot_ded+=$lic; ?></td> </tr> <?php } ?>
			<?php if ($EAT!=0) { ?> <tr> <td>EAT</td> <td align="right"><?php echo $EAT;  $tot_ded+=$EAT; ?></td> </tr> <?php } ?>
			<?php if ($off_recovery!=0) { ?> <tr> <td>Offcial Recovery</td> <td align="right"><?php echo $off_recovery;  $tot_ded+=$off_recovery; ?></td> </tr> <?php } ?>
			<?php if ($MONSBCATC!=0) { ?> <tr> <td>MONSBCATC</td> <td align="right"><?php echo $MONSBCATC;  $tot_ded+=$MONSBCATC; ?></td> </tr> <?php } ?>
			
		
		<tr>
				<td>(7610)Loan To Government Servants, etc.</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;House Buliding Advance</td>
				<td align="right"><?php if ($hba_add!=0) {echo $hba_add; $tot_ded+=$hba_add; } ?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Scooter Advance</td>
				<td align="right"><?php if ($scooter_add!=0) {echo $scooter_add; $tot_ded+=$scooter_add; } ?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Cycle Advance</td>
				<td align="right"><?php if ($cycle_add!=0) {echo $cycle_add; $tot_ded+=$cycle_add; } ?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Computer Advance</td>
				<td align="right"><?php if ($computer_add!=0) {echo $computer_add; $tot_ded+=$computer_add; } ?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Car Advance</td>
				<td align="right"><?php if ($car_add!=0) {echo $car_add; $tot_ded+=$car_add; } ?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Fan Advance</td>
				<td align="right"><?php if ($fan_add!=0) {echo $fan_add; $tot_ded+=$fan_add; } ?></td>
			</tr>
				<?php if ($festival_add!=0) { ?> <tr> <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Festival Advance</td> <td align="right"><?php echo $festival_add; $tot_ded+=$festival_add; ?></td> </tr> <?php } ?>	
			<tr>
				<td>(8005)State Provident Fund</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;CPF Subsciption</td>
				<td align="right"><?php if ($subs_cpf!=0) {echo $subs_cpf; $tot_ded+=$subs_cpf; } ?></td>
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
				<td align="right"><?php if ($subs_gpf!=0) {echo $subs_gpf; $tot_ded+=$subs_gpf; } ?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;GPF Advance</td>
				<td align="right"><?php if ($gpf_add!=0) {echo $gpf_add; $tot_ded+=$gpf_add; } ?></td>
			</tr>
			<tr>
				<td>(8011)CGEGIS</td>
				<td align="right"></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;CGEGIS</td>
				<td align="right"><?php if ($CGEGIS!=0) {echo $CGEGIS; $tot_ded+=$CGEGIS; } ?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Postal Life Insurance</td>
				<td align="right"><?php if ($pli!=0) {echo $pli; $tot_ded+=$pli; } ?></td>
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
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Govt Contribution Under Tier 1</td>
				<td align="right"><?php if ($gcut!=0) {echo $gcut; $tot_ded+=$gcut; } ?></td>
			</tr>
			<tr>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;EMP Pernsion Cont(Tier 1)</td>
				<td align="right"></td>
			</tr>
			</tr>
			<tr>
				<td><span style="padding-left:5%;"><strong>Total</strong></span></td>
				<td align="right"><strong><?php echo $tot_ded;?></strong></td>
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
Date :  17/04/2018	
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
PAY Rs.<strong> <?php echo @$netsal ;?>/-(<?php echo @numToText1("$netsal"); ?>)</strong><br><br>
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
