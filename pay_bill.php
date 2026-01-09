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
$dbname = "salary_".@$_SESSION['tablename']."";

//echo $dbname;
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

<script>
function myFunction() {
    window.print();
}
</script>
<tr>
<td style="text-align:center">
<strong>Bill Category</strong>
<select onchange="location = this.options[this.selectedIndex].value;" name="billcat" id="billcat">
	<option selected disabled>Select Bill Category</option>
	<?php
	$sqlquery="select DISTINCT BILLCAT as bill_category from $dbname  where paymonth='".$paymonth."' and payyear='".$payyear."'";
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
		echo'<option value="pay_bill.php?ded_month='.$paymonth.'&billcat='.$billcat['bill_category'].'&ded_year='.$payyear.'" '.$sel.'>'.$billcat['bill_category'].'</option>';
	}
	?>


</select>
	<?php if($final=='Final') { ?>
<button onclick="PrintDiv();">Print Salary Bill</button>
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
<td colspan="20" bgcolor="#fff" align="center"><?php echo $institute['institute_full_name']?><br><?php echo $institute['address1']?><strong><br>Bill Category: <?php echo $_REQUEST['billcat'];?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Month: <?php echo $monthName;?>  <?php echo $payyear;?>  &nbsp;&nbsp;&nbsp; (<?php echo $final;?>)</strong></td>
</tr>

			<tr>
			<td align="center" colspan="20"><strong>Employee Salary Bill</strong></td>
			</tr>
				<tr Style="text-align:left">
				  <th>S.No</th>
					<th>E Code</th>
				  <th>Name</th>
					<th>Designation</th>
					<th>Basic Salary</th>
					<th>NPA</th>
				  <!-- <th>SPA</th> -->
					<th>HRA</th>
					<th>DA</th>
					<th>NPS Employer Share</th>
					<th>NPS Employer Share Arrears</th>
					<th>TA</th>
					<th>DA ON TA</th>
					<th>Add_TA</th>
					<!-- <th>EPF</th> -->
					<!-- <th>Dress Allowance</th> -->
					<th>Cash Allowance</th>
					<th>Gross Salary</th>
				</tr>
			</thead>
			<tbody>

			<?php
	$sqlquery="select * from $dbname where paymonth='".$paymonth."' and payyear='".$payyear."' and BILLCAT='".$bcat."'";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);

	$i=1;
	$basic=0;
	$npa=0;
	$spa=0;
	$hra=0;
	$da=0;
	$nspempshare=0;
	$nspempsharearrears=0;
	$nspsubscri=0;
	$ta=0;
	$da_on_ta=0;
	$epf=0;
	$Conv_hcap=0;
	$dress_allowance=0;
	$gross_salary=0;
	while(@$salary=mysqli_fetch_assoc($rsss))
	{
		 @$basic=$basic+$salary['bp'];
		 @$npa+=$salary['npa'];
	@$spa+=$salary['spay'];
		@$hra+=$salary['hra'];
		@$da+=$salary['da'];
		@$nspempshare+=$salary['nps_emp_share'];
		@$nspempsharearrears+=$salary['nps_emp_share_arrears'];
		@$nspsubscri+=$salary['nps_subscription_arrears'];
		@$ta+=$salary['ta'];
		@$da_on_ta+=$salary['da_on_ta'];
		@$Conv_hcap+=$salary['CONV_HCAP'];
		@$epf+=$salary['epf'];
		@$dress_allowance+=$salary['dress_allowance'];
		@$dep_allow+=$salary['dep_allow'];
		@$gross_salary+=$salary['gross_salary'];

	?>

							<tr  Style="text-align:left">
							<td><?php echo $i?></td>
							<td><?php echo $salary['e_code']?></td>
							<td><?php echo $salary['e_name']?></td>
							<td><?php echo $salary['e_designation']?></td>
							<td><?php echo $salary['bp']?></td>
							<td><?php echo $salary['npa']?></td>
							<!-- <td><?php //echo $salary['spay']?></td> -->
							<td><?php echo $salary['hra']?></td>
							<td><?php echo $salary['da']?></td>
							<td><?php echo $salary['nps_emp_share']?></td>
							<td><?php echo $salary['nps_emp_share_arrears']?></td>
							<td><?php echo $salary['ta']?></td>
							<td><?php echo $salary['da_on_ta']?></td>
							<td><?php echo $salary['CONV_HCAP']?></td>
							<!-- <td><?php //echo $salary['epf']?></td> -->
							<!-- <td><?php //echo $salary['dress_allowance']?></td> -->
							<td><?php echo $salary['dep_allow']?></td>
							<td><?php echo $salary['gross_salary']?></td>
					      </tr>

	<?php
	$i++;
	}

	?>



				<tr Style="text-align:left">
				<td align="right" colspan="4">Total</td>
				<td><strong><?php echo $basic; ?> </strong></td>
				<td><strong><?php echo $npa; ?> </strong></td>
				<!-- <td><strong><?php //echo $spa; ?> </strong></td> -->
				<td><strong><?php echo $hra; ?> </strong></td>
				<td><strong><?php echo $da; ?> </strong></td>
				<td><strong><?php echo $nspempshare; ?> </strong></td>
				<td><strong><?php echo $nspempsharearrears; ?> </strong></td>
				<td><strong><?php echo $ta; ?> </strong></td>
				<td><strong><?php echo $da_on_ta; ?> </strong></td>
				<td><strong><?php echo $Conv_hcap; ?> </strong></td>
				<!-- <td><strong><?php //echo $epf; ?> </strong></td> -->
				<!-- <td><strong><?php //echo $dress_allowance; ?> </strong></td> -->
				<td><strong><?php echo $dep_allow; ?> </strong></td>
				<td><strong><?php echo $gross_salary;?> </strong></td>
				</tr>


			</tbody>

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

