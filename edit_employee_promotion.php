<?php
include 'top.php';
include 'connections/mysqlconn.php';

?>
<script type="text/JavaScript">
<!--
function MM_jumpMenu1(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;

//-->
</script>
<?php
@$empcode =$_GET["empcode"];
@$s= "select * from employee_details where emp_code='$empcode'";
@$rs=mysqli_query($conn,$s);
@$employee=mysqli_fetch_assoc($rs);

?>
<?php
if(isset($_POST['update']))
{
	
	@$payindex=explode('-',$_POST['pay_index']);
	
	@$old_payindex=explode('(',$_POST['old_payindex']);
	@$oldbasicpay=str_ireplace(')','',$old_payindex[1]);
	
	@$paylevel=explode('(',$_POST['old_paylevel']);
    @$oldgradepay=str_ireplace(')','',$paylevel[1]);


	$row2=mysqli_fetch_assoc($rs);
	$s="insert into emp_promotion set ";
    $s.="ecode='".$_POST['ecode']."',";
	$s.="icode='".$_POST['institute_id']."',";
	$s.="name='".$_POST['name']."',";
	$s.="designation='".$_POST['designation']."',";
	$s.="old_designation='".$_POST['old_designation']."',";
	$s.="cadre='".$_POST['cadre']."',";
	$s.="old_cadre='".$_POST['old_cadre']."',";
	$s.="emp_group='".$_POST['emp_group']."',";
	$s.="old_paylevel='".$paylevel[0]."',";
	$s.="old_payindex='".$old_payindex[0]."',";
	$s.="old_gradepay='".$oldgradepay."',";
	$s.="old_basicpay='".$oldbasicpay."',";
	if($_POST['pay_level']!='')$s.="new_paylevel='".@$_POST['pay_level']."',";
	$s.="new_gradepay='".$_POST['gradepay']."',";
	$s.="billcat='".$_POST['billcat']."',";
	$s.="new_payindex='".$payindex[0]."',";
	$s.="new_basicpay='".$payindex[1]."',";
	$s.="doi='".$_POST['doe_present_scale']."'";
    $s."</br>";
		if(mysqli_query($conn, $s))
		{
			
				@$payindex=explode('-',$_POST['pay_index']);
				$ss="update employee_details set ";
				$ss.="cadre='".$_POST['cadre']."',";
				$ss.="designation='".$_POST['designation']."',";
				$ss.="emp_group='".$_POST['emp_group']."',";
				$ss.="pay_level='".$_POST['pay_level']."',";
				$ss.="gradepay='".$_POST['gradepay']."',";
				$ss.="pay_index='".$payindex[0]."',";
				$ss.="pay_index='".$payindex[0]."',";
				$ss.="billcat='".$_POST['billcat']."',";
				$ss.="present_basic_pay='".$payindex[1]."',";
				$ss.="doe_present_scale='".$_POST['doe_present_scale']."'";
				$ss.=" where emp_code=".$_POST['ecode'];
				$ss."</br>";
			
				@$rs=mysqli_query($conn,$ss);
		?>
			<script>  alert('Employee Promotion Details updated') </script>
			<script>  window.location.href = "employee_promotion.php?billcat=999"</script>
			<?php
		}
		else
		{
			 echo("Error description: " . mysqli_error($conn));
		}
}
?>


		<script>
	if(navigator.appName == "Microsoft Internet Explorer")
	{
		http = new ActiveXObject("Microsoft.XMLHTTP");
	}
	else
	{
		http = new XMLHttpRequest();
	}
</script>

<script>
	function getdata(id)
    {
		http.open("GET","ajax.php?mystr="+id,true);
		http.onreadystatechange = ajaxResponse3;
		http.send(null);
	}
	
    function ajaxResponse3()
	{
		if(http.readyState == 4)
		{
			document.getElementById('designation').innerHTML = http.responseText;
		}
    }

</script>

<script>
	function changedata(id)
    {
		http.open("GET","ajax.php?myid="+id,true);
		http.onreadystatechange = ajaxResponse1;
		http.send(null);
	}
	
    function ajaxResponse1()
	{
		if(http.readyState == 4)
		{
			document.getElementById('pay_index').innerHTML = http.responseText;
		}
    }

</script>








<script src="jquery.min.js"></script>


<script type="text/javascript">

function getgradepay()
{ 
   var pay_level=document.getElementById("pay_level").value;	
 if(pay_level)
 {
  $.ajax({

  type: 'post',

  url: 'ajax.php',

  data: {

   pay_level:pay_level,

  },

  success: function (response) 
  {

   $( '#grade_pay' ).html(response);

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

<script type="text/javascript">

$(document).ready(function(){


   var pay_level=document.getElementById("pay_level").value;	
 if(pay_level)
 {
  $.ajax({

  type: 'post',

  url: 'ajax.php',

  data: {

   pay_level:pay_level,

  },

  success: function (response) 
  {

   $( '#grade_pay' ).html(response);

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

          <!-------------------------------------------- Start Basic Details----------- ------------->

<form action="#" method="post" id="form1">
<table height="250px" width="1100px" border="1" align="center">
<tr>
	  <td colspan="5" style="text-align:center">
	 
				

				<?php
					$rs12=mysqli_query($conn,"select *from institute_list where institute_id='".$_SESSION['institute_id']."'");
				while($row13=mysqli_fetch_assoc($rs12))
				{
					if($_SESSION['institute_id']==$row13['institute_id'])
					{
					 $sel='selected';
					}
					else
					{
						$sel='';
					}
				?>
				 <strong style="color:#000; font-size:20px"><?php echo $row13["institute_full_name"];?></strong>
				 
				 <br> <strong>Employee Code: <?php echo  $employee['emp_code']; ?> Employee Name: <?php echo  $employee['employee_name']; ?></strong>
                 <p style="text-align:center"> <strong><span style="color:red;" id="emp_code"></span></strong></p>
				 <input type="hidden" name="institute_name" value="<?php echo $row13["institute_name"];?>">
				 <input type="hidden" name="institute_id" value="<?php echo $row13["institute_id"];?>">
				 <input type="hidden" name="emp_inst_code" value="<?php echo $row13["icode"];?>">
				  <input type="hidden" name="billcat" value="<?php echo $_GET["billcat"];?>">
				   <input type="hidden" name="verified" value="<?php echo $_GET["verified"];?>">
				
				<?php
				}
				?>
				
	  </td>
	 </tr>



<input  type="hidden" name="ecode" value="<?php echo $employee['emp_code']?>" size="50"></td>
<input  type="hidden" name="name"  value="<?php echo $employee['employee_name']?>" size="50">



<?php
@$s= "select * from emp_cadre where cadre_id='".$employee['cadre']."'";
@$rs=mysqli_query($conn,$s);
@$cadre=mysqli_fetch_assoc($rs);
?>

    
	 
	 <tr>
		<td width="10"><strong>Old Cadre</strong></td><td><input readonly style="width:100%;" type="taxt" name="old_cadre"  value="<?php echo $cadre['cadre']?>" size="50"></td>
		<td width="200"><strong>Old Desgination</strong></td><td><input readonly  style="width:100%;" type="taxt" name="old_designation"  value="<?php echo $employee['designation']?>" size="50"></td>
	 </tr>
	 
	 
	 
	  <tr>
		<td width="200"><strong>Old Pay Level(Grade Pay) </strong></td><td><input readonly  style="width:100%;" type="text" name="old_paylevel" value="<?php echo $employee['pay_level']?>(<?php echo $employee['gradepay']?>)" size="50"></td>
		<td width="200"><strong>Old Pay Index(Basic Pay)</strong></td><td><input readonly type="text"  name="old_payindex" value="<?php echo $employee['pay_index']?>(<?php echo $employee['present_basic_pay']?>)" size="50">
	 </tr>
	 
	   <tr>
		<td width="200"><strong>Old Bill Category</strong></td><td><input readonly  style="width:100%;" type="text" name="old_billcat" value="<?php echo $employee['billcat']?>" size="50"></td>
		<td width="200"><strong>Old Emp Group</strong></td><td><input readonly type="text"  name="old_group" value="<?php echo $employee['emp_group']?>" size="50">
	 </tr>
	 
	 <tr>
		<td colspan="4" align="center"><strong>Add New Details</strong></td>
	 </tr>
	 
	     <tr>
		<td width="10"><strong>New Cadre</strong></td>
		<td>
		<select  name="cadre" required style="width:100%;" onchange="getdata(this.value);" id="cadre">
		<option selected disabled>Select New Cadre</option>

				<?php
					$rs12=mysqli_query($conn,"select *from emp_cadre where del1=0");
				while($row13=mysqli_fetch_assoc($rs12))
				{
				  if($row13['cadre_id']==$employee['cadre'])
				  {
					  $sel='selected';
				  }		
				  else
				  {
					  $sel=''; 
				  }		
				?>
				<option value="<?php echo $row13['cadre_id'];?>"><?php echo $row13["cadre"];?></option>
				<?php
				}
				?>
				</select>
		</td>
		<td width="10"><strong>New Desgination</strong></td>
		<td>
		 <select  style="width:100%;" required name="designation" id="designation">
				<option selected disabled>Select Designation</option>
				<?php
				$rs12=mysqli_query($conn,"select *from emp_designation where cadre='".$employee['cadre']."' and del1=0");
				while($row13=mysqli_fetch_assoc($rs12))
				{
				 if($row13['desig_description']==$employee['designation'])
				  {
					  $sel='selected';
				  }		
				  else
				  {
					  $sel=''; 
				  }		
				?>
				<option value="<?php echo $row13['desig_description'];?>"><?php echo $row13["desig_description"];?></option>
				<?php
				}

				?>
	  </select>
		</td>
	 </tr>
	 
	 
	  

	 
	  <tr>
		<td width="200"><strong>New Pay Level(Grade Pay) </strong></td>
	
		 <td>
	        <select required style="width:100%;"  name="pay_level" onchange="changedata(this.value);getgradepay(this.value);" id="pay_level">
		     <option selected disabled>Select Pay level/Grade Pay</option>

				<?php
					$rs12=mysqli_query($conn,"select DISTINCT level,grade_pay from pay_level where del1=0");
				while($row13=mysqli_fetch_assoc($rs12))
				{
				 if($row13['level']==$employee['pay_level'])
				  {
					  $sel='selected';
				  }		
				  else
				  {
					  $sel=''; 
				  }		
				?>
	<option value="<?php echo $row13["level"];?>"><?php echo $row13["level"];?>(<?php echo $row13["grade_pay"];?>)</option>
				<?php
				}
				?>
				
				</select>
	  
		</td>
		<td width="200"><strong>New Pay Index(Basic Pay)</strong></td>
		  <td>
	  <select required  style="width:100%;" name="pay_index"  id="pay_index">
				<option selected disabled>Pay Index/Basic Pay</option>
				<?php
				$rs12=mysqli_query($conn,"select *from pay_level where level='".$employee['pay_level']."' and del1=0");
				
              while($row13=mysqli_fetch_assoc($rs12))
				{
				if($row13['pay_index']==$employee['pay_index'])
				  {
					  $sel='selected';
				  }		
				  else
				  {
					  $sel=''; 
				  }	
					
?>
<option value="<?php echo $row13['pay_index'];?>-<?php echo $row13['basic_pay'];?>"><?php echo $row13["pay_index"];?>(<?php echo $row13["basic_pay"];?>)</option>
<?php
}

?>
				</select>
				<span id="grade_pay"></span>
				
	  </td>
	 </tr>
	  <span id="basic_pay"></span>
	 <tr> 
	 
	 
	 <td width="5"><strong>Employee Group</strong></td>

	<td>
	<select  style="width:100%;" required name="emp_group" id="emp_group">
	<option selected disabled>Select Group</option>
				<?php
					$rs12=mysqli_query($conn,"select *from emp_group where del1=0");
				while($row13=mysqli_fetch_assoc($rs12))
				{
				  if($row13['groupname']==$employee['emp_group'])
				  {
					  $sel='selected';
				  }		
				  else
				  {
					  $sel=''; 
				  }	
					
				?>
				<option value="<?php echo $row13['groupname'];?>"><?php echo $row13["groupname"];?></option>
				<?php
				}
				?>
				</select>
			</td>
	
	 <td width="5"><strong id="gpf">DOE Into Present Scale</strong></td><td><input required  type="date" name="doe_present_scale" value="" size="50"></td>
	 

			

</tr>

<tr> 
	
	
	<td width="10"><strong>Bill Category</strong></td>
		<td>
		<select required style="width:100%;" name="billcat" id="billcat">
		<option selected disabled>Select Category</option>
				<?php
					$rs12=mysqli_query($conn,"select *from bill_category where del1=0 and institute_id='".$_SESSION['institute_id']."'");
				while($row13=mysqli_fetch_assoc($rs12))
				{
				  if($row13['billcat_id']==$employee['billcat'])
				  {
					  $sel='selected';
				  }		
				  else
				  {
					  $sel=''; 
				  }	
				?>
				<option value="<?php echo $row13['billcat_id'];?>" ><?php echo $row13["bill_category"];?></option>
				<?php
				}
				?>
				</select>
		</td>
	
		

</tr>

	 
		
		<input type="hidden" name="usr_edit" value="" size="20">
  <tr style="text-align:center"><td colspan="5"><input type="submit" id="submit" name="update" value="Update"/>
   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <a href="employee_promotion.php?billcat=<?php echo $_GET['billcat']?>" ><input name="cmdCancel" type="button"  value="Back to View Employee Promotion"></a></td></tr>
</table>
</form>