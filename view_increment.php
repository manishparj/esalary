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
<tr ><td>

<tr></td>
	 
		<table width="100%" height="72" border="1" bgcolor="#bedf9e" class="search-table">
		&nbsp;&nbsp;&nbsp;<span style="float:center;">Bill Category
<select onChange="location = this.options[this.selectedIndex].value;" name="billcat" id="billcat">
	
	<?php
	echo'<option value="view_increment.php?billcat=999&verified='.$_GET['verified'].'&add_year='.$_GET['add_year'].'">All Bills</option>';
	$sqlquery="select billcat from emp_increament where add_year='".$_GET['add_year']."' group by billcat";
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
		echo'<option value="view_increment.php?billcat='.$billcat['billcat'].'&verified='.$_GET['verified'].'&add_year='.$_GET['add_year'].'" '.$sel.'>'.$billcat['billcat'].'</option>';
	}
	?>
	
	
</select></span>

		&nbsp;&nbsp;&nbsp;<span style="float:center;">Increment Verified
<select onChange="location = this.options[this.selectedIndex].value;" name="emp_verify" id="emp_verify">
	
	<?php
	echo'<option '.($_GET['verified']=='all'?'selected':'').' value="view_increment.php?verified=all&billcat='.$_GET['billcat'].'&add_year='.$_GET['add_year'].'">All</option>';
	echo'<option '.($_GET['verified']=='1'?'selected':'').' value="view_increment.php?verified=1&billcat='.$_GET['billcat'].'&add_year='.$_GET['add_year'].'">Yes</option>';
	echo'<option '.($_GET['verified']=='0'?'selected':'').' value="view_increment.php?verified=0&billcat='.$_GET['billcat'].'&add_year='.$_GET['add_year'].'">No</option>';
	?>
	
	
</select></span>

		&nbsp;&nbsp;&nbsp;<span style="float:center;">Year
<select onChange="location = this.options[this.selectedIndex].value;" name="billcat" id="billcat">
	
	<?php
	$sqlquery="select add_year from emp_increament group by add_year";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);

	while(@$add_year=mysqli_fetch_assoc($rsss))
	{
		if($_GET['add_year']==$add_year['add_year'])
		{
			$sel='selected';
		}
		else
		{
			$sel='';
		}
		echo'<option value="view_increment.php?billcat='.$_GET['billcat'].'&verified='.$_GET['verified'].'&add_year='.$add_year['add_year'].'" '.$sel.'>'.$add_year['add_year'].'</option>';
	}
	?>
	
	
</select></span>

			<thead bgcolor="#8dc654">
				<tr Style="text-align:left">
					<th>Employee Code</th>
					<th>Employee Name</th>
					<th>Desgination</th>
					<th>Bill Category</th>
					<th width="200px">Old Pay Level(Grade Pay)</th>
					<th width="150px">Old Pay Index(Basic Pay)</th>
					<th width="200px">Revised Pay Level(Grade Pay)</th>
					<th width="150px">Revised Pay Index(Basic Pay)</th>
					<th width="150px">Date Of Increament</th>
					<th width="150px">Verified</th>
					<th width="150px">Remarks</th>
					
					<th><strong>Edit Action</strong></th>
				  
					 
					
				</tr>
			</thead>
			<tbody>
			<?php
			$first=0;
			$str1="select * from emp_increament where add_year='".$_GET['add_year']."' and icode='".$_SESSION['institute_id']."'";
             if ($_GET['billcat']!=999) $str1.=" and billcat='".$_GET['billcat']."'";		
             if ($_GET['verified']!='all') $str1.=" and emp_verify='".$_GET['verified']."'";		
			$rs=mysqli_query($conn,$str1);
			while($row1=mysqli_fetch_assoc($rs))
			{
			?>
				<tr>
					<td><?php echo $row1['ecode']?></td>
					<td><?php echo $row1['name']?></td>
					<td><?php echo $row1['designation']?></td>
					<td><?php echo $row1['billcat']?></td>
					<td><?php echo $row1['old_paylevel']?>(<?php echo $row1['old_gradepay']?>)</td>
					<td><?php echo $row1['old_payindex']?>(<?php echo $row1['old_basicpay']?>)</td>
                    <td><?php echo $row1['new_paylevel']?>(<?php echo $row1['new_gradepay']?>)</td>
					<td><?php echo $row1['new_payindex']?>(<?php echo $row1['new_basicpay']?>)</td>	
                    <td><?php echo  $row1['doi'];?></td>
					<?php
					if($row1['emp_verify']==1)
					{
						echo'<td align="center"><img width="35px" height="35px" src="pics/right.png"></td>';
					}
					else
					{
						echo'<td align="center"><img width="35px" height="35px" src="pics/wrong.png"></td>';
					}	
					?>	
					<td><?php echo  $row1['remarks'];?></td>
					<?php
                   if(@$_SESSION['prevelege1']=='admin' || @$_SESSION['prevelege1']=='user1' || @$_SESSION['prevelege1']== $row1['billcat'])

				   {
				   ?>
					<td><a style="text-decoration: none !important; font-size: 14px; color: #000;"  href="edit_employee_increment.php?emp_id=<?php echo $row1['i_id']; ?>&billcat=<?php echo $_GET['billcat']?>&verified=<?php echo $_GET['verified']?>&add_year=<?php echo $_GET['add_year']?>"><input type='button'  value='Edit'></a></td>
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

