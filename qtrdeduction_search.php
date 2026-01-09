</head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<!DOCTYPE html>
<?php
include 'top.php';
include 'connections/mysqlconn.php';

if ($_SESSION['uid']=='')
{	
?>
<script>  window.location.href = "login.php"; </script>
<?php 
} 
$dbname = "salary_".@$_SESSION['tablename']."";
$sch_qua = $_GET["sch_qua"];
$pyear=$_GET['ded_year'];
//echo "value of this variable : ".$sch_qua;



$qtr = '';
	 if($sch_qua==1)	{ $qtr = 'January - March'; 	$qtr_id = "'1', '2', '3'";	}
else if($sch_qua==2)	{ $qtr = 'April - June';		$qtr_id = "'4', '5', '6'";}
else if($sch_qua==3)	{ $qtr = 'July - September';	$qtr_id = "'7', '8', '9'";}
else if($sch_qua==4)	{ $qtr = 'October - December';	$qtr_id = "'10', '11', '12'";}





//echo "<hr>The value of quarter is " .$sch_qua. "<hr>";

if (isset($_GET["search"]))    
$search=$_GET["search"];
else
$search="";
$monthNum=$_GET['ded_month'];
$monthName = date("F", mktime(0, 0, 0, $monthNum, 10));
$pyear=$_GET['ded_year'];

$paymonth=$_GET['ded_month'];
$bcat=$_GET['billcat'];
$sqlqueryy="select count(*) as cnt from $dbname where paymonth='".$paymonth."' and payyear='".$pyear."'  and BILLCAT='".$bcat."' and verify=0";
	$rssss=mysqli_query($conn,$sqlqueryy);
	@$verify=mysqli_fetch_assoc($rssss);
	if($verify['cnt']>0)
	{
		$final='Draft';
	}
	else
	{
		$final='Final';
	}

?>






<html>
	<head>
		
		<script type="text/javascript" src="js/table-script.js"></script>
		<script type="text/javascript" src="js/html-table-search.js"></script>
		<script type="text/javascript">
			$(document).ready(function(){
				$('table.search-table').tableSearch({
					searchText:'Search Value',
					searchPlaceHolder:'Input Value'
				});
			});
		</script>
		<script type="text/javascript">
			$(document).ready(function(){
				$('table.search-tables').tableSearch({
					searchText:'Search Value',
					searchPlaceHolder:'Input Value'
				});
			});
		</script>
		
		<script type="text/javascript">
			$(document).ready(function(){
				$('table.search-tabless').tableSearch({
					searchText:'Search Value',
					searchPlaceHolder:'Input Value'
				});
			});
		</script>
		
		 <script type="text/javascript">     
        function PrintDiv() {    
           var divToPrint = document.getElementById('divToPrint');
           var popupWin = window.open('', '_blank', 'width=300,height=300');
           popupWin.document.open();
           popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
            popupWin.document.close();
                }
     </script>
	 
	 	
	 <script>
function scrollWin(x, y) {
    window.scrollBy(x, y);
}
</script>
	 <style>

buttonn {
    position: fixed;
}

table tbody tr td {
  font-size: 18px;
  }
  
 
</style>
	</head>
	<body>
	
<table width="100%" style="height: 100%;" cellpadding="10" cellspacing="0" border="0" >

<tr>
<!-- ============ LEFT COLUMN (MENU) ============== -->
<td width="20%" valign="top" bgcolor="#999f8e">
<table width="100%" height="100" border="1" align="left"  bgcolor="#bedf9e" class="search-table">

			<thead bgcolor="#8dc654" class='tbl1'>
				<tr Style="text-align:left" class='tbl1'>
				    <th>S.No</th>
					<th>Deduction</th>
					<th>Action</th>

				
			
				</tr>
			</thead>
			<tbody>
			
		
			<?php
			$first=0;
				
			$sqlquery="select * from deduction_schedule where del1='0' and deduction_id = 5  order by dud_order Asc";
			$rsss=mysqli_query($conn,$sqlquery);
			@$roww=mysqli_num_rows($rsss);
			$i=1;
			while(@$ded=mysqli_fetch_assoc($rsss))
			{
			
			?>
					
			
							<tr bgcolor="#bfdf9f">

							     <td><?php echo $i;?></td>
								 <td><?php echo strtoupper($ded['deduction']);?></td>
								  <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="qtrdeduction_search.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=<?php echo $ded['deduction'];?>&ded_type=<?php echo $ded['deduction_value'];?>&billcat=999&other=2&sch_qua=<?php echo $_GET['sch_qua']?>">View</a></td>								
								<?php
								}
								else
								{
								?>
								<td><a href="qtrdeduction_search.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=<?php echo $ded['deduction'];?>&ded_type=<?php echo $ded['deduction_value'];?>&billcat=<?php echo $_GET['billcat'];?>&other=2">View</a></td>								
								<?php
								}
								?>
							</tr>
														
						<?php
						$i++;
				}
				
				
				?>
				
				       
				
				
				
				<?php
				
