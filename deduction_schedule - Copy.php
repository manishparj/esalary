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
	echo'<script>window.location="deduction_search.php?ded_month='.$_POST['salary_month'].'&deduction=GPF&ded_year='.$_POST['payyear'].'&ded_type=subs_gpf&billcat=999"</script>';
	
 }
?>
<html>
	<head>
	<style>
	a .action_box {
text-decoration: none;
}
	</style>
	<script src="jquery.min.js"></script>
	<script type="text/javascript">

function getdata()
{

 var salary_month=document.getElementById("salary_month").value;
 var salary_year=document.getElementById("payyear").value;
 
 if(salary_month<=3)
 {

  $.ajax({

  type: 'post',

  url: 'ajax.php',

  data:{
   salary_month:salary_month,
   salary_year:salary_year,
  },
  success: function (response) {

   $( '#salary' ).html(response);

   if(response=="OK")	

   {

	   $('#createsalary').prop('disabled', true);
	   

    return true;	

   }

   else

   {

    return false;	

   }

  }

  });

 }

 

}

</script>

	<script type="text/javascript">

function getvaluedata()
{
 var salary_month=document.getElementById("salary_month").value;

 var salary_year=document.getElementById("payyear").value;
 
 if(salary_month)
 {

  $.ajax({

  type: 'post',

  url: 'ajax.php',

  data:{
   salary_month:salary_month,
   salary_year:salary_year,
  },
  success: function (response) {

   $( '#salary' ).html(response);

   if(response=="OK")	

   {

	   $('#submit').prop('disabled', true);
	   

    return true;	

   }

   else

   {

    return false;	

   }

  }

  });

 }

 

}

</script>


<script src="jquery.min.js"></script>
<script>
$(document).ready(function(){
	


 var salary_month=document.getElementById("salary_month").value;
 var salary_year=document.getElementById("payyear").value;
 
 if(salary_month)
 {

  $.ajax({

  type: 'post',

  url: 'ajax.php',

  data:{
   salary_month:salary_month,
   salary_year:salary_year,
  },
  success: function (response) {

   $( '#salary' ).html(response);

   if(response=="OK")	

   {

	   $('#submit').prop('disabled', true);
	   

    return true;	

   }

   else

   {

    return false;	

   }

  }

  });

 }

 



    
});
</script>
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

  <td width="1000px"><strong>Month</strong></td>
  <td>
  <select name="salary_month" required onchange="getdata(this.value); getvaluedata(this.value);" id="salary_month">
  <?php
  $dbname = "salary_".$_SESSION['fy']."";
  $sqlquery="select * from $dbname where paybilldel='0' order by salary_id desc limit 1";
  @$rs=mysqli_query($conn,$sqlquery);
  @$row=mysqli_num_rows($rs);
	
	@$salaryyy=mysqli_fetch_assoc($rs);
	
			  echo'<option '.(($salaryyy['paymonth']==1)?'selected':'').' value="1">January</option>'; 
			  echo'<option '.(($salaryyy['paymonth']==2)?'selected':'').' value="2">February</option>';
		      echo'<option '.(($salaryyy['paymonth']==3)?'selected':'').' value="3">March</option>'; 
			  echo'<option '.(($salaryyy['paymonth']==4)?'selected':'').' value="4">April</option>'; 
			  echo'<option '.(($salaryyy['paymonth']==5)?'selected':'').' value="5">May</option>';
			  echo'<option '.(($salaryyy['paymonth']==6)?'selected':'').' value="6">June</option>';
			  echo'<option '.(($salaryyy['paymonth']==7)?'selected':'').' value="7">July</option>';
			  echo'<option '.(($salaryyy['paymonth']==8)?'selected':'').' value="8">August</option>';
			  echo'<option '.(($salaryyy['paymonth']==9)?'selected':'').' value="9">September</option>'; 
		  	  echo'<option '.(($salaryyy['paymonth']==10)?'selected':'').' value="10">October</option>';
		 	  echo'<option '.(($salaryyy['paymonth']==11)?'selected':'').' value="11">November</option>';
	          echo'<option '.(($salaryyy['paymonth']==12)?'selected':'').' value="12">December</option>'; 	
?>

			
			</select>
			
			
  </td>
    <td width="1000px"><strong>Year</strong></td>
  <td>
  <input type="hidden" name="paybill_table" id="paybill_table" value="salary_<?php echo $_SESSION['fy']?>">
	<select name="payyear" id="payyear">
	<?php
	if($_SESSION['fy']==2018)
	{
		echo'<option value="2018">2018</option>';
		echo'<option value="2019">2019</option>';
	}
	
	?>
	
	
	</select>
  </td>
  
  
  
 </tr>
  
 
 
		<input type="hidden" name="ded" value="subs_gpf">
  <tr><td align="center" colspan="5"><input type="submit" id="submit" name="add" value="Deduction Schedule"/>
  <?php
 
		if($row>0)
		  {
			  if($salaryyy['paymonth']==12)
			  {
				  $monthNum = 1;
			  }
			  else
			  {
				 $monthNum = $salaryyy['paymonth']+1;
			  }
			 
			  $monthName = date("F", mktime(0, 0, 0, $monthNum, 10));
			    $sql="select * from $dbname where paybilldel='0' and paymonth='".$monthNum."'";
				@$rss=mysqli_query($conn,$sql);
				@$rows=mysqli_num_rows($rss);  
				if(@$rows==0)
				{
					if($monthNum==3)
					{
						$sqldel='delete from $dbname where paymonth="3"';
						$rsdel=mysqli_query($conn,$sqldel);
					}
					
		  ?>
		  
			  <input style="display:none" type="hidden" name="create_salary_month" id="" value="<?php echo $monthNum?>"/>
			  <a style="display:none" style='text-decoration: none !important; font-size: 14px;' class="blue-btn btn" onclick = "if (! confirm('Are you sure you want to create salary for <?php echo $monthName ?>')){ return false; }"  href="#"><input type="submit" name="add" id="createsalary" value="Create Salary for <?php echo  $monthName ?>"/></a>
		  <?php
				}
		  }
		  else
		  {
		  ?>
			
			  <a style="display:none"  style='text-decoration: none !important; font-size: 14px;' class="blue-btn btn" onclick = "if (! confirm('Are you sure you want to create salary')){ return false; }"  href="#"><input type="submit" name="add" id="createsalary" value="Deduction Schedule"/></a>
		  <?php
		  }
	
  ?>
 
 
 </td>
  
</table>
</form>

	</body>
</html>	