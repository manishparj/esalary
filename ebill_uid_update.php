<?php
include 'connections/mysqlconn.php';
@session_start();

//@$dbname = "salary_".$_SESSION['fy']."";
if(isset($_POST['ebill_uid_update']) && isset($_POST['billcat']) && isset($_POST['ded_month']) && isset($_POST['ded_year']))
{
	if ($_POST['ded_month']==1||$_POST['ded_month']==2||$_POST['ded_month']==3)
	$year=$_POST['ded_year'];
	else
	$year=$_POST['ded_year'];
	
	
	$sql_update="update salary_2019 set ebill_uid='".trim($_POST['ebill_uid_update'])."' where BILLCAT='".trim($_POST['billcat'])."' and paymonth='".trim($_POST['ded_month'])."' and payyear='".$year."'";

	if(mysqli_query($conn, $sql_update))
	{
	//echo $sql_update;
	echo "ebill ".$_POST['ebill_uid_update']." has been created in bill category".$_POST['billcat']. " for ".$_POST['ded_month']."-".$year;
	
	?>
	<script type="text/javascript">
		setTimeout(function(){
   5000);
	</script>
	<?php

	}
}
?>