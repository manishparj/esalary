<!DOCTYPE html>
<?php
include 'top.php';
include 'connections/mysqlconn.php';
if ($_SESSION['uid']=='')
{	
?>
<script>  window.location.href = "login.php"; </script>
<?php 
} 
@$dbname = "salary_".$_SESSION['fy']."";
if (isset($_GET["search"]))    
$search=$_GET["search"];
else
$search="";
$monthNum=$_SESSION['paymonth'];
$monthName = date("F", mktime(0, 0, 0, $monthNum, 10));

@$sqlquery="select * from institute_list where institute_id='".$_SESSION['institute_id']."'";
@$rss=mysqli_query($conn,$sqlquery);
@$institute=mysqli_fetch_assoc($rss);
$paymonth=$_SESSION['paymonth'];
$payyear=$_SESSION['payyear'];
$bcat=$_SESSION['billcat'];
$dbname = "salary_".$_SESSION['tablename']."";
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
	
	$case = $_SESSION['case'];	
 $loan_type=$_GET['loan_type'];
 $ded_type=strip_tags($_GET['ded_type']);
 $ded_type=$_GET['ded_type'];
 $urlded=$ded_type.'_'.$loan_type;		
?>

<html>
<head>
		
		<script type="text/javascript" src="js/table-script.js"></script>
		<script type="text/javascript" src="js/html-table-search.js"></script>
		<script type="text/javascript">
			$(document).ready(function(){
				$('table.search-table').tableSearch({
					searchText:'Search Value',
					searchPlaceHolder:'Input Value'
				});
			});
		</script>
		<script type="text/javascript">
			$(document).ready(function(){
				$('table.search-tables').tableSearch({
					searchText:'Search Value',
					searchPlaceHolder:'Input Value'
				});
			});
		</script>
		
		<script type="text/javascript">
			$(document).ready(function(){
				$('table.search-tabless').tableSearch({
					searchText:'Search Value',
					searchPlaceHolder:'Input Value'
				});
			});
		</script>
		
		 <script type="text/javascript">     
        function PrintDiv() {    
           var divToPrint = document.getElementById('divToPrint');
           var popupWin = window.open('', '_blank', 'width=300,height=300');
           popupWin.document.open();
           popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
            popupWin.document.close();
                }
     </script>
	 
	 	
	 <script>
function scrollWin(x, y) {
    window.scrollBy(x, y);
}
</script>
	 <style>

buttonn {
    position: fixed;
}
table tbody tr td {
  font-size: 20px;
}
</style>
	</head>
	<body>
	
<table width="100%" style="height: 100%;" cellpadding="10" cellspacing="0" border="0">

