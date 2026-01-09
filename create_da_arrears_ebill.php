<?php
include 'connections/mysqlconn.php';
@session_start();
$str22="select max(ebill_uid) as max_uid from ebill_2021";
$dataResult=mysqli_query($conn3,$str22); 
$row22 = mysqli_fetch_array($dataResult);     
$max_ebilluid=$row22['max_uid']+1;  

$monthfrom=$_REQUEST['monthfrom'];
$monthto=$_REQUEST['monthto'];
$year=$_GET['year'];
$billcat=$_REQUEST['billcat'];
$sqlquery="select sum(da_due_new) as da_due_new, sum(da_drawn_old) as da_drawn_old , sum(da_diffrance) as da_diffrance,sum(ta_diffrance) as ta_diffrance, sum(hta_diffrance) as hta_diffrance,sum(nps) as nps,emp_code from da_arrears where monthf  between '".$monthfrom."' and '".$monthto."' and year='".$year."' and billcat='".$_GET['billcat']."' GROUP BY emp_code order by cast(emp_code as unsigned)";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);
	$Gross='';
	$Deduction='';
	$netamount='';
	while(@$arrears=mysqli_fetch_assoc($rsss))
	{
		 @$totalarrears = ($arrears['ta_diffrance']+$arrears['da_diffrance']+$arrears['hta_diffrance'])-$arrears['nps'];
		@$da_diffrance+=$arrears['da_diffrance'];
		@$ta_diffrance+=$arrears['ta_diffrance'];
		@$da_drawn+=$arrears['da_drawn_old'];
		@$da_due+=$arrears['da_due_new'];
		@$netpayable +=$totalarrears;
		$remarks = "July 2021 DA Arrears";
		
		$rs=mysqli_query($conn,"select * from employee_details where emp_code=".$arrears['emp_code']);
		$employee=mysqli_fetch_assoc($rs);
	
		$sql_ins = "insert into ebill_2021 (currentlywith,ebill_uid, ebill_type, vendorcode, vendorname, accountholder, account_no, ifsccode, comp_code, hcode, shcode, gross_amount, deductions, net_amount, beneficiary, mobile_no, usercode, finyear, remarks, dept_code1, curr_dept_code, bankvalidation) values 
		('2','$max_ebilluid','E', '".$employee['vendorcode']."', '".$employee['employee_name']."', '".$employee['accountholdername']."', '".$employee['account_number']."',  '".$employee['ifsc_code']."',  '3.01', '1', '1', '".round($totalarrears)."', '0', '".round($totalarrears)."', '".$employee['employee_name']."', '".$employee['contact']."', '187','2019', '$remarks', '24', '24', 'Success in bank')";
	   
		 mysqli_query($conn3, $sql_ins);
	

	}	
	
$str22="update da_arrears set ebill_uid='".$max_ebilluid."' where monthf  between '".$monthfrom."' and '".$monthto."' and billcat='".$billcat."' and year='".$year."'";
$dataResult=mysqli_query($conn,$str22); 
$str33="update da_arrear_calculator set ebill_uid='".$max_ebilluid."' where month  between '".$monthfrom."' and '".$monthto."' and  billcat='".$billcat."' and and year='".$year."'";
$dataResult1=mysqli_query($conn,$str33); 
echo'<script>window.location.href="view_da_ebill.php?billcat='.$billcat.'&mf='.$monthfrom.'&mto='.$monthto.'&year='.$year.'"</script>';

?>