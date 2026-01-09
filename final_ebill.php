<?php
include 'connections/mysqlconn.php';
//$ivr_return = file_get_contents("http://10.1.60.142/ebill/ebill_maxuid_api.php");
//$max_ebilluid = json_decode($ivr_return, true);
//$max_ebilluid=$_GET['max_ebilluid'];
$billcat=$_GET['bcat'];
$paymonth=$_GET['pmonth'];
$fy=$_GET['fy'];
@$dbname = "salary_".$_SESSION['fy']."";
@$dbname_ebill = "ebill_".$fy;
$fydesc = $fy.'-'.(string)($fy+1);
$remarks = "Salary For the month of ".$paymonth."-". $fy;
$str22="select * from $dbname,employee_details where $dbname.e_code =employee_details.emp_code and $dbname.paymonth='".$paymonth."' and $dbname.payyear='$fy' and $dbname.BILLCAT='".$billcat."'";
$encode = array();
$dataResult=mysqli_query($conn,$str22); 
while($row22 = mysqli_fetch_array($dataResult))
       {
            $new = array(
					'ebill_type' => 'E',
					'vendorcode' => $row22['vendorcode'],
					'vendorname' =>$row22['employee_name'],
					'accountholder' => $row22['accountholdername'],
					'account_no' => $row22['account_number'],
					'ifsccode' => $row22['ifsc_code'],
					'comp_code' => '3.01',
					'hcode' => '1',
					'shcode' => '1',
					'gross_amount' => $row22['gross_salary'],
					'deductions' => $row22['alldudection'],
					'net_amount' => $row22['net_salary'],
					'beneficiary' => $remarks,
					'mobile_no' => $row22['contact'],
					'usercode' => '187',
					'finyear' => $fydesc,
					'remarks' => $remarks,
					'dept_code1' => '24',
					'curr_dept_code' => '24',
					'bankvalidation' => 'Success in bank'              
					);
            $encode[] = $new;
        }
$res=json_encode($encode);
print_r($res);
?>


<?php
/*$ivr_return = file_get_contents("http://10.1.60.142/ebill/ebill_maxuid_api.php");
$max_ebilluid = json_decode($ivr_return, true);
$max_ebilluid;
include 'connections/mysqlconn.php';
$billcat=$_GET['bcat'];
$paymonth=$_GET['pmonth'];
$fy=$_GET['fy'];
@$dbname = "salary_".$fy."";
@$dbname_ebill = "ebill_".$fy."";
$fydesc = $fy.'-'.(string)($fy+1);
   
	$sqlquery="select * from $dbname,employee_details where $dbname.e_code =employee_details.emp_code and $dbname.paymonth='".$paymonth."' and $dbname.BILLCAT='".$billcat."'";

	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);
	$Gross='';
	$Deduction='';
	$netamount='';
		$i=0;
	while(@$salary=mysqli_fetch_assoc($rsss))
	{
		
		if ($first==0) $first++; else $sql.=", ";
		$i++;
			if ($i==11)
			{   
					$ivr_return = file_get_contents("http://10.1.60.142/ebill/salary_sync.php?sql=".urlencode($sql));
					$row_salary = json_decode($ivr_return, true);
				$sql = "insert into $dbname_ebill (ebill_uid,ebill_type, vendorcode, vendorname, accountholder, account_no, ifsccode, comp_code, hcode, shcode, gross_amount, deductions, net_amount, beneficiary, mobile_no, usercode, finyear, remarks, dept_code1, curr_dept_code, bankvalidation, studentid, pi_name, icmrfilename, project_id, pi_mobile_no, fellow_mobile_no) values ";
				$first=0;
			}
		@$Gross+=$salary['gross_salary'];
		@$Deduction+=$salary['alldudection'];
		@$netamount+=$salary['net_salary'];

		$sql .= "('".$max_ebilluid."','E', '".$salary['vendorcode']."', '".$salary['employee_name']."', '".$salary['accountholdername']."', '".$salary['account_number']."',  '".$salary['ifsc_code']."',  '3.01', '1', '1', '".$salary['gross_salary']."', '".$salary['alldudection']."', '".$salary['net_salary']."', 'Salary For the month of $paymonth - $fy', '".$salary['contact']."', '187', '$fydesc', 'Salary For the month of $paymonth - $fy', '24', '24', 'Success in bank', '', '', '', '0', '', '')";

	
	}
	echo $sql;
	echo'<br>';
	echo "http://10.1.60.142/ebill/salary_sync.php?sql=".urlencode($sql);
//	die;
	$ivr_return = file_get_contents("http://10.1.60.142/ebill/salary_sync.php?sql=".urlencode($sql));
    $row_salary = json_decode($ivr_return, true);
    echo "<br> hi ".$row_salary;
	if($row_salary=='1')
	{
		$sqlquery="update $dbname set ebill_uid='".$max_ebilluid."' where paymonth='".$paymonth."' and BILLCAT='".$billcat."'";
		$rsss=mysqli_query($conn,$sqlquery);
		@$roww=mysqli_num_rows($rsss);
		echo'<script>window.location="view_ebill.php?ded_month='.$paymonth.'&billcat='.$billcat.'&ded_year='.$fy.'"</script>';
	}
	
		
	*/
?>