<tr>
<!-- ============ LEFT COLUMN (MENU) ============== -->
<td width="20%" valign="top" bgcolor="#999f8e">
<table width="100%" height="100" border="1" align="left"  bgcolor="#bedf9e" class="search-table">

			<thead bgcolor="#8dc654">
				<tr Style="text-align:left">
				    <th>S.No</th>
					<th>Deduction</th>
					<th>Action</th>

				
			
				</tr>
			</thead>
			<tbody>
			
		
			<?php
			$first=0;
				
			$sqlquery="select * from deduction_schedule where del1='0' order by dud_order Asc";
			
			$rsss=mysqli_query($conn,$sqlquery);
			@$roww=mysqli_num_rows($rsss);
			$i=1;
			while(@$ded=mysqli_fetch_assoc($rsss))
			{
			
			?>
					
			
							<tr bgcolor="#bfdf9f">

							     <td><?php echo $i;?></td>
								 <td><?php echo strtoupper($ded['deduction']);?></td>
								
								<td><a href="single_deduction_schedule.php?deduction=<?php echo $ded['deduction'];?>&ded_type=<?php echo $ded['deduction_value'];?>&other=2">View</a></td>								
								
							</tr>
														
						<?php
						$i++;
				}
				
				
				?>
				
				
				
				<?php
				
				
				$dedArr = array();
		$sqlquery11="select deduction_full_name from type_of_deduction where del1=0";
		$rsss11=mysqli_query($conn,$sqlquery11);
		while(@$salary11=mysqli_fetch_assoc($rsss11))
			{
				foreach($case as $value)
				{
					$sqlquery2="SELECT sum(if(`other_ded1`='".$salary11['deduction_full_name']."',`other_ded_amt1`,0)) as ded1 ";
					$sqlquery2.=", sum(if(`other_ded2`='".$salary11['deduction_full_name']."',`other_ded_amt2`,0)) as ded2 ";
					$sqlquery2.=", sum(if(`other_ded3`='".$salary11['deduction_full_name']."',`other_ded_amt3`,0)) as ded3 ";
					$sqlquery2.=", sum(if(`other_ded4`='".$salary11['deduction_full_name']."',`other_ded_amt4`,0)) as ded4 ";
					$sqlquery2.=", sum(if(`other_ded5`='".$salary11['deduction_full_name']."',`other_ded_amt5`,0)) as ded5 ";
					$sqlquery2.="FROM $dbname where paymonth='".$paymonth."' and e_code='".$value."'";				
					$rsss2=mysqli_query($conn,$sqlquery2);
					@$salary2=mysqli_fetch_assoc($rsss2);
					if($salary2['ded1']+$salary2['ded2']+$salary2['ded3']+$salary2['ded4']+$salary2['ded5']>0) 
					{
					?>			<tr bgcolor="#bfdf9f">
									 <td><?php echo $i;?></td>
									 <td><?php echo $salary11['deduction_full_name'];?></td>
									
									 <td><a href="single_loan_deduction.php?eduction=<?php echo $salary11['deduction_full_name'];?>&ded_type=<?php echo $salary11['deduction_full_name'];?>&other=1">View</a></td>								
									 
								</tr>
					<?php
					}
				}
				
			}
				?>		
																
				 <tr bgcolor="#bfdf9f">
							     <td><?php echo $Z=$i+1;?></td>
								 <td>CAR ADVANCE</td>
								
								 <td><a href="single_loan_deduction.php?deduction=CAR ADVANCE&ded_type=car&loan_type=Advance&other=1">View</a></td>								
								 
						 </tr>
						 
						   
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $a=$Z+1?></td>
								 <td>CAR INTEREST</td>
									
								 <td><a href="single_loan_deduction.php?deduction=CAR INTEREST&ded_type=car&loan_type=Interest&other=1">View</a></td>								
								 
						 </tr>
						 
						 <!-- <tr bgcolor="#bfdf9f">
							     <td><?php echo $b=$a+1?></td>
								 <td>GPF ADVANCE</td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=GPF ADVANCE&ded_type=gpf&loan_type=Advance&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=GPF ADVANCE&ded_type=gpf&loan_type=Advance&other=1">View</a></td>								
								 <?php
								 }
								 ?>
						 </tr>
						 
						   
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $C=$b+1?></td>
								 <td>GPF INTEREST</td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=GPF INTEREST&ded_type=gpf&loan_type=Interest&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=GPF INTEREST&ded_type=gpf&loan_type=Interest&other=1">View</a></td>								
								 <?php
								 }
								 ?>
						 </tr>-->
						 
						 
						 
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $D=$C+1?></td>
								 <td>HBA ADVANCE</td>

								 <td><a href="single_loan_deduction.php?deduction=HBA ADVANCE&ded_type=hba&loan_type=Advance&other=1">View</a></td>								
								 
						 </tr>
						 
						   
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $E=$D+1?></td>
								 <td>HBA INTEREST</td>
								
								 <td><a href="single_loan_deduction.php?deduction=HBA INTEREST&ded_type=hba&loan_type=Interest&other=1">View</a></td>								
								 
						 </tr>
						 
						 
						 
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $F=$E+1?></td>
								 <td>FAN ADVANCE</td>
								
								 <td><a href="single_loan_deduction.php?deduction=FAN ADVANCE&ded_type=fan&loan_type=Advance&other=1">View</a></td>								
								
						 </tr>
						 
						   
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $G=$F+1?></td>
								 <td>FAN INTEREST</td>
								
								 <td><a href="single_loan_deduction.php?deduction=FAN INTEREST&ded_type=fan&loan_type=Interest&other=1">View</a></td>								
								 
						 </tr>
						 
						 
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $H=$G+1?></td>
								 <td>CYCLE ADVANCE</td>
								
								 <td><a href="single_loan_deduction.php?deduction=CYCLE ADVANCE&ded_type=cycle&loan_type=Advance&other=1">View</a></td>								
								
						 </tr>
						 
						   
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $J=$H+1?></td>
								 <td>CYCLE INTEREST</td>
								
								 <td><a href="single_loan_deduction.php?deduction=CYCLE INTEREST&ded_type=cycle&loan_type=Interest&other=1">View</a></td>								
								 
						 </tr>
						 
						 
						 
						   <tr bgcolor="#bfdf9f">
							     <td><?php echo $K=$J+1?></td>
								 <td>SCOOTER ADVANCE</td>
								
								 <td><a href="single_loan_deduction.php?deduction=SCOOTER ADVANCE&ded_type=scooter&loan_type=Advance&other=1">View</a></td>								
								 
						 </tr>
						 
						   
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $L=$K+1?></td>
								 <td>SCOOTER INTEREST</td>
								 
								 <td><a href="single_loan_deduction.php?deduction=SCOOTER INTEREST&ded_type=scooter&loan_type=Interest&other=1">View</a></td>								
								 
						 </tr>
						 
						 
						 <tr bgcolor="#bfdf9f">
							     <td><?php echo $M=$L+1?></td>
								 <td>FESTIVAL ADVANCE</td>
								
								 <td><a href="single_loan_deduction.php?deduction=FESTIVAL ADVANCE&ded_type=festival&loan_type=Advance&other=1">View</a></td>								
								
						 </tr>
						 
						   
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $N=$M+1?></td>
								 <td>FESTIVAL INTEREST</td>
								
								 <td><a href="single_loan_deduction.php?deduction=FESTIVAL INTEREST&ded_type=festival&loan_type=Interest&other=1">View</a></td>								
								
						 </tr>
						 
						
						 
						   
							 <tr bgcolor="#bfdf9f">
							     <td><?php echo $O=$N+1?></td>
								 <td>COMPUTER ADVANCE</td>
								
								 <td><a href="single_loan_deduction.php?deduction=COMPUTER ADVANCE&ded_type=computer&loan_type=Advance&other=1">View</a></td>								
								 
						 </tr>
						 
						   
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $P=$O+1?></td>
								 <td>COMPUTER INTEREST</td>
								
								 <td><a href="single_loan_deduction.php?deduction=COMPUTER INTEREST&ded_type=computer&loan_type=Interest&other=1">View</a></td>								
								
						 </tr>				
																		
				
			</tbody>
		</table>
