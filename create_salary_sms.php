<?php
include 'top.php';
include 'connections/mysqlconn.php';
@$dbname = "salary_".$_SESSION['fy']."";
$paymonth = $_GET['salary_month'];
if($_GET['smssent']==999){
	$smssent=999;
}
else{
	$smssent = $_GET['smssent'];
}

$payyear  =   $_SESSION['fy'];
if(@$_REQUEST['monthly_paybill'])
{
	print_r($_REQUEST);
	die;
	$case = $_REQUEST['case'];
	$_SESSION['case']     = $case;
	$_SESSION['paymonth'] = $paymonth;
	$_SESSION['payyear']  = $payyear;
	echo'<script>window.location.href="single_monthly_paybill.php"</script>'; 
}

?>
<html>
	<head>
		
		<script type="text/javascript" src="https://code.jquery.com/jquery-2.1.3.min.js"></script>
		<script type="text/javascript" src="js/html-table-searchs.js"></script>
		<script type="text/javascript">
			$(document).ready(function(){
				$('table.search-table').tableSearch({
					searchText:'Search Table',
					searchPlaceHolder:'Input Value'
				});
			});
		</script>
		<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.3.2/jquery.min.js"></script>
	<SCRIPT language="javascript">
$(function(){

	// add multiple select / deselect functionality
	$("#selectall").click(function () {
		  $('.case').attr('checked', this.checked);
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
	<style>
	.button {
  background-color: #008cba; /* Green */
  border: none;
  color: white;
  padding: 5px 32px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  margin: 4px 2px;
  cursor: pointer;
}

.button2 {background-color: #008cba;} /* Blue */
.button3 {background-color: #f44336;} /* Red */ 
.button4 {background-color: #669933; color: black;} /* Gray */ 
.button5 {background-color: #555555;} /* Black */
	</style>
	</head>
	<body>
	<p style="text-align:center">
		<strong>Pay Month</strong>
<select onchange="location = this.options[this.selectedIndex].value;" name="salary_month" id="salary_month">
	<option selected="" disabled="">Select Paymonth</option>
	<?php
	@$str1="SELECT DISTINCT paymonth as paymonth FROM $dbname ";
	@$rs=mysqli_query($conn,$str1);
	while(@$pmonth=mysqli_fetch_assoc($rs))
	{
		if($paymonth == $pmonth['paymonth'])
		{
			$sel='selected';
		}
		else{
		    $sel='';
		}
		   $monthName = date("F", mktime(0, 0, 0, $pmonth['paymonth'], 10));
		echo'<option value="create_salary_sms.php?salary_month='.$pmonth['paymonth'].'&smssent='.$smssent.'" '.$sel.'>'.$monthName.'</option>';
	}
	?>
</select>




	<strong>Sent SMS</strong>
<select onchange="location = this.options[this.selectedIndex].value;" name="smssent" id="smssent">
	<option selected="" disabled="">Select Option</option>
	<option value="create_salary_sms.php?salary_month=<?php echo $paymonth; ?>&smssent='999'">All</option>
	<option value="create_salary_sms.php?salary_month=<?php echo $paymonth; ?>&smssent='Y'">Yes</option>
	<option value="create_salary_sms.php?salary_month=<?php echo $paymonth; ?>&smssent='N'">No</option>

</select>
<p>
	<br><br>
		<form name="newley_added_employee" method="POST" action="sentsms.php">
		<table align="center" width="90%" height="80" border="1" bgcolor="#bedf9e" class="search-table">
			<thead>
				<tr align="left" style="background-color:#669933">
				    <th><input type="checkbox" id="selectall"/></th>
					<th>Employee Code</th>
					<th>Employee Name</th>
					<th>Mobile No</th>
					<th>Desgination</th>
					<th>Net Salary</th>
					<th>Sms Status</th>
					<th>Sent SMS Date</th>
					<th>Sms Text</th>
					
				</tr>
			</thead>
			<tbody>
			<?php
			$checkrow='';
			
				
				if($smssent=='999') 
				{ 
				@$str1="select * from $dbname where paymonth='".@$paymonth."' and payyear='".@$payyear."'";
		
				}
				else{
					
					@$str1="select * from $dbname where paymonth='".@$paymonth."' and payyear='".@$payyear."'";
				}
			
				$total=0;	
				@$rs=mysqli_query($conn,$str1);
				@$row_cnt=mysqli_num_rows($rs);
				while(@$rowss=mysqli_fetch_assoc($rs))
				{
					$total+=$rowss['net_salary'];
					
					@$s= "select * from employee_details where emp_code='".$rowss['e_code']."'";
					@$rs1=mysqli_query($conn,$s);
					@$row1=mysqli_fetch_assoc($rs1);
					
					@$sss= "select * from sent_sms where emp_code='".$rowss['e_code']."' and paymonth='".$paymonth."' and payyear='".$payyear."'";
					@$rsss1=mysqli_query($conn,$sss);
					@$row111=mysqli_fetch_assoc($rsss1);
								?>
							<tr>
							<?php if($rowss['e_code']==$row111['emp_code']) { echo'<td></td>'; } else { ?>
							    <td><input type="checkbox" class="case" name="case[]" value="<?php echo $rowss['e_code']; ?>"/></td>
							<?php } ?>
								<td><?php echo $rowss['e_code'];?></td>
								<td><?php echo $rowss['e_name'];?></td>
								<td><?php echo $row1['contact'];?></td>
								<td><?php echo $rowss['e_designation'];?></td>
								<td><?php echo $rowss['net_salary'];?></td>
								<?php if($row111['sms_sent']=='Y') { ?>
								<td>Yes</td>
								<td><?php echo $row111['sms_sent_dt'];?></td>
								<?php } else { ?>
								<td colspan="2">Sms Not Sent</td>
								<?php } ?>
								<td><?php echo $row111['sms_text'];?></td>
							</tr>
			<?php
				}
			?>	
			<input type="hidden" name="create_salary_month" value="<?php echo $paymonth;?>" >
			<input type="hidden" name="payyear" value="<?php echo $payyear;?>" >
			
			<tr>
			<td align="right" colspan="5"><strong>Total</strong></td>
			<td><?php echo $total; ?></td>
			</tr>
				<tr>
				<td align="center" colspan="9">
				<button disabled name="sendsms" id="sendsms" value="sendsms"  class="button button2"><strong>Sent SMS</strong></button>
				
				</td>
				
				</tr>
					
				
			</tbody>
		</table>
		</form>
	</body>
<html>