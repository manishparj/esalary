<?php
include 'top.php';
include 'connections/mysqlconn.php';
if ($_SESSION['uid']=='')
{
?>
<script>  window.location.href = "login.php"; </script>
<?php
}
@$no_of_fields=8;
$payyear=$_REQUEST['payyear'];
$dbname = "salary_".$_SESSION['tablename']."";
if (isset($_GET["search"]))
$search=$_GET["search"];
else
$search="";

if (isset($_REQUEST['billcat']))
$billcat1=$_REQUEST['billcat'];
else
$billcat1=999;

$salary_id1=$_REQUEST['salary_id'];
?>
<html>
	<head>

		<script type="text/javascript" src="js/table-script.js"></script>
		<script type="text/javascript" src="js/html-table-search.js"></script>
		<script type="text/javascript">
			$(document).ready(function(){
				$('table.search-table').tableSearch({
					searchText:'Search',
					searchPlaceHolder:'Input Value'
				});
			});
		</script>
	</head>
	<body>
<table width="100%" style="height: 100%;" cellpadding="10" cellspacing="0" border="0">

<tr>
<!-- ============ LEFT COLUMN (MENU) ============== -->
<td width="20%" valign="top" bgcolor="#999f8e">

<table width="60" height="72" border="1" align="left"  bgcolor="#bedf9e" class="search-table">
<span style="float:right;">Bill Category
<select onChange="location = this.options[this.selectedIndex].value;" name="billcat" id="billcat">

	<?php
	echo'<option value="view_paybill.php?salary_month='.$_REQUEST['salary_month'].'&payyear='.$payyear.'&salary_id='.$firstrecord['salary_id'].'&billcat=999" >All Bills</option>';
	$sqlquery="select BILLCAT,MIN(salary_id) as sid from $dbname where paymonth='".$_REQUEST['salary_month']."'and payyear='".$payyear."' group by BILLCAT";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);

	while(@$billcat=mysqli_fetch_assoc($rsss))
	{
		if($_GET['billcat']==$billcat['BILLCAT'])
		{
			$sel='selected';
		}
		else
		{
			$sel='';
		}
		echo'<option value="view_paybill.php?salary_month='.$_REQUEST['salary_month'].'&payyear='.$payyear.'&salary_id='.$billcat['sid'].'&billcat='.$billcat['BILLCAT'].'" '.$sel.'>'.$billcat['BILLCAT'].'</option>';
	}
	?>


</select></span>

			<thead bgcolor="#8dc654">
				<tr Style="text-align:left">

				    <th>Emp Code</th>
					<th>Name</th>
					<th>Designation</th>
					<th>Verify</th>
					<th>Action</th>



				</tr>
			</thead>
			<tbody>


			<?php
			$first=0;

			if($billcat1==999)
			{
				$sqlquery="select * from $dbname where paymonth='".$_REQUEST['salary_month']."' and  payyear='".$payyear."'";
			}
			else
			{
				$sqlquery="select * from $dbname where paymonth='".$_REQUEST['salary_month']."' and  payyear='".$payyear."' and BILLCAT='".$billcat1."' order by billcat ,e_code asc";
			}

			$rsss=mysqli_query($conn,$sqlquery);
			@$roww=mysqli_num_rows($rsss);
			$i=1;
			while(@$salary=mysqli_fetch_assoc($rsss))
			{
			//$sqlquery="select * from employee_details where del1=0 and emp_status='regular' and emp_code='".$salary['e_code']."'";

			//@$rs=mysqli_query($conn,$sqlquery);
			//@$row=mysqli_num_rows($rs);
			//@$employee=mysqli_fetch_assoc($rs);

				if(@$salary['salary_id']==@$_GET['salary_id'])
				{
			?>


							<tr bgcolor="#8dc654">
							     <td><?php echo $salary['e_code'];?></td>
								 <td style="font-size:15px;"><?php echo strtoupper($salary['e_name']);?></td>
								  <td style="font-size:15px;"><?php echo strtoupper($salary['e_designation']);?></td>
							<?php
								if($salary['verify']==1)
								{
									echo'<td align="center"><img width="35px" height="35px" src="pics/right.png"></td>';
								}
								else
								{
									echo'<td align="center"><img width="35px" height="35px" src="pics/wrong.png"></td>';
								}
								?>
                                 <td><a href="view_paybill.php?salary_month=<?php echo $_GET['salary_month']?>&payyear=<?php echo $payyear?>&salary_id=<?php echo $salary['salary_id'];?>&billcat=<?php echo $billcat1;?>">View</a></td>

							</tr>

						<?php
				}
				else
				{
						?>


							<tr>

							     <td><?php echo $salary['e_code'];?></td>
								 <td style="font-size:15px;"><?php echo strtoupper($salary['e_name']);?></td>
								<td style="font-size:15px;"><?php echo strtoupper($salary['e_designation']);?></td>
								<?php
								if($salary['verify']==1)
								{
									echo'<td align="center"><img width="35px" height="35px" src="pics/right.png"></td>';
								}
								else
								{
									echo'<td align="center"><img width="35px" height="35px" src="pics/wrong.png"></td>';
								}
								?>
                                 <td><a href="view_paybill.php?salary_month=<?php echo $_GET['salary_month']?>&payyear=<?php echo $payyear?>&salary_id=<?php echo $salary['salary_id'];?>&billcat=<?php echo $billcat1;?>">View</a></td>

							</tr>


				<?php
				}
				$i++;
			}

				?>



			</tbody>
		</table>