</td>

<!-- ============ RIGHT COLUMN (CONTENT) ============== -->
<td width="80%" valign="top" >
<?php
				@$first=0;
			
			@$i=1;
			@$tot=0;
			@$str1='';
			@$str2='';
			@$testing='';
			foreach($case as $value)
			{
				   
					  @$sqlqueryy="select * from $dbname where paymonth='".$_GET['ded_month']."' and payyear='".$payyear."' and loan_".$_GET['ded_type']."='".$_GET['loan_type']."' and e_code='".$value."'";

					 
			$rsss=mysqli_query($conn,$sqlqueryy);
			@$roww=mysqli_num_rows($rsss);
			
			
				while(@$ded=mysqli_fetch_assoc($rsss))
				{
					
					@$ss= "select * from employee_details where emp_code='".$ded['e_code']."'";
					@$rss=mysqli_query($conn,$ss);
					@$emp=mysqli_fetch_assoc($rss);
				
					 if($emp['chk_car_adv']==$urlded || $emp['chk_car_int']==$urlded || $emp['chk_hba_adv']==$urlded ||  $emp['chk_hba_int']==$urlded || $emp['chk_gpf_adv']==$urlded
     					 || $emp['chk_gpf_int']==$urlded || $emp['chk_fan_adv']==$urlded || $emp['chk_fan_int']==$urlded || $emp['chk_cycle_adv']==$urlded
						 || $emp['chk_cycle_int']==$urlded|| $emp['chk_scooter_adv']==$urlded || $emp['chk_scooter_int']==$urlded
						 || $emp['chk_computer_adv']==$urlded || $emp['chk_computer_int']==$urlded || $emp['chk_festival_adv']==$urlded|| $emp['chk_festival_int']==$urlded)
					 {
						 
						    @$testing+=$ded['i'.$_GET['ded_type'].'_amount'];
							
				
								@$str2.=$emp['emp_code'] .'&nbsp;'.$emp['employee_name'].'&nbsp;'.$_GET['deduction'].':&nbsp; '.$ded['i'.$_GET['ded_type'].'_amount'].'<br>';
							    
							    
					 }
				}
			}
                        @$str1.='<strong>Total Outgoing Deductions :'.$testing.'</strong>';	
                      						
			

			echo '<p align="left">'.$str2.'';
			echo @$str1.'</p>';
			
			
			?>
			<p>