/*				
				$dedArr = array();
		$sqlquery11="select deduction_full_name from type_of_deduction where del1=0";
		$rsss11=mysqli_query($conn,$sqlquery11);
		while(@$salary11=mysqli_fetch_assoc($rsss11))
			{
				$sqlquery2="SELECT sum(if(`other_ded1`='".$salary11['deduction_full_name']."',`other_ded_amt1`,0)) as ded1 ";
				$sqlquery2.=", sum(if(`other_ded2`='".$salary11['deduction_full_name']."',`other_ded_amt2`,0)) as ded2 ";
				$sqlquery2.=", sum(if(`other_ded3`='".$salary11['deduction_full_name']."',`other_ded_amt3`,0)) as ded3 ";
				$sqlquery2.=", sum(if(`other_ded4`='".$salary11['deduction_full_name']."',`other_ded_amt4`,0)) as ded4 ";
				$sqlquery2.=", sum(if(`other_ded5`='".$salary11['deduction_full_name']."',`other_ded_amt5`,0)) as ded5 ";
				$sqlquery2.="FROM $dbname where paymonth='".$paymonth."' and payyear='".$pyear."'";
				if ($bcat!=999) $sqlquery2.=" and BILLCAT='".$bcat."'";
				
				$rsss2=mysqli_query($conn,$sqlquery2);
				@$salary2=mysqli_fetch_assoc($rsss2);
				if($salary2['ded1']+$salary2['ded2']+$salary2['ded3']+$salary2['ded4']+$salary2['ded5']>0) 
				{
				
				?>			<tr bgcolor="#bfdf9f">
							     <td><?php echo $i;?></td>
								 <td><?php echo $salary11['deduction_full_name'];?></td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="qtrdeduction_search.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=<?php echo $salary11['deduction_full_name'];?>&ded_type=<?php echo $salary11['deduction_full_name'];?>&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="qtrdeduction_search.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=<?php echo $salary11['deduction_full_name'];?>&ded_type=<?php echo $salary11['deduction_full_name'];?>&billcat=<?php echo $_GET['billcat'];?>&other=1">View</a></td>								
								 <?php
								 }
								 ?>
							</tr>
				<?php
					}
				
			}
				?>


							 <tr bgcolor="#bfdf9f">
							     <td><?php echo $Z=$i+1;?></td>
								 <td>CAR ADVANCE</td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=CAR ADVANCE&ded_type=car&loan_type=Advance&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=CAR ADVANCE&ded_type=car&loan_type=Advance&billcat=<?php echo $_GET['billcat'];?>&other=1">View</a></td>								
								 <?php
								 }
								 ?>
						 </tr>
						 
						   
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $a=$Z+1?></td>
								 <td>CAR INTEREST</td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=CAR INTEREST&ded_type=car&loan_type=Interest&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=CAR INTEREST&ded_type=car&loan_type=Interest&billcat=<?php echo $_GET['billcat'];?>&other=1">View</a></td>								
								 <?php
								 }
								 ?>
						 </tr>
						 
						  <!--<tr bgcolor="#bfdf9f">
							     <td><?php echo $b=$a+1?></td>
								 <td>GPF ADVANCE</td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=GPF ADVANCE&ded_type=gpf&loan_type=Advance&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=GPF ADVANCE&ded_type=gpf&loan_type=Advance&billcat=<?php echo $_GET['billcat'];?>&other=1">View</a></td>								
								 <?php
								 }
								 ?>
						 </tr>-->
						 
						   
						 <!-- <tr bgcolor="#bfdf9f">
							     <td><?php echo $C=$b+1?></td>
								 <td>GPF INTEREST</td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=GPF INTEREST&ded_type=gpf&loan_type=Interest&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=GPF INTEREST&ded_type=gpf&loan_type=Interest&billcat=<?php echo $_GET['billcat'];?>&other=1">View</a></td>								
								 <?php
								 }
								 ?>
						 </tr>-->
						 
						 
						 
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $D=$C+1?></td>
								 <td>HBA ADVANCE</td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=HBA ADVANCE&ded_type=hba&loan_type=Advance&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=HBA ADVANCE&ded_type=hba&loan_type=Advance&billcat=<?php echo $_GET['billcat'];?>&other=1">View</a></td>								
								 <?php
								 }
								 ?>
						 </tr>
						 
						   
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $E=$D+1?></td>
								 <td>HBA INTEREST</td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=HBA INTEREST&ded_type=hba&loan_type=Interest&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=HBA INTEREST&ded_type=hba&loan_type=Interest&billcat=<?php echo $_GET['billcat'];?>&other=1">View</a></td>								
								 <?php
								 }
								 ?>
						 </tr>
						 
						 
						 
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $F=$E+1?></td>
								 <td>FAN ADVANCE</td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=FAN ADVANCE&ded_type=fan&loan_type=Advance&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=FAN ADVANCE&ded_type=fan&loan_type=Advance&billcat=<?php echo $_GET['billcat'];?>&other=1">View</a></td>								
								 <?php
								 }
								 ?>
						 </tr>
						 
						   
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $G=$F+1?></td>
								 <td>FAN INTEREST</td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=FAN INTEREST&ded_type=fan&loan_type=Interest&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=FAN INTEREST&ded_type=fan&loan_type=Interest&billcat=<?php echo $_GET['billcat'];?>&other=1">View</a></td>								
								 <?php
								 }
								 ?>
						 </tr>
						 
						 
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $H=$G+1?></td>
								 <td>CYCLE ADVANCE</td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=CYCLE ADVANCE&ded_type=cycle&loan_type=Advance&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=CYCLE ADVANCE&ded_type=cycle&loan_type=Advance&billcat=<?php echo $_GET['billcat'];?>&other=1">View</a></td>								
								 <?php
								 }
								 ?>
						 </tr>
						 
						   
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $J=$H+1?></td>
								 <td>CYCLE INTEREST</td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=CYCLE INTEREST&ded_type=cycle&loan_type=Interest&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=CYCLE INTEREST&ded_type=cycle&loan_type=Interest&billcat=<?php echo $_GET['billcat'];?>&other=1">View</a></td>								
								 <?php
								 }
								 ?>
						 </tr>
						 
						 
						 
						   <tr bgcolor="#bfdf9f">
							     <td><?php echo $K=$J+1?></td>
								 <td>SCOOTER ADVANCE</td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=SCOOTER ADVANCE&ded_type=scooter&loan_type=Advance&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=SCOOTER ADVANCE&ded_type=scooter&loan_type=Advance&billcat=<?php echo $_GET['billcat'];?>&other=1">View</a></td>								
								 <?php
								 }
								 ?>
						 </tr>
						 
						   
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $L=$K+1?></td>
								 <td>SCOOTER INTEREST</td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=SCOOTER INTEREST&ded_type=scooter&loan_type=Interest&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=SCOOTER INTEREST&ded_type=scooter&loan_type=Interest&billcat=<?php echo $_GET['billcat'];?>&other=1">View</a></td>								
								 <?php
								 }
								 ?>
						 </tr>
						 
						 
						 <tr bgcolor="#bfdf9f">
							     <td><?php echo $M=$L+1?></td>
								 <td>FESTIVAL ADVANCE</td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=FESTIVAL ADVANCE&ded_type=festival&loan_type=Advance&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=FESTIVAL ADVANCE&ded_type=festival&loan_type=Advance&billcat=<?php echo $_GET['billcat'];?>&other=1">View</a></td>								
								 <?php
								 }
								 ?>
						 </tr>
						 
						   
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $N=$M+1?></td>
								 <td>FESTIVAL INTEREST</td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=FESTIVAL INTEREST&ded_type=festival&loan_type=Interest&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=FESTIVAL INTEREST&ded_type=festival&loan_type=Interest&billcat=<?php echo $_GET['billcat'];?>&other=1">View</a></td>								
								 <?php
								 }
								 ?>
						 </tr>
						 
						
						 
						   
							 <tr bgcolor="#bfdf9f">
							     <td><?php echo $O=$N+1?></td>
								 <td>COMPUTER ADVANCE</td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=COMPUTER ADVANCE&ded_type=computer&loan_type=Advance&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=COMPUTER ADVANCE&ded_type=computer&loan_type=Advance&billcat=<?php echo $_GET['billcat'];?>&other=1">View</a></td>								
								 <?php
								 }
								 ?>
						 </tr>
						 
						   
						  <tr bgcolor="#bfdf9f">
							     <td><?php echo $P=$O+1?></td>
								 <td>COMPUTER INTEREST</td>
								 <?php
								 if($_GET['billcat']=='999')
								 {
								 ?>
                                 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=COMPUTER INTEREST&ded_type=computer&loan_type=Interest&billcat=999&other=1">View</a></td>								
								<?php
								 }
								 else
								 {
									  
								 ?>	
								 <td><a href="loan_deduction.php?ded_month=<?php echo $_GET['ded_month']?>&ded_year=<?php echo $_GET['ded_year']?>&deduction=COMPUTER INTEREST&ded_type=computer&loan_type=Interest&billcat=<?php echo $_GET['billcat'];?>&other=1">View</a></td>								
								 <?php
								 }
								 
								 */
								 ?>
						 </tr>								
								
				
			</tbody>
		</table>
