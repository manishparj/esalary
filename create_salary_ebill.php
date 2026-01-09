<?php
@session_start();

include 'connections/mysqlconn.php';
$paymonth=$_REQUEST['paymonth'];
$payyear=$_REQUEST['payyear'];
$bcat=$_REQUEST['billcat'];
$dbname1 = "salary_".$_SESSION['tablename']."";
$dbname2 = "ebill_".$_SESSION['tablename']."";
$str22="select max(ebill_uid) as max_uid from $dbname2";
$dataResult=mysqli_query($conn3,$str22); 
$row22 = mysqli_fetch_array($dataResult);     
$max_ebilluid=$row22['max_uid']+1;  

	$i=1;
	$sqlquery="select * from $dbname1 where paymonth='".$paymonth."' and BILLCAT='".$bcat."' and  payyear='".$payyear."'";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);
	$Gross='';
	$Deduction='';
	$netamount='';
	while(@$salary=mysqli_fetch_assoc($rsss))
	{
		
		@$Gross+=$salary['gross_salary'];
		@$Deduction+=$salary['alldudection'];
		@$netamount+=$salary['net_salary'];
		
		$sqlemployee = "select * from employee_details where emp_code='".$salary['e_code']."'";
		$result=mysqli_query($conn,$sqlemployee);
		$employee=mysqli_fetch_array($result);
	

		
		$monthName = date("F", mktime(0, 0, 0, $paymonth, 10));
		$remarks = "Salary for ".substr($monthName,0,3)." ".$payyear;
			
		 $sql_ins = "insert into $dbname2 (bill_category,currentlywith,ebill_uid,ebill_type, vendorcode, vendorname, accountholder, account_no, ifsccode, comp_code, hcode, shcode, gross_amount, deductions, net_amount, paymentpurpose, mobile_no, usercode, finyear, remarks, dept_code1, curr_dept_code, bankvalidation) values ('O','2','$max_ebilluid','E', '".$employee['vendorcode']."', 
		'".$employee['employee_name']."', '".$employee['accountholdername']."', '".$employee['account_number']."',  '".$employee['ifsc_code']."',  '3.01', '1', '1', '".$salary['gross_salary']."', '".$salary['alldudection']."', '".$salary['net_salary']."', '$remarks', '".$employee['contact']."', '195','2021-2022', '$remarks', '24', '24', 'Success in bank')";
		echo'<br>';
        mysqli_query($conn3, $sql_ins);
	
	}
	    $sqlsalary = "update  $dbname1  set ebill_uid='".$max_ebilluid."' where paymonth='".$paymonth."' and BILLCAT='".$bcat."' and  payyear='".$payyear."'";
	  	$result=mysqli_query($conn,$sqlsalary);
	echo'<script>alert("Ebill Uid ('.$max_ebilluid.') Created Successfully");window.location="view_ebillonly.php?billcat='.$bcat.'&ded_month='.$paymonth.'&ded_year='.$payyear.'"</script>';



?>