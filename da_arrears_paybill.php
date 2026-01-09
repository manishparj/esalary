<?php
include 'top.php';
include 'connections/mysqlconn.php';
$year='';
if (date('m') > 4) {
    $year = date('Y')."-".(date('Y') +1);
}
else {
    $year = (date('Y')-1)."-".date('Y');
}


$currentMonth = date('F');
///$last_month=Date('F', strtotime($currentMonth . " last month"));

 $nucurMonth = date('n');

$nulastmonth=$nucurMonth-1;


if ($_SESSION['uid']=='')
{
	
?>
<script>  window.location.href = "login.php"; </script>
<?php } 

 if(isset($_REQUEST['add']))
 {
	echo'<script>window.location="da_arrears_paybill_category_wise.php?mf='.$_POST['salary_month_from'].'&mt='.$_POST['salary_month_to'].'&billcat=11&year='.$_POST['paybill_table_year'].'"</script>';
	
 }
 
 if(isset($_REQUEST['bank']))
 {
	echo'<script>window.location="da_arrears_bank_schedule.php?mf='.$_POST['salary_month_from'].'&mt='.$_POST['salary_month_to'].'&billcat=11&year='.$_POST['paybill_table_year'].'"</script>';
	
 }
 
 if(isset($_REQUEST['nps']))
 {
	echo'<script>window.location="da_arrears_nps_schedule.php?mf='.$_POST['salary_month_from'].'&mt='.$_POST['salary_month_to'].'&billcat=11&year='.$_POST['paybill_table_year'].'"</script>';
	
 }
 
 
 if(isset($_REQUEST['npsemp']))
 {
	echo'<script>window.location="da_arrears_npsemp_schedule.php?mf='.$_POST['salary_month_from'].'&mt='.$_POST['salary_month_to'].'&billcat=11&year='.$_POST['paybill_table_year'].'"</script>';
	
 } 
 
 
 
 if(isset($_REQUEST['forwarding']))
 {
	echo'<script>window.location="da_arrear_forwarding_letter_view.php?mf='.$_POST['salary_month_from'].'&mt='.$_POST['salary_month_to'].'&billcat=11&year='.$_POST['paybill_table_year'].'"</script>';
	
 }
 
 
?>
<html>
	<head>
	<style>
	a .action_box {
text-decoration: none;
}
	</style>
	



<script type="text/javascript">


</script>


<style>
div.dataTables_wrapper {
        width: 800px;
        margin: 0 auto;
    }
</style>

<script>
$(document).ready(function() {
    $('#example').DataTable( {
        "scrollY": 200,
        "scrollX": true
    } );
} );
</script>

    
    <script>
$(document).ready(function () {
$('.modal').modal('show');
});
</script>
</head>

<body>
<form action="#" method="post" id="form1">
<p style="text-align:center" id="salary"></p>
<table id="myModal" class="modal fade" border="1" bgcolor="#daffb3" width="300px" height="80px"  align="center">

<td colspan="4" id="salary">
	
</td>

<tr >

  <td width="1000px"><strong>Month From</strong></td>
  <td>
  <select name="salary_month_from" required  id="salary_month">
  <?php
  
	
			  echo'<option disabled value="1">January</option>'; 
			  echo'<option disabled value="2">February</option>';
		      echo'<option disabled value="3">March</option>'; 
			  echo'<option disabled value="4">April</option>'; 
			  echo'<option disabled value="5">May</option>';
			  echo'<option disabled value="6">June</option>';
			  echo'<option   value="7">July</option>';
			  echo'<option disabled value="8">August</option>';
			  echo'<option disabled value="9">September</option>'; 
		  	  echo'<option disabled value="10">October</option>';
		 	  echo'<option disabled  value="11">November</option>';
	          echo'<option disabled value="12">December</option>'; 	
?>

			
			</select>
			
			
  </td>
  
  <td width="1000px"><strong>Month To</strong></td>
  <td>
  <select name="salary_month_to" required id="salary_month">
  <?php
 
			   echo'<option disabled value="1">January</option>'; 
			  echo'<option disabled value="2">February</option>';
		      echo'<option disabled value="3">March</option>'; 
			  echo'<option disabled value="4">April</option>'; 
			  echo'<option disabled value="5">May</option>';
			  echo'<option disabled value="6">June</option>';
			  echo'<option disabled value="7">July</option>';
			  echo'<option disabled value="8">August</option>';
			  echo'<option disabled value="9">September</option>'; 
		  	  echo'<option  value="10">October</option>';
		 	  echo'<option disabled value="11">November</option>';
	          echo'<option disabled value="12">December</option>'; 	 	
?>

			
			</select>
			
			
  </td>
    <td width="1000px"><strong>Year</strong></td>
  <td>
  <input type="hidden" name="paybill_table_year" id="paybill_table" value="<?php echo $_SESSION['fy']?>">
	<select name="payyear" id="payyear">
	<option value="2022">2021-2022</option>
	<!--<?php
	if($_SESSION['fy']==2021)
	{
		echo'<option value="2018">2020-2021</option>';
	}
	
	?>-->
	
	
	</select>
  </td>
  
  
  
 </tr>
  
 
 
		
  <tr><td align="center" colspan="8"><input type="submit" id="submit" name="add" value="Paybill"/>
  <input type="submit" id="submit" name="bank" value=" Bank Schedule"/>
   <input type="submit" id="submit" name="forwarding" value="Forwarding Letter"/>
  <input type="submit" id="submit" name="nps" value=" NPS Schedule"/>
  <input type="submit" id="submit" name="npsemp" value=" NPS employer share Schedule"/>
 
 
 </td>
  
</table>
</form>

	</body>
</html>	