</td>





</tr>


<tr>

<td align="center" width="80%" valign="top" bgcolor="#fff">
<?php if($final=='Final') { ?>
<span ><button onclick="dedPrintDiv();">Print Deduction Bill</button></span>
<?php } ?>
<br><br>
<div id="deddivToPrint">
<table width="100%" height="60" border="1" align="left"  cellspacing="0"  class="search-table">
		<?php
	 $sqlquery1="select sum(lic) as tot_lic, sum(EAT) as tot_eat, sum(EHS) as tot_ehs, sum(icar_amount) as tot_car, sum(igpf_amount) as tot_gpf, sum(ihba_amount) as tot_hba, sum(ifan_amount) as tot_fan, sum(icycle_amount) as tot_cycle, sum(ifestival_amount) as tot_festival, sum(icomputer_amount) as tot_computer, sum(iscooter_amount) as tot_scooter from $dbname where paymonth='".$paymonth."' and payyear='".$payyear."' and BILLCAT='".$bcat."'";
	$rsss1=mysqli_query($conn,$sqlquery1);
	@$salary1=mysqli_fetch_assoc($rsss1);

		$dedArr = array();
		$dedAmt = array();
		$sqlquery11="select deduction_full_name from type_of_deduction";
		$rsss11=mysqli_query($conn,$sqlquery11);
		while(@$salary11=mysqli_fetch_assoc($rsss11))
			{
				$sqlquery2="SELECT sum(if(`other_ded1`='".$salary11['deduction_full_name']."',`other_ded_amt1`,0)) as ded1 ";
				$sqlquery2.=", sum(if(`other_ded2`='".$salary11['deduction_full_name']."',`other_ded_amt2`,0)) as ded2 ";
				$sqlquery2.=", sum(if(`other_ded3`='".$salary11['deduction_full_name']."',`other_ded_amt3`,0)) as ded3 ";
				$sqlquery2.=", sum(if(`other_ded4`='".$salary11['deduction_full_name']."',`other_ded_amt4`,0)) as ded4 ";
				$sqlquery2.=", sum(if(`other_ded5`='".$salary11['deduction_full_name']."',`other_ded_amt5`,0)) as ded5 ";
				$sqlquery2.="FROM $dbname where paymonth='".$paymonth."' and BILLCAT='".$bcat."'";


				$rsss2=mysqli_query($conn,$sqlquery2);
				@$salary2=mysqli_fetch_assoc($rsss2);
				if($salary2['ded1']+$salary2['ded2']+$salary2['ded3']+$salary2['ded4']+$salary2['ded5']>0)
				{
					$dedArr[]=$salary11['deduction_full_name'];
					$dedAmt[]=$salary2['ded1']+$salary2['ded2']+$salary2['ded3']+$salary2['ded4']+$salary2['ded5'];
				}


			}

	$sqlquery="select * from $dbname where paymonth='".$paymonth."' and payyear='".$payyear."' and BILLCAT='".$bcat."'";
	$rsss=mysqli_query($conn,$sqlquery);
	//@$roww=mysqli_num_rows($rsss);
	$j=1;

	$ded_tot = array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);
	$nps_emp=0;
	$nps_emp_arrears=0;
	$nps_emp_sub=0;
	$ded_emp=0;
	?>
			<thead>
				<tr>
