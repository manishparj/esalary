<?php
include 'connections/mysqlconn.php';
@session_start();
$financial_year=$_SESSION['fy']+1;
echo $$financial_year;
$fy=$_SESSION['fy'].'-'.$financial_year;


$bcat=@$_REQUEST['billcat'];
$empcode=@$_REQUEST['emp_code'];
@$dbname = "salary_".$_SESSION['fy']."";

@$sqlquery="select * from institute_list where institute_id='".$_SESSION['institute_id']."'";
@$rss=mysqli_query($conn,$sqlquery);
@$institute=mysqli_fetch_assoc($rss);

@$sqlqueryyy="select * from employee_details where emp_code='".$empcode."'";
@$rssss=mysqli_query($conn,$sqlqueryyy);
@$empdetail=mysqli_fetch_assoc($rssss);
//$paymonth=$_REQUEST['ded_month'];
//$payyear=$_REQUEST['ded_year'];

//$monthNum = $paymonth;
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
<br><br>
<table width="100%" style="height: 50%;" cellpadding="10" cellspacing="0" border="0">

<script>
function myFunction() {
    window.print();
}
</script>
<tr>
<td style="text-align:left;padding-left:450px">
<strong>Employee Code</strong>
<select onchange="location = this.options[this.selectedIndex].value;" name="billcat" id="billcat">
	<option selected disabled>Select Emp Code</option>
	<?php
	if($bcat!='')
	{
	 $sqlquery="select * from employee_details where del1='0' and billcat='".$_GET['billcat']."'";
	}
	else
	{
		$sqlquery="select * from employee_details where del1='0'";
	}

	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);

	while(@$emp_code=mysqli_fetch_assoc($rsss))
	{
		if($_GET['emp_code']==$emp_code['emp_code'])
		{
			$sel='selected';
		}
		else
		{
			$sel='';
		}
		if($bcat!='')
		{
			echo'<option value="da_arrears_wise_paybill.php?emp_code='.$emp_code['emp_code'].'&billcat='.$bcat.'"'.$sel.'>'.$emp_code['emp_code'].'</option>';
		}
		else
		{
			echo'<option value="da_arrears_wise_paybill.php?emp_code='.$emp_code['emp_code'].'"'.$sel.'>'.$emp_code['emp_code'].'</option>';
		}

	}
	?>


</select>
<strong>Bill Category</strong>
<select onchange="location = this.options[this.selectedIndex].value;" name="billcat" id="billcat">
	<option value="employee_wise_paybill.php?empcode=all" >All Category Employee</option>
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


			echo'<option value="da_arrears_wise_paybill.php?billcat='.$billcat['bill_category'].'"'.$sel.'>'.$billcat['bill_category'].'</option>';


	}
	?>


</select>
<button onclick="PrintDiv();">Print Salary Bill</button>

<a href="monthly_paybill.php"><button>Back</button></a>
</td>
</tr>



<tr>
<td width="80%" valign="top" bgcolor="#fff">

<div id="divToPrint">

<table width="100%" height="72" border="1" align="left" cellspacing="0"  class="search-table">



			<thead>
			<tr>
