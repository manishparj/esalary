<?php
include 'top.php';
include 'connections/mysqlconn.php';
if ($_SESSION['uid']=='')
{
	
?>
<script>  window.location.href = "login.php"; </script>
<?php 
} 
$payyear=2023;
$dbname = "salary_".$_SESSION['tablename']."";
$financial_year=$_SESSION['financialyear'];


$sql="select paymonth from $dbname where payyear='".$payyear."' order by paymonth desc limit 1";
@$rss=mysqli_query($conn,$sql);
@$salary=mysqli_fetch_assoc($rss);

		
?>
<html>
	<head>
	<style>
	.button {
  background-color: #008cba; /* Green */
  border: none;
  color: white;
  padding: 8px 32px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  margin: 4px 2px;
  cursor: pointer;
}

.button2 {background-color: #008cba;} /* Blue */
.button3 {background-color: #f44336;} /* Red */ 
.button4 {background-color: #669933; color: black;} /* Gray */ 
.button5 {background-color: #555555;} /* Black */
	</style>
	<script src="jquery.min.js"></script>
</head>

<body>
<form action="#" method="post" id="form1">
<p style="text-align:center" id="ebillstatus" ></p>
<table id="myModal" border="1" bgcolor="#daffb3" width="70%"   align="center">
<tr>
<td colspan="6" align="center" ><strong>Create / View E Bill</strong></td>
</tr>
<tr>
<td colspan="6" align="center" id="salary"><strong><div id="salary"></div></strong></td>
</tr>

	

<tr style="vertical-align: top">
<td ><strong>Month : </strong></td>
	    <td>
		
		 <select class="form-control" required name="salary_month1" onchange="location = this.options[this.selectedIndex].value;"   id="salary_month1"  style="width:250px;">
			 <option selected disabled>Select Month</option>
			 <?php
			 	$sqlquery="select paymonth from $dbname group by paymonth";
				$rsss=mysqli_query($conn,$sqlquery);
				@$roww=mysqli_num_rows($rsss);

				while(@$paymonth=mysqli_fetch_assoc($rsss))
				{
					 $currentmonth = date('n');
					 $monthName = date("F", mktime(0, 0, 0, $paymonth['paymonth'], 10));
					 if($_GET['paymonth']==$paymonth['paymonth'])
					 {
						 $sel='selected';
					 }
					 else{
						 $sel='';
					 }
					 echo'<option value="create_ebill.php?paymonth='.$paymonth['paymonth'].'&payyear='.$payyear.' '.$search_type.' "'.$sel.'>'.$monthName.'</option>'; 
				}	
	
			 ?>
         </select>	
		
		</td>

<td ><strong>Bill Cat : </strong></td>
	    <td>
		
		<select class="form-control" required name="billcat" onchange="location = this.options[this.selectedIndex].value;"  id="billcat"  style="width:250px;">
			<option>Select Bill Category</option>
			 <?php
			//$sqlquery="select * from bill_category where del1='0'";
			$sqlquery="select BILLCAT from $dbname where paymonth='".$salary['paymonth']."'and payyear='".$payyear."' group by BILLCAT";
			$rsss=mysqli_query($conn,$sqlquery);
			@$roww=mysqli_num_rows($rsss);
			while(@$billcat=mysqli_fetch_assoc($rsss))
			{
				if($_GET['billcat']==$billcat['BILLCAT'])
					 {
						 $sel='selected';
					 }
					 else{
						 $sel='';
					 }
					  
        echo'<option value="create_ebill.php?paymonth='.$_GET['paymonth'].'&payyear='.$payyear.'&billcat='.$billcat['BILLCAT'].'  "'.$sel.'>'.$billcat['BILLCAT'].'</option>'; 				 
			}
			 ?>
         </select>	
		
		</td>		
		<td ><strong>FY : </strong></td>
		<td>
		<select class="form-control" required name="payyear" id="payyear" style="width:250px;">
			<!--<option value='<?php echo $payyear; ?>'><?php echo $financial_year; ?></option>-->
			<option value='2023'>2023</option>
		</select>	
		</td>
  </tr>
  <?php
  // $monthName = date("F", mktime(0, 0, 0, $salnewmonth, 10));
  ?>
  <tr>
   <td colspan="6" align="center">
   <?php
	$search_type='';
	if(@$_REQUEST['paymonth']!='')
	{
	   $search_type .= ' and paymonth='.$_REQUEST['paymonth'];	
	}
	if(@$_REQUEST['billcat']!='')
	{
	   $search_type .= ' and billcat='.$_REQUEST['billcat'];	
	}
	if(@$_REQUEST['payyear']!='')
	{
	   $search_type .= ' and payyear='.$_REQUEST['payyear'];	
	}
	$sqlquery="select * from $dbname where paybilldel=0 $search_type";
	@$rs=mysqli_query($conn,$sqlquery);
	@$salary=mysqli_fetch_assoc($rs);
	
			$paymonth=@$_GET['paymonth'];
			$payyear=@$_GET['payyear'];
			$billcat=@$_GET['billcat'];
	if($salary['ebill_uid']!='')
	{
		    echo'<strong><a class="button button2" href="view_ebillonly.php?ded_month='.$paymonth.'&billcat='.$billcat.'&ded_year='.$payyear.'">View</a></strong>';
	}
	else
	{
			echo'<strong><a class="button button2" href="view_ebill.php?ded_month='.$paymonth.'&billcat='.$billcat.'&ded_year='.$payyear.'">Create Ebill</a></strong>';
			
	}
	echo'<strong><a class="button button2" href="view_ebill.php?ded_month='.$paymonth.'&billcat='.$billcat.'&ded_year='.$payyear.'">Create Ebill</a></strong>';
			  
			  
		
   ?>

</td>
  </tr>
  
  
</table>
</form>
	</body>
		<script src="jquery.min.js"></script>
</html>	