</td>
<?php
if(@$_GET['salary_id']!='')
{

	$sqlquery="select * from $dbname where paymonth='".$_REQUEST['salary_month']."' and  payyear='".$payyear."' and paybilldel='0' and salary_id='".$salary_id1."'";
	@$rs=mysqli_query($conn,$sqlquery);
	@$row=mysqli_num_rows($rs);
	@$salaryyy=mysqli_fetch_assoc($rs);

	      // $sqlquery="select * from employee_details where del1=0 and emp_status='regular' and emp_code='".$salaryyy['e_code']."'";
			//@$rs=mysqli_query($conn,$sqlquery);
			//@$row=mysqli_num_rows($rs);
			//@$employee=mysqli_fetch_assoc($rs);
}
?>
<!-- ============ RIGHT COLUMN (CONTENT) ============== -->
<td width="80%" valign="top" bgcolor="#d2d8c7">

<table border="1" height="100px"  width="100%" align="center" bgcolor="#8dc654">
 <tr>
 	<tr>
<td align="center" colspan="6">
<?php
if($roww>=2)
{

?>
<a style="text-decoration: none !important;" href="view_paybill.php?salary_month=<?php echo $_GET['salary_month']?>&payyear=<?php echo $payyear?>&salary_id=<?php echo $salaryyy['salary_id']+1;?>&billcat=<?php echo $billcat1;?>"><input type="button" name="" value="Next"></a>


|<a style="text-decoration: none !important;" href="view_paybill.php?salary_month=<?php echo $_GET['salary_month']?>&payyear=<?php echo $payyear?>&salary_id=<?php echo $salaryyy['salary_id']-1;?>&billcat=<?php echo $billcat1;?>"> <input  type="button" name="" value="Previous">|</a>

<?php
}
$editmonth=$_REQUEST['salary_month']+1;


if(@$_SESSION['prevelege1']=='admin' || @$_SESSION['prevelege1']==$_REQUEST['billcat'])
 {
	if($salaryyy['verify']==0)
	{

	?>
	<a style="text-decoration: none !important;" target="_blank" href="edit_paybill.php?salary_month=<?php echo $_GET['salary_month']?>&payyear=<?php echo $payyear?>&salary_id=<?php echo $salaryyy['salary_id'];?>"><input type="button" name="" value="Edit Record"></a></td>
	<?php

	}
 }
?>
</tr>
	<tr>
	<td align="center" colspan="10"><strong>Employee Details</strong></td>
	</tr>
   <td><strong>Employee Code</strong></td><td><?php echo $salaryyy['e_code'];?></td>
   <td><strong>Employee Name</strong></td><td><?php echo $salaryyy['e_name'];?></td>
   <td><strong>Employee Designation</strong></td><td><?php echo $salaryyy['e_designation'];?></td>

   </tr>