</td>

<!-- ============ RIGHT COLUMN (CONTENT) ============== -->

<td width="80%" valign="top" >
<?php
			$first=0;
			
				if(@$_GET['other']==1)
				{
				$a=$_GET['ded_type'];
				$sqlquery="select e_code, e_name, e_designation,if(other_ded1='$a',other_ded_amt1,0)+if(other_ded2='$a',other_ded_amt2,0)+if(other_ded3='$a',other_ded_amt3,0)+if(other_ded4='$a',other_ded_amt4,0)+if(other_ded5='$a',other_ded_amt5,0) as other1 from $dbname where paymonth='".$_GET['ded_month']."' and payyear='".$pyear."' and (other_ded1='$a'||other_ded2='$a'||other_ded3='$a'||other_ded4='$a'||other_ded5='$a')";
				}
				else
				$sqlquery="select e_code, e_name,  e_designation,".$_GET['ded_type']." ,bp from $dbname where 
			paymonth='".$_GET['ded_month']."' and payyear='".$pyear."' ";
				if ($_GET['billcat']!=999) $sqlquery.=" and BILLCAT='".$_GET['billcat']."'";
				
			$rsss=mysqli_query($conn,$sqlquery);
			@$roww=mysqli_num_rows($rsss);
			$i=1;
			$tot='0';
			$str2='';
			$str1='';
			if($roww>0)
			{
				while(@$ded=mysqli_fetch_assoc($rsss))
				{
					@$ss= "select * from employee_details where emp_code='".$ded['e_code']."'";
					@$rss=mysqli_query($conn,$ss);
					@$emp=mysqli_fetch_assoc($rss);
					 if($emp['chk_icmrpass']==$_GET['deduction'] || $emp['chk_gpf']==$_GET['deduction'] || $emp['chk_cpf']==$_GET['deduction'] || $emp['chk_license_fee']==$_GET['ded_type'] ||  $emp['chk_nps']==$_GET['deduction'] || $emp['chk_cgehis']==$_GET['deduction']
     					 || $emp['chk_cghs']==$_GET['deduction'] || $emp['chk_incometax']==$_GET['deduction'] || $emp['chk_edu']==$_GET['deduction'] || $emp['chk_hedu']==$_GET['deduction']
						 || $emp['chk_lic']==$_GET['deduction']|| $emp['chk_eat']==$_GET['deduction'] || $emp['chk_ehs']==$_GET['deduction'] 
						 || $emp['chk_gsli']==$_GET['deduction'] || $emp['chk_misc_ded']==$_GET['ded_type'] || $emp['chk_pa_recovery']==$_GET['deduction'] || $emp['chk_off_recovery']==$_GET['deduction'] || $emp['chk_MONSBCATC']==$_GET['deduction'])
					 {
								if(@$_GET['other']==1) @$testing='other1'; else @$testing=$_GET['ded_type'];
									if($ded[$testing]>0)
									{
								$tot+=$ded[$testing];
										
								$str2.=$emp['emp_code'] .'&nbsp;'.$emp['employee_name'].'&nbsp;'.$_GET['deduction'].':&nbsp; '.$ded[$testing].'<br>';
								
									}
							    
					 }
				}
                        $str1.='<strong>Total Outgoing Deductions :'.$tot.'</strong>';	
                      						
			}	

			echo '<p align="left">'.$str2.'';
			echo $str1.'</p>';
			
			
			
			
			
			
			
			?>
		<p><button onclick="scrollWin(0, 10000)">Scroll down</button> | 
		
		<?php if($final=='Final') { ?>
<button onclick="PrintDiv();">Print <?php echo $_GET['deduction'];?> Deduction Schedule</button> |
		<?php } ?>
		
		
		<a href='deduction_schedule.php'><input type = 'button' value='Change Quarter'></a>
		
		
		
		
		
		
