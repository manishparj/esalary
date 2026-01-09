<?php
include 'top.php';
include 'connections/mysqlconn.php';
if(isset($_POST['export_excel']))
{
	@$dbname = "salary_".$_SESSION['fy']."";
	$sql = "SELECT e_code, e_name, e_designation, ".$_GET['ded_type']." FROM $dbname where paymonth='".$_GET['ded_month']."'";
	
	$result = mysqli_query($conn, $sql);
	if(@mysqli_num_rows($result)>0)
	{
		@header("content-type: application/xls");
		@header("content-Disposition: attachment; filename=download.xls");
?>
		<table border = "1">
	<tr>
	<td>Employee Code</td>
	<td>Employee Name</td>
	<td>Employee Designation</td>
	<td><?php echo  ucfirst($_GET['deduction']);?>&nbsp; Subscription</td>
	</tr>
	<?php
	
		while($row = mysqli_fetch_array($result))
		{
	
			$testing=$_GET['ded_type'];
		?>
			<tr style="font-weight:bold;">
			<td> <?php echo $row["e_code"]; ?></td>
			<td><?php echo $row["e_name"]; ?></td>
			<td> <?php echo $row["e_designation"]; ?></td>
			<td> <?php echo $row[$testing]; ?></td>
			</tr>

			<?php
			
		}
	}
}	
	?>
