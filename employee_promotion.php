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
	</head>
	<body>


<tr></td>
	 
		<table width="100%" height="72" border="1" bgcolor="#bedf9e" class="search-table">
		<span style="float:center;">Bill Category
<select onChange="location = this.options[this.selectedIndex].value;" name="billcat" id="billcat">
	
	<?php
	echo'<option value="employee_promotion.php?billcat=999">All Bills</option>';
	$sqlquery="select billcat from emp_increament group by billcat";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);

	while(@$billcat=mysqli_fetch_assoc($rsss))
	{
		if($_GET['billcat']==$billcat['billcat'])
		{
			$sel='selected';
		}
		else
		{
			$sel='';
		}
		echo'<option value="employee_promotion.php?billcat='.$billcat['billcat'].' '.$sel.'>'.$billcat['billcat'].'</option>';
	}
	?>
	
	
</select></span>


			<thead bgcolor="#8dc654">
				<tr Style="text-align:left">
					<th>Employee Code</th>
					<th>Employee Name</th>
					<th>Desgination</th>
					<th>Bill Category</th>
					<th width="200px">Pay Level(Grade Pay)</th>
					<th width="150px">Pay Index(Basic Pay)</th>
					<th width="150px">Date Of entry into present scale</th>
					
					<th><strong>Edit Action</strong></th>
				  
					 
					
				</tr>
			</thead>
			<tbody>
			<?php
			$first=0;
			$str1="select * from employee_details where  emp_verified=1";
             if ($_GET['billcat']!=999) $str1.=" and billcat='".$_GET['billcat']."'";		
    		
			$rs=mysqli_query($conn,$str1);
			while($row1=mysqli_fetch_assoc($rs))
			{
			?>
				<tr>
					<td><?php echo $row1['emp_code']?></td>
					<td><?php echo $row1['employee_name']?></td>
					<td><?php echo $row1['designation']?></td>
					<td><?php echo $row1['billcat']?></td>
					<td><?php echo $row1['pay_level']?>(<?php echo $row1['gradepay']?>)</td>
					<td><?php echo $row1['pay_index']?>(<?php echo $row1['present_basic_pay']?>)</td>
                    <td><?php echo  $row1['doe_present_scale'];?></td>
						
					<?php
                   if(@$_SESSION['prevelege1']=='admin')

				   {
				   ?>
					<td><a style="text-decoration: none !important; font-size: 14px; color: #000;"  href="edit_employee_promotion.php?empcode=<?php echo $row1['emp_code']; ?>&billcat=<?php echo $_GET['billcat']?>"><input type='button'  value='Edit'></a></td>
				   <?php
				   }
				   else
				   {
					   echo'<td></td>';
				   }
				   ?>
						
				</tr>
				
			<?php
			}
			?>
				
			</tbody>
		</table>
	</body>
<html>