<td colspan="30" bgcolor="#fff" align="center"><?php echo $institute['institute_full_name']?><br><?php echo $institute['address1']?>
<?php
if(@$_GET['empcode']=='')
{
?>
<strong><br>Employee Code: <?php echo @$_REQUEST['emp_code'];?>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Employee Name: <?php echo $empdetail['employee_name'];?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Designation: <?php echo $empdetail['designation'];?><br> Bill Category: <?php echo $_REQUEST['billcat'];?> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;  Financial Year: <?php echo $fy;?></strong>
<?php
}
?>
</td>
</tr>

		<?php
	$sqlquery1="select sum(lic) as tot_lic, sum(EAT) as tot_eat, sum(EHS) as tot_ehs, sum(icar_amount) as tot_car, sum(igpf_amount) as tot_gpf, sum(ihba_amount) as tot_hba, sum(ifan_amount) as tot_fan, sum(icycle_amount) as tot_cycle, sum(ifestival_amount) as tot_festival, sum(icomputer_amount) as tot_computer, sum(iscooter_amount) as tot_scooter from $dbname where e_code='".$empcode."'";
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
				$sqlquery2.="FROM $dbname where e_code='".$empcode."'";


				$rsss2=mysqli_query($conn,$sqlquery2);
				@$salary2=mysqli_fetch_assoc($rsss2);
				if($salary2['ded1']+$salary2['ded2']+$salary2['ded3']+$salary2['ded4']+$salary2['ded5']>0)
				{
					$dedArr[]=$salary11['deduction_full_name'];
					$dedAmt[]=$salary2['ded1']+$salary2['ded2']+$salary2['ded3']+$salary2['ded4']+$salary2['ded5'];
				}


			}

	$sqlquery="select * from $dbname where e_code='".$empcode."'";
	$rsss=mysqli_query($conn,$sqlquery);
	//@$roww=mysqli_num_rows($rsss);
	$j=1;

	$ded_tot = array(0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0,0);

	?>
			<tr>
			<td align="center" colspan="35"><strong>Employee Salary Bill</strong></td>
			</tr>
				<tr Style="text-align:left">

				   <th>Update Record</th>
				    <th>Month</th>
					<th>Year</th>
					<th>Basic Salary</th>
					<th>NPA</th>
					<th>SPA</th>
					<th>HRA</th>
					<th>DA</th>
					<th>TA</th>
					<th>DA ON TA</th>
					<th>Conv Hcap</th>
					<th>Dress Allowance</th>
					<th>Deputation Allowance</th>
					<th>GPF</th>
					<th>CPF</th>
					<th>NPS</th>
					<th>CGEGIS</th>
					<th>GSLI</th>
					<th>CGHS</th>
					<th>Income Tax</th>
					<th>Edu.Cess</th>
					<th>Hedu.Cess</th>
					<?php if($salary1['tot_lic']>0){echo "<th>LIC</th>";} ?>
					<th>Emp.Assoc</th>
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
					<th>Gross Salary</th>
					<th>Total DED</th>
					<th>NET Salary</th>
				</tr>
			</thead>
			<tbody>

			<?php

		$searchurl='';
		if($empcode!='')
		{
			$searchurl.=' and e_code='.$_GET['emp_code'].'';
		}
		if(@$_GET['billcat']!='')
		{
			$searchurl.=' and BILLCAT='.@$_GET['billcat'].'';
		}
	if($searchurl)
	{
		$sqlquery="select * from $dbname where paybilldel='0' $searchurl";
	}
	else
	{
		$sqlquery="select * from $dbname order by e_code,paymonth,e_code asc";
	}

	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);
	$i=1;
	@$basic='';
	@$npa='';
	@$spa='';
	@$hra='';
	@$da='';
	@$ta='';
	@$da_on_ta='';
	@$Conv_hcap='';
	@$dress_allowance='';
	@$gross_salary='';
	@$net_sal_tot=0;
			@$text="";
	while(@$salary=mysqli_fetch_assoc($rsss))
	{

	$monthName = date("F", mktime(0, 0, 0, $salary['paymonth'], 10));
		@$basic+=$salary['bp'];
		@$npa+=$salary['npa'];
		@$spa+=$salary['spay'];
		@$hra+=$salary['hra'];
		@$da+=$salary['da'];
		@$ta+=$salary['ta'];
		@$da_on_ta+=$salary['da_on_ta'];
		@$Conv_hcap+=$salary['CONV_HCAP'];
		@$dress_allowance+=$salary['dress_allowance'];
		@$dep_allow+=$salary['dep_allow'];
		@$gross_salary+=$salary['gross_salary'];

	?>

							<tr  Style="text-align:left">
							<?php
							@$search='';
							if(@$_GET['billcat']!='')
							{
								$search.='&billcat='.$_GET['billcat'].'';
							}
							if(@$_GET['emp_code']!='')
							{
								$search.='&emp_code='.$_GET['emp_code'].'';
							}
							if(@$_GET['empcode']!='')
							{
								$search.='&empcode='.$_GET['empcode'].'';
							}

							if($salary['old_month']==1 && $salary['verify']==0)
							{

								if($_SESSION['username']!=@$_GET['billcat'] && $_SESSION['username']!='admin')
								{
									echo'<td><img height="20px" width="20px" src="pics/no.jpg"></td>';
								}
								else
								{
									echo'<td><img height="20px" width="20px" src="pics/no.jpg"> <a target="_blank" href="edit_paybill.php?salary_month='.$salary['paymonth'].'&payyear='.$salary['payyear'].'&salary_id='.$salary['salary_id'].'&page=empwise'.$search.'">Edit</a></td>';
								}

							}
							else
							{
								echo'<td><img height="40px" width="40px" src="pics/verified.png"></td>';
							}
							?>

							<td><?php echo $monthName?></td>
							<td><?php echo $salary['payyear']?></td>
							<td><?php echo $salary['bp']?></td>
							<td><?php echo $salary['npa']?></td>
							<td><?php echo $salary['spay']?></td>
							<td><?php echo $salary['hra']?></td>
							<td><?php echo $salary['da']?></td>
							<td><?php echo $salary['ta']?></td>
							<td><?php echo $salary['da_on_ta']?></td>
							<td><?php echo $salary['CONV_HCAP']?></td>
							<td><?php echo $salary['dress_allowance']?></td>
							<td><?php echo @$salary['dep_allow']?></td>
							<td><?php echo $salary['subs_gpf'];  $ded_tot[0]+=$salary['subs_gpf']; ?></td>
							<td><?php echo $salary['subs_cpf'];  $ded_tot[1]+=$salary['subs_cpf']; ?></td>
							<td><?php echo $salary['nps'];  $ded_tot[2]+=$salary['nps']; ?></td>
							<td><?php echo $salary['CGEGIS'];  $ded_tot[3]+=$salary['CGEGIS']; ?></td>
							<td><?php echo $salary['GSLI'];  $ded_tot[4]+=$salary['GSLI']; ?></td>
							<td><?php echo $salary['CGHS'];  $ded_tot[5]+=$salary['CGHS']; ?></td>
							<td><?php echo $salary['income_tax'];  $ded_tot[6]+=$salary['income_tax']; ?></td>
							<td><?php echo $salary['edu_cess'];  $ded_tot[7]+=$salary['edu_cess']; ?></td>
							<td><?php echo $salary['hedu_cess'];  $ded_tot[8]+=$salary['hedu_cess']; $i=9;?></td>
							<?php if($salary1['tot_lic']>0){echo "<td>".$salary['lic']."</td>"; $ded_tot[$i++]+=$salary['lic']; } ?>
							<td><?php echo $salary['icmrempass']; $ded_tot[$i++]+=$salary['icmrempass']; ?></td>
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
							<td><?php echo $salary['gross_salary']?></td>
							<td><?php echo $salary['alldudection']; $ded_tot[$i++]+=$salary['alldudection']; ?></td>
							<td><?php echo $salary['net_salary']; $ded_tot[$i++]+=$salary['net_salary']; ?></td>
					      </tr>
						  <?php
						  $daarrears='';
						  $taarrears='';
						  $sql="select monthfrom, monthto, year, da_diffrance, ta_diffrance from da_arrears where emp_code='".$salary['e_code']."' GROUP BY monthfrom , monthto, year ,da_diffrance,ta_diffrance";

						  @$rss=mysqli_query($conn,$sql);

							while($arrears=mysqli_fetch_assoc($rss))
							{
								@$daarrears+=round($arrears['da_diffrance']);
								@$taarrears+=round($arrears['ta_diffrance']);
								if($salary['paymonth']==$arrears['monthto'] && $salary['payyear']==$arrears['year'] )
								{
							     echo'<tr><td><a href="da_arrears_view_break.php?empcode='.$salary['e_code'].'&mf='.$arrears['monthfrom'].'&mt='.$arrears['monthto'].'&y='.$arrears['year'].'&billcat='.$_GET['billcat'].'">Edit</a></td><td align="right" colspan="2">DA Arrear</td><td colspan="4"></td><td>'.round($arrears['da_diffrance']).'</td><td></td><td>'.round($arrears['ta_diffrance']).'</td><td colspan="48"></td></tr>';
								}

							}


						  ?>

	<?php
	$i++;
	}

	?>



				<tr Style="text-align:left">
				<td align="right" colspan="3">Total</td>
				<td><strong><?php echo $basic; ?> </strong></td>
				<td><strong><?php echo $npa; ?> </strong></td>
				<td><strong><?php echo $spa; ?> </strong></td>
				<td><strong><?php echo $hra; ?> </strong></td>
				<td><strong><?php echo round($da + $daarrears) ?> </strong></td>
				<td><strong><?php echo $ta  ?> </strong></td>
				<td><strong><?php echo round($da_on_ta + $taarrears); ?> </strong></td>
				<td><strong><?php echo $Conv_hcap; ?> </strong></td>
				<td><strong><?php echo $dress_allowance; ?> </strong></td>
				<td><strong><?php echo $dep_allow; ?> </strong></td>
				<td><strong><?php echo $ded_tot[0]; ?></strong></td>
				<td><strong><?php echo $ded_tot[1]; ?></strong></td>
				<td><strong><?php echo $ded_tot[2]; ?></strong></td>
				<td><strong><?php echo $ded_tot[3]; ?></strong></td>
				<td><strong><?php echo $ded_tot[4]; ?></strong></td>
				<td><strong><?php echo $ded_tot[5]; ?></strong></td>
				<td><strong><?php echo $ded_tot[6]; ?></strong></td>
				<td><strong><?php echo $ded_tot[7]; ?></strong></td>
				<td><strong><?php echo $ded_tot[8]; $i=9; ?></strong></td>
				<?php if($salary1['tot_lic']>0){echo "<td><strong>".$ded_tot[$i++]."</strong></td>";} ?>
				<td><strong><?php echo $ded_tot[$i++];?></strong></td>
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
				<td><strong><?php echo $gross_salary;?> </strong></td>
				<td><strong><?php echo $ded_tot[$i++];  ?></strong></td>
				<td><strong><?php echo $ded_tot[$i++];  ?></strong></td>
				</tr>


			</tbody>

		</table>
	</div>

</td>





</tr>


<?php echo $text; ?>
</body>

<html>
