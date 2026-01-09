<?php
include 'top.php';
include 'connections/mysqlconn.php';
session_start();
$payyear=$_SESSION['fy'];
@$dbname = "salary_".$_SESSION['tablename']."";
	$id = $_POST['id'];
	$sqlQuery = "delete from $dbname where salary_id='$id'"; 
	$rs=mysqli_query($conn,$sqlQuery);
?>