</table>


<table  width="100%" align="center" cellspacing="1" cellpadding="1"  bgcolor="#bedf9e" border="1">
<tr>
	<td  align="center" colspan="12"><strong>Salary Details</strong></td>
	</tr>
	  <tr>
            <td  width="244px" align="center"><strong>Gross Salary</strong></td>
            <td  width="244px" align="center"><strong>General Deduction</strong></td>
            <td style="display:none" width="244px" align="center"><strong>Govt Quarter Deduction</strong></td>
            <td  width="244px" align="center"><strong>Loan Deductions</strong></td>
     </tr>

		<tr>
	     <td  valign="top" >
		    <table border="1" width="100%" cellspacing="1" cellpadding="1">
			<tr>
				<td><strong>BASIC SALARY</strong></td>
				<td><?php echo $salaryyy['bp'];?></td>

			</tr>
			<tr>
				<td><strong>NPA</strong></td>
				<td><?php echo $salaryyy['npa'];?></td>

			</tr>
			<tr>
				<td><strong>SPA</strong></td>
				<td><?php echo $salaryyy['spay'];?></td>

			</tr>
			<tr>
				<td><strong>DA</strong></td>
				<td><?php echo $salaryyy['da'];?></td>

			</tr>
			<?php if($salaryyy['nps_emp_share']!='0'){ ?>
			<tr>
				<td><strong>NPS Employer Share</strong></td>
				<td><?php echo $salaryyy['nps_emp_share'];?></td>

			</tr>
			<?php } ?>

			<tr>
				<td><strong>EPF Employer Share</strong></td>
				<td><?php echo $salaryyy['epf'];?></td>

			</tr>
			<tr>
				<td><strong>HRA</strong></td>
				<td><?php echo $salaryyy['hra'];?></td>

			</tr>

			<tr>
				<td><strong>TA</strong></td>
				<td><?php echo $salaryyy['ta'];?></td>

			</tr>
			<tr>
				<td><strong>DA ON TA</strong></td>
				<td><?php echo $salaryyy['da_on_ta'];?></td>

			</tr>
			<tr>
				<td><strong>Add TA</strong></td>
				<td><?php echo $salaryyy['CONV_HCAP'];?></td>

			</tr>
			<tr>
				<td><strong>NPS Employer Share Arrears</strong></td>
				<td><?php echo $salaryyy['nps_emp_share_arrears'];?></td>

			</tr>
			<tr>
				<td><strong>Dress Allowance</strong></td>
				<td><?php echo $salaryyy['dress_allowance'];?></td>

			</tr>
			<tr>
				<td><strong>Cash Allowance</strong></td>
				<td><?php echo $salaryyy['dep_allow'];?></td>

			</tr>
			</table>

		 </td>

		 <td  valign="top" >
		    <table border="1" width="100%" cellspacing="1" cellpadding="1">

			<?php
			if($salaryyy['subs_gpf']>0)
			{
			?>
			<tr>
				<td><strong>GPF SUBSCRIPTION</strong></td>
				<td><?php echo $salaryyy['subs_gpf'];?></td>

			</tr>
			<?php
			}
			if($salaryyy['subs_cpf']>0)
			{
			?>
			<tr>
				<td><strong>CPF SUBSCRIPTION</strong></td>
				<td><?php echo $salaryyy['subs_cpf'];?></td>

			</tr>
			<?php
			}
			if($salaryyy['nps']>0)
			{
			?>
			<tr>
				<td><strong>NPS SUBSCRIPTION</strong></td>
				<td><?php echo $salaryyy['nps'];?></td>

			</tr>
			<?php
			}
			?>

		   <?php if($salaryyy['ded_epf']!='0'){ ?>
			<tr>
				<td><strong>EPF Employer Share</strong></td>
				<td><?php echo $salaryyy['ded_epf'];?></td>

			</tr>
		   <?php } ?>
			<?php if($salaryyy['nps_emp_share']!='0'){ ?>
			<tr>
				<td><strong>NPS Employer Share</strong></td>
				<td><?php echo $salaryyy['nps_emp_share'];?></td>

			</tr>
			<?php } ?>

			<?php
			if($salaryyy['nps']>0)
			{
			?>
			<tr>
				<td><strong>NPS Subscription Arrears</strong></td>
				<td><?php echo $salaryyy['nps_subscription_arrears'];?></td>

			</tr>
			<?php } ?>



			<tr>
				<td><strong>NPS Employer Share Arrears</strong></td>
				<td><?php echo $salaryyy['nps_emp_share_arrears_ded'];?></td>

			</tr>
			<tr>
				<td><strong>GIS/CGEGIS</strong></td>
				<td><?php echo $salaryyy['CGEGIS'];?></td>

			</tr>
			<tr>
				<td><strong>GSLI</strong></td>
				<td><?php echo $salaryyy['GSLI'];?></td>

			</tr>
			<tr>
				<td><strong>CGHS</strong></td>
				<td><?php echo $salaryyy['CGHS'];?></td>

			</tr>
			<tr>
				<td><strong>INCOME TAX</strong></td>
				<td><?php echo $salaryyy['income_tax'];?></td>

			</tr>

			<tr>
				<td><strong>EDU CESS</strong></td>
				<td><?php echo $salaryyy['edu_cess'];?></td>

			</tr>
			<tr>
				<td><strong>HEDU CESS</strong></td>
				<td><?php echo $salaryyy['hedu_cess'];?></td>

			</tr>

			<tr>
				<td><strong>LIC</strong></td>
				<td><?php echo $salaryyy['lic'];?></td>

			</tr>

			<tr>
				<td><strong>EMP. ASSOC</strong></td>
				<td><?php echo $salaryyy['icmrempass'];?></td>

			</tr>

		   <tr>
				<td><strong>LICENSE FEE</strong></td>
				<td><?php echo $salaryyy['license_fee'];?></td>

			</tr>
			<tr>
				<td><strong>EAT</strong></td>
				<td><?php echo $salaryyy['EAT'];?></td>

			</tr>
			<tr>
				<td><strong>EHS</strong></td>
				<td><?php echo $salaryyy['EHS'];?></td>

			</tr>


			<tr>
				<td><strong>MISC DED</strong></td>
				<td><?php echo $salaryyy['recovery'];?></td>

			</tr>
			<tr>

			<?php
			if($salaryyy['other_ded_amt1']!='0')
			{
			?>
			<tr>
				<?php
				if($salaryyy['other_ded1']=='')
				{
					echo'<td><strong>NA</strong></td>';
				}
				else
				{
					echo'<td><strong>'.$salaryyy['other_ded1'].'</strong></td>';
				}
				?>
				<td><?php echo $salaryyy['other_ded_amt1'];?></td>



			</tr>
			<?php
			}
			?>


			<?php
			if($salaryyy['other_ded_amt2']!='0')
			{
			?>
			<tr>
				<?php
				if($salaryyy['other_ded2']=='')
				{
					echo'<td><strong>NA</strong></td>';
				}
				else
				{
					echo'<td><strong>'.$salaryyy['other_ded2'].'</strong></td>';
				}
				?>
				<td><?php echo $salaryyy['other_ded_amt2'];?></td>



			</tr>
			<?php
			}
			?>

			<?php
			if($salaryyy['other_ded_amt3']!='0')
			{
			?>

			<tr>
				<?php
				if($salaryyy['other_ded3']=='')
				{
					echo'<td><strong>NA</strong></td>';
				}
				else
				{
					echo'<td><strong>'.$salaryyy['other_ded3'].'</strong></td>';
				}
				?>
				<td><?php echo $salaryyy['other_ded_amt3'];?></td>



			</tr>
			<?php
			}
			?>

			<?php
			if($salaryyy['other_ded_amt4']!='0')
			{
			?>

			<tr>
				<?php
				if($salaryyy['other_ded4']=='')
				{
					echo'<td><strong>NA</strong></td>';
				}
				else
				{
					echo'<td><strong>'.$salaryyy['other_ded4'].'</strong></td>';
				}
				?>
				<td><?php echo $salaryyy['other_ded_amt4'];?></td>



			</tr>
			<?php
			}
			?>


			<?php
			if($salaryyy['other_ded_amt5']!='0')
			{
			?>
			<tr>
				<?php
				if($salaryyy['other_ded5']=='')
				{
					echo'<td><strong>NA</strong></td>';
				}
				else
				{
					echo'<td><strong>'.$salaryyy['other_ded5'].'</strong></td>';
				}
				?>
				<td><?php echo $salaryyy['other_ded_amt5'];?></td>



			</tr>
			<?php
			}
			?>

			</table>

		 </td>



		  <td style="display:none"  valign="top" >
		    <table border="1" width="100%" cellspacing="1" cellpadding="1">
			<tr>
				<td><strong>Govt.Qtr</strong></td>
				<td><?php echo $salaryyy['govt_qtr'];?></td>

			</tr>
			<tr>
				<td><strong>HRA Ded</strong></td>
				<td><?php echo $salaryyy['hra_ded'];?></td>

			</tr>

			</tr>
			<tr>
				<td><strong>Sec Fee</strong></td>
				<td><?php echo $salaryyy['security_fee'];?></td>

			</tr>
			<tr>
				<td><strong>Water</strong></td>
				<td><?php echo $salaryyy['water_bill'];?></td>

			</tr>

			<tr>
				<td><strong>Electricity</strong></td>
				<td><?php echo $salaryyy['electricity_bill'];?></td>

			</tr>

			</table>

		 </td>


		   <td  valign="top" >
		    <table border="1" width="100%" cellspacing="1" cellpadding="1">
			<tr>
		<td>Loan Type</td><td>Payment Type</td><td>Total Loan/Interest Amount</td><td>Installment Amount</td><td>Installment No.</td><td>Total Installment</td>
		</tr>
			<tr>
				<td><strong>CAR</strong></td>
				<?php
				if($salaryyy['loan_car']=='')
				{
					echo'<td>NA</td>';
				}
				else
				{
					echo'<td>'.$salaryyy['loan_car'].'</td>';
				}
				$icar_loan_amount= $salaryyy['icar_amount']* $salaryyy['total_i_no_car'];
				?>

				<td><?php echo $icar_loan_amount;?></td>
				<td><?php echo $salaryyy['icar_amount'];?></td>
				<td><?php echo $salaryyy['i_no_car'];?></td>
				<td><?php echo $salaryyy['total_i_no_car'];?></td>

			</tr>
			<tr>
				<td><strong>GPF</strong></td>
				<?php
				if($salaryyy['loan_gpf']=='')
				{
					echo'<td>NA</td>';
				}
				else
				{
					echo'<td>'.$salaryyy['loan_gpf'].'</td>';
				}
				$igpf_loan_amount= $salaryyy['igpf_amount']* $salaryyy['total_i_no_gpf'];
				?>
				<td><?php echo $igpf_loan_amount;?></td>
				<td><?php echo $salaryyy['igpf_amount'];?></td>
				<td><?php echo $salaryyy['i_no_gpf'];?></td>
				<td><?php echo $salaryyy['total_i_no_gpf'];?></td>

			</tr>
			<tr>
				<td><strong>HBA</strong></td>
				<?php
				if($salaryyy['loan_hba']=='')
				{
					echo'<td>NA</td>';
				}
				else
				{
					echo'<td>'.$salaryyy['loan_hba'].'</td>';
				}
				$ihba_loan_amount= $salaryyy['ihba_amount']* $salaryyy['total_i_no_hba'];
				?>
				<td><?php echo $ihba_loan_amount;?></td>
				<td><?php echo $salaryyy['ihba_amount'];?></td>
				<td><?php echo $salaryyy['i_no_hba'];?></td>
				<td><?php echo $salaryyy['total_i_no_hba'];?></td>

			</tr>
			<tr>
				<td><strong>FAN</strong></td>
				<?php
				if($salaryyy['loan_fan']=='')
				{
					echo'<td>NA</td>';
				}
				else
				{
					echo'<td>'.$salaryyy['loan_fan'].'</td>';
				}
				$ifan_loan_amount= $salaryyy['ifan_amount']* $salaryyy['total_i_no_fan'];
				?>
				<td><?php echo $ifan_loan_amount;?></td>
				<td><?php echo $salaryyy['ifan_amount'];?></td>
				<td><?php echo $salaryyy['i_no_fan'];?></td>
				<td><?php echo $salaryyy['total_i_no_fan'];?></td>

			</tr>
			<tr>
				<td><strong>CYCLE</strong></td>
				<?php
				if($salaryyy['loan_cycle']=='')
				{
					echo'<td>NA</td>';
				}
				else
				{
					echo'<td>'.$salaryyy['loan_cycle'].'</td>';
				}
				$icycle_loan_amount= $salaryyy['icycle_amount']* $salaryyy['total_i_no_cycle'];
				?>
			<td><?php echo $icycle_loan_amount;?></td>
				<td><?php echo $salaryyy['icycle_amount'];?></td>
				<td><?php echo $salaryyy['i_no_cycle'];?></td>
				<td><?php echo $salaryyy['total_i_no_cycle'];?></td>

			</tr>

			<tr>
				<td><strong>SCOOTER</strong></td>
				<?php
				if($salaryyy['loan_scooter']=='')
				{
					echo'<td>NA</td>';
				}
				else
				{
					echo'<td>'.$salaryyy['loan_scooter'].'</td>';
				}
				$iscooter_loan_amount= $salaryyy['iscooter_amount']* $salaryyy['total_i_no_scooter'];
				?>
				<td><?php echo $iscooter_loan_amount;?></td>
				<td><?php echo $salaryyy['iscooter_amount'];?></td>
				<td><?php echo $salaryyy['i_no_scooter'];?></td>
				<td><?php echo $salaryyy['total_i_no_scooter'];?></td>

			</tr>

			<tr>
				<td><strong>FESTIVAL</strong></td>
				<?php
				if($salaryyy['loan_festival']=='')
				{
					echo'<td>NA</td>';
				}
				else
				{
					echo'<td>'.$salaryyy['loan_festival'].'</td>';
				}
				$ifestival_loan_amount= $salaryyy['ifestival_amount']* $salaryyy['total_i_no_festival'];
				?>
				<td><?php echo $ifestival_loan_amount;?></td>
				<td><?php echo $salaryyy['ifestival_amount'];?></td>
				<td><?php echo $salaryyy['i_no_festival'];?></td>
				<td><?php echo $salaryyy['total_i_no_festival'];?></td>

			</tr>

			<tr>
				<td><strong>COMPUTER</strong></td>
				<?php
				if($salaryyy['loan_computer']=='')
				{
					echo'<td>NA</td>';
				}
				else
				{
					echo'<td>'.$salaryyy['loan_computer'].'</td>';
				}
				$icomputer_loan_amount= $salaryyy['icomputer_amount']* $salaryyy['total_i_no_computer'];
				?>
              <td><?php echo $icomputer_loan_amount;?></td>
				<td><?php echo $salaryyy['icomputer_amount'];?></td>
				<td><?php echo $salaryyy['i_no_computer'];?></td>
				<td><?php echo $salaryyy['total_i_no_computer'];?></td>

			</tr>


			</table>

		 </td>
		 </tr>

		 <tr>

		 			<td colspan="6">
			<table   align="center">

				<tr>

				<td><strong>Gross Salary :</td>

		<td align="right"><input  style="background-color:#deeec8;" size="7"    type="text"  readonly name="net_salary" id="net_salary" value="<?php echo $salaryyy['gross_salary'];?>"></td>
				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>


				<td align="right"><strong>Total Deductions : </strong></td>

				<td align="right"><input  style="background-color:#deeec8;" size="7"    type="text"  readonly name="net_salary" id="net_salary" value="<?php echo $salaryyy['alldudection'];?>"></td>

				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
				<td align="right"><strong>Net Salary : </strong></td>

				<td align="right"><input  style="background-color:#deeec8;" size="7"    type="text"  readonly name="net_salary" id="net_salary" value="<?php echo $salaryyy['net_salary'];?>"></td>
				</tr>

			</table>
			</td>
		 </tr>


</table>


</td>

</tr>

</table>

	</body>
<html>
