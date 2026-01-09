<?php
include 'top.php';
include 'connections/mysqlconn.php';

$financial_year=$_SESSION['financialyear'];
@$salary_month   = @$_POST['salary_month1'];
$dbname = "salary_".@$_SESSION['tablename']."";
$payyear=@$_SESSION['fy'];
$sql="select paymonth from $dbname  where payyear='2021'  order by paymonth desc limit 1";
@$rss=mysqli_query($conn,$sql);
@$salary=mysqli_fetch_assoc($rss);
	
$paymonth = $salary['paymonth'];
$billcat = $_GET['billcat'];
$monthName = date("F", mktime(0, 0, 0, $paymonth, 10));


?>
<html>
	<head>
		
		<script type="text/javascript" src="https://code.jquery.com/jquery-2.1.3.min.js"></script>
		<script type="text/javascript" src="js/html-table-searchs.js"></script>
		<script type="text/javascript">
			$(document).ready(function(){
				$('table.search-table').tableSearch({
					searchText:'Search Table',
					searchPlaceHolder:'Input Value'
				});
			});
		</script>
		<script type="text/javascript" src="http://ajax.googleapis.com/ajax/libs/jquery/1.3.2/jquery.min.js"></script>
	<SCRIPT language="javascript">
$(function(){

	// add multiple select / deselect functionality
	$("#selectall").click(function () {
		  $('.case').attr('checked', this.checked);
	});

	// if all checkbox are selected, check the selectall checkbox
	// and viceversa
	$(".case").click(function(){

		if($(".case").length == $(".case:checked").length) {
			$("#selectall").attr("checked", "checked");
		} else {
			$("#selectall").removeAttr("checked");
		}

	});
});
</SCRIPT>
	<style>
	.button {
  background-color: #008cba; /* Green */
  border: none;
  color: white;
  padding: 5px 32px;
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
	</head>
	<body>
	<p style="text-align:center">
		<strong>Pay Month</strong>
<select onchange="location = this.options[this.selectedIndex].value;" name="salary_month" id="salary_month">
	
	<?php
	 $monthName = date("F", mktime(0, 0, 0, $paymonth, 10));			 	
	?>
	<option value='<?php echo $paymonth; ?>'><?php echo $monthName; ?></option>
	
	
</select>






	<strong>Bill Category</strong>
<select onchange="location = this.options[this.selectedIndex].value;" name="billcat" id="billcat">
	<option selected disabled>Select Bill Category</option>
	<?php
	 echo $sqlquery="select DISTINCT BILLCAT as bill_category from $dbname  where paymonth='".$paymonth."' and payyear='".$payyear."'";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);

	while(@$billcat=mysqli_fetch_assoc($rsss))
	{
		if($_GET['billcat']==$billcat['bill_category'])
		{
			$sel='selected';
		}
		else
		{
			$sel='';
		}
		echo'<option value="single_icmrempass.php?salary_month='.$paymonth.'&billcat='.$billcat['bill_category'].'" '.$sel.'>'.$billcat['bill_category'].'</option>';
	}
	
	
	?>
	
	
</select>
<br>
<br>
<br>
<?php
$j=1;
    $sqlquery="SELECT DISTINCT add_icmrpass as icmrempass FROM `employee_details` where chk_icmrpass='ICMREMPASS' and emp_verified=1";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);
	while(@$icmrempass=mysqli_fetch_assoc($rsss))
	{	
?>
 <script type="text/javascript">     
        function PrintDiv<?php echo $j ?>() {    
           var divToPrint = document.getElementById('divToPrint<?php echo $j ?>');
           var popupWin = window.open('', '_blank', 'width=300,height=300');
           popupWin.document.open();
           popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
            popupWin.document.close();
                }
     </script>
<button onclick="PrintDiv<?php echo $j ?>();">Print <?php echo $icmrempass['icmrempass']; ?> </button>
<div id="divToPrint<?php echo $j ?>">
<table border="1"  width="80%" align="center"  class="">
<tr>
<td colspan="6" align="center" style="font-size:20px"><strong>Recovery Of ICMREMPASS For the month of <?php echo $monthName; ?> <?php echo $pyear; ?>  </strong> </td>
</tr>
<tr>
<td colspan="6"><strong>Adjustable By</strong> : <?php echo $icmrempass['icmrempass']; ?> <br> <strong>Paybill category :</strong>  <?php echo $_GET['billcat']; ?>   </td>
</tr>
<tr>
<td><strong>S.No</strong></td>
<td><strong>Employee Code</strong></td>
<td><strong>Employee Name</strong></td>
<td><strong>Employee Designation</strong></td>
<td><strong>ICMREMPASS Subscription</strong></td>
</tr>
<?php
$i=1;
$icmrempasstot=0;
	    $sql1="SELECT  emp_code as employee_code from `employee_details` where add_icmrpass='".$icmrempass['icmrempass']."' and BILLCAT='".$_GET['billcat']."' and emp_verified=1";
		$rs=mysqli_query($conn,$sql1);
		while(@$empcode=mysqli_fetch_assoc($rs))
		{
			
		$sqlsalary="SELECT  e_name, e_designation, icmrempass from $dbname where e_code='".$empcode['employee_code']."' and paymonth='".$paymonth."' and payyear='".$payyear."'and BILLCAT='".$_GET['billcat']."'
				and icmrempass is not null and icmrempass!='0'";
				$rssalary=mysqli_query($conn,$sqlsalary);
				$salary=mysqli_fetch_assoc($rssalary);
if($salary['icmrempass']!='')
{	
$icmrempasstot=$icmrempasstot+$salary['icmrempass'];
?>
<tr>
<td><strong><?php echo $i++; ?></strong></td>
<td><strong><?php echo $empcode['employee_code'];?></strong></td>
<td><strong><?php echo $salary['e_name'];?></strong></td>
<td><strong><?php echo $salary['e_designation'];?></strong></td>
<td><strong><?php echo $salary['icmrempass'];?></strong></td>
</tr>
<?php } } ?>
<tr>
<td align="right" colspan="4"><strong>Total</strong></td>
<td align="left"><strong><?php echo $icmrempasstot;?></strong></td>
</tr>
</table>
<br><br><br>
<table width="95%" align="center">
	
	<tr>
	<td style="padding-left:3%">
	<br>
	Prepared By : Salary
	<br>
	Dated: <?php echo date('m-d-Y')?>
	</td>
	</tr>
		<tr>
	<td style="padding-left:3%">
	<br><br>
	Checked By : ..........................................<br><br>
	Section Officer / Division Head
	</td>
	</tr>
	<tr>
	<td style="padding-left:3%">
	<br><br>
	Second Checked By : ..........................................<br><br>
	DDO
	</td>
	</tr>

	</table>
</div>
<br>
<br>
<br>
<?php $j++; }  ?>
		
<html>