<?php
include 'connections/mysqlconn.php';
session_start();
if(@$_REQUEST['mystr']!='')
{ 
?>
<?php

					$rs12=mysqli_query($conn,"select *from emp_designation where cadre='".$_REQUEST['mystr']."' and del1=0");
				while($row13=mysqli_fetch_assoc($rs12))
				{
					
				?>
				<option value="<?php echo $row13['desig_description'];?>"><?php echo $row13["desig_description"];?></option>
				<?php
				}
}
?>
<?php
if(@$_REQUEST['myid']!='')
{

		
echo'<option selected disabled>Select Pay Index/ Basic Pay</option>';
					$rs12=mysqli_query($conn,"select *from pay_level where level='".$_REQUEST['myid']."' and del1=0");
				
while($row13=mysqli_fetch_assoc($rs12))
				{
					
?>
<option value="<?php echo $row13['pay_index'];?>-<?php echo $row13['basic_pay'];?>"><?php echo $row13["pay_index"];?>(<?php echo $row13["basic_pay"];?>)</option>
<?php
}
}
?>

<?php
if(@$_REQUEST['pay_level']!='')
{

		$sqlquery="select DISTINCT grade_pay from pay_level where del1=0 and level='".$_REQUEST['pay_level']."'";
		@$rs=mysqli_query($conn,$sqlquery);
		@$row1=mysqli_fetch_assoc($rs);
		echo'<input type="hidden" name="gradepay" id="grade_pay" value="'.$row1['grade_pay'].'">';

}
?>

<?php

@$emp_code=$_REQUEST['emp_code'];
if(@$_REQUEST['emp_code']!='')
{

		$sqlquery="select * from employee_details where del1=0 and emp_code='".$_REQUEST['emp_code']."'";
		@$rs=mysqli_query($conn,$sqlquery);
		$row=mysqli_num_rows($rs);
		 if($row>0) 
			{
				
				echo'<script>document.getElementById("submit").disabled = true;</script>'; 
				
					echo "<script>alert('Sorry! Account already exists?.');</script>";
				
				
			}
			else
			{
				echo'<script>document.getElementById("submit").disabled = false;</script>'; 

			}

}
?>

<?php
 @$salary_month=$_REQUEST['salary_month'];
  @$salary_year=$_REQUEST['salary_year'];
 $dbname = "salary_".@$_REQUEST['salary_year']."";
if(@$_REQUEST['salary_month']!='')
{
	    $sqlquery="select * from $dbname where paybilldel=0 and paymonth='".@$salary_month."' and payyear='".@$salary_year."' and icode='".$_SESSION['institute_id']."'";

		@$rs=mysqli_query($conn,$sqlquery);
		@$row=mysqli_num_rows($rs);
		@$row1=mysqli_fetch_assoc($rs);
		 if($row>0) 
			{
				//echo'<span style="color:red">Hurray! Shipping available for this pincode.</span>';
				//echo'<script>document.getElementById("createsalary").disabled = true ;</script>';
             				
			}
			else
			{
					//echo'<script>confirm("Are You Sure You Want to Create New Month Salary?.");</script>';
			?>
			<?php
			$sqlquery="select * from $dbname where paybilldel=0 and payyear='".@$salary_year."' and icode='".$_SESSION['institute_id']."' order by salary_id desc LIMIT 1";
			@$rs=mysqli_query($conn,$sqlquery);
			@$row=mysqli_num_rows($rs);
			@$row2=mysqli_fetch_assoc($rs);
			$oldmonth=$salary_month-1;  
			   if($row2['paymonth']==$oldmonth)
			   {
					$month="";
						  if($_REQUEST['salary_month']==1)
						  {
							  $month.='January';
						  }
						  if($_REQUEST['salary_month']==2)
						  {
							  $month.='February';
						  }
						  if($_REQUEST['salary_month']==3)
						  {
							$month.='March';  
						  }
						  if($_REQUEST['salary_month']==4)
						  {
							 $month.='April'; 
						  }
						  if($_REQUEST['salary_month']==5)
						  {
							 $month.='May';
						  }
						  if($_REQUEST['salary_month']==6)
						  {
							 $month.='June';
						  }
						  if($_REQUEST['salary_month']==7)
						  {
							  $month.='July';
						  }
						  if($_REQUEST['salary_month']==8)
						  {
							  $month.='August';
						  }
						  if($_REQUEST['salary_month']==9)
						  {
							 $month.='September'; 
						  }
						  if($_REQUEST['salary_month']==10)
						  {
							 $month.='October';
						  }
						  if($_REQUEST['salary_month']==11)
						  {
							  $month.='November';
						  }
						  if($_REQUEST['salary_month']==12)
						  {
							 $month.='December'; 
						  }				   
			
					
				
				  echo'<input type="hidden" name="newmonth" value="newmonth">';
				  echo'<script>document.getElementById("createsalary").disabled = false;</script>';
			   }
			   else
			   {
				   
				  // echo'<span style="color:red">Sorry! You dont create salary of <strong>'.$month.'</strong>.</span>';
				   //echo'<script>document.getElementById("createsalary").disabled = true ;</script>';
			   }
				 
				

			}

}
?>

<?php
 @$salary_month=$_REQUEST['salary_month'];
  @$salary_year=$_REQUEST['salary_year'];
 $dbname = "salary_".@$_REQUEST['salary_year']."";
if(@$_REQUEST['salary_month']!='')
{
	    if($_REQUEST['salary_month']<=2)
		{
			
			$newyear=$_SESSION['fy']+1;
            $sqlquery="select * from $dbname where paybilldel=0 and paymonth='".@$salary_month."' and payyear='".@$newyear."' and icode='".$_SESSION['institute_id']."'";
		}
		else
		{
			$sqlquery="select * from $dbname where paybilldel=0 and paymonth='".@$salary_month."' and payyear='".@$salary_year."' and icode='".$_SESSION['institute_id']."'";
		}
		

		@$rs=mysqli_query($conn,$sqlquery);
		@$row=mysqli_num_rows($rs);
		 if($row>0) 
			{
				
                echo'<script>document.getElementById("submit").disabled = false;</script>'; 
				echo'<input type="hidden" name="avnish" value="avnish">';	
			}
			else
			{
					//echo'<script>confirm("Are You Sure You Want to Create New Month Salary?.");</script>';
				
			?>
			<?php
				 
				echo'<script>document.getElementById("submit").disabled = true;</script>'; 

			}

}
?>