<div id="divToPrint">
<table border="1" height="100px"  width="100%" align="center"  class="search-tables">
<span style="float:right;">Bill Category
<select onChange="location = this.options[this.selectedIndex].value;" name="billcat" id="billcat">
	
	<?php
	echo'<option value="qtrdeduction_search.php?ded_month='.$_REQUEST['ded_month'].'&ded_year='.$_REQUEST['ded_year'].'&billcat=999&ded_type='.$_GET['ded_type'].'&deduction='.$_GET['deduction'].'&oother=1" >All Bills</option>';
	$sqlquery="select BILLCAT from $dbname where paymonth='".$_REQUEST['ded_month']."' and payyear='".$pyear."' group by BILLCAT";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);

	while(@$billcat=mysqli_fetch_assoc($rsss))
	{
		if($_GET['billcat']==$billcat['BILLCAT'])
		{
			$sel='selected';
		}
		else
		{
			$sel='';
		}
		echo'<option value="qtrdeduction_search.php?ded_month='.$_REQUEST['ded_month'].'&ded_year='.$_REQUEST['ded_year'].'&billcat='.$billcat['BILLCAT'].'&ded_type='.$_GET['ded_type'].'&deduction='.$_GET['deduction'].'&other=2" '.$sel.'>'.$billcat['BILLCAT'].'</option>';
	}
	?>
	
	
