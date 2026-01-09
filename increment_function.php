<?php
include 'connections/mysqlconn.php';
include 'top.php';

$add_year =$_GET['add_year'];
$billcat  =$_GET['billcat'];
$verified =$_GET['verified'];

  $str1="select * from employee_details where del1=0 and emp_verified=1 and  institute_id=".$_SESSION['institute_id']."";
  $rs=mysqli_query($conn,$str1);
	while($row1=mysqli_fetch_assoc($rs))
	{
		
		$str2="select * from emp_increament where ecode='".$row1['emp_code']."' and add_year='".$add_year."'";
		$rs2=mysqli_query($conn,$str2);
		@$roww=mysqli_num_rows($rs2);
		if($roww>0)
		{
			
		}
		else
		{
			
			$new_pay_index=$row1['pay_index']+1;
			$str11="select * from pay_level where level='".$row1['pay_level']."' and pay_index='".$new_pay_index."'";
			$rss=mysqli_query($conn,$str11);
			@$rowww=mysqli_num_rows($rss);
		   @$emp=mysqli_fetch_assoc($rss);
		   if($rowww==0)
		   {
			  $remarks='Paylevel ended';
			  $new_pay_index=$row1['pay_index'];
			  $new_basic_pay=$row1['present_basic_pay']; 								  
		   }
		   else
		   {
			   $new_basic_pay=$emp['basic_pay']; 
			   $remarks='';
		   }
		   $sql1 ="insert into emp_increament set billcat='".$row1['billcat']."', icode='".$_SESSION['institute_id']."', ecode='".$row1['emp_code']."', name='".$row1['employee_name']."', designation='".$row1['designation']."', old_paylevel='".$row1['pay_level']."', old_payindex='".$row1['pay_index']."', old_gradepay='".$row1['gradepay']."', old_basicpay='".$row1['present_basic_pay']."', new_paylevel='".$row1['pay_level']."', new_payindex='".$new_pay_index."', new_gradepay='".$row1['gradepay']."', new_basicpay='".$new_basic_pay."', remarks='".$remarks."',added_date='".date('Y-m-d')."',add_month='july',add_year=".$add_year."";
	 	  mysqli_query($conn,$sql1);
		}
		
	
		
	}
	
	
	 echo"<script>window.location='view_increment.php?add_year=".$payyear."&billcat=999&verified=all'</script>";
		
					
?>
