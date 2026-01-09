<?php
include 'connections/mysqlconn.php';
@session_start();
@$sqlquery="select * from institute_list where institute_id='".$_SESSION['institute_id']."'";
@$rss=mysqli_query($conn,$sqlquery);
@$institute=mysqli_fetch_assoc($rss);
@$prevelege1=$_SESSION['prevelege1'];
$dbname = "salary_".@$_SESSION['tablename']."";
$payyear=$_SESSION['fy'];
$sql="select paymonth from $dbname where payyear=".$payyear." order by paymonth desc limit 1";
@$rss=mysqli_query($conn,$sql);
@$salary=mysqli_fetch_assoc($rss);


?>
<style>
.dropbtn {
    background-color: #d2d2d2;
    color: #000;
    font-size: 14px; 
	padding: 3px;
    border: none;
}

.dropdown {
    position: relative;
    display: inline-block;
}

.dropdown-content {
    display: none;
    position: absolute;
    background-color: #f1f1f1;
    min-width: 240px;
    box-shadow: 0px 8px 18px 0px rgba(0,0,0,0.2);
    z-index: 1;
}

.dropdown-content a {
    color: black;
    padding: 8px 8px;
    text-decoration: none;
    display: block;
}

.dropdown-content a:hover {background-color: #ddd}

.dropdown:hover .dropdown-content {
    display: block;
}

.dropdown:hover .dropbtn {
    background-color: #3e8e41;
}
</style>
<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

//date_default_timezone_set('Asia/Kolkata');

$url= $_SERVER['REQUEST_URI'];
$test=explode('/',$url);
$test1=explode('.',$test[2]);
$Actualurl = str_ireplace('_',' ',$test1[0]);

		$nextyear = @$_SESSION['fy']+1;
       @$fy = @$_SESSION['fy'].'-'.$nextyear;

?><head>
<title>ICMR Salary Software</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
</head>



<style type="text/css">
<!--
body {
	margin-top: 0px;
	margin-bottom: 0px;
	background-color: #DEEEC8;
	#CAE4A7;
}

/* Clear float */
.clear{
    clear:both;
}
-->
</style> 
<br />
<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" bgcolor="#A1D05F" >
<!--Main table -->

<tr valign="middle"><td height="110">
<!--Top Row -->
<table width="100%" height="110" border="0" align="left" cellpadding="0" cellspacing="0"  bgcolor="#669933">
  <!--Sub Table Top Start -->
  <tr>
    <td width="12">&nbsp;</td>
    <td width="103" align="center" valign="middle" ><a href="index.php"><img src="pics/new_logo_icmr.jpg" alt="icmr" height="100" align="middle" /></a></td>
	<td>
	
	
	  <p align="center"><span style="color: #FFFFFF;font-weight: bold;font-size:28px; font-family: Georgia,"times="Times" new="New" roman="Roman"", Times, serif;="serif;"">Indian Council of Medical Research</span><br />
 


<span style="color: #FFFFFF;font-weight: bold;font-size:22px; font-family: Georgia,"times="Times" new="New" roman="Roman"", Times, serif;="serif;"">eGovernance Cell
            <br /></span>  
 
           <span style="color: #FFFFFF;font-weight: bold;font-size:27px; font-family: Georgia"> Salary Software</span>           
    </p>
  
                      
    </p>
	
	
	</td>
  </tr>
  <!--Sub Table Top End -->
</table>
<!--Top Row End-->
</td></tr>

<tr valign="top"bgcolor="#ECE9D8" height="22"><td>
<!--Middle Row Start-->

	<table width="100%"><tr><td align="left">

	 
	  <a class="dropbtn" style="text-decoration: none !important; font-size: 14px; color: #000;" href="https://egovcell.icmr.org.in">Home</a>&nbsp;&nbsp;&nbsp;&nbsp;
	  
	  
	  

<?php 
$uid=0;
if (isset($_GET["logout"]))
{
	if ($_GET["logout"]=="yes")
	{
	$_SESSION["uid"] = 0;
	$_SESSION["username"] = "";
	//session_destroy(); 
	}
}
	//<a href="view_emp_division.php">Division</a>
	//<a href="view_section.php">Section</a>
if (isset($_SESSION["uid"]))
{
	if ($_SESSION["uid"]>0)
	{
		$username=$_SESSION["username"];
		
		echo'<div class="dropdown">
		  <button class="dropbtn">Master Database<i class="fa fa-caret-down"></i></button>
		  <div class="dropdown-content">
		  
		 <a href="view_employee.php?verify=verify">Employee</a>';
		 
		if(@$prevelege1=='admin')
		{			
		  echo'<a href="view_institute.php">Institute Details</a>
			<a href="view_pay_level.php">Level</a>
			<a href="view_employee_designation.php">Designation</a>
			<a href="view_employee_group.php">Group</a>
			<a href="view_cadre.php">Cadre</a>
			<a href="view_da.php">Dearness Allowance</a>
			<a href="view_hra_percentage.php">House Rent Allowance</a>
			<a href="view_advance.php">Type Of Advance</a>
			<a href="view_Deduction.php">Type Of Deduction</a>
			<a href="view_billcategory.php">Bill Category</a>
			<a href="view_salary_verify.php?billcat=999&verified=all">Salary Change Status</a>
			<a href="delete_salary.php?billcat=999">Delete Salary</a>';
		}		
			
			
		 echo'</div>
		</div>&nbsp &nbsp';
		
		
		echo'<div class="dropdown">
		  <button class="dropbtn">Employee Salary<i class="fa fa-caret-down"></i></button>
		  <div class="dropdown-content">';
		 if(@$prevelege1=='admin')
		 {
		     echo'<a href="employee_salary.php?salary_month='.$salary['paymonth'].'">Create & View Employee Salary</a>
			    <a href="salary_bill_for_newley_added_employee.php">Add New Employee Salary</a>	
				<a href="create_salary_bill_single_employee.php?salary_month='.$salary['paymonth'].'&billcat=15">Create Salary Bill</a>	
				
				<a href="create_salary_sms.php?salary_month='.$salary['paymonth'].'&smssent=999">Create SMS</a>
				<a href="single_icmrempass.php?salary_month='.$salary['paymonth'].'&billcat=15"">Icmrempass</a>					
				<a href="uploadsalaryslip.php">Upload Salary Slip</a>';	
				 $sql="select monthfrom, monthto, year from da_arrears GROUP BY monthfrom , monthto, year order by monthto,year limit 1 ";	
				 @$rss=mysqli_query($conn,$sql);
				 $arrears=mysqli_fetch_assoc($rss);
               echo' <a href="da_arrears_view.php?billcat=999&mf='.$arrears['monthfrom'].'&mt='.$arrears['monthto'].'&y='.$arrears['year'].'">Create & View DA Arrears</a>';	
		 }
		 else
		 {
			 echo'<a href="employee_salary.php?salary_month='.$salary['paymonth'].'">View Employee Salary</a>
			 <a href="single_icmrempass.php?salary_month='.$salary['paymonth'].'&billcat=15"">Icmrempass</a>';	
		 }
         	 
		  echo'<a href="view_increament.php?billcat=999&verified=all">Employee Increament</a>';
		 
		 if(@$prevelege1=='admin')
		 {
		  echo'<a href="employee_promotion.php?billcat=999">Employee Promotion</a>'; 	 
		 echo'<a href="delete_salary.php?billcat=999&verified=all">Delete Employee Salary</a>';
		 }
		 
			
		 echo'</div>
		</div>&nbsp &nbsp';
		
		
		
		echo'<div class="dropdown">
		  <button class="dropbtn">Reports<i class="fa fa-caret-down"></i></button>
		  <div class="dropdown-content">
		  
		 <a href="monthly_paybill.php?salary_month='.$salary['paymonth'].'"">Paybill & Bank Schedule</a>	
		 <a href="create_ebill.php?salary_month='.$salary['paymonth'].'&payyear='.date('Y').'">Create ebill</a>	
		  <a href="forwarding_letter.php?salary_month='.$salary['paymonth'].'">Forwarding Letter</a>
         <a href="deduction_schedule.php?salary_month='.$salary['paymonth'].'">Deduction Schedule</a>
		 <a href="da_arrears_paybill.php">DA Arrears Paybill</a>';	
		 if($_SESSION['username']=='admin')
		 {
			echo'<a href="employee_wise_paybill.php?empcode=all">Employee Wise Paybill</a>';	 
		 }
		 else
		 {
			 echo'<a href="employee_wise_paybill.php?billcat='.$_SESSION['username'].'">Employee Wise Paybill</a>';	
		 }
		 
		 echo'<a href="da_arrears_wise_paybill.php?billcat=15">DA Arrears Year Wise Paybill</a>';	
         	 
		 echo'<a href="salary_slip.php">Salary Slip</a>
		 <a href="generate_excel.php">Generate Excel Sheet For PFMS</a>
		 <a href="generate_da_excel.php">Generate DA Excel Sheet For PFMS</a>';
			
		 echo'</div>
		</div>';
		
		
	

	echo "&nbsp;&nbsp;
	<a class='dropbtn' style='text-decoration: none !important; font-size: 14px;' href='logout.php'>Logout</a>&nbsp;&nbsp;&nbsp;&nbsp;<a class='dropbtn' style='text-decoration: none !important;' href='chgpassword.php'>Change Password</a>&nbsp;&nbsp;</strong></td><td><div align='right'><strong><img src='pics/logged in.jpg' width='18' height='17' align='absmiddle' />&nbsp; &nbsp;".$_SESSION["username"]."&nbsp;&nbsp;</div>";
	
	
	}
	else
	{
	echo "<a style='text-decoration: none !important; font-size: 14px;'  class='dropbtn' href='login.php'>Login</a>&nbsp;&nbsp;</strong></td><td><div align='right'><img src='pics/logged in.jpg' width='18' height='17' align='absmiddle' />&nbsp; &nbsp;Please Log In...&nbsp;&nbsp;</div>";
	}
}
else
{
echo "<a class='dropbtn' style='text-decoration: none !important; font-size: 14px;' href='login.php'>Login</a>&nbsp;&nbsp;</td><td><div align='right'><img src='pics/logged in.jpg' width='18' height='17' align='absmiddle' />&nbsp; &nbsp;Please Log In...&nbsp;&nbsp;</div>";

}

?>	  

	  </td>
	</tr>
	<tr><td  colspan="2">
	<?php
	if($Actualurl=='view emp division')
	{
		echo'<p align="center"   style="font-family:Arial, Helvetica, sans-serif; font-weight:bold; color:#FFFFFF; font-style:italic; font-size:16px; background-color: #669933;" >View Employee Division</p>';
	}
	else if($Actualurl=='index')
	{
		echo'<p align="center"   style="font-family:Arial, Helvetica, sans-serif; font-weight:bold; color:#FFFFFF; font-style:italic; font-size:16px; background-color: #669933;" >Home Page</p>';
	}
	else if($Actualurl=='view da')
	{
		echo'<p align="center"   style="font-family:Arial, Helvetica, sans-serif; font-weight:bold; color:#FFFFFF; font-style:italic; font-size:16px; background-color: #669933;" >View Dearness Allowance</p>';
	}
	else if($Actualurl=='add da')
	{
		echo'<p align="center"   style="font-family:Arial, Helvetica, sans-serif; font-weight:bold; color:#FFFFFF; font-style:italic; font-size:16px; background-color: #669933;" >Add Dearness Allowance</p>';
	}
	else if($Actualurl=='edit da')
	{
		echo'<p align="center"   style="font-family:Arial, Helvetica, sans-serif; font-weight:bold; color:#FFFFFF; font-style:italic; font-size:16px; background-color: #669933;" >Edit Dearness Allowance</p>';
	}
	else if($Actualurl=='chgpassword')
	{
		echo'<p align="center"   style="font-family:Arial, Helvetica, sans-serif; font-weight:bold; color:#FFFFFF; font-style:italic; font-size:16px; background-color: #669933;" >Change Password</p>';
	}
	else if($Actualurl=='view hra percentage')
	{
		echo'<p align="center"   style="font-family:Arial, Helvetica, sans-serif; font-weight:bold; color:#FFFFFF; font-style:italic; font-size:16px; background-color: #669933;" >View House Rent Allowance</p>';
	}
	else if($Actualurl=='add hra percentage')
	{
		echo'<p align="center"   style="font-family:Arial, Helvetica, sans-serif; font-weight:bold; color:#FFFFFF; font-style:italic; font-size:16px; background-color: #669933;" >Add House Rent Allowance</p>';
	}
	else if($Actualurl=='edit hra percentage')
	{
		echo'<p align="center"   style="font-family:Arial, Helvetica, sans-serif; font-weight:bold; color:#FFFFFF; font-style:italic; font-size:16px; background-color: #669933;" >Edit House Rent Allowance</p>';
	}
	else if($Actualurl=='employee salary')
	{
		echo'<p align="center"   style="font-family:Arial, Helvetica, sans-serif; font-weight:bold; color:#FFFFFF; font-style:italic; font-size:16px; background-color: #669933;" >Employee Salary '.$_SESSION['financialyear'].'</p>';
	}
	else if(@$_GET['verify']=='verify')
	{
		echo'<p align="center"   style="font-family:Arial, Helvetica, sans-serif; font-weight:bold; color:#FFFFFF; font-style:italic; font-size:16px; background-color: #669933;" >View Verified Employee</p>';
	}
	else if(@$_GET['verify']=='unverify')
	{
		echo'<p align="center"   style="font-family:Arial, Helvetica, sans-serif; font-weight:bold; color:#FFFFFF; font-style:italic; font-size:16px; background-color: #669933;" >View Unverified Employee</p>';
	}
	
	else if($Actualurl=='view paybill')
	{

		$search_type='';

			if(@$_SESSION['month']==1)
			{

				$search_type .=  'January';
				
			}
			if(@$_SESSION['month']==2)
			{

				$search_type .=  'February';
				
			}
			if(@$_SESSION['month']==3)
			{

				$search_type .=  'March';
				
			}
			if(@$_SESSION['month']==4)
			{

				$search_type .=  'April';
				
			}
			if(@$_SESSION['month']==5)
			{

				$search_type .=  'May';
				
			}
			if(@$_SESSION['month']==6)
			{

				$search_type .=  'June';
				
			}
			if(@$_SESSION['month']==7)
			{

				$search_type .=  'July';
				
			}
			if(@$_SESSION['month']==8)
			{

				$search_type .=  'August';
				
			}
			if(@$_SESSION['month']==9)
			{

				$search_type .=  'September';
				
			}
			if(@$_SESSION['month']==10)
			{

				$search_type .=  'October';
				
			}
			if(@$_SESSION['month']==11)
			{

				$search_type .=  'November';
				
			}
			if(@$_SESSION['month']==12)
			{

				$search_type .=  'December';
				
			}
			
			
			
		
			echo'<p align="center"   style="font-family:Arial, Helvetica, sans-serif; font-weight:bold; color:#FFFFFF; font-style:italic; font-size:16px; background-color: #669933;" >View Paybill '.$search_type.' '.$fy.'  </p>';
		
		
	}
	
	else if($Actualurl=='edit paybill')
	{
		$nextyear = $_SESSION['fy']+1;
       $fy = $_SESSION['fy'].'-'.$nextyear;
		$search_type='';
		
		if($_GET['salary_month']!='')
		{
			$salarymonnth=$_GET['salary_month'];
		}
		else
		{
			$salarymonnth=$_SESSION['month'];
		}
		
		
		$monthName = date("F", mktime(0, 0, 0, $salarymonnth, 10));

			
		
			echo'<p align="center"   style="font-family:Arial, Helvetica, sans-serif; font-weight:bold; color:#FFFFFF; font-style:italic; font-size:16px; background-color: #669933;" >Edit Paybill '.$monthName.' '.$fy.'  </p>';
		
		
	}
	else
	{
		echo'<p align="center"   style="font-family:Arial, Helvetica, sans-serif; font-weight:bold; color:#FFFFFF; font-style:italic; font-size:16px; background-color: #669933; text-align:center" >'.ucwords($Actualurl).'</p>';
	}
	?>
		
	</tr></td>
	</table>
	
</td>
<!--Middle Row End-->
</tr></table>