<td colspan="21" bgcolor="#fff" align="center"><?php echo $institute['institute_full_name']?><br><?php echo $institute['address1']?><strong><br>Bill Category: <?php echo $_REQUEST['billcat'];?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Month: <?php echo $monthName;?>  <?php echo $payyear;?> &nbsp;&nbsp;&nbsp; (<?php echo $final;?>)</strong></td>
</tr>
			<tr>
			<td align="center" colspan="21"><strong>Deducation</strong></td>
			</tr>
				<tr Style="text-align:left">
				  <th>S.No</th>
					<th>E Code</th>
				  <th>Name</th>
					<th>GPF</th>
					<!-- <th>CPF</th> -->
					<th>NPS</th>
          <th>NPS Employer share</th>

					<th>CGEGIS</th>
					<!-- <th>GSLI</th> -->
					<th>Income Tax</th>
					<!-- <th>Edu.Cess</th> -->
					<!-- <th>Hedu.Cess</th> -->
					<?php if($salary1['tot_lic']>0){echo "<th>LIC</th>";} ?>
          <th>CGHS</th>
          <th>NPS Employer share Arrears</th>
          <th>NPS Subscription Arrears</th>
					<!-- <th>Emp.Assoc</th> -->
					<th>Licence Fee</th>
					<?php if($salary1['tot_eat']>0){echo "<th>EAT</th>";} ?>
					<?php if($salary1['tot_ehs']>0){echo "<th>EHS</th>";} ?>
					<th>Misc Ded</th>
					<?php if($salary1['tot_car']>0){echo "<th>CAR ADV/INT</th>";} ?>
					<?php if($salary1['tot_gpf']>0){echo "<th>GPF ADV/INT</th>";} ?>
					<?php if($salary1['tot_hba']>0){echo "<th>HBA ADV/INT</th>";} ?>
					<?php if($salary1['tot_fan']>0){echo "<th>FAN ADV/INT</th>";} ?>
					<?php if($salary1['tot_scooter']>0){echo "<th>SCOOTER ADV/INT</th>";} ?>
					<?php if($salary1['tot_cycle']>0){echo "<th>CYCLE ADV/INT</th>";} ?>
					<?php if($salary1['tot_festival']>0){echo "<th>FESTIVAL ADV/INT</th>";} ?>
					<?php if($salary1['tot_computer']>0){echo "<th>COMPUTER ADV/INT</th>";} ?>
					<?php

					for($x = 0; $x < count($dedArr); $x++)
					{
						echo "<th>".$dedArr[$x]."</th>";
					}
					?>

					<!-- <th>EPF</th> -->
					<th>Total DED</th>
					<th>NET Salary</th>
				</tr>
			</thead>
			<tbody>
			<?php
			$net_sal_tot=0;
			$text="";
			while(@$salary=mysqli_fetch_assoc($rsss))
			{
				$nps_emp+=$salary['nps_emp_share'];
				$nps_emp_arrears+=	$salary['nps_emp_share_arrears_ded'];
				$nps_emp_sub+=	$salary['nps_subscription_arrears'];
				$ded_epf+=	$salary['ded_epf'];


			?>

							<tr>
							<td><?php echo $j?></td>
							<td><?php echo $salary['e_code']?></td>
							<td><?php echo $salary['e_name']?></td>
							<td><?php echo $salary['subs_gpf'];  $ded_tot[0]+=$salary['subs_gpf']; ?></td>
							<!-- <td><?php //echo $salary['subs_cpf'];  $ded_tot[1]+=$salary['subs_cpf']; ?></td> --><?php $ded_tot[1]+=$salary['subs_cpf']; ?>
							<td><?php echo $salary['nps'];  $ded_tot[2]+=$salary['nps']; ?></td>
              <td><?php echo $salary['nps_emp_share']; ?></td>

							<td><?php echo $salary['CGEGIS'];  $ded_tot[3]+=$salary['CGEGIS']; ?></td>
							<!-- <td><?php //echo $salary['GSLI'];  $ded_tot[4]+=$salary['GSLI']; ?></td> --><?php $ded_tot[4]+=$salary['GSLI']; ?>
							<td><?php echo $salary['income_tax'];  $ded_tot[6]+=$salary['income_tax']; ?></td>
							<!-- <td><?php //echo $salary['edu_cess'];  $ded_tot[7]+=$salary['edu_cess']; ?></td> --><?php $ded_tot[7]+=$salary['edu_cess']; ?>
							<!-- <td><?php //echo $salary['hedu_cess'];  $ded_tot[8]+=$salary['hedu_cess']; $i=9;?></td> --><?php $ded_tot[8]+=$salary['hedu_cess']; $i=9; ?>
							<?php if($salary1['tot_lic']>0){echo "<td>".$salary['lic']."</td>"; $ded_tot[$i++]+=$salary['lic']; } ?>
              <td><?php echo $salary['CGHS'];  $ded_tot[5]+=$salary['CGHS']; ?></td>
              <td><?php echo $salary['nps_emp_share_arrears_ded']; ?></td>
              <td><?php echo $salary['nps_subscription_arrears']; ?></td>
							<!-- <td><?php //echo $salary['icmrempass']; $ded_tot[$i++]+=$salary['icmrempass']; ?></td> --><?php $ded_tot[$i++]+=$salary['icmrempass']; ?>
							<td><?php echo $salary['license_fee']; $ded_tot[$i++]+=$salary['license_fee']; ?></td>
							<?php if($salary1['tot_eat']>0){echo "<td>".$salary['EAT']."</td>"; $ded_tot[$i++]+=$salary['EAT']; } ?>
							<?php if($salary1['tot_ehs']>0){echo "<td>".$salary['EHS']."</td>"; $ded_tot[$i++]+=$salary['EHS'];} ?>
							<td><?php echo $salary['recovery']; $ded_tot[$i++]+=$salary['recovery']; ?></td>
							<?php if($salary1['tot_car']>0){echo "<td>".$salary['icar_amount']."</td>"; $ded_tot[$i++]+=$salary['icar_amount']; } ?>
							<?php if($salary1['tot_gpf']>0){echo "<td>".$salary['igpf_amount']."</td>"; $ded_tot[$i++]+=$salary['igpf_amount']; } ?>
							<?php if($salary1['tot_hba']>0){echo "<td>".$salary['ihba_amount']."</td>"; $ded_tot[$i++]+=$salary['ihba_amount']; } ?>
							<?php if($salary1['tot_fan']>0){echo "<td>".$salary['ifan_amount']."</td>"; $ded_tot[$i++]+=$salary['ifan_amount']; } ?>
						  <?php if($salary1['tot_scooter']>0){echo "<td>".$salary['iscooter_amount']."</td>"; $ded_tot[$i++]+=$salary['iscooter_amount']; } ?>
							<?php if($salary1['tot_cycle']>0){echo "<td>".$salary['icycle_amount']."</td>"; $ded_tot[$i++]+=$salary['icycle_amount']; } ?>
							<?php if($salary1['tot_festival']>0){echo "<td>".$salary['ifestival_amount']."</td>"; $ded_tot[$i++]+=$salary['ifestival_amount']; } ?>
							<?php if($salary1['tot_computer']>0){echo "<td>".$salary['icomputer_amount']."</td>"; $ded_tot[$i++]+=$salary['icomputer_amount']; } ?>
							<?php
							for($x = 0; $x < count($dedArr); $x++)
							{
								$y=0;
								if ($salary['other_ded1']==$dedArr[$x]) $y+=$salary['other_ded_amt1'];
								if ($salary['other_ded2']==$dedArr[$x]) $y+=$salary['other_ded_amt2'];
								if ($salary['other_ded3']==$dedArr[$x]) $y+=$salary['other_ded_amt3'];
								if ($salary['other_ded4']==$dedArr[$x]) $y+=$salary['other_ded_amt4'];
								if ($salary['other_ded5']==$dedArr[$x]) $y+=$salary['other_ded_amt5'];
								echo "<td>$y</td>";
								$ded_tot[$i++]+=$y;
							}
							?>


							<!-- <td><?php //echo $salary['ded_epf']; ?></td> -->


							<td><?php echo $salary['alldudection']; $ded_tot[$i++]+=$salary['alldudection']; ?></td>
							<td><?php echo $salary['net_salary']; $ded_tot[$i++]+=$salary['net_salary']; ?></td>
					      </tr>

		<?php
		$j++;
		}
		?>
							<tr style="text-align:left">
							<td align="right" colspan="3">Total</td>
							<td><strong><?php echo $ded_tot[0]; ?></strong></td>
							<!-- <td><strong><?php echo $ded_tot[1]; ?></strong></td> -->
							<td><strong><?php echo $ded_tot[2]; ?></strong></td>
              <td><strong><?php echo $nps_emp;  ?></strong></td>
							<!-- <td><strong><?php echo $ded_tot[4]; ?></strong></td> -->
							<td><strong><?php echo $ded_tot[3]; ?></strong></td>
							<td><strong><?php echo $ded_tot[6]; ?></strong></td>
							<!-- <td><strong><?php echo $ded_tot[7]; ?></strong></td> -->
							<!-- <td><strong><?php //echo $ded_tot[8]; $i=9; ?></strong></td> --><?php  $i=9; ?>
							<?php if($salary1['tot_lic']>0){echo "<td><strong>".$ded_tot[$i++]."</strong></td>";} ?>
              <td><strong><?php echo $ded_tot[5]; ?></strong></td>
              <td><strong><?php echo $nps_emp_arrears;  ?></strong></td>
              <td><strong><?php echo $nps_emp_sub;  ?></strong></td>
							<!-- <td><strong><?php //echo $ded_tot[$i++];?></strong></td> --><?php $ded_tot[$i++]; ?>
							<td><strong><?php echo $ded_tot[$i++];?></strong></td>
							<?php if($salary1['tot_eat']>0){echo "<td><strong>".$ded_tot[$i++]."</strong></td>"; } ?>
							<?php if($salary1['tot_ehs']>0){echo "<td><strong>".$ded_tot[$i++]."</strong></td>";} ?>
							<td><strong><?php echo $ded_tot[$i++];?></strong></td>
							<?php if($salary1['tot_car']>0){echo "<td><strong>".$ded_tot[$i++]."</strong></td>";}  ?>
							<?php if($salary1['tot_gpf']>0){echo "<td><strong>".$ded_tot[$i++]."</strong></td>";}  ?>
							<?php if($salary1['tot_hba']>0){echo "<td><strong>".$ded_tot[$i++]."</strong></td>";}  ?>
							<?php if($salary1['tot_fan']>0){echo "<td><strong>".$ded_tot[$i++]."</strong></td>";} ?>
						    <?php if($salary1['tot_scooter']>0){echo "<td><strong>".$ded_tot[$i++]."</strong></td>";}  ?>
							<?php if($salary1['tot_cycle']>0){echo "<td><strong>".$ded_tot[$i++]."</strong></td>";} ?>
							<?php if($salary1['tot_festival']>0){echo "<td><strong>".$ded_tot[$i++]."</strong></td>";} ?>
							<?php if($salary1['tot_computer']>0){echo "<td><strong>".$ded_tot[$i++]."</strong></td>";} ?>
							<?php
							for($x = 0; $x < count($dedArr); $x++)
							{
								echo "<td><strong>".$ded_tot[$i++]."</strong></td>";
							}
							?>


							<!-- <td><strong><?php //echo $ded_epf;  ?></strong></td> -->
							<td><strong><?php echo $ded_tot[$i++];  ?></strong></td>
							<td><strong><?php echo $ded_tot[$i++];  ?></strong></td>
					      </tr>

			</tbody>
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


</td>


</tr>




</table>

<?php echo $text; ?>
</body>

<html>
