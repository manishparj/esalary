<?php
include 'top.php';
include 'connections/mysqlconn.php';

if ($_SESSION['uid']=='')
{
	
?>
<script>  window.location.href = "login.php"; </script>
<?php } 

$payyear=date('Y');
@$dbname = "salary_".$_SESSION['tablename']."";
?>
<html>
	<head>
	<style>
	a .action_box {
text-decoration: none;
}
	</style>
	
<style>
div.dataTables_wrapper {
        width: 800px;
        margin: 0 auto;
    }
</style>
   

</head>

<body>
<?php
	if(isset($_REQUEST['status'])) 
	{
		  $str1="select * from employee_details where del1='0' and emp_verified=1";
		  $rs=mysqli_query($conn,$str1);
		 while($emp=mysqli_fetch_assoc($rs))
		 {
			 $len=strlen(@$emp['emp_code']);
			 if(@$len>3)
			 {
				 $empcode='0'.$emp['emp_code'];
			 }
			 else
			 {
				 $empcode='00'.$emp['emp_code'];
			 }
			 $sql1="select * from employee_tbl where emp_code='".$empcode."'";
		     @$rs2=mysqli_query($conn2,$sql1);
			 @$rowww=mysqli_num_rows($rs2);
			 if($rowww>0)
			 {
				 $sql1="update employee_tbl set emp_inst_code='1' and Receving_Party_Code='".$emp['vendorcode']."' and Receiving_Party_Name='".$emp['employee_name']."' and accountholdername='".$emp['accountholdername']."' and Account_Number='".$emp['account_number']."' and contact='".$emp['contact']."' and pannumber='".$emp['pannumber']."' and designation='".$emp['designation']."' where emp_code='".$empcode."'";
				 @$rss=mysqli_query($conn2,$sql1);
			 }
			 else
			 {
				 $sql1="insert into employee_tbl set emp_inst_code='1',emp_code='".$empcode."',Receving_Party_Code='".$emp['vendorcode']."',Receiving_Party_Name='".$emp['employee_name']."',accountholdername='".$emp['accountholdername']."',Account_Number='".$emp['account_number']."',contact='".$emp['contact']."',pannumber='".$emp['pannumber']."',designation='".$emp['designation']."'";
			     
				 @$rss=mysqli_query($conn2,$sql1);
			 }
			 //Update Designation in salary table//
			 $sql12="update $dbname set e_designation='".$emp['designation']."' where e_code='".$emp['emp_code']."' and paymonth='".$_REQUEST['month']."' and payyear='".$_REQUEST['year']."'";
			 @$rsss=mysqli_query($conn,$sql12);
			 
		 }
		
		if($_REQUEST['status']=='-1')
		{
		$sql="insert into salaryslipupload set month='".$_REQUEST['month']."',year='".$_REQUEST['year']."',status='1'";
		
		}
		if($_REQUEST['status']=='0')
		{
		$sql="update salaryslipupload set status=1 where month='".$_REQUEST['month']."' and year='".$_REQUEST['year']."'";
		}
		if($_REQUEST['status']=='1')
		{
		$sql="update salaryslipupload set status=0 where month='".$_REQUEST['month']."' and year='".$_REQUEST['year']."'";
		}
	    @$rs=mysqli_query($conn,$sql);

	}
		

?>




<form action="uploadsalaryslip.php" method="POST" id="form1">
  <?php
  
$sql="select paymonth from $dbname where payyear=".$payyear." order by paymonth desc limit 1";
@$rss=mysqli_query($conn,$sql);
@$salary=mysqli_fetch_assoc($rss);


  $sqlquery="select * from $dbname where paybilldel='0' and paymonth='".$salary['paymonth']."' and payyear='".$payyear."'  order by salary_id desc limit 1";
  @$rs=mysqli_query($conn,$sqlquery);
  @$row=mysqli_num_rows($rs);
@$salaryyy=mysqli_fetch_assoc($rs);
?>

<table id="myModal" class="modal fade" border="1" bgcolor="#daffb3" width="300px" height="80px"  align="center">
  <tr><td align="center" colspan="5">
  <?php
	 if(@$_SESSION['prevelege1']=='admin')
	  {

		if($row>0)
		  {
			  
				 $monthNum = $salaryyy['paymonth'];
				 $year = $salaryyy['payyear'];
			 
			  $monthName = date("F", mktime(0, 0, 0, $monthNum, 10));
			    $sql="select * from salaryslipupload where month='".$monthNum."' and year='".$year."'";
				@$rss=mysqli_query($conn,$sql);
				@$rows=mysqli_num_rows($rss); 
				@$salary2=mysqli_fetch_assoc($rss);				

				if(@$rows==0)
				{
					?>
					<input type="hidden" name="status" value="-1"/>
					<input type="submit" name="salaryupload" id="" value="Upload Salary Slip for the Month of <?php echo $monthName.", ".$year; ?>"/>
					<?php
				}
				else
				{
					
					if ($salary2["status"]=='0'){
					?>
					<input type="hidden" name="status" value="0"/>
					<input type="submit" name="salaryupload" id="" value="Upload Salary Slip for the Month of <?php echo $monthName.", ".$year; ?>"/>
					<?php }
					else{
					?>
					Salary already uploaded for the month of <?php echo $monthName.", ".$year; ?> <br><br>
					<input type="hidden" name="status" value="1"/>
					<input type="submit" name="salaryupload" id="" value="Pull Back Salary Slip for the Month of <?php echo $monthName.", ".$year; ?>"/>
					<?php }
				}
			
		  }
	  }
  ?>

<input type="hidden" name="month" value="<?php echo $monthNum; ?>"/>
<input type="hidden" name="year" value="<?php echo $year; ?>"/>
</td>
</tr>
</table>
</form>

	</body>
</html>	