<p><a href="create_salary_bill_single_employee.php?salary_month=<?php echo $paymonth; ?>&billcat=<?php echo $bcat; ?>"><button>Back</button></a></p>

<button onclick="PrintDiv();">Print Deduction Schedule</button>
<div id="divToPrint">
<table border="1" height="100px"  width="100%" align="center"  class="search-tables">

 <thead>
 	<tr>
	
	<tr><td align="center" colspan="10"><strong>Schedule for the Recovery Of <?php echo  $_GET['deduction'];?> Subsciption For the month of <?php echo  $monthName;?> <?php echo $payyear;?> &nbsp; &nbsp;&nbsp;&nbsp;&nbsp; </strong></td></tr>
	<tr><td colspan="10" align="left">BILL No. :2019/2020/950/PAY BILL <br> Adjustable By : 001111 ICMR, ANSARI NAGAR, RING ROAD, NEAR AIIMS NEW DELHI<BR>
		Paybill category : <?php echo $bcat; ?>			
	</td></tr>

	</tr>
	
	<tr>
	<td><strong>S.NO</strong></td>
	<td><strong>Employee Code</strong></td>
   <td><strong>Employee Name</strong></td>
   <td><strong>Employee Designation</strong></td>
   <?php
   if($_GET['ded_type']=='gpf')
   {
	   echo'<td><strong>GPF A/c Number</strong></td>';
   }
   ?>
   <td><strong>Ammount</strong></td>
   <td><strong>Installment</strong></td>
   <td><strong>Sacntioned Amt</strong></td>
   <td><strong>Recovered Amt</strong></td>
   <td><strong>Amt to Be Recovered</strong></td>

   
	</tr>
	</thead>
			<tbody>
	<?php
			$first=0;
		    $i=1;
			$tot=0;
				   
				  foreach($case as $value)
				  {				  
					  $sqlqueryy="select * from $dbname where paymonth='".$paymonth."' and payyear='".$payyear."' and loan_".$_GET['ded_type']."='".$_GET['loan_type']."' and e_code='".$value."'";
			
					
			$rsss=mysqli_query($conn,$sqlqueryy);
			@$roww=mysqli_num_rows($rsss);
			
		
				while(@$ded=mysqli_fetch_assoc($rsss))
				{

					
					@$ss= "select * from employee_details where emp_code='".$ded['e_code']."'";
					@$rss=mysqli_query($conn,$ss);
					@$emp=mysqli_fetch_assoc($rss);
					
					 if($emp['chk_car_adv']!=$urlded && $emp['chk_car_int']!=$urlded && $emp['chk_hba_adv']!=$urlded &&  $emp['chk_hba_int']!=$urlded && $emp['chk_gpf_adv']!=$urlded
     					 && $emp['chk_gpf_int']!=$urlded && $emp['chk_fan_adv']!=$urlded && $emp['chk_fan_int']!=$urlded && $emp['chk_cycle_adv']!=$urlded
						 && $emp['chk_cycle_int']!=$urlded && $emp['chk_scooter_adv']!=$urlded && $emp['chk_scooter_int']!=$urlded
						 && $emp['chk_computer_adv']!=$urlded && $emp['chk_computer_int']!=$urlded && $emp['chk_festival_adv']!=$urlded && $emp['chk_festival_int']!=$urlded)
					 {
					
							$recovered_amt=$ded['i'.$_GET['ded_type'].'_amount']*$ded['i_no_'.$_GET['ded_type'].''];
							$amt_rec=$ded['i'.$_GET['ded_type'].'_loan_amount']-$recovered_amt;
							$tot+=$ded['i'.$_GET['ded_type'].'_amount'];
							echo'
							<tr>
							<td>'.$i.'</strong></td>
							<td>'.$ded['e_code'].'</td>
						   <td>'.$ded['e_name'].'</td>
						   <td>'.$ded['e_designation'].'</td>';
						   if($_GET['ded_type']=='gpf')
						   {
							   echo'<td>'.$emp['gpf_cpf_ac_no'].'</td>';
						   }
						   echo'<td>'.$ded['i'.$_GET['ded_type'].'_amount'].'</td>
						   <td>'.$ded['i_no_'.$_GET['ded_type'].''].'/'.$ded['total_i_no_computer'].'</td>
						   <td>'.$ded['i'.$_GET['ded_type'].'_loan_amount'].'</td>
						   <td>'.$recovered_amt.'</td>
						   <td>'.$amt_rec.'</td>

						   
							</tr>';
							$i++;
					 }
							
				}
			}
				echo'<tr>
				<td colspan="4"><strong>Total</strong></td>
				<td colspan="6+69-" align="left"><strong>'.$tot.'</strong></td>
				
				
				</tr>';
				

			?>
			
  </tbody>
