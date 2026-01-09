<?php
include 'connections/mysqlconn.php';
@session_start();
@$sqlquery="select * from institute_list where institute_id='".$_SESSION['institute_id']."'";
@$rss=mysqli_query($conn,$sqlquery);
@$institute=mysqli_fetch_assoc($rss);
$month_from=$_REQUEST['mf'];
$month_to=$_REQUEST['mt'];
$year=$_REQUEST['year'];
$billcattt=$_REQUEST['billcat'];
@$dbname = "salary_".$_SESSION['fy']."";
@$monthNum_from = $month_from;
@$monthNum_to = $month_to;
@$monthName_from = date("F", mktime(0, 0, 0, $monthNum_from, 10));
@$monthName_to = date("F", mktime(0, 0, 0, $monthNum_to, 10));


	

?>
<html>
<head>

<title>DA Arrears NPS Schedule</title>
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
	//$sqlquery="select * from bill_category where del1='0'";
	$sqlquery="select * from bill_category where  del1='0' and bill_category in ('14','15','16','17','22','24','25','26')";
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
		echo'<option value="da_arrears_nps_schedule.php?mf='.$_REQUEST['mf'].'&mt='.$_REQUEST['mt'].'&billcat='.$billcat['bill_category'].'&year='.$_REQUEST['year'].'" '.$sel.'>'.$billcat['bill_category'].'</option>';
	}
	?>
	
	
</select>

<button onclick="PrintDiv();">Print NPS Schedule</button>


<a href="da_arrears_paybill.php"><button>Back</button></a>
</td>
</tr>


  
<tr>
<td width="80%" valign="top" bgcolor="#fff">

<div id="divToPrint">

<table width="100%" height="72" border="1" align="left" cellspacing="0"  class="search-table">



			<thead>
			<tr>
<td colspan="15" bgcolor="#fff" align="center"><?php echo $institute['institute_full_name']?><br><?php echo $institute['address1']?><br><strong> Schedule of NPS for the Month of <?php echo $monthName_from;?> , <?php echo $year;?> <br>Bill Category: <?php echo $_REQUEST['billcat'];?></strong></td>
</tr>

			<tr>
			<td align="center" colspan="20"><strong>DA Arrears Bill</strong></td>
			</tr>
			<tr>
				<th>S.No</th>
					<th width="110">Emp Code</th>
					<th>Name</th>
					<th>Designation</th>
					<th>Account No</th>
					<th>NPS  Subscription</th>
				</tr>
			</thead>
			<tbody>
			
		<?php
				
						
						@$totalarrears='';
						@$netpayable='';
						$i=1;
						
							//$sql="select sum(nps) as nps , emp_code from da_arrears where monthf  between '".$month_from."' and '".$month_to."' and year='".$year."' and billcat='".$billcattt."' GROUP BY emp_code order by cast(emp_code as unsigned)";
							$sql="select sum(nps) as nps , emp_code from da_arrears where monthf  between '".$month_from."' and '".$month_to."' and year='".$year."' and billcat='".$billcattt."' GROUP BY emp_code order by cast(emp_code as unsigned)";
					
							@$rss=mysqli_query($conn,$sql);
							while($arrears=mysqli_fetch_assoc($rss))
							{
							$rs=mysqli_query($conn,"select * from employee_details where emp_code=".$arrears['emp_code']);
							$row1=mysqli_fetch_assoc($rs);
							if(@$arrears['nps']!='0')
							  {
								  
								  @$totalarrears =  $arrears['nps'];
								
								@$netpayable +=$totalarrears;
							  
						?>	
						<tr>
						<td><?php echo $i ;?></td>
							<td><?php echo $arrears['emp_code'] ;?></td>
							<td><?php echo $row1['employee_name'] ;?></td>
							<td><?php echo $row1['designation'] ;?></td>
							<td><?php echo $row1['account_number'] ;?></td>
							<td align="right"><?php echo round($totalarrears) ;?></td> 
							
						</tr>
					<?php
							  $i++;
							}
							}
							echo'<tr>
							<td align="right" colspan="5"><strong>Total</strong></td>
							<td align="right" colspan="1"><strong>'.round($netpayable).'</strong></td>

							</tr>';		
					
					
				
				?>

			</tbody>
				
			
		</table>
	</div>
	
	<br>
				<br>
				
					<table width="95%" align="center">
	
	<tr>
	<td style="padding-left:3%">
	<br>
	Prepared By : DA Arrears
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

</td>


</tr>


</table>
</body>

<html>