</select></span>
 <thead>
 	<tr>
	<?php if($_GET['deduction']=='GPF'|| $_GET['deduction']=='CPF'){ $col=9; ?>
	<tr><td align="center" colspan="<?php echo $col; ?>"><strong>Deduction Schedule For <?php echo  $_GET['deduction'];?> Subscription 
	
	<?php if($sch_qua!='') { echo $qtr; } else { echo  $monthName; }?>,  
	
	<?php echo $_REQUEST['ded_year'];?> &nbsp; &nbsp;&nbsp;&nbsp;&nbsp; (<?php if($_GET['billcat']!=999) echo $final; else echo 'Draft';?>)</strong></td></tr>
	<?php } else {  $col=5; ?>

	<?php  if($_GET['deduction']=='NPS') { $col=7; ?>
		<tr><td align="center" colspan="<?php echo $col; ?>"><strong>Deduction Schedule For <?php echo  $_GET['deduction'];?> Subscription <?php echo  $monthName;?> <?php echo $_REQUEST['ded_year'];?> &nbsp; &nbsp;&nbsp;&nbsp;&nbsp; (<?php if($_GET['billcat']!=999) echo $final; else echo 'Draft';?>)</strong></td></tr>
	<?php } else {  $col=5; ?>
	<tr><td align="center" colspan="<?php echo $col; ?>"><strong>Recovery Of <?php echo  $_GET['deduction'];?> For the month of 
	
	
	<?php if($sch_qua !='qtr')	{echo $qtr; } else {echo  $monthName; }?>,  
	
	<?php echo $_GET['ded_year'];?> &nbsp; &nbsp;&nbsp;&nbsp;&nbsp; (<?php if($_GET['billcat']!=999) echo $final; else echo 'Draft';?>)</strong></td></tr>
	
	
	<?php
	}
	if($_GET['deduction']=='ICMREMPASS')
	{
	?>
	<tr><td colspan="<?php echo $col; ?>" align="left">Adjustable By : ICMR Employee Association , ICMR New Delhi<BR>
		Paybill category : <?php echo $_GET['billcat']?>			
	</td></tr>
	<?php
	}
	else
	{
	?>
		<tr><td colspan="<?php echo $col; ?>" align="left">Adjustable By : 001111 ICMR, ANSARI NAGAR, RING ROAD, NEAR AIIMS NEW DELHI<BR>
		Paybill category : <?php echo $_GET['billcat']?>			
	</td></tr>
	
	
	<?php }} ?>
	</tr>
	
	
	<tr>
	<?php if($_GET['deduction']=='GPF'|| $_GET['deduction']=='CPF'){  ?>
	<td><strong>S.NO</strong></td>
	<td><strong>Account No</strong></td> 
	<td><strong>Employee Code</strong></td>
   <td><strong>Employee Name</strong></td>
   <td><strong>Employee Designation</strong></td>
   <td><strong><?php echo  ucfirst($_GET['deduction']);?>&nbsp; Subscription</strong></td>
    <td><strong>Refund/Installment</strong></td>
	<td><strong>Total</strong></td>
	<td><strong>Basic Pay</strong></td> 
	
	
	<?php } else if($_GET['deduction']=='NPS') {  ?>
	
	<td><strong>S.NO</strong></td>
	<td><strong>Employee Code</strong></td>
   <td><strong>Employee Name</strong></td>
   <td><strong>Employee Designation</strong></td>
   <td><strong>NPS PRAN No</strong></td>
    <td><strong><?php echo  ucfirst($_GET['deduction']);?>&nbsp; Subscription</strong></td>
	 
   <?php } else{ ?>
	<td><strong>S.NO</strong></td>
	<td><strong>Employee Code</strong></td>
   <td><strong>Employee Name</strong></td>
   <td><strong>Employee Designation</strong></td>
    <td><strong><?php echo  ucfirst($_GET['deduction']);?>&nbsp; Subscription</strong></td>
	<?php }	?>
   
  
   
	</tr>
	</thead>
			<tbody>
	<?php
			$first=0;
			
		
				if(@$_GET['other']==1)
				{
				$a=$_GET['ded_type'];
				$sqlquery="select e_code, e_name, e_designation,if(other_ded1='$a',other_ded_amt1,0)+if(other_ded2='$a',other_ded_amt2,0)+if(other_ded3='$a',other_ded_amt3,0)+if(other_ded4='$a',other_ded_amt4,0)+if(other_ded5='$a',other_ded_amt5,0) as other1 from $dbname where paymonth='".$_GET['ded_month']."' and payyear='".$pyear."' and (other_ded1='$a'||other_ded2='$a'||other_ded3='$a'||other_ded4='$a'||other_ded5='$a')";
			
				}
				else
				$sqlquery="select * from $dbname,employee_details where $dbname.e_code=employee_details.emp_code and paymonth='".$_GET['ded_month']."' and payyear='".$pyear."'";
				$sqlquery="select e_code, e_name,  e_designation,".$_GET['ded_type']." ,bp , igpf_amount, //i_no_gpf, total_i_no_gpf from $dbname where paymonth='".$_GET['ded_month']."'";
				
				if ($_GET['billcat']!=999) $sqlquery.=" and $dbname.BILLCAT='".$_GET['billcat']."'";
				if(@$_GET['other']!=1) $sqlquery.=" order by CAST(employee_details.gpf_ac_no AS UNSIGNED)";
				
				
				
			//	echo "<hr>" .$sqlquery. "<hr>";
		
		
				$sqlquery="select e_code, e_name,  e_designation,".$_GET['ded_type']." , bp , igpf_amount, i_no_gpf, total_i_no_gpf from $dbname where paymonth='".$_GET['ded_month']."'";
				if ($_GET['billcat']!=999) $sqlquery.=" and BILLCAT='".$_GET['billcat']."'";
			
			
			
			
			
			
			
			$rsss=mysqli_query($conn,$sqlquery);
			@$roww=mysqli_num_rows($rsss);
			$i=1;
			$tot=0;
			if($roww>0)
			{
				while(@$ded=mysqli_fetch_assoc($rsss))
				{
					
					@$s= "select * from employee_details where emp_code='".$ded['e_code']."'";
					@$rs=mysqli_query($conn,$s);
					@$emp=mysqli_fetch_assoc($rs);
					 if($emp['chk_icmrpass']!=$_GET['deduction'] && $emp['chk_gpf']!=$_GET['deduction'] && $emp['chk_cpf']!=$_GET['deduction'] && $emp['chk_license_fee']!=$_GET['ded_type'] && $emp['chk_nps']!=$_GET['deduction'] && $emp['chk_cgehis']!=$_GET['deduction']
     					 && $emp['chk_cghs']!=$_GET['deduction'] && $emp['chk_incometax']!=$_GET['deduction'] && $emp['chk_edu']!=$_GET['deduction'] && $emp['chk_hedu']!=$_GET['deduction']
						 && $emp['chk_lic']!=$_GET['deduction']&& $emp['chk_icmrpass']!=$_GET['deduction'] && $emp['chk_eat']!=$_GET['deduction']&& $emp['chk_ehs']!=$_GET['deduction'] 
						 && $emp['chk_gsli']!=$_GET['deduction'] && $emp['chk_misc_ded']!=$_GET['ded_type'] && $emp['chk_pa_recovery']!=$_GET['deduction'] && $emp['chk_off_recovery']!=$_GET['deduction']&& $emp['chk_MONSBCATC']!=$_GET['deduction'] && $emp['chk_pli']!=$_GET['deduction'])
					 {
								if(@$_GET['other']==1) @$testing='other1'; else @$testing=$_GET['ded_type'];
									if($ded[$testing]>0)
									{  	
									?>
							
							<tr>
							<?php if($_GET['deduction']=='GPF'|| $_GET['deduction']=='CPF'){ $col=9; ?>
						   <td><?php echo $i?></td>
						   <td><?php echo $emp['gpf_cpf_ac_no']?></td>
						   <td><?php echo $ded['e_code']?></td>
						   <td><?php echo $ded['e_name']?></td>
						   <td><?php echo $ded['e_designation']?></td>
						   <td align="right"><?php echo $ded[$testing];?></td>
						   <?php if($ded['igpf_amount']!='0') { ?>
                         <td align="right"><?php echo $ded['igpf_amount'];?>(<?php echo $ded['i_no_gpf']?>/<?php echo $ded['total_i_no_gpf']?>)</td> 						   
						   <?php } else {  ?>
						   <td align="right"></td>
						   <?php } ?>
						    <td><?php echo $ded[$testing] + $ded['igpf_amount']; ?></td>
						   <td><?php echo $ded['bp']?></td>
						
						   
							<?php  
							@$totatttt+=@$ded['igpf_amount'];
							@$totattt+=@$ded[$testing];
							@$totat+=@$ded[$testing]+$ded['igpf_amount'];
							}

							else if($_GET['deduction']=='NPS')
							{
							?>
							
							 <td><?php echo $i?><?php $col=7?></td>
						   <td><?php echo $ded['e_code']?></td>
						   <td><?php echo $ded['e_name']?></td>
						   <td><?php echo $ded['e_designation']?></td>
						    <td><?php echo $ded['gpf_cpf_ac_no']?></td>
						   <td align="right"><?php echo $ded[$testing];?></td>  
							
							<?php
							@$tot+=@$ded[$testing];
							}		
							
							else 
							{  
						?>	

				
							
							 <td><?php echo $i?><?php $col=6?></td>
						   <td><?php echo $ded['e_code']?></td>
						   <td><?php echo $ded['e_name']?></td>
						   <td><?php echo $ded['e_designation']?></td>
						   
						   <td>
						   
						   <?php 
						if($sch_qua!='')
						{						
						  $sqlqtr="select sum(".$_GET['ded_type'].") as sch from $dbname where paymonth in (".$qtr_id.") and payyear='".$pyear."' and e_code = '".$ded['e_code']."'";
						    $rsqtr=mysqli_query($conn,$sqlqtr);
							while($dedqtr=mysqli_fetch_assoc($rsqtr))
							{
							echo $dedqtr['sch'];
							}
						}
						else
						{
							echo $ded[$testing];
						}
							
						   
						   ?>
						     </td>  
							<?php 
							@$tot+=@$ded[$testing];
							} 
							?>	
						   </tr>
									<?php
									$i++;
									}
									
									
				   }			
				}
				if(@$totat)
				{
					echo'<tr><td colspan="'.($col-4).'"><strong>Total</strong></td><td align="right"><strong>'.$totattt.'</strong></td><td align="right"><strong>'.@$totatttt.'</strong></td><td align="right"><strong>'.$totat.'</strong></td></tr>';
				}
				else
				{
					echo'<tr><td colspan="'.($col-2).'"><strong>Total</strong></td><td align="right"><strong>'.$tot.'</strong></td></tr>';
				}
				
				
			}	
			else
			{
				
				echo'<tr ><td align="center" color="red" colspan="6">Sorry No Results found</td></tr>';
			}				
			?>
			
  </tbody>
