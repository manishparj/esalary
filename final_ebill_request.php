<?php
include 'connections/mysqlconn.php';
$billcat=$_GET['bcat'];
$paymonth=$_GET['pmonth'];
$fy=$_GET['fy'];
@$dbname = "salary_".$_SESSION['fy']."";
@$dbname_ebill = "ebill_".$fy;
$fydesc = $fy.'-'.(string)($fy+1);
echo "http://10.1.60.142/ebill2019/salary_sync.php?billcat=$billcat&paymonth=$paymonth&fy=$fy";
$ivr_return = file_get_contents("http://10.1.60.142/ebill/salary_sync.php?billcat=$billcat&paymonth=$paymonth&fy=$fy");
$ebill_uid = json_decode($ivr_return);
?>
	<script>
	window.location.href="http://10.1.60.137/esalary/view_ebill.php?ded_month=<?php echo $paymonth; ?>&billcat=<?php echo $billcat; ?>&ded_year=<?php echo $fy; ?>";
	</script>