<?php
include 'top.php';
include 'connections/mysqlconn.php';

?>
<script type="text/JavaScript">
function MM_jumpMenu1(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;

</script>
<?php
@$emp_id =$_GET["emp_id"];
@$s= "select * from emp_increament where i_id='$emp_id'";
@$rs=mysqli_query($conn,$s);
@$employee=mysqli_fetch_assoc($rs);
?>
<?php
if(isset($_POST['update']))
{
	$doi = date('Y').'-07-01';
	
	@$payindex=explode('-',$_POST['pay_index']);

	$row2=mysqli_fetch_assoc($rs);
	$s="update emp_increament set ";
    $s.="ecode='".$_POST['ecode']."',";
	$s.="icode='".$_POST['icode']."',";
	$s.="name='".$_POST['name']."',";
	$s.="designation='".$_POST['designation']."',";
	$s.="old_paylevel='".$employee['old_paylevel']."',";
	$s.="old_payindex='".$employee['old_payindex']."',";
	$s.="old_gradepay='".$employee['old_gradepay']."',";
	$s.="old_basicpay='".$employee['old_basicpay']."',";
	$s.="new_paylevel='".$_POST['pay_level']."',";
	$s.="new_gradepay='".$_POST['gradepay']."',";
	$s.="new_payindex='".$payindex[0]."',";
	$s.="new_basicpay='".$payindex[1]."',";
	$s.="remarks ='".$_POST['remarks']."',";
	$s.="emp_verify='".$_POST['emp_verify']."',";
	$s.="doi='".$doi."'";
	$s.=" where i_id=".$emp_id;
    $s."</br>";


		if(mysqli_query($conn, $s))
		{
			if($_POST['emp_verify']==1)
			{
				@$payindex=explode('-',$_POST['pay_index']);
				$ss="update employee_details set ";
				$ss.="pay_level='".$_POST['pay_level']."',";
				$ss.="gradepay='".$_POST['gradepay']."',";
				$ss.="pay_index='".$payindex[0]."',";
				$ss.="present_basic_pay='".$payindex[1]."',";
				$ss.="pay_index='".$payindex[0]."',";
				$ss.="present_basic_pay='".$payindex[1]."',";
				$ss.="doe_present_bp='".$doi."'";
				$ss.=" where emp_code=".$_POST['ecode'];
				$ss."</br>";
				
				mysqli_query($conn, $ss);
			}
		?>
			<script>  alert('Employee Increament Details updated') </script>
			<script>  window.location.href = "view_increment.php?billcat=<?php echo $_POST['billcat'];?>&verified=<?php echo $_POST['verified'];?>&add_year=<?php echo $_POST['add_year'];?>" </script>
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
<table height="250px" width="1000px" border="1" align="center">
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
                 <p style="text-align:center"> <strong><span style="color:red;" id="emp_code"></span></strong></p>
				 <input type="hidden" name="institute_name" value="<?php echo $row13["institute_name"];?>">
				 <input type="hidden" name="institute_id" value="<?php echo $row13["institute_id"];?>">
				 <input type="hidden" name="emp_inst_code" value="<?php echo $row13["icode"];?>">
				  <input type="hidden" name="billcat" value="<?php echo $_GET["billcat"];?>">
				   <input type="hidden" name="verified" value="<?php echo $_GET["verified"];?>">
				   <input type="hidden" name="add_year" value="<?php echo $_GET["add_year"];?>">
				
				<?php
				}
				?>
				
	  </td>
	 </tr>

<tr><td width="500px"><strong>Institute Code</strong></td><td ><input  type="text" name="icode"  id="icode" value="<?php echo $employee['icode']?>" size="15"></td>

<td width="500px"><strong>Employee Code</strong></td><td><input  type="text" name="ecode" value="<?php echo $employee['ecode']?>" size="15"></td>	
</tr>	



    
	 
	 <tr>
		<td width="10"><strong>Employee Name</strong></td><td><input  style="width:100%;" type="taxt" name="name"  value="<?php echo $employee['name']?>" size="50"></td>
		<td width="10"><strong>Desgination</strong></td><td><input  style="width:100%;" type="taxt" name="designation"  value="<?php echo $employee['designation']?>" size="50"></td>
	 </tr>
	 
	  

	  <tr>
		<td width="10"><strong>Old Pay Level(Grade Pay) </strong></td><td><input readonly  style="width:100%;" type="text" name="old_paylevel" value="<?php echo $employee['old_paylevel']?>(<?php echo $employee['old_gradepay']?>)" size="50"></td>
		<td width="10"><strong>Old Pay Index(Basic Pay)</strong></td><td><input readonly type="text"  name="old_payindex" value="<?php echo $employee['old_payindex']?>(<?php echo $employee['old_basicpay']?>)" size="50">
	 </tr>
	 
	  <tr>
		<td width="10"><strong>New Pay Level(Grade Pay) </strong></td>
	
		 <td>
	        <select  style="width:100%;" name="pay_level" onchange="changedata(this.value);getgradepay(this.value);" id="pay_level">
		     <option selected disabled>Select Pay level/Grade Pay</option>

				<?php
					$rs12=mysqli_query($conn,"select DISTINCT level,grade_pay from pay_level where del1=0");
				while($row13=mysqli_fetch_assoc($rs12))
				{
				 if($row13['level']==$employee['new_paylevel'])
				  {
					  $sel='selected';
				  }		
				  else
				  {
					  $sel=''; 
				  }		
				?>
				<option value="<?php echo $row13["level"];?>" <?php echo $sel?>><?php echo $row13["level"];?>(<?php echo $row13["grade_pay"];?>)</option>
				<?php
				}
				?>
				
				</select>
	  
		</td>
		<td width="10"><strong>New Pay Index(Basic Pay)</strong></td>
		  <td>
	  <select  style="width:100%;" name="pay_index"  id="pay_index">
				<option selected disabled>Pay Index/Basic Pay</option>
				<?php
				$rs12=mysqli_query($conn,"select *from pay_level where level='".$employee['new_paylevel']."' and del1=0");
				
              while($row13=mysqli_fetch_assoc($rs12))
				{
				if($row13['pay_index']==$employee['new_payindex'])
				  {
					  $sel='selected';
				  }		
				  else
				  {
					  $sel=''; 
				  }	
					
?>
<option value="<?php echo $row13['pay_index'];?>-<?php echo $row13['basic_pay'];?>" <?php echo $sel?>><?php echo $row13["pay_index"];?>(<?php echo $row13["basic_pay"];?>)</option>
<?php
}

?>
				</select>
				<span id="grade_pay"></span>
				
	  </td>
	 </tr>
	  <span id="basic_pay"></span>
	 <tr> 
	
	 <td width="5"><strong id="gpf">Verify</strong></td>
	


	<td>
	<select  style="width:100%;" id="emp_verify" name="emp_verify">
	        <option <?php if($employee['emp_verify']=="1") { echo "selected='selected'"; } ?> value="1">Yes</option>
	        <option <?php if($employee['emp_verify']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
 </select>
			</td>
			
			<td ><strong id="gpf">Remarks</strong></td><td><input  type="text" name="remarks" value="<?php echo $employee['remarks']?>" size="50"></td>
			

</tr>
	<input type="hidden" name="usr_edit" value="" size="20">
  <tr style="text-align:center"><td colspan="5"><input type="submit" id="submit" name="update" value="Update"/>
   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <a href="view_increment.php?billcat=<?php echo $_GET['billcat']?>&verified=<?php echo $_GET['verified'];?>&add_year=<?php echo $_GET['add_year'];?>" ><input name="cmdCancel" type="button"  value="Back to View Employee Increment"></a></td></tr>
</table>
</form>