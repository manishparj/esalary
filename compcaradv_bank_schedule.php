
<?php

include 'connections/mysqlconn.php';
error_reporting(0);
@session_start();
@$sqlquery="select * from institute_list where institute_id='".$_SESSION['institute_id']."'";
@$rss=mysqli_query($conn,$sqlquery);
@$institute=mysqli_fetch_assoc($rss);
$month_from=$_REQUEST['ded_month'];
//$month_to=$_REQUEST['mt'];
$year=$_REQUEST['ded_year'];
$billcattt=$_REQUEST['billcat'];
@$dbname = "salary_".$_SESSION['fy']."";
@$monthNum_from = $month_from;
@$monthNum_to = $month_to;
@$monthName_from = date("F", mktime(0, 0, 0, $monthNum_from, 10));
@$monthName_to = date("F", mktime(0, 0, 0, $monthNum_to, 10));
?>
<html>
<head>

<title>Computer/Car Bank Schedule</title>
<style> 

<style type="text/css" media="print">
@page
{
size: landscape;
margin: 2cm;
}
table tbody tr td 
{
  font-size: 25px;
}

</style>
 <script type="text/javascript">     
        function PrintDiv() {    
           var divToPrint = document.getElementById('divToPrint');
           var popupWin = window.open('', '_blank', 'width=300,height=300');
           popupWin.document.open();
           popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
            popupWin.document.close();
                }
     </script>
	 <script type="text/javascript">     
        function PrintDivv() {    
           var divToPrint = document.getElementById('dedPrintDiv');
           var popupWin = window.open('', '_blank', 'width=300,height=300');
           popupWin.document.open();
           popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
            popupWin.document.close();
                }
     </script>


</head>

<body style="margin: 0px; padding: 0px; font-family: 'Trebuchet MS',verdana;">

<table width="100%" style="height: 50%;" cellpadding="10" cellspacing="0" border="0">

<script>
function myFunction() {
    window.print();
}
</script>
<tr>
<td style="text-align:center">
<strong>Bill Category</strong>
<select onchange="location = this.options[this.selectedIndex].value;" name="billcat" id="billcat">
	<option  selected disabled>Select Bill Category</option>
	<?php
	$sqlquery="select * from bill_category where del1='0'";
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
		echo'<option value="da_arrears_bank_schedule.php?mf='.$_REQUEST['mf'].'&mt='.$_REQUEST['mt'].'&billcat='.$billcat['bill_category'].'&year='.$_REQUEST['year'].'" '.$sel.'>'.$billcat['bill_category'].'</option>';
	}
	?>
	
	
</select>

<button onclick="PrintDiv();">Print Bank Schedule</button>


<a href="tutionbill.php"><button>Back</button></a>
</td>
</tr>


  
<tr>
<td width="80%" valign="top" bgcolor="#fff">

<div id="divToPrint">

<table width="100%" height="72" border="1" align="left" cellspacing="0"  class="search-table">



			<thead>
			<tr>
<td colspan="15" bgcolor="#fff" align="center"><?php echo $institute['institute_full_name']?><br><?php echo $institute['address1']?><br><strong> Computer/Car Advance bill schedule for the Month of  <?php echo $monthName_from;?> , <?php echo $year;?> <br>Bill Category: <?php echo $_REQUEST['billcat'];?></strong></td>
</tr>

			<tr>
			<td align="center" colspan="20"><strong>Computer/Car Advance Bill</strong></td>
			</tr>
			<tr>
				<th>S.No</th>
					<th width="110">Emp Code</th>
					<th>Name</th>
					<th>Designation</th>
					<th>Account No</th>
					<th>Net Payable</th>
				</tr>
			</thead>
			<tbody>
			
		<?php
				
						@$da_due='';
						@$da_drawn='';
						@$da_diffrance='';
						@$ta_diffrance='';
						@$totaltutionbill='';
						@$netpayable='';
						$i=1;
						$total=0;
							//$sql="select sum(da_due_new) as da_due_new, sum(da_drawn_old) as da_drawn_old , sum(da_diffrance) as da_diffrance,sum(ta_diffrance) as ta_diffrance, sum(hta_diffrance) as hta_diffrance,sum(nps) as nps,emp_code from da_arrears where monthf  between '".$month_from."' and '".$month_to."' and year='".$year."' and billcat='".$billcattt."' GROUP BY emp_code order by cast(emp_code as unsigned)";
							$sql="select sum(totaladv) as npayment, e_code from comp_car_adv where month(sandate) = '".$month_from."' and year(sandate)='".$year."' GROUP BY e_code order by cast(e_code as unsigned)";
							@$rss=mysqli_query($conn,$sql);
							$totar=0;
							while($arrears=mysqli_fetch_assoc($rss))
							{
						$rs=mysqli_query($conn,"select * from employee_details where emp_code=".$arrears['e_code']);
							$row1=mysqli_fetch_assoc($rs);
							//if($row1['payment_by']!='PPA')
							  {
								  
								//@$totalarrears = ($arrears['ta_diffrance']+$arrears['da_diffrance']+$arrears['hta_diffrance'])-$arrears['nps'];
								//@$da_diffrance+=$arrears['da_diffrance'];
								//@$ta_diffrance+=$arrears['ta_diffrance'];
								//@$da_drawn+=$arrears['da_drawn_old'];
								//@$da_due+=$arrears['da_due_new'];
								//@$netpayable +=$totalarrears;
								@$netpayment +=$totaltutionbill;
							  
						?>	
						<tr>
						<td><?php echo $i ;?></td>
							<td><?php echo $arrears['e_code'] ;?></td>
							<td><?php echo $row1['employee_name'] ;?></td>
							<td><?php echo $row1['designation'] ;?></td>
							<td><?php echo $row1['account_number'] ;?></td>
							<td align="right"><?php echo round($arrears['npayment']) ;?></td> 
							
						</tr>
					<?php
					
						$total = $total + round($arrears['npayment']);
						//$totar = $totar + round($totalarrears);
						//	  $i++;
							}
							}
							echo'<tr>
							<td align="right" colspan="5"><strong>Total</strong></td>
							<td align="right" colspan="1"><strong>'.$total.'</strong></td>

							</tr>';		
					
					
				?>

			</tbody>
				
			
		</table>
		
		<br>
				<br>
				
					<table width="95%" align="center">
	
	<tr>
	<td style="padding-left:3%">
	<br>
	Prepared By :  ..................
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

