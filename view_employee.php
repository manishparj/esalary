<?php
include 'top.php';
include 'connections/mysqlconn.php';
if ($_SESSION['uid']=='')
{

?>
<script>  window.location.href = "login.php"; </script>
<?php }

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
<?php
	 if($_GET['verify']=='verify')
	 {
?>
	  <?php
	  $sql = "select * from user_prevelege where id='".$_SESSION['prevelege1']."'";
	  $result = mysqli_query($conn,$sql);
      @$row = mysqli_fetch_assoc($result);
     if(@$_SESSION['prevelege1']=='admin')
	 {
	?>
<a  style="text-decoration: none !important; font-size: 14px; color: #000;" href="add_employee.php?verify=<?php echo $_GET['verify']?>" ><input type='button'  value='Add Employee'></a>

	 <a  style="text-decoration: none !important; font-size: 14px; color: #000;" href="view_employee.php?verify=unverify"><input type='button'  value='Unverified Employee'></a>
<?php
	 }
	 ?>
<?php
	 }
	 else
	 {
		   $sql = "select * from user_prevelege where id='".$_SESSION['prevelege1']."'";
	  $result = mysqli_query($conn,$sql);
      @$row = mysqli_fetch_assoc($result);
	 ?>
     <a  style="text-decoration: none !important; font-size: 14px; color: #000;" href="view_employee.php?verify=verify"><input type='button'  value='Verified Employee'></a>
	 <?php
	 }
	 ?>
<tr></td>

		<table width="100%" height="72" border="1" bgcolor="#bedf9e" class="search-table">

			<thead bgcolor="#8dc654">
				<tr Style="text-align:left">
					<th>Bill Category</th>
					<th>Employee Code</th>
					<th>Employee Name</th>
					<th>Desgination</th>
					<th>Mobile No</th>
					<th>Account Number</th>
					<th>Vendor</th>
					<th>Account Holder Name</th>
					<th width="200px">Pay Level(Grade Pay)</th>
					<th width="150px">Pay Index(Basic Pay)</th>

					<th><strong>Edit Action</strong></th>



				</tr>
			</thead>
			<tbody>
			<?php
			$first=0;

			if(@$_GET['verify']=='verify')
			{
				$str1=" select * from $dbname where del1=0 and institute_id='".$_SESSION['institute_id']."' and emp_verified='1' order by emp_id asc";
			}
			else if(@$_GET['verify']=='unverify')
			{
				$str1=" select * from $dbname where del1=0 and institute_id='".$_SESSION['institute_id']."' and emp_verified='0' order by emp_id asc";
			}
			else
			{
				$str1=" select * from $dbname where del1=0 and institute_id='".$_SESSION['institute_id']."' and emp_verified='0' order by emp_id asc";
			}


				if ($search<>"") {
					if ($first==0)
					{ $str1.="where (patient_name LIKE '%".$search."%' or patient_id LIKE '%".$search."%') "; $first++; }
					else
					$str1.="and (patient_name LIKE '%".$search."%' or patient_id LIKE '%".$search."%') ";
				}

			$rs=mysqli_query($conn,$str1);
			while($row1=mysqli_fetch_assoc($rs))
			{

				$sqlquery="select * from emp_designation where designation_id='".$row1['designation']."'";
				$rss=mysqli_query($conn,$sqlquery);
			    @$designation=mysqli_fetch_assoc($rss);


				//$sqlqueryy="select * from section where section_id='".$row1['section']."'";
				//$rsss=mysqli_query($conn,$sqlqueryy);
				//@$section=mysqli_fetch_assoc($rsss);

				//$sqlqueryyy="select * from user_prevelege where id='".$row1['prevelege1']."'";
				//$rssss=mysqli_query($conn,$sqlqueryyy);
				//@$prevelege=mysqli_fetch_assoc($rssss);

			?>
				<tr>
					<td><?php echo $row1['billcat']?></td>
					<td><?php echo $row1['emp_code']?></td>
					<td><?php echo $row1['employee_name']?></td>
					<td><?php echo $row1['designation']?></td>
					<td><?php echo $row1['contact']?></td>
					<td><?php echo $row1['account_number']?></td>
					<td><?php echo $row1['vendorcode']?></td>
					<td><?php echo $row1['accountholdername']?></td>
					<td><?php echo $row1['pay_level']?>(<?php echo $row1['gradepay']?>)</td>
					<td><?php echo $row1['pay_index']?>(<?php echo $row1['present_basic_pay']?>)</td>
					<td><a style="text-decoration: none !important; font-size: 14px; color: #000;"  href="edit_employee.php?emp_id=<?php echo $row1['emp_id']; ?>&verify=<?php echo $_GET['verify']?>" ><input type='button'  value='View/Edit'></a></td>

				</tr>

		<?php
		}
		?>

			</tbody>
		</table>
	</body>
<html>
