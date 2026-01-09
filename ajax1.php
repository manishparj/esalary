<?php
include 'connections/mysqlconn.php';
?>
<?php
 @$salary_month=$_REQUEST['salary_month'];
  @$salary_year=$_REQUEST['salary_year'];
 $dbname = "salary_".$_REQUEST['salary_year']."";
if(@$_REQUEST['salary_month']!='')
{
		$sqlquery="select * from $dbname where paybilldel=0 and paymonth='".@$salary_month."' and payyear='".@$salary_year."'";
print_r($sqlquery);
		@$rs=mysqli_query($conn,$sqlquery);
		@$row=mysqli_num_rows($rs);
		 if($row>0) 
			{
				
                echo'<script>document.getElementById("submit").disabled = false;</script>'; 				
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