</td>


</tr>



<tr>
<td width="80%" valign="top" bgcolor="#fff">
<button onclick="PrintDivv();">Print Bank Schedule with Cheque</button>
<div id="dedPrintDiv">

<table width="100%" height="72" border="1" align="left" cellspacing="0"  class="search-table">



			<thead>
			<tr>
<td colspan="15" bgcolor="#fff" align="center"><?php echo $institute['institute_full_name']?><br><?php echo $institute['address1']?><br><strong> Computer/Car Advance schedule for the month :  <?php echo $monthName_from;?>  Year: <?php echo $year;?> <br>Bill Category: <?php echo $_REQUEST['billcat'];?></strong></td>
</tr>

			<tr>
			<td align="center" colspan="20"><strong>Computer/Car Advance Bill</strong></td>
			</tr>
			<tr>
				<th>S.No</th>
					<th width="110">Emp Code</th>
					<th>Name</th>
					<th>Designation</th>
					<th>Account No</th>
					<th>Net Payable</th>
				</tr>
			</thead>
			<tbody>
			
		<?php
				
						$da_due='';
						$da_drawn='';
						$da_diffrance='';
						@$totaltutionbill='';
						$netpayable='';
						$i=1;
						
							//$sql1="select sum(da_due_new) as da_due_new, sum(da_drawn_old) as da_drawn_old , sum(da_diffrance) as da_diffrance, sum(ta_diffrance) as ta_diffrance, sum(hta_diffrance) as hta_diffrance, sum(nps) as nps, emp_code from da_arrears where monthf  between '".$month_from."' and '".$month_to."' and year='".$year."' and billcat='".$billcattt."' GROUP BY emp_code order by cast(emp_code as unsigned)";
							 // $sql1="select sum(npayment) as npayment, e_code from tutionbill where month(sandate) = '".$month_from."' and year(sandate)='".$year."' GROUP BY e_code order by cast(e_code as unsigned)";
							$sql1="select sum(totaladv) as npayment, e_code from comp_car_adv where month(sandate) = '".$month_from."' and year(sandate)='".$year."' GROUP BY e_code order by cast(e_code as unsigned)";
							@$rssss=mysqli_query($conn,$sql1);
							while($arrearss=mysqli_fetch_assoc($rssss))
							{
							$rss=mysqli_query($conn,"select * from employee_details where emp_code=".$arrearss['e_code']);
							$row11=mysqli_fetch_assoc($rss);
						//	if($row11['payment_by']!='PPA')
							{
							
							/*
							@$totalarrears = ($arrearss['ta_diffrance']+$arrearss['da_diffrance']+$arrearss['hta_diffrance'])-$arrearss['nps'];
								@$da_diffrance+=$arrearss['da_diffrance'];
								@$ta_diffrance+=$arrearss['ta_diffrance'];
								@$da_drawn+=$arrearss['da_drawn_old'];
								@$da_due+=$arrearss['da_due_new'];
*/							  
							@$netpayment +=$totaltutionbill;
							  
						?>	
						<tr>
						<td><?php echo $i ;?></td>
							<td><?php echo $arrearss['e_code'] ;?></td>
							<td><?php echo $row11['employee_name'] ;?></td>
							<td><?php echo $row11['designation'] ;?></td>
							<td><?php echo $row11['account_number'] ;?></td>
							<td align="right"><?php echo round($arrearss['npayment']) ;?></td> 
							
							
						</tr>
					<?php
							  $i++;
							}
							}
							
					
					
				
				?>


<?php
					
						$total = $total + round($arrears['npayment']);
						//$totar = $totar + round($totalarrears);
						//	  $i++;
							echo'<tr>
							<td align="right" colspan="5"><strong>Total</strong></td>
							<td align="right" colspan="1"><strong>'.$total.'</strong></td>

							</tr>';		
					
					
				?>	

			</tbody>
				
			
		</table>
		
		<br>
				<br>
				
					<table width="95%" align="center">
	
	<tr>
	<td style="padding-left:3%">
	<br>
	Prepared By :  ..........................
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

</td>


</tr>


</table>
</body>

<html>