</table>
<br>
<br>
<br>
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

	<?php
			$first=0;
			
				if(@$_GET['other']==1)
				{
				$a=$_GET['ded_type'];
				$sqlquery="select e_code, e_name, e_designation,if(other_ded1='$a',other_ded_amt1,0)+if(other_ded2='$a',other_ded_amt2,0)+if(other_ded3='$a',other_ded_amt3,0)+if(other_ded4='$a',other_ded_amt4,0)+if(other_ded5='$a',other_ded_amt5,0) as other1 from $dbname where paymonth='".$_GET['ded_month']."' and payyear='".$pyear."' and (other_ded1='$a'||other_ded2='$a'||other_ded3='$a'||other_ded4='$a'||other_ded5='$a')";
				}
				else
				$sqlquery="select e_code, e_name,  e_designation,".$_GET['ded_type']." ,bp , igpf_amount, i_no_gpf, total_i_no_gpf from $dbname where paymonth='".$_GET['ded_month']."' and payyear='".$pyear."' ";
		
				if ($_GET['billcat']!=999) $sqlquery.=" and $dbname.BILLCAT='".$_GET['billcat']."'";
				
			
				
			$rsss=mysqli_query($conn,$sqlquery);
			@$roww=mysqli_num_rows($rsss);
			$i=1;
			$tot=0;
			if($roww>0)
			{
				while(@$ded=mysqli_fetch_assoc($rsss))
				{
					@$ss= "select * from employee_details where emp_code='".$ded['e_code']."'";
					@$rss=mysqli_query($conn,$ss);
					@$emp=mysqli_fetch_assoc($rss);
					 if($emp['chk_icmrpass']==$_GET['deduction'] || $emp['chk_gpf']==$_GET['deduction'] || $emp['chk_cpf']==$_GET['deduction'] || $emp['chk_license_fee']==$_GET['ded_type']|| $emp['chk_nps']==$_GET['deduction'] || $emp['chk_cgehis']==$_GET['deduction']
     					 || $emp['chk_cghs']==$_GET['deduction'] || $emp['chk_incometax']==$_GET['deduction'] || $emp['chk_edu']==$_GET['deduction'] || $emp['chk_hedu']==$_GET['deduction']
						 || $emp['chk_lic']==$_GET['deduction']|| $emp['chk_eat']==$_GET['deduction'] || $emp['chk_ehs']==$_GET['deduction'] 
						 || $emp['chk_gsli']==$_GET['deduction'] || $emp['chk_misc_ded']==$_GET['ded_type'] || $emp['chk_pa_recovery']==$_GET['deduction'] || $emp['chk_off_recovery']==$_GET['deduction'] || $emp['chk_MONSBCATC']==$_GET['deduction'] || $emp['chk_pli']==$_GET['deduction'])
					 {
								if(@$_GET['other']==1) @$testing='other1'; else @$testing=$_GET['ded_type'];
									if($ded[$testing]>0)
									{
									?>
									
	 <script type="text/javascript">     
        function PrintDivv<?php echo $emp['emp_code'];?>() {    
           var divToPrint = document.getElementById('divToPrintt<?php echo $emp['emp_code'];?>');
           var popupWin = window.open('', '_blank', 'width=300,height=300');
           popupWin.document.open();
           popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
            popupWin.document.close();
                }
     </script>
	 	<?php if($final=='Final') { ?>
<button onclick="PrintDivv<?php echo $emp['emp_code'];?>();">Print <?php echo $_GET['deduction'];?> Deduction Schedule</button>		
		<?php } ?>							
<div id="divToPrintt<?php echo $emp['emp_code'];?>">
<table border="1" height="100px"  width="100%" align="center"  class="">

 <thead>
 	<tr>
	<?php if($_GET['deduction']=='GPF'|| $_GET['deduction']=='CPF'){ $col=9; ?>
	<tr><td align="center" colspan="<?php echo $col; ?>"><strong>Deduction Schedule For <?php echo  $_GET['deduction'];?> Subscription <?php echo  $monthName;?> <?php echo date('Y');?> &nbsp; &nbsp;&nbsp;&nbsp;&nbsp; (<?php if($_GET['billcat']!=999) echo $final; else echo 'Draft';?>)</strong></td></tr>
	
	<tr><td colspan="<?php echo $col; ?>" align="left">Adjustable By :<?php  if($emp['chk_gpf']==$_GET['deduction']){ echo $emp['add_gpf'];}?>
	<?php  if($emp['chk_cpf']==$_GET['deduction']){ echo $emp['add_cpf'];}?>
	
	<BR>
		Paybill category : <?php echo $_GET['billcat']?>			
	</td></tr>
	<?php } else if($_GET['deduction']=='NPS') { $col=7;?>
	
	
	<tr><td align="center" colspan="<?php echo $col; ?>"><strong>Deduction Schedule For <?php echo  $_GET['deduction'];?> Subscription <?php echo  $monthName;?> <?php echo date('Y');?> &nbsp; &nbsp;&nbsp;&nbsp;&nbsp; (<?php if($_GET['billcat']!=999) echo $final; else echo 'Draft';?>)</strong></td></tr>
	
	<tr><td colspan="<?php echo $col; ?>" align="left">Adjustable By :<?php  if($emp['chk_gpf']==$_GET['deduction']){ echo $emp['add_gpf'];}?>
	<?php  if($emp['chk_cpf']==$_GET['deduction']){ echo $emp['add_cpf'];}?>
	
	<BR>
		Paybill category : <?php echo $_GET['billcat']?>			
	</td></tr>
	
	
	
	<?php } else { $col=5; ?>
	<tr><td align="center" colspan="<?php echo $col; ?>"><strong>Recovery Of <?php echo  $_GET['deduction'];?> For the month of 
	
	<?php if($sch_qua !='qtr')	{ echo $sch; } else {echo  $monthName; }?> 
	
	<?php echo $_GET['ded_year'];?> &nbsp; &nbsp;&nbsp;&nbsp;&nbsp; (<?php if($_GET['billcat']!=999) echo $final; else echo 'Draft';?>)</strong></td></tr>
	<tr><td colspan="<?php echo $col; ?>" align="left">Adjustable By : <?php  if($emp['chk_nps']==$_GET['deduction']) { echo $emp['add_nps'];}?>
	<?php  if($emp['chk_cgehis']==$_GET['deduction']) { echo $emp['add_cgehis'];}?><?php  if($emp['chk_cghs']==$_GET['deduction']) { echo $emp['add_cghs'];}?>
	<?php  if($emp['chk_incometax']==$_GET['deduction']) { echo $emp['add_incometax'];}?><?php  if($emp['chk_edu']==$_GET['deduction']) { echo $emp['add_edu'];}?>
	<?php  if($emp['chk_hedu']==$_GET['deduction']) { echo $emp['add_hedu'];}?><?php  if($emp['chk_lic']==$_GET['deduction']) { echo $emp['add_lic'];}?>
	<?php  if($emp['chk_icmrpass']==$_GET['deduction']) { echo $emp['add_icmrpass'];}?><?php  if($emp['chk_eat']==$_GET['deduction']) { echo $emp['add_eat'];}?>
    <?php  if($emp['chk_ehs']==$_GET['deduction']) { echo $emp['add_ehs'];}?>	<?php  if($emp['chk_license_fee']==$_GET['ded_type']) { echo $emp['add_license_fee'];}?>
	<?php  if($emp['chk_gsli']==$_GET['deduction']) { echo $emp['add_gsli'];}?><?php  if($emp['chk_misc_ded']==$_GET['ded_type']) { echo $emp['add_misc_ded'];}?>
	<?php  if($emp['chk_pa_recovery']==$_GET['deduction']) { echo $emp['add_pa_recovery'];}?> 
	<?php  if($emp['chk_pli']==$_GET['deduction']) { echo $emp['add_pli'];}?> 
	<?php  if($emp['chk_off_recovery']==$_GET['deduction']) { echo $emp['add_off_recovery'];}?>
	<?php  if($emp['chk_MONSBCATC']==$_GET['deduction']) { echo $emp['add_MONSBCATC'];}?>
	<BR>
		Paybill category : <?php echo $_GET['billcat']?>			
	</td></tr>
	<?php } ?>
	</tr>
	
	<tr>
	<?php if($_GET['deduction']=='GPF'|| $_GET['deduction']=='CPF'){  ?>
	<td><strong>S.NO</strong></td>
	<td><strong>Account No</strong></td> 
	<td><strong>Employee Code</strong></td>
   <td><strong>Employee Name</strong></td>
   <td><strong>Employee Designation</strong></td>
   <td><strong><?php echo  ucfirst($_GET['deduction']);?>&nbsp; Subscription</strong></td>
    <td><strong>Refund/Installment</strong></td>
	<td><strong>Total</strong></td>
	<td><strong>Basic Pay</strong></td> 
	
		
	<?php } else if($_GET['deduction']=='NPS') {  ?>
	
	<td><strong>S.NO</strong></td>
	<td><strong>Employee Code</strong></td>
   <td><strong>Employee Name</strong></td>
   <td><strong>Employee Designation</strong></td>
   <td><strong>NPS PRAN No</strong></td>
    <td><strong><?php echo  ucfirst($_GET['deduction']);?>&nbsp; Subscription</strong></td>
	 
   <?php } else{ ?>
	<td><strong>S.NO</strong></td>
	<td><strong>Employee Code</strong></td>
   <td><strong>Employee Name</strong></td>
   <td><strong>Employee Designation</strong></td>
    <td><strong><?php echo  ucfirst($_GET['deduction']);?>&nbsp; Subscription</strong></td>
	<?php }	?>
   
	</tr>
	
	</thead>
			<tbody>

							
							<tr>
							<?php if($_GET['deduction']=='GPF'|| $_GET['deduction']=='CPF'){ $col=9; ?>
						   <td><?php echo "********". $i?></td>
						   <td><?php echo $emp['gpf_cpf_ac_no']?></td>
						   <td><?php echo $ded['e_code']?></td>
						   <td><?php echo  $ded['e_name']?></td>
						   <td><?php echo $ded['e_designation']?></td>
						   <td align="right"><?php echo $ded[$testing];?></td>
						   <?php if($ded['igpf_amount']!='0') { ?>
                         <td align="right"><?php echo $ded['igpf_amount'];?>(<?php echo $ded['i_no_gpf']?>/<?php echo $ded['total_i_no_gpf']?>)</td> 						   
						   <?php } else {  ?>
						   <td align="right"></td>
						   <?php } ?>
						    <td><?php echo $ded[$testing] + $ded['igpf_amount']; ?></td>
						   <td><?php echo $ded['bp']?></td>
						
							<?php } else if($_GET['deduction']=='NPS') {  ?>
							
								 <td><?php echo $i?> <?php $col=6?></td>
						   <td><?php echo $ded['e_code']?></td>
						   <td><?php echo $ded['e_name']?></td>
						   <td><?php echo $ded['e_designation']?></td>
						   <td><?php echo $ded['gpf_cpf_ac_no']?></td>
						   <td align="right"><?php echo $ded[$testing];?></td>  
						
						   
							<?php } else { ?>	
				
							
							 <td><?php echo $i?> <?php $col=6?></td>
						   <td><?php echo $ded['e_code']?></td>
						   <td><?php echo  $ded['e_name']?></td>
						   <td><?php echo $ded['e_designation']?></td>
						   <td align="right"><?php echo $ded[$testing];?></td>  
							<?php } ?>	
						   </tr>
						   <tr><td colspan="<?php echo ($col-2) ;?>"><strong>Total</strong></td><td align="right"><strong><?php echo $ded[$testing];?></strong></td></tr>
									<?php
									$i++;
									}
				
					
			?>
			
  </tbody>
</table>
<br>
<br>
<br>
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
<?php
	
		   }
						
				}
				
			}	
					
			?>


</td>

</tr>

</table>

	</body>


<script>
function myChange() {
  var x = document.getElementById("sch_qua").value;
  document.getElementById("demo").innerHTML = "You selected: " + x;
}
</script>

<html>


