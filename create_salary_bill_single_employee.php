<?php
include 'top.php';
include 'connections/mysqlconn.php';
$dbname = "salary_".$_SESSION['tablename']."";
$sql="select paymonth,payyear from $dbname where payyear='".$payyear."' order by paymonth desc limit 1";
@$rss=mysqli_query($conn,$sql);
@$row1=mysqli_fetch_assoc($rss);
$paymonth = $row1['paymonth'];
$payyear  = $row1['payyear'];
if (isset($_GET["billcat"]))    
$bcat=$_GET["billcat"];
else
$bcat="999";
if(@$_REQUEST['monthly_paybill'])
{
	$case = $_REQUEST['case'];
	$_SESSION['case']     = $case;
	$_SESSION['paymonth'] = $paymonth;
	$_SESSION['payyear']  = $payyear;
	$_SESSION['billcat']  = $bcat;
	echo'<script>window.location.href="single_monthly_paybill.php"</script>'; 
}
if(@$_REQUEST['bank_schedule'])
{
	$case = $_REQUEST['case'];
	$_SESSION['case']     = $case;
	$_SESSION['paymonth'] = $paymonth;
	$_SESSION['payyear']  = $payyear;
	$_SESSION['billcat']  = $bcat;
	echo'<script>window.location.href="single_bank_schedule.php"</script>'; 
}
if(@$_REQUEST['forwarding_letter'])
{
	$case = $_REQUEST['case'];
	$_SESSION['case']     = $case;
	$_SESSION['paymonth'] = $paymonth;
	$_SESSION['payyear']  = $payyear;
	$_SESSION['billcat']  = $bcat;
	echo'<script>window.location.href="single_forwarding_letter.php"</script>'; 
}
if(@$_REQUEST['deduction_schedule'])
{
	$case = $_REQUEST['case'];
	$_SESSION['case']     = $case;
	$_SESSION['paymonth'] = $paymonth;
	$_SESSION['payyear']  = $payyear;
	$_SESSION['billcat']  = $bcat;
	echo'<script>window.location.href="single_deduction_schedule.php?deduction=GPF&ded_type=subs_gpf"</script>'; 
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


<select  name="salary_month" id="salary_month">
	
	<?php
	 $monthName = date("F", mktime(0, 0, 0, $paymonth, 10));			 	
	?>
	<option value='<?php echo $paymonth; ?>'><?php echo $monthName; ?></option>
	
	
</select>




	<strong>Bill Category</strong>
<select onchange="location = this.options[this.selectedIndex].value;" name="billcat" id="billcat">
	<option selected="" disabled="">Select Bill Category</option>
	<?php
	
	 $str1="select DISTINCT BILLCAT as bill_category from $dbname  where paymonth='".$paymonth."' and payyear='".$payyear."'";
	@$rs=mysqli_query($conn,$str1);
	while(@$billcat=mysqli_fetch_assoc($rs))
	{
		if($bcat == $billcat['bill_category'])
		{
			$sel='selected';
		}
		else{
		    $sel='';
		}
		echo'<option value="create_salary_bill_single_employee.php?billcat='.$billcat['bill_category'].'&salary_month='.$paymonth.'" '.$sel.'>'.$billcat['bill_category'].'</option>';
	}
	?>
</select>
<p>
	<br><br>
		<form name="newley_added_employee" method="POST" action="#">
		<table align="center" width="70%" height="80" border="1" bgcolor="#bedf9e" class="search-table">
			<thead>
				<tr align="left" style="background-color:#669933">
				    <th><input type="checkbox" id="selectall"/></th>
					<th>Employee Code</th>
					<th>Employee Name</th>
					<th>Desgination</th>
					<th>Gross Salary</th>
					<th>Dudection</th>
					<th>Net Salary</th>
					
				</tr>
			</thead>
			<tbody>
			<?php
			$checkrow='';
			
				
				if($bcat=='999') 
				{ 
				@$str1="select * from $dbname where paymonth='".@$paymonth."' and payyear='".@$payyear."'";
				}
				else{
					
					@$str1="select * from $dbname where paymonth='".@$paymonth."' and payyear='".@$payyear."' and  BILLCAT='".$bcat."'";
				}
			
				@$rs=mysqli_query($conn,$str1);
				@$row_cnt=mysqli_num_rows($rs);
				while(@$rowss=mysqli_fetch_assoc($rs))
				{
		    ?>
							<tr>
							    <td><input type="checkbox" class="case" name="case[]" value="<?php echo $rowss['e_code']; ?>"/></td>
								<td><?php echo $rowss['e_code'];?></td>
								<td><?php echo $rowss['e_name'];?></td>
								<td><?php echo $rowss['e_designation'];?></td>
								<td><?php echo $rowss['gross_salary'];?></td>
								<td><?php echo $rowss['alldudection'];?></td>
								<td><?php echo $rowss['net_salary'];?></td>
								
								
							</tr>
			<?php
				}
			?>	
			<input type="hidden" name="create_salary_month" value="<?php echo $paymonth;?>" >
			<input type="hidden" name="payyear" value="<?php echo $payyear;?>" >
			
				<tr>
				<td align="center" colspan="8">
				<button name="monthly_paybill" id="monthly_paybill" value="monthly_paybill"  class="button button2"><strong>Monthly Paybill</strong></button>
				<button name="bank_schedule" id="bank_schedule" value="bank_schedule"  class="button button2"><strong>Bank Schedule</strong></button>
				<button name="forwarding_letter" id="forwarding_letter" value="forwarding_letter"  class="button button2"><strong>Forwarding Letter</strong></button>
				<button name="deduction_schedule" id="deduction_schedule" value="deduction_schedule"  class="button button2"><strong>Deduction Schedule</strong></button>
		
				</td>
				
				</tr>
					
				
			</tbody>
		</table>
		</form>
	</body>
<html>