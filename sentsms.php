<?php
include 'connections/mysqlconn.php';
include 'top.php';
include 'class_send_sms.php';
if(isset($_REQUEST['sendsms']))	
{
	$paymonth=$_REQUEST['create_salary_month'];
	$payyear=$_REQUEST['payyear'];
	$case = $_REQUEST['case'];
	$monthName = date("F", mktime(0, 0, 0, $paymonth, 10));
	foreach($case as $value)
	{
		@$s= "select * from employee_details where emp_code='".$value."'";
		@$rs1=mysqli_query($conn,$s);
		@$row1=mysqli_fetch_assoc($rs1);
		$accountholdername=$row1['accountholdername'];
		$accno=$row1['account_number'];
		$datetime=date('Y-m-d');
		$mobile=$row1['contact'];
		
		@$sql= "select * from salary_2019 where e_code='".$value."' and paymonth='".$paymonth."' and payyear='".$payyear."'";
		@$rsalary=mysqli_query($conn,$sql);
		@$rowsalary=mysqli_fetch_assoc($rsalary);
		$netsalry=$rowsalary['net_salary'];
	

		$smstext="ICMR has credited Rs ".$netsalry." in A/c No. XXXX".substr($accno,-4)." of ".$accountholdername." on ".$datetime." in respect of Salary for the month of ".$monthName." 2019";
		$reply=sendsms($smstext,$mobile);
	
     	@$sqlinsert= "insert into sent_sms set mobile_no='".$row1['contact']."', emp_code='".$value."',emp_name='".$accountholdername."',desgination='".$row1['designation']."',net_salary='".$netsalry."',sms_sent='Y',sms_sent_dt='".date('Y-m-d')."',paymonth='".$paymonth."',payyear='".$payyear."',sms_text='".$smstext."'";
		mysqli_query($conn,$sqlinsert);

		
		
	}
	echo'<script>window.location="create_salary_sms.php?salary_month='.$paymonth.'&smssent=999"</script>';
 
}
function sendsms($msg,$mobile)		
		{
			error_reporting (E_ALL ^ E_NOTICE);
			$username="ICMRHQ";
			$password ="manjeeth@92";
			$number=$row1['mobile_no'];
			$sender="ICMRHQ";
			$message=$msg;
			$url="login.bulksmsgateway.in/sendmessage.php?user=".urlencode($username)."&password=".urlencode($password)."&mobile=".urlencode($mobile)."&sender=".urlencode($sender)."&message=".urlencode($message)."&type=".urlencode('3'); 
			$ch = curl_init($url);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			$curl_scraped_page = curl_exec($ch);
			curl_close($ch);
			return $curl_scraped_page;
		}
?>