</table>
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

<?php
			$first=0;
			
				foreach($case as $value)
				{
				   
					  $sqlqueryy="select * from $dbname where paymonth='".$paymonth."' and payyear='".$payyear."' and loan_".$_GET['ded_type']."='".$_GET['loan_type']."' and e_code='".$value."'";
			
			$rsss=mysqli_query($conn,$sqlqueryy);
			@$roww=mysqli_num_rows($rsss);
			$i=1;
			$tot=0;
			
				while(@$ded=mysqli_fetch_assoc($rsss))
				{
					@$ss= "select * from employee_details where emp_code='".$ded['e_code']."'";
					@$rss=mysqli_query($conn,$ss);
					@$emp=mysqli_fetch_assoc($rss);
					
					 if($emp['chk_car_adv']==$urlded || $emp['chk_car_int']==$urlded || $emp['chk_hba_adv']==$urlded ||  $emp['chk_hba_int']==$urlded || $emp['chk_gpf_adv']==$urlded
     					 || $emp['chk_gpf_int']==$urlded || $emp['chk_fan_adv']==$urlded || $emp['chk_fan_int']==$urlded || $emp['chk_cycle_adv']==$urlded
						 || $emp['chk_cycle_int']==$urlded || $emp['chk_scooter_adv']==$urlded || $emp['chk_scooter_int']==$urlded
						 || $emp['chk_computer_adv']==$urlded || $emp['chk_computer_int']==$urlded || $emp['chk_festival_adv']==$urlded || $emp['chk_festival_int']==$urlded)
					 {
					
							$recovered_amt=$ded['i'.$_GET['ded_type'].'_amount']*$ded['i_no_'.$_GET['ded_type'].''];
							$amt_rec=$ded['i'.$_GET['ded_type'].'_loan_amount']-$recovered_amt;
							$tot+=$ded['i'.$_GET['ded_type'].'_amount'];
							
							?>
							
							 <script type="text/javascript">     
        function PrintDivv<?php echo $emp['emp_code'];?>() {    
           var divToPrint = document.getElementById('divToPrintt<?php echo $emp['emp_code'];?>');
           var popupWin = window.open('', '_blank', 'width=300,height=300');
           popupWin.document.open();
           popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
            popupWin.document.close();
                }
     </script>

<button onclick="PrintDivv<?php echo $emp['emp_code'];?>();">Print Deduction Schedule</button>
<div id="divToPrintt<?php echo $emp['emp_code'];?>">
<table border="1" height="100px"  width="100%" align="center"  class="search-tabl">
 <thead>
 	<tr>
	
	<tr><td align="center" colspan="10"><strong>Schedule for the Recovery Of <?php echo  $_GET['deduction'];?> Subsciption For the month of <?php echo  $monthName;?> <?php echo date('Y');?>&nbsp; &nbsp;&nbsp;&nbsp;&nbsp; (<?php if($_GET['billcat']!=999) echo $final; else echo 'Draft';?>)</strong></td></tr>
	<tr><td colspan="10" align="left">BILL No. :2018/2019/    <br> Adjustable By : 
	<?php  if($emp['chk_car_adv']==$urlded) { echo $emp['add_caradv'];}?><?php  if($emp['chk_car_int']==$urlded) { echo $emp['add_carint'];}?>
	<?php  if($emp['chk_gpf_adv']==$urlded) { echo $emp['add_gpfadv'];}?><?php  if($emp['chk_gpf_int']==$urlded) { echo $emp['add_gpfint'];}?>
	<?php  if($emp['chk_hba_adv']==$urlded) { echo $emp['add_hbaadv'];}?><?php  if($emp['chk_hba_int']==$urlded) { echo $emp['add_hbaint'];}?>
	<?php  if($emp['chk_fan_adv']==$urlded) { echo $emp['add_fanadv'];}?><?php  if($emp['chk_fan_int']==$urlded) { echo $emp['add_fanint'];}?>
	<?php  if($emp['chk_scooter_adv']==$urlded) { echo $emp['add_scooteradv'];}?><?php  if($emp['chk_scooter_int']==$urlded) { echo $emp['add_scooterint'];}?>
	<?php  if($emp['chk_cycle_adv']==$urlded) { echo $emp['add_cycleadv'];}?><?php  if($emp['chk_cycle_int']==$urlded) { echo $emp['add_cycleint'];}?>
	<?php  if($emp['chk_computer_adv']==$urlded) { echo $emp['add_computeradv'];}?><?php  if($emp['chk_computer_int']==$urlded) { echo $emp['add_computerint'];}?>
	<?php  if($emp['chk_festival_adv']==$urlded) { echo $emp['add_festivaladv'];}?><?php  if($emp['chk_festival_int']==$urlded) { echo $emp['add_festivalint'];}?><br>

		Paybill category : <?php echo $bcat; ?>			
	</td></tr>

	</tr>
	
	<tr>
	<td><strong>S.NO</strong></td>
	<td><strong>Employee Code</strong></td>
   <td><strong>Employee Name</strong></td>
   <td><strong>Employee Designation</strong></td>
   <td><strong>Ammount</strong></td>
   <td><strong>Installment</strong></td>
   <td><strong>Sacntioned Amt</strong></td>
   <td><strong>Recovered Amt</strong></td>
   <td><strong>Amt to Be Recovered</strong></td>

   
	</tr>
	</thead>
			<tbody>
	<?php
			
							echo'
							<tr>
							<td>'.$i.'</strong></td>
							<td>'.$ded['e_code'].'</td>
						   <td>'.$ded['e_name'].'</td>
						   <td>'.$ded['e_designation'].'</td>
						   <td>'.$ded['i'.$_GET['ded_type'].'_amount'].'</td>
						   <td>'.$ded['i_no_'.$_GET['ded_type'].''].'/'.$ded['total_i_no_computer'].'</td>
						   <td>'.$ded['i'.$_GET['ded_type'].'_loan_amount'].'</td>
						   <td>'.$recovered_amt.'</td>
						   <td>'.$amt_rec.'</td>

						   
							</tr>
							
					
					 <tr>
				<td colspan="4"><strong>Total</strong></td>
				<td colspan="" align="left"><strong>'.$tot.'</strong></td>
				
				
				</tr>';
				$i++;
				 
				?>
			
  </tbody>
</table>
</div>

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


	<?php
					 }
							
				}
				
				
				}
						
			?>
			

</td>


</tr>

</table>
	
	</body>
<html>


