<?php
include 'connections/mysqlconn.php';
session_start();
@$dbname = "salary_".$_SESSION['tablename']."";
$nucurMonth = date('n');
 $e_code = @$_REQUEST['ecode'];
 $paymonth = @$_REQUEST['paymonth'];
 $payyear = @$_REQUEST['payyear'];

 


 // convert numeric month value in string
 $monthName = date("F", mktime(0, 0, 0, $paymonth, 10));
 
if(@$_REQUEST['genexcel']==1)
{
	$sqlquery="select * from $dbname where paybilldel=0 and paymonth='".@$paymonth."' and payyear='".@$payyear."'";
	@$rs=mysqli_query($conn,$sqlquery);
		@$row=mysqli_num_rows($rs);
		 if($row>0) 
			{
				
					echo'<script>document.getElementById("submitt").disabled = false;</script>';
			
			}
			else
			{ 
				echo'<tr><td colspan="2" align="center">Sorry result not found.</td></tr>';	
				echo'<script>document.getElementById("submitt").disabled = true;</script>'; 
				
			}
}
if($e_code)
{
 // Check Employee code not blank 
	if($e_code)
	{
	
		$sqlquery="select * from $dbname where paybilldel=0 and paymonth='".@$paymonth."' and payyear='".@$payyear."' and e_code='".$e_code."'";
		@$rs=mysqli_query($conn,$sqlquery);
		@$row=mysqli_num_rows($rs);
		 if($row>0) 
			{
				// Check when salary slip  generate
				if($nucurMonth == $paymonth)
				{
					echo'<tr><td colspan="2" align="center">Please generate your salary slip after end of the month</td></tr>';	
				    echo'<script>document.getElementById("submit").disabled = true;</script>'; 
				}
				else
				{
					echo'<script>document.getElementById("submit").disabled = false;</script>';
				}
			  

			}
			else
			{ 
				echo'<tr><td colspan="2" align="center">Sorry '.$e_code.' Employee record not found in '.$monthName.' '.$payyear.' Please Change select month .</td></tr>';	
				echo'<script>document.getElementById("submit").disabled = true;</script>'; 
				
			}
	}
	else
	{
		 echo'<tr><td colspan="2" align="center">Please enter your employee code</td></tr>';	
		 echo'<script>document.getElementById("submit").disabled = true;</script>'; 
				
	}
}


if(@$_REQUEST['ebill']=='create')
{
	$paymonth= $_REQUEST['paymonth'];
	$payyear= $_REQUEST['payyear'];
	$billcat= $_REQUEST['billcat'];
	    $sqlquery="select * from $dbname where paybilldel=0 and paymonth='".@$paymonth."' and payyear='".@$payyear."' and billcat='".$billcat."'";
		@$rs=mysqli_query($conn,$sqlquery);
		@$salary=mysqli_fetch_assoc($rs);
		 if($salary['ebill_uid']>0) 
			{
				
				    echo'<script>document.getElementById("submit").disabled = true;</script>'; 

			}
			else
			{ 
				echo'<tr><td colspan="2" align="center">Sorry '.$e_code.' Employee record not found in '.$monthName.' '.$payyear.' Please Change select month .</td></tr>';	
				echo'<script>document.getElementById("submit").disabled = true;</script>'; 
				
			}
	
	
}
	
	
?>