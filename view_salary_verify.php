<?php
include 'top.php';
include 'connections/mysqlconn.php';
if ($_SESSION['uid']=='')
{
	
?>
<script>  window.location.href = "login.php"; </script>
<?php 
} 


$no_of_fields=8;
$dbname = "employee_details";


if (isset($_GET["search"]))    
$search=$_GET["search"];
else
$search="";
//$payyear='2021';
$payyear= date("Y");
@$dbname = "salary_".$_SESSION['tablename']."";
$sql="select paymonth from $dbname where payyear=".$payyear." order by paymonth desc limit 1";
@$rss=mysqli_query($conn,$sql);
@$salary=mysqli_fetch_assoc($rss);
$lastmonth=$salary['paymonth'];
$monthName = date("F", mktime(0, 0, 0, $lastmonth, 10));


?>
<html>
	<head>
		
		<script type="text/javascript" src="js/table-script.js"></script>
		<script type="text/javascript" src="js/html-table-search.js"></script>
		<script type="text/javascript">
			$(document).ready(function(){
				$('table.search-table').tableSearch({
					searchText:'Search Table',
					searchPlaceHolder:'Input Value'
				});
			});
		</script>
		<script type="text/javascript">
$(function() {
$(".del_testing").click(function(){
var element = $(this);
var del_id = element.attr("id");
var info = 'id=' + del_id;
if(confirm("Are you sure you want to delete this?"))
{
 $.ajax({
   type: "POST",
   url: "delete_product.php",
   data: info,
   success: function(){
 }
});
  $(this).parents(".testing").animate({ backgroundColor: "#003" }, "slow")
  .animate({ opacity: "hide" }, "slow");
 }
return false;
});
});
</script>

	</head>
	<body>


	 
		<table width="100%" height="72" border="1" bgcolor="#bedf9e" class="search-table">
		<span style="float:center;">Bill Category
<select onChange="location = this.options[this.selectedIndex].value;" name="billcat" id="billcat">
	
	<?php
	echo'<option value="view_salary_verify.php?billcat=999">All Bills</option>';
	$sqlquery="select BILLCAT from $dbname where paymonth=".$lastmonth." and payyear=".$payyear." group by BILLCAT";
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
		echo'<option value="view_salary_verify.php?billcat='.$billcat['BILLCAT'].'" '.$sel.'>'.$billcat['BILLCAT'].'</option>';
	}
	?>
	
	
</select></span>


			<thead bgcolor="#8dc654">
			<tr>
			<th style="font-size:20px"  colspan="10">Change <?php echo $monthName; ?> <?php echo $payyear; ?>  Salary Status</th>
			</tr>
				<tr Style="text-align:left">
				    <th>S.no</th>
					<th>Employee Code</th>
					<th>Employee Name</th>
					<th>Desgination</th>
					<th>Bill Category</th>
					<th>Paymonth/Payyear</th>
					<th width="200px">Pay Level(Grade Pay)</th>
					<th width="150px">Pay Index(Basic Pay)</th>
					<th width="150px">Verified</th>
					<th><strong>Action</strong></th>
				  
					 
					
				</tr>
			</thead>
			<tbody>
			<?php
			$first=0;
	        $str1="select * from $dbname where paymonth='$lastmonth' and payyear='".$payyear."'";
             if ($_GET['billcat']!=999) $str1.=" and BILLCAT='".$_GET['billcat']."'";
			$str1.=" order by billcat, e_code asc";	
			$i=1;	
			$rs=mysqli_query($conn,$str1);
			
			while($row1=mysqli_fetch_assoc($rs))
			{
			?>
				<tr class="testing">
				<td><?php echo $i; ?></td>
					<td><?php echo $row1['e_code']?></td>
					<td><?php echo $row1['e_name']?></td>
					<td><?php echo $row1['e_designation']?></td>
					<td><?php echo $row1['BILLCAT']?></td>
					<td><?php echo $row1['paymonth']?>/<?php echo $row1['payyear']?></td>
					<td><?php echo $row1['pay_level']?>(<?php echo $row1['grade_pay']?>)</td>
					<td><?php echo $row1['pay_index']?>(<?php echo $row1['bp']?>)</td>
					<?php
					if($row1['verify']==1)
					{
						echo'<td align="center"><img width="35px" height="35px" src="pics/right.png"></td>';
					}
					else
					{
						echo'<td align="center"><img width="35px" height="35px" src="pics/wrong.png"></td>';
					}	
					?>	
					<?php
                   if(@$_SESSION['prevelege1']=='admin' || @$_SESSION['prevelege1']=='user1' || @$_SESSION['prevelege1']== $row1['billcat'])

				   {
				   ?>
					
				   <td><a style="text-decoration: none !important; font-size: 14px; color: #000;" href="edit_salary_change_status.php?salary_id=<?php echo $row1['salary_id']; ?>&e_code=<?php echo $row1['e_code']; ?>&billcat=<?php echo $_GET['billcat'];?>"><input type="button" value="Change Status"></a></td>
				   <?php
				   }
				   else
				   {
					   echo'<td></td>';
				   }
				   ?>
						
				</tr>
				
			<?php
			$i++;
			}
			?>
				
			</tbody>
		</table>
	</body>
<html>

