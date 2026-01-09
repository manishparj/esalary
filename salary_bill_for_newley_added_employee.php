<?php
include 'top.php';
include 'connections/mysqlconn.php';
//$payyear=2021;
$payyear=date("Y");
$dbname = "salary_".$_SESSION['tablename']."";
$sql="select paymonth,payyear from $dbname where payyear='".$payyear."' order by paymonth desc limit 1";
@$rss=mysqli_query($conn,$sql);
@$row1=mysqli_fetch_assoc($rss);
$paymonth = $row1['paymonth'];
$payyear= $row1['payyear'];
//$paymonth = 2;
//$payyear= 2019;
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
	<br><br>
		<form name="newley_added_employee" method="POST" action="add_newemp_salary.php">
		<table align="center" width="70%" height="80" border="1" bgcolor="#bedf9e" class="search-table">
			<thead>
				<tr align="left" style="background-color:#669933">
				    <th><input type="checkbox" id="selectall"/></th>
					<th>Employee Code</th>
					<th>Employee Name</th>
					<th>Desgination</th>
					<th>Bill Category</th>
					<th>Pay Level(Grade Pay)</th>
					<th>Pay Index(Basic Pay)</th>
					
				</tr>
			</thead>
			<tbody>
			<?php
			$checkrow='';
			
				@$str1="select * from employee_details where del1=0 and emp_status='Regular' and emp_verified='1'";
				@$rs=mysqli_query($conn,$str1);
				@$row_cnt=mysqli_num_rows($rs);
				while(@$rowss=mysqli_fetch_assoc($rs))
				{
					
		            @$str11="select count(*) as cnt from $dbname where paymonth='".@$paymonth."' and payyear='".@$payyear."' and  e_code='".$rowss['emp_code']."'";
					
					@$rss=mysqli_query($conn,$str11);	
					@$row1=mysqli_fetch_assoc($rss);
					if(@$row1['cnt']==0)
					{
		    ?>
							 <tr>
							    <td><input type="checkbox" class="case" name="case[]" value="<?php echo $rowss['emp_code']; ?>"/></td>
								<td><?php echo $rowss['emp_code'];?></td>
								<td><?php echo $rowss['employee_name'];?></td>
								<td><?php echo $rowss['designation'];?></td>
								<td><?php echo $rowss['billcat'];?></td>
								<td><?php echo $rowss['pay_level'];?>(<?php echo $rowss['gradepay'];?>)</td>
								<td><?php echo $rowss['pay_index'];?>(<?php echo $rowss['present_basic_pay'];?>)</td>
							</tr>
			<?php
					}
					
				}
				
			?>	
			<input type="hidden" name="create_salary_month" value="<?php echo $paymonth;?>" >
			<input type="hidden" name="payyear" value="<?php echo $payyear;?>" >
			
				<tr>
				<td align="center" colspan="8">
				<a style="display:none" style='text-decoration: none !important; font-size: 14px;' class="blue-btn btn" onclick = "if (! confirm('Are you sure you want to create salary')){ return false; }"  href="add_newemp_salary.php?create_salary_month=<?php echo $paymonth;?>&payyear=<?php echo $payyear;?>"><input style="display:none" type="button"  id="createsalaryy" value="Create Salary Bill For Newley Added Employee"/></a>
				
				<button name="create" id="submit" value="create new salary"  class="button button2"><strong>Create Salary Bill For Newley Added Employee</strong></button>
				</td>
				
				</tr>
					
				
			</tbody>
		</table>
		</form>
	</body>
<html>