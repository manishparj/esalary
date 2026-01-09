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
@$emp_id =$_GET["emp_id"];
@$s= "select * from employee_details where emp_id='$emp_id'";
@$rs=mysqli_query($conn,$s);
@$row1=mysqli_fetch_assoc($rs);
?>
<?php
if(isset($_POST['update']))
{
	$institute_name=str_ireplace(',','-',$_POST['institute_name']);
	
	$row2=mysqli_fetch_assoc($rs);
	$s="update employee_details set ";
    $s.="emp_code='".$_POST['emp_code']."',";
	$s.="employee_name='".$_POST['employee_name']."',";
	$s.="institute_name='".$institute_name."',";
	$s.="institute_id=".$_POST['institute_id'].",";
	$s.="emp_inst_code=".$_POST['emp_inst_code'].",";
	if ($_POST['govt_date_of_joining']!='') $s.="govt_date_of_joining='".$_POST['govt_date_of_joining']."',";
	if ($_POST['date_of_birth']!='') $s.="date_of_birth='".$_POST['date_of_birth']."',";
	if ($_POST['date_of_joining']!='') $s.="date_of_joining='".$_POST['date_of_joining']."',";	
	$s.="pannumber='".$_POST['pannumber']."',";
	$s.="contact='".$_POST['contact']."',";
	$s.="address='".$_POST['address']."',";
	$s.="gpf_cpf_name='".$_POST['gpf_cpf_name']."',";
	$s.="gpf_cpf_ac_no='".$_POST['gpf_cpf_ac_no']."'";
	$s.=" where emp_id=".$_POST['emp_id'];
    $s."</br>";

		if(mysqli_query($conn, $s))
		{
			$ss="insert into emp_basic_history set ";
			$ss.="lastid=".$emp_id.",";
			$ss.="emp_code='".$_POST['emp_code']."',";
			$ss.="employee_name='".$_POST['employee_name']."',";
			$ss.="institute_name='".$institute_name."',";
			$ss.="institute_id=".$_POST['institute_id'].",";
			$ss.="emp_inst_code=".$_POST['emp_inst_code'].",";
			if ($_POST['govt_date_of_joining']!='') $ss.="govt_date_of_joining='".$_POST['govt_date_of_joining']."',";
			if ($_POST['date_of_birth']!='') $ss.="date_of_birth='".$_POST['date_of_birth']."',";
			if ($_POST['date_of_joining']!='') $ss.="date_of_joining='".$_POST['date_of_joining']."',";			
			$ss.="pannumber='".$_POST['pannumber']."',";
			$ss.="gpf_cpf_name='".$_POST['gpf_cpf_name']."',";
			$ss.="gpf_cpf_ac_no='".$_POST['gpf_cpf_ac_no']."',";
			$ss.="contact='".$_POST['contact']."',";
	        $ss.="address='".$_POST['address']."',";
			$ss.="added_date='".date('Y-m-d H:i:s')."'";
			$ss."</br>";
			mysqli_query($conn, $ss)
		?>
			<script>  alert('Basic Details updated') </script>
			<script>  window.location.href = "edit_employee.php?emp_id=<?php echo @$emp_id ?>&verify=<?php echo @$_GET['verify'] ?>"; </script>
			<?php
		}
		else
		{
			echo "Some Error";
		}
}
?>

<?php
if(isset($_POST['bankupdate']))
{
	$institute_name=str_ireplace(',','-',$row1['institute_name']);
	
	$row2=mysqli_fetch_assoc($rs);
	$s="update employee_details set ";
	$s.="vendorcode='".$_POST['vendorcode']."',";
	$s.="account_number='".$_POST['account_number']."',";
	$s.="accountholdername='".$_POST['accountholdername']."',";
	$s.="bank_name='".$_POST['bank_name']."',";
	$s.="ifsc_code='".$_POST['ifsc_code']."'";
	$s.=" where emp_id=".$_POST['emp_id'];
    $s."</br>";


		if(mysqli_query($conn, $s))
		{
			$ss="insert into emp_bank_history set ";
			$ss.="lastid=".$emp_id.",";
			$ss.="emp_code=".$row1['emp_code'].",";
			$ss.="employee_name='".$row1['employee_name']."',";
			$ss.="institute_name='".$institute_name."',";
			$ss.="institute_id=".$row1['institute_id'].",";
			$ss.="emp_inst_code=".$row1['emp_inst_code'].",";
			$ss.="vendorcode='".$_POST['vendorcode']."',";
			$ss.="account_number='".$_POST['account_number']."',";
			$ss.="accountholdername='".$_POST['accountholdername']."',";
			$ss.="bank_name='".$_POST['bank_name']."',";
			$ss.="ifsc_code='".$_POST['ifsc_code']."',";
			$ss.="added_date='".date('Y-m-d H:i:s')."'";
			$ss."</br>";
			mysqli_query($conn, $ss)
		?>
			<script>  alert('Bank Details updated') </script>
			<script>  window.location.href = "edit_employee.php?emp_id=<?php echo @$emp_id ?>&verify=<?php echo @$_GET['verify'] ?>"; </script>
			<?php
		}
		else
		{
			echo "Some Error";
		}
}
?>

<?php
if(isset($_POST['serviceupdate']))
{


	$institute_name=str_ireplace(',','-',$row1['institute_name']);
	@$porsy=explode('-',$_POST['pay_index']);
	@$row2=mysqli_fetch_assoc($rs);
	$s="update employee_details set ";
	@$s.="cadre='".$_POST['cadre']."',";
	@$s.="designation='".$_POST['designation']."',";
	@$s.="pay_level='".$_POST['pay_level']."',";
	@$s.="pay_index='".$porsy[0]."',";
	@$s.="present_basic_pay='".@$porsy[1]."',";
	if($_POST['gradepay']!='') @$s.="gradepay='".$_POST['gradepay']."',";
	@$s.="emp_group='".$_POST['emp_group']."',";
	@$s.="devision_section='".$_POST['devision_section']."',";
	@$s.="pay_scale='".$_POST['pay_scale']."',";
	@$s.="billcat='".$_POST['billcat']."',";
	@$s.="pay_salary='".$_POST['pay_salary']."',";
	@$s.="npa='".$_POST['npa']."',";
	@$s.="ta='".$_POST['ta']."',";
	@$s.="ga='".$_POST['ga']."',";
	@$s.="payment_by='".$_POST['payment_by']."',";
	@$s.="emp_status='".$_POST['emp_status']."',";
	if ($_POST['date_of_retirement']!='') @$s.="date_of_retirement='".$_POST['date_of_retirement']."',";
	if ($_POST['doe_present_bp']!='') @$s.="doe_present_bp='".$_POST['doe_present_bp']."',";
	@$s.="status_remark='".$_POST['status_remark']."',";
	if ($_POST['emp_verified']!='') @$s.="emp_verified='".$_POST['emp_verified']."',";
	@$s.="del1='".$_POST['del1']."'";
	@$s.=" where emp_id=".$_POST['emp_id'];
   $s."</br>";
 
		if(mysqli_query($conn, $s))
		{
			@$ss="insert into emp_service_history set ";
			@$ss.="lastid=".$emp_id.",";
			@$ss.="emp_code=".$row1['emp_code'].",";
			@$ss.="employee_name='".$row1['employee_name']."',";
			@$ss.="institute_name='".$institute_name."',";
			@$ss.="institute_id=".$row1['institute_id'].",";
			@$ss.="emp_inst_code=".$row1['emp_inst_code'].",";
			@$ss.="cadre='".$_POST['cadre']."',";
			@$ss.="designation='".$_POST['designation']."',";
			@$ss.="pay_level='".$_POST['pay_level']."',";
	  		@$ss.="pay_index='".$porsy[0]."',";
	       @$ss.="present_basic_pay='".@$porsy[1]."',";
		  if($_POST['gradepay']!='') @$ss.="gradepay='".$_POST['gradepay']."',";
			@$ss.="emp_group='".$_POST['emp_group']."',";
			@$ss.="npa='".$_POST['npa']."',";
			@$ss.="ta='".$_POST['ta']."',";
			@$ss.="ga='".$_POST['ga']."',";
			@$ss.="payment_by='".$_POST['payment_by']."',";
			@$ss.="devision_section='".$_POST['devision_section']."',";
			@$ss.="pay_scale='".$_POST['pay_scale']."',";
			@$ss.="billcat='".$_POST['billcat']."',";
			@$ss.="pay_salary='".$_POST['pay_salary']."',";
			@$ss.="emp_status='".$_POST['emp_status']."',";
			if ($_POST['date_of_retirement']!='') @$ss.="date_of_retirement='".$_POST['date_of_retirement']."',";
			if ($_POST['doe_present_bp']!='')@$ss.="doe_present_bp='".$_POST['doe_present_bp']."',";
			@$ss.="status_remark='".$_POST['status_remark']."',";
			@$ss.="emp_verified='".$_POST['emp_verified']."',";
			@$ss.="added_date='".date('Y-m-d H:i:s')."'";
			@$ss."</br>";
			mysqli_query($conn, $ss)
		?>
			<script>  alert('Service Details updated') </script>
		
			<script>  window.location.href = "edit_employee.php?emp_id=<?php echo @$emp_id ?>&verify=<?php echo @$_GET['verify'] ?>"; </script>
			<?php
		}
		else
		{
			
			echo "Some Error";
		}
}
?>

<?php
if(isset($_POST['outgoingupdate']))
{


	//$institute_name=str_ireplace(',','-',$row1['institute_name']);
	//@$porsy=explode('-',$_POST['pay_index']);
	@$row2=mysqli_fetch_assoc($rs);
	$s="update employee_details set ";
	@$s.="chk_gpf='".$_POST['chk_gpf']."',";
	@$s.="chk_cpf='".$_POST['chk_cpf']."',";
	@$s.="chk_nps='".$_POST['chk_nps']."',";
	@$s.="chk_cgehis='".$_POST['chk_cgehis']."',";
	@$s.="chk_cghs='".$_POST['chk_cghs']."',";
	@$s.="chk_incometax='".$_POST['chk_incometax']."',";
	@$s.="chk_edu='".$_POST['chk_edu']."',";
	@$s.="chk_hedu='".$_POST['chk_hedu']."',";
	@$s.="chk_lic='".$_POST['chk_lic']."',";
	@$s.="chk_icmrpass='".$_POST['chk_icmrpass']."',";
	@$s.="chk_eat='".$_POST['chk_eat']."',";
	@$s.="chk_ehs='".$_POST['chk_ehs']."',";
	@$s.="chk_gsli='".$_POST['chk_gsli']."',";
	@$s.="chk_misc_ded='".$_POST['chk_misc_ded']."',";
	@$s.="chk_pli='".$_POST['chk_pli']."',";
	@$s.="chk_pa_recovery='".$_POST['chk_pa_recovery']."',";
	@$s.="chk_pm_relief='".$_POST['chk_pm_relief']."',";
	@$s.="chk_pt='".$_POST['chk_pt']."',";
	@$s.="chk_off_recovery='".$_POST['chk_off_recovery']."',";
	@$s.="chk_MONSBCATC='".$_POST['chk_MONSBCATC']."',";
	@$s.="chk_license_fee='".$_POST['chk_license_fee']."',";
	
	@$s.="chk_car_adv='".$_POST['chk_car_adv']."',";
	@$s.="chk_car_int='".$_POST['chk_car_int']."',";
	@$s.="chk_gpf_adv='".$_POST['chk_gpf_adv']."',";
	@$s.="chk_gpf_int='".$_POST['chk_gpf_int']."',";
	@$s.="chk_hba_adv='".$_POST['chk_hba_adv']."',";
	@$s.="chk_hba_int='".$_POST['chk_hba_int']."',";
	@$s.="chk_fan_adv='".$_POST['chk_fan_adv']."',";
	@$s.="chk_fan_int='".$_POST['chk_fan_int']."',";
	@$s.="chk_cycle_adv='".$_POST['chk_cycle_adv']."',";
	@$s.="chk_cycle_int='".$_POST['chk_cycle_int']."',";
	@$s.="chk_scooter_adv='".$_POST['chk_scooter_adv']."',";
	@$s.="chk_scooter_int='".$_POST['chk_scooter_int']."',";
	@$s.="chk_computer_adv='".$_POST['chk_computer_adv']."',";
	@$s.="chk_computer_int='".$_POST['chk_computer_int']."',";
	@$s.="chk_festival_adv='".$_POST['chk_festival_adv']."',";
	@$s.="chk_festival_int='".$_POST['chk_festival_int']."',";
	
	@$s.="add_gpf='".$_POST['add_gpf']."',";
	@$s.="add_cpf='".$_POST['add_cpf']."',";
	@$s.="add_nps='".$_POST['add_nps']."',";
	@$s.="add_cgehis='".$_POST['add_cgehis']."',";
	@$s.="add_cghs='".$_POST['add_cghs']."',";
	@$s.="add_incometax='".$_POST['add_incometax']."',";
	@$s.="add_edu='".$_POST['add_edu']."',";
	@$s.="add_hedu='".$_POST['add_hedu']."',";
	@$s.="add_lic='".$_POST['add_lic']."',";
	@$s.="add_icmrpass='".$_POST['add_icmrpass']."',";
	@$s.="add_eat='".$_POST['add_eat']."',";
	@$s.="add_ehs='".$_POST['add_ehs']."',";
	@$s.="add_gsli='".$_POST['add_gsli']."',";
	@$s.="add_misc_ded='".$_POST['add_misc_ded']."',";
	@$s.="add_pa_recovery='".$_POST['add_pa_recovery']."',";
	@$s.="add_pli='".$_POST['add_pli']."',";
	@$s.="add_pm_relief='".$_POST['add_pm_relief']."',";
	@$s.="add_pt='".$_POST['add_pt']."',";
	@$s.="add_MONSBCATC='".$_POST['add_MONSBCATC']."',";
	@$s.="add_license_fee='".$_POST['add_license_fee']."',";
	@$s.="add_off_recovery='".$_POST['add_off_recovery']."',";
	
	@$s.="add_caradv='".$_POST['add_caradv']."',";
	@$s.="add_carint='".$_POST['add_carint']."',";
	@$s.="add_gpfadv='".$_POST['add_gpfadv']."',";
	@$s.="add_gpfint='".$_POST['add_gpfint']."',";
	@$s.="add_fanadv='".$_POST['add_fanadv']."',";
	@$s.="add_fanint='".$_POST['add_fanint']."',";
	@$s.="add_hbaadv='".$_POST['add_hbaadv']."',";
	@$s.="add_hbaint='".$_POST['add_hbaint']."',";
	@$s.="add_cycleadv='".$_POST['add_cycleadv']."',";
	@$s.="add_cycleint='".$_POST['add_cycleint']."',";
	@$s.="add_scooteradv='".$_POST['add_scooteradv']."',";
	@$s.="add_scooterint='".$_POST['add_scooterint']."',";
	@$s.="add_computeradv='".$_POST['add_computeradv']."',";
	@$s.="add_computerint='".$_POST['add_computerint']."',";
	@$s.="add_festivaladv='".$_POST['add_festivaladv']."',";
	@$s.="add_festivalint='".$_POST['add_festivalint']."'";
	@$s.=" where emp_id=".$_POST['emp_id'];
    $s."</br>";
	 if(mysqli_query($conn, $s))
		{
		?>
			<script>  alert('Outgoing Details updated') </script>
			<script>  window.location.href = "edit_employee.php?emp_id=<?php echo @$emp_id ?>&verify=<?php echo @$_GET['verify'] ?>"; </script>
	   <?php
		}
		else
		{
			echo "Some Error";
		}
 
		
}
?>
<script>
function  get_chk_gpf()
{
	var chk_gpf =Number(document.getElementById("chk_gpf").value);
	alert(chk_gpf);
}
</script>
</script>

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
<script>
$(document).ready(function(){
	
	var gpf_cpf_name=document.getElementById("gpf_cpf_name").value;

     if (gpf_cpf_name == 'GPF')
      //.....................^.......
      {
		 

           $("#cpf").hide();
		   $("#nps").hide();
           $("#gpf").show();
      }
	  else if ( gpf_cpf_name == 'NPS')
      {
		 
		
		$("#gpf").hide();
        $("#cpf").hide();
		$("#nps").show();
      }
      else if ( gpf_cpf_name == 'CPF')
      {
		 
		  
		$("#gpf").hide();
		$("#nps").hide();
        $("#cpf").show();
      }
       
    
});
</script>
<script>
$(document).ready(function()
{
    $('#gpf_cpf_name').on('change', function() 
	{
	
      if (this.value == 'GPF')
      //.....................^.......
      {

           $("#cpf").hide();
		   $("#nps").hide();
           $("#gpf").show();
      }
	  else if ( this.value == 'NPS')
      {
		
		$("#gpf").hide();
        $("#cpf").hide();
		$("#nps").show();
      }
      else if ( this.value == 'CPF')
      {
		  
		$("#gpf").hide();
		$("#nps").hide();
        $("#cpf").show();
      }
       else  
	   {
        $("#gpf").show();
       }
    });
});
</script>

<script src="jquery.min.js"></script>
<script>
$(document).ready(function(){

    var emp_status=document.getElementById("emp_status").value;
      if ( emp_status == 'Retired')
      //.....................^.......
      {
        $("#dor").show();
		$("#del").hide();
      }
     else if ( emp_status == 'Deleted')
      //.....................^.......
      {
        $("#del").show();
		$("#dor").hide();
      }
	  
       else  
      {
        $("#dor").hide();
		$("#del").hide();
      }
    
});
</script>
<script>
$(document).ready(function(){
	
    $('#emp_status').on('change', function() {
		
      if ( this.value == 'Retired')
      //.....................^.......
      {
        $("#dor").show();
		$("#del").hide();
      }
     else if ( this.value == 'Deleted')
      //.....................^.......
      {
        $("#del").show();
		$("#dor").hide();
      }
       else  
      {
        $("#dor").hide();
		$("#del").hide();
      }
    });
});
</script>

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

<table  height="250px" width="1000px" bgcolor="#e6ffcc"   border="1" align="center">
<form action="#" method="post" id="form1">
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
				 <strong style="color:#000; font-size:20px"><?php echo $row13["institute_full_name"];?></strong>				 <input type="hidden" name="institute_name" value="<?php echo $row13["institute_name"];?>">
				 <input type="hidden" name="institute_id" value="<?php echo $row13["institute_id"];?>">
				 <input type="hidden" name="emp_inst_code" value="<?php echo $row13["icode"];?>">
				
				<?php
				}
				?>
				
	  </td>
	 </tr>
	 
	 
	 <tr>
	  <td colspan="5" style="text-align:center">
	 
	 
				 <strong style="color:#000; font-size:20px">Basic Details</strong>				
	  </td>
	 </tr>

<tr>
<?php
if(@$_GET['b_emp']!='')
{
	echo'<td width="500px"><strong>Employee Code</strong></td><td ><input  type="text" name="emp_code" value="'.$row1['emp_code'].'" size="15"></td>
<td width="500px"><strong>Employee Name</strong></td><td><input  type="text" name="employee_name" value="'.$row1['employee_name'].'" size="50"></td></td>';
}
else
{
	echo'<td width="252px"><strong>Employee Code</strong></td><td>'.$row1['emp_code'].'</td>
<td width="250px"><strong>Employee Name</strong></td><td>'.$row1['employee_name'].'</td>';
}
?>


</tr>

 
	 <tr>
	 <?php
		if(@$_GET['b_emp']!='')
		{
			echo'<td width="10"><strong>Date Of Joining Govt Service</strong></td><td><input  style="width:100%;" type="date" name="date_of_joining" value="'.$row1['date_of_joining'].'" size="50"></td>
		    <td width="10"><strong>Date Of Joining Present Office</strong></td><td><input  style="width:100%;" type="date" name="govt_date_of_joining" value="'.$row1['govt_date_of_joining'].'" size="50"></td>';
		}
		else
		{
			echo'<td width="10px"><strong>Date Of Joining Govt Service</strong></td><td>'.$row1['date_of_joining'].'</td>
<td width="10px"><strong>Date Of Joining Present Office</strong></td><td>'.$row1['govt_date_of_joining'].'</td>';
		}
	?>
		
	 </tr>	
	 
	   <tr>
	   
	   <?php
		if(@$_GET['b_emp']!='')
		{
			echo'<td width="10"><strong>Date Of Birth</strong></td><td><input  style="width:100%;" type="date" name="date_of_birth" value="'.$row1['date_of_birth'].'" size="50"></td>
		<td width="10"><strong>Pan Number</strong></td><td><input type="text"  name="pannumber" value="'.$row1['pannumber'].'" size="50">';
		}
		else
		{
			echo'<td width="10px"><strong>Date Of Birth</strong></td><td>'.$row1['date_of_birth'].'</td>
<td width="10px"><strong>Pan Number</strong></td><td>'.$row1['pannumber'].'</td>';
		}
	?>
		
	 </tr>
	 
	
	 
	 <tr>
 
	   <?php
		if(@$_GET['b_emp']!='')
		{
			echo'<td width="20px"><strong>Employee Phone</strong></td><td><input type="text"  name="contact"  value="'.$row1['contact'].'" size="50">
             <td width="20px"><strong>Employee Address</strong></td><td><textarea rows="2" cols="38"  size="100%" name="address">'.$row1['address'].'</textarea></td>';
		}
		else
		{
			echo'<td width=250px"><strong>Employee Phone</strong></td><td>'.$row1['contact'].'</td>
             <td width=250px"><strong>Employee Address</strong></td><td>'.$row1['address'].'</td>';
		}
	?>
 
	 
</tr>

	 
	 
	 
	 <tr> 
	<?php
	if(@$_GET['b_emp']!='')
	{
	?>	 
<td width="10"><strong>GPF / CPF</strong></td>


	<td>
	<select  style="width:100%;" id="gpf_cpf_name" name="gpf_cpf_name">

			<option <?php if($row1['gpf_cpf_name']=="GPF") { echo "selected='selected'"; } ?> value="GPF">GPF</option>
			<option <?php if($row1['gpf_cpf_name']=="NPS") { echo "selected='selected'"; } ?> value="NPS">NPS</option>
			<option <?php if($row1['gpf_cpf_name']=="CPF") { echo "selected='selected'"; } ?> value="CPF">CPF</option>
	

			
			</select>
			</td>
			
			
			<td width="10">
<strong id="gpf">GPF Acc No</strong>
<strong style="display:none" id="cpf">CPF Acc No</strong>
<strong style="display:none" id="nps">NPS PRAN No</strong>

</td><td><input  type="text" name="gpf_cpf_ac_no" value="<?php echo $row1['gpf_cpf_ac_no'];?>" size="50"></td>
			
	<?php
	}
	else
	{
			echo'<td width="10px"><strong>GPF / CPF</strong></td><td>'.$row1['gpf_cpf_name'].'</td>
<td width="10">
<strong> '.$row1['gpf_cpf_name'].' Acc No</strong>
</td>

<td>'.$row1['gpf_cpf_ac_no'].'</td>';
	}
	?>
</tr>


		<input type="hidden" name="emp_id" value="<?php echo $emp_id; ?>" size="20">
		<?php
  if(@$_SESSION['prevelege1']=='admin')
  {
 ?>
  <tr  style="text-align:center"><td colspan="5">
  
  <?php
	  if(@$_GET['b_emp']=='bacis')
	  {
		  echo'
		  <input type="submit" name="update" value="Update"/>
		  <a href="edit_employee.php?emp_id='.$_GET['emp_id'].'&verify='.$_GET['verify'].'"><input name="cmdCancel" type="button"  value="Cancel"></a>';
	  }
	  else
	  {
		
		 echo' <a href="edit_employee.php?emp_id='.$_GET['emp_id'].'&b_emp=bacis&verify='.$_GET['verify'].'"><input type="button" name="edit" value="Edit"/></a>'; 
	  }
   ?>
 
  
  
   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      </td></tr>
  <?php
  }
  ?>
</form>
</table>

<!-------------------------------------------- End Basic Details----------- ------------->




<!-------------------------------------------- Start Bank Details----------- ------------->
<table height="200px" width="1000px" bgcolor="#daffb3" border="1" align="center">
<form action="#" method="post" id="form1">
  
	 
	 
	 <tr>
	  <td colspan="5" style="text-align:center">
	 
	 
				 <strong style="color:#000; font-size:20px">Bank Details</strong>				
	  </td>
	 </tr>

<tr>
 <?php
		if(@$_GET['bank_emp']!='')
		{
			echo'<td width="200px"><strong>Vendor Code</strong></td><td><input type="text"  name="vendorcode"  value="'.$row1['vendorcode'].'" size="50">
<td width="200px"><strong>Account Number</strong></td><td><input type="text"  name="account_number" value="'.$row1['account_number'].'" size="50"></td>';
		}
		else
		{
			echo'<td width="200px"><strong>Vendor Code</strong></td><td width="250px">'.$row1['vendorcode'].'</td>
<td width="200px"><strong>Account Number</strong></td><td width="250px">'.$row1['account_number'].'</td>';
		}
	?>

</tr>

<tr>
 <?php
		if(@$_GET['bank_emp']!='')
		{
			echo'<td width="10"><strong>Account Holder Name</strong></td><td><input type="text"  name="accountholdername"  value="'.$row1['accountholdername'].'" size="50">
<td width="10px"><strong>Bank Name</strong></td><td><input type="text"  name="bank_name" value="'.$row1['bank_name'].'" size="50"></td>';
		}
		else
		{
			echo'<td width="10"><strong>Account Holder Name</strong></td><td width="250px">'.$row1['accountholdername'].'</td>
<td width="10"><strong>Bank Name</strong></td><td width="250px">'.$row1['bank_name'].'</td>';
		}
	?>

</tr>
<tr>
 <?php
		if(@$_GET['bank_emp']!='')
		{
			echo'<td width="10"><strong>IFSC Code</strong></td><td><input type="text"  name="ifsc_code" value="'.$row1['ifsc_code'].'" size="50">';
		}
		else
		{
			echo'<td width="250px"><strong>IFSC Code</strong></td><td width="250px">'.$row1['ifsc_code'].'</td>';
			
		}
	?>

</tr>
	  
	  
	  <tr>



	  </tr>


 

		<input type="hidden" name="emp_id" value="<?php echo $emp_id; ?>" size="20">
	<tr  style="text-align:center"><td colspan="5">	
		<?php	
  if(@$_SESSION['prevelege1']=='admin' || @$_SESSION['prevelege1']== $row1['billcat'])
  {
 
	  if(@$_GET['bank_emp']=='bank')
	  {
		  echo'
		  <input type="submit" name="bankupdate" value="Update"/>
		  <a href="edit_employee.php?emp_id='.$_GET['emp_id'].'&verify='.$_GET['verify'].'"><input name="cmdCancel" type="button"  value="Cancel"></a>';
	  }
	  else
	  {
		 echo' <a href="edit_employee.php?emp_id='.$_GET['emp_id'].'&bank_emp=bank&verify='.$_GET['verify'].'"><input type="button" name="edit" value="Edit"/></a>'; 
	  }
  }
  ?>
  </td></tr>

</form>
</table>

<!-------------------------------------------- End Bank Details----------- ------------->

<!-------------------------------------------- Start Service Details----------- ------------->

<form action="#" method="post" id="form1">
<table height="150px" bgcolor="#e6ffcc"  width="1000px" border="1" align="center">


<span id="grade_pay"></span>
	  
	 
   

	 
	 <tr>
	  <td colspan="5" style="text-align:center">
	 
	 
				 <strong style="color:#000; font-size:20px">Service Details</strong>				
	  </td>
	 </tr>

<tr>

		<?php
  if(@$_GET['service_emp']=='service')
  { 
   ?>
	  <td width="250px"><strong>Select Cadre</strong></td>
	  <td>
	  <select  name="cadre" style="width:100%;" onchange="getdata(this.value);" id="cadre">
		<option selected disabled>Select Cadre</option>

				<?php
					$rs12=mysqli_query($conn,"select *from emp_cadre where del1=0");
				while($row13=mysqli_fetch_assoc($rs12))
				{
				  if($row13['cadre_id']==$row1['cadre'])
				  {
					  $sel='selected';
				  }		
				  else
				  {
					  $sel=''; 
				  }		
				?>
				<option value="<?php echo $row13['cadre_id'];?>"<?php echo $sel?>><?php echo $row13["cadre"];?></option>
				<?php
				}
				?>
				</select>
	  </td>
	 
	  <td width="120px"><strong>Designation</strong></td>
	  <td>
	  <select  style="width:100%;" name="designation" id="designation">
				<option>select Designation</option>
				<?php
				$rs12=mysqli_query($conn,"select *from emp_designation where cadre='".$row1['cadre']."' and del1=0");
				while($row13=mysqli_fetch_assoc($rs12))
				{
				 if($row13['desig_description']==$row1['designation'])
				  {
					  $sel='selected';
				  }		
				  else
				  {
					  $sel=''; 
				  }		
				?>
				<option value="<?php echo $row13['desig_description'];?>"<?php echo $sel?>><?php echo $row13["desig_description"];?></option>
				<?php
				}

				?>
	  </select>
	  </td>
  <?php
  }
  else
  {
	  $sqlquery="select * from emp_cadre where cadre_id='".$row1['cadre']."'";
				$rss=mysqli_query($conn,$sqlquery);
			    @$cadre=mysqli_fetch_assoc($rss);
				
	  $sqlquery="select * from emp_designation where designation_id='".$row1['designation']."'";
				$rss=mysqli_query($conn,$sqlquery);
			    @$designation=mysqli_fetch_assoc($rss);			
	 echo'<td width="10"><strong>Select Cadre</strong></td><td width="250px">'.$cadre['cadre'].'</td>
<td width="10"><strong>Designation</strong></td><td width="250px">'.$row1['designation'].'</td>';
  }
  ?>
	 </tr>
	 
 <tr>
	<?php
  if(@$_GET['service_emp']=='service')
  { 
   ?>	
	 <td width="150px"><strong>Pay level/Grade Pay</strong></td>
	  <td>
	  <select  style="width:100%;" name="pay_level" onchange="changedata(this.value);getgradepay(this.value);" id="pay_level">
		<option selected disabled>Select Pay level/Grade Pay</option>

				<?php
					$rs12=mysqli_query($conn,"select DISTINCT level,grade_pay from pay_level where del1=0");
				while($row13=mysqli_fetch_assoc($rs12))
				{
				 if($row13['level']==$row1['pay_level'])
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
	
	
	  
	    <td width="150px"><strong>Pay Index/Basic Pay</strong></td>
	  <td>
	  <select  style="width:100%;" name="pay_index"  id="pay_index">
				<option selected disabled>Pay Index/Basic Pay</option>
				<?php
				$rs12=mysqli_query($conn,"select *from pay_level where level='".$row1['pay_level']."' and del1=0");
				
while($row13=mysqli_fetch_assoc($rs12))
				{
				if($row13['pay_index']==$row1['pay_index'])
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
				
	  </td>
  <?php
  }
  else
  {
	 echo'<td width="260px"><strong>Pay level/Grade Pay</strong></td><td width="250px">'.$row1['pay_level'].'('.$row1['gradepay'].')</td>
<td width="260px"><strong>Pay Index/Basic Pay</strong></td><td width="250px">'.$row1["pay_index"].'('.$row1['present_basic_pay'].')</td>'; 
  }
  ?>
	 </tr>
	  <span id="basic_pay"></span>
	 
	  <tr>
	<?php
  if(@$_GET['service_emp']=='service')
  { 
   ?>
	  
	  <td width="120px"><strong>Employee Group</strong></td>
	  <td>
	  <select  style="width:100%;" name="emp_group" id="emp_group">
				<?php
					$rs12=mysqli_query($conn,"select *from emp_group where del1=0");
				while($row13=mysqli_fetch_assoc($rs12))
				{
				  if($row13['groupname']==$row1['emp_group'])
				  {
					  $sel='selected';
				  }		
				  else
				  {
					  $sel=''; 
				  }	
					
				?>
				<option value="<?php echo $row13['groupname'];?>" <?php echo $sel?>><?php echo $row13["groupname"];?></option>
				<?php
				}
				?>
				</select>
	  </td>
	  
	  <td width="10"><strong>DOE Present BP</strong></td><td><input type="date"  name="doe_present_bp" value="<?php echo $row1['doe_present_bp'];?>" size="65"></td>
  <?php
  }
  else
  {
	  echo'<td width="10"><strong>Employee Group</strong></td><td width="250px">'.$row1['emp_group'].'</td>
<td width="10"><strong>DOE Present BP</strong></td><td width="250px">'.$row1["doe_present_bp"].'</td>'; 
  }
  ?>
	 </tr>
	 
	 
	 
 
	 <tr>
	 <?php
  if(@$_GET['service_emp']=='service')
  { 
   ?>
		<td width="10"><strong>Pay Scale</strong></td>
		<td><input  style="width:100%;" type="text" name="pay_scale" value="<?php echo $row1['pay_scale'];?>" size="50"></td>
		<td width="10"><strong>Bill Category</strong></td>
		<td>
		<select  style="width:100%;" name="billcat" id="billcat">
				<?php
					$rs12=mysqli_query($conn,"select *from bill_category where del1=0 and institute_id='".$_SESSION['institute_id']."'");
				while($row13=mysqli_fetch_assoc($rs12))
				{
				  if($row13['bill_category']==$row1['billcat'])
				  {
					  $sel='selected';
				  }		
				  else
				  {
					  $sel=''; 
				  }	
				?>
				<option value="<?php echo $row13['bill_category'];?>" <?php echo $sel?>><?php echo $row13["bill_category"];?></option>
				<?php
				}
				?>
				</select>
		</td>
  <?php
  }
  else
  {
	  $sqlquery="select * from bill_category where billcat_id='".$row1['billcat']."'";
				$rss=mysqli_query($conn,$sqlquery);
			    @$bill_category=mysqli_fetch_assoc($rss);
	  
	  echo'<td width="10"><strong>Pay Scale</strong></td><td width="250px">'.$row1['pay_scale'].'</td>
<td width="10"><strong>Bill Category</strong></td><td width="250px">'.$bill_category["bill_category"].'</td>';
  }
  ?>
	 </tr>	
	 
	 <tr>
	   <?php
  if(@$_GET['service_emp']=='service')
  { 
   ?>
	  
		<td width="10"><strong>NPA</strong></td>
	<td>
	<select  style="width:100%;" id="npa" name="npa">
	        
			<option <?php if($row1['npa']=="Yes") { echo "selected='selected'"; } ?> value="Yes">Yes</option>
		<option <?php if($row1['npa']=="No") { echo "selected='selected'"; } ?> value="No">No</option>
		
		
	
			</select>
			</td>
			
					<td width="10"><strong>TA</strong></td>
	<td>
	<select  style="width:100%;" id="ta" name="ta">
	        
			<option <?php if($row1['ta']=="Yes") { echo "selected='selected'"; } ?> value="Yes">Yes</option>
		<option <?php if($row1['ta']=="No") { echo "selected='selected'"; } ?> value="No">No</option>
		
		
	
			</select>
		  <?php
  }
  else
  {
	  echo'<td width="10"><strong>NPA</strong></td><td width="250px">'.$row1['npa'].'</td>
<td width="10"><strong>TA</strong></td><td width="250px">'.$row1["ta"].'</td>';
  }
  ?>
	 </tr>	
	 
	  <tr>
	   <?php
  if(@$_GET['service_emp']=='service')
  { 
   ?>
	  
		<td width="10"><strong>Govt Accommodation</strong></td>
	<td>
	<select  style="width:100%;" id="ga" name="ga">
	        
			<option <?php if($row1['ga']=="Yes") { echo "selected='selected'"; } ?> value="Yes">Yes</option>
		<option <?php if($row1['ga']=="No") { echo "selected='selected'"; } ?> value="No">No</option>
		
		
	
			</select>
			</td>
			
					<td width="10"><strong>Payment By</strong></td>
	<td>
	<select  style="width:100%;" id="payment_by" name="payment_by">
	        
			<option <?php if($row1['payment_by']=="cheque") { echo "selected='selected'"; } ?> value="cheque">Cheque</option>
		<option <?php if($row1['payment_by']=="PPA") { echo "selected='selected'"; } ?> value="PPA">PPA</option>
		
		
	
			</select>
		  <?php
  }
  else
  {
	  echo'<td width="10"><strong>Govt Accommodation</strong></td><td width="250px">'.$row1['ga'].'</td>
<td width="10"><strong>Payment By</strong></td><td width="250px">'.$row1["payment_by"].'</td>';
  }
  ?>
	 </tr>	
	 
	 
	  <tr>
	   <?php
  if(@$_GET['service_emp']=='service')
  { 
   ?>
	  
		<td width="10"><strong>To Pay Salary</strong></td>
	<td>
	<select  style="width:100%;" id="pay_salary" name="pay_salary">
	        
			<option <?php if($row1['pay_salary']=="Yes") { echo "selected='selected'"; } ?> value="Yes">Yes</option>
		<option <?php if($row1['pay_salary']=="No") { echo "selected='selected'"; } ?> value="No">No</option>
		
		
	
			</select>
			</td>
		<td width="10"><strong>Employee Status</strong></td>
	<td>
	<select  style="width:100%;" id="emp_status" name="emp_status">
	        
			<option <?php if($row1['emp_status']=="Regular") { echo "selected='selected'"; } ?> value="Regular">Regular</option>
		<option <?php if($row1['emp_status']=="Suspended") { echo "selected='selected'"; } ?> value="Suspended">Suspended</option>
		<option <?php if($row1['emp_status']=="Retired") { echo "selected='selected'"; } ?> value="Retired">Retired</option>
		<option <?php if($row1['emp_status']=="Deleted") { echo "selected='selected'"; } ?> value="Deleted">Deleted</option>
	
			</select>
			</td>
  <?php
  }
  else
  {
	  echo'<td width="10"><strong>To Pay Salary</strong></td><td width="250px">'.$row1['pay_salary'].'</td>
<td width="10"><strong>Employee Status</strong></td><td width="250px">'.$row1["emp_status"].'</td>';
  }
  ?>
	 </tr>	
	 
	 
	 <tr id="del" style="display:none">
<?php
	  $sql = "select * from user_prevelege where id='".$_SESSION['prevelege1']."'";
	  $result = mysqli_query($conn,$sql); 
      $row = mysqli_fetch_assoc($result);
     if(strpos($row['user_prevelege'],'Delete')!==false)
	 {
    ?>

	<td width="10"><strong>To Be Deleted</strong></td>
	<td>
	<select style="width:100%;"  name="del1">
	
			<option <?php if($row1['del1']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['del1']=="1") { echo "selected='selected'"; } ?> value="1">Yes</option>
			
			
			</select>
			</td>
	</tr>
	<?php
   }
	else
	{
		echo'<input type="hidden" name="del1" value="'.$row1['del1'].'">';
	}
	echo'';

?>
</tr>
<?php
if(@$row1['emp_status']=="Retired" && @$_GET['service_emp']=='')
{
	echo'<tr>
<td  width="10"><strong >Date Of Retirement</strong></td><td >'.$row1['date_of_retirement'].'</td>
<td  width="10"><strong >Remark</strong></td><td >'.$row1['status_remark'].'</td>	
</tr>';
	 
}
?>

<?php
if(@$row1['emp_status']=="Deleted" && @$_GET['service_emp']=='')
{
	echo'<tr>
<td  width="10"><strong >To Be Deleted</strong></td><td >'.$row1['del1'].'</td>	
</tr>';
	 
}
?>
<tr id="dor" style="display:none">
<td  width="10"><strong >Date Of Retirement</strong></td><td ><input style="width:100%;"   type="date" name="date_of_retirement" value="<?php echo $row1['date_of_retirement'];?>" size="50"></td>
<td  width="10"><strong >Remark</strong></td><td ><input style="width:100%;" type="text" name="status_remark" value="<?php echo $row1['status_remark'];?>" size="50"></td>	
</tr>
 <tr>
	  <?php
	  if(@$_GET['service_emp']=='service' && $_SESSION['prevelege1']=='admin')
	  {
	  ?>
	  <td width="10"><strong>Employee Verified</strong></td>
	<td>
	<select  style="width:100%;" id="emp_verified" name="emp_verified">
	        <option>Select Verified</option>
			<option <?php if($row1['emp_verified']=="1") { echo "selected='selected'"; } ?> value="1">Yes</option>
		<option <?php if($row1['emp_verified']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
		
		
	
			</select>
			</td>
			
			  <td width="10"><strong>Devision/Section</strong></td><td><input type="text"  name="devision_section" value="<?php echo $row1['devision_section'];?>" size="65"></td>
  
			
	  <?php
	  }
	  else
	  {
		  if($row1['emp_verified']=='1')
		  {
			  echo'<td  width="10"><strong >Employee Verified</strong></td><td ><img height="40px" width="40px" src="pics/verified.png"></td>';	
		  }
		  else
		  {
			  echo'<td  width="10"><strong >Employee Verified</strong></td><td ><img height="30px" width="30px" src="pics/not-verified.png"></td>';	
		  }
		  echo'<td width="10"><strong>Devision/Section</strong></td><td width="250px">'.$row1["devision_section"].'</td>'; 
	  }
	  ?>

	  
	  </tr>
	  
	  
	 
	  
	    <!--- End Scooter Adv/Int--->

<tr  style="text-align:center">
<td colspan="5">
		<input type="hidden" name="emp_id" value="<?php echo $emp_id; ?>" size="20">
				<?php
 if(@$_SESSION['prevelege1']=='admin' || @$_SESSION['prevelege1']== $row1['billcat'])
  {
	  if(@$_GET['service_emp']=='service')
	  {
		  echo'<input type="submit" name="serviceupdate" value="Update"/>
		  <a href="edit_employee.php?emp_id='.$_GET['emp_id'].'&verify='.$_GET['verify'].'"><input name="cmdCancel" type="button"  value="Cancel"></a>
		  </td></tr>';
	  }
	  else
	  {
		 echo' <a href="edit_employee.php?emp_id='.$_GET['emp_id'].'&service_emp=service&verify='.$_GET['verify'].'"><input type="button" name="edit" value="Edit"/></a>
		 </td></tr>'; 
	  }
  }
  ?>
  

      </td>
	  
	  
	 
	  
	  
	    

</table>

<table height="100px" bgcolor="#e6ffcc"  width="1000px" border="1" align="center">
<form action="#" method="post" id="form1">
  
	 
	 
	 <tr>
	  <td colspan="5" style="text-align:center">
	 
	 
				 <strong style="color:#000; font-size:20px">Out Going Deduction</strong>				
	  </td>
	 </tr>
	 <tr>
		<td width="200px"><strong>Deduction Name</strong></td>
		<td width="200px"><strong>Deduction Status</strong></td>
		<td><strong>Address</strong></td>
	 </tr>
	 <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		<td><strong>GPF</strong></td>
		<td>
			<select  style="width:100%;" id="chk_gpf"  name="chk_gpf">
				<option <?php if($row1['chk_gpf']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
				<option <?php if($row1['chk_gpf']=="GPF") { echo "selected='selected'"; } ?> value="GPF">Yes</option>
			</select>
		</td>
		<td><input type="text" id="add_gpf"  name="add_gpf" value="<?php echo $row1['add_gpf'];?>" size="100%"></td>
	  <?php
	  }
	  else
	  {
		  if($row1['chk_gpf']=='GPF')
		  {
			  echo'<td><strong >GPF</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >GPF</strong></td><td >No</td>';	
		  }
		  echo'<td>'.$row1["add_gpf"].'</td>';
	  }
	  ?>
	 </tr>
	 
	 
	  <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		<td><strong>CPF</strong></td>
		<td>
			<select  style="width:100%;" id="chk_cpf"  name="chk_cpf">
	        <option <?php if($row1['chk_cpf']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_cpf']=="CPF") { echo "selected='selected'"; } ?> value="CPF">Yes</option>
			</select>
		</td>
		<td><input type="text" id="add_cpf" name="add_cpf" value="<?php echo $row1['add_cpf'];?>" size="100%"></td>
	  <?php
	  }
	  else
	  {
		   if($row1['chk_cpf']=='CPF')
		  {
			  echo'<td><strong >CPF</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >CPF</strong></td><td >No</td>';	
		  }
		  echo'<td>'.$row1["add_cpf"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	   <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		<td><strong>NPS</strong></td>
		<td>
			<select  style="width:100%;" id="chk_nps"  name="chk_nps">
	        <option <?php if($row1['chk_nps']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_nps']=="NPS") { echo "selected='selected'"; } ?> value="NPS">Yes</option>
			</select>
		</td>
		<td><input type="text" id="add_nps"  name="add_nps" value="<?php echo $row1['add_nps'];?>" size="100%"></td>
	  <?php
	  }
	  else
	  {
		 if($row1['chk_nps']=='NPS')
		  {
			  echo'<td><strong >NPS</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >NPS</strong></td><td >No</td>';	
		  }
		  echo'<td>'.$row1["add_nps"].'</td>'; 
	  }
	  ?>
	 </tr>
	 <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		  <td width="10"><strong>CGEGIS</strong></td>
	<td>
	<select  style="width:100%;" id="chk_cgehis"  name="chk_cgehis">
	        <option <?php if($row1['chk_cgehis']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_cgehis']=="CGEGIS") { echo "selected='selected'"; } ?> value="CGEGIS">Yes</option>

			</select>
			</td>
			
			 <td><input type="text" id="add_cgehis"  name="add_cgehis" value="<?php echo $row1['add_cgehis'];?>" size="100%">
  
	  <?php
	  }
	  else
	  {
		  if($row1['chk_cgehis']=='CGEGIS')
		  {
			  echo'<td><strong >CGEGIS</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >CGEGIS</strong></td><td >No</td>';	
		  }
		  echo'<td>'.$row1["add_cgehis"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	  <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		 <td><strong>CGHS</strong></td>
	<td>
	<select  style="width:100%;" id="chk_cghs"  name="chk_cghs">
	         <option <?php if($row1['chk_cghs']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_cghs']=="CGHS") { echo "selected='selected'"; } ?> value="CGHS">Yes</option>

			</select>
			</td>
			
			<td><input type="text" id="add_cghs"  name="add_cghs" value="<?php echo $row1['add_cghs'];?>" size="100%"></td>
  
	  <?php
	  }
	  else
	  {
		  if($row1['chk_cghs']=='CGHS')
		  {
			  echo'<td><strong >CGHS</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >CGHS</strong></td><td >No</td>';	
		  }
		  echo'<td>'.$row1["add_cghs"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		  <td><strong>INCOME TAX</strong></td>
	<td>
	<select  style="width:100%;" id="chk_incometax"  name="chk_incometax">
	         <option <?php if($row1['chk_incometax']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_incometax']=="income_tax") { echo "selected='selected'"; } ?> value="income_tax">Yes</option>

			</select>
			</td>
			
			 <td><input type="text" id="add_incometax"  name="add_incometax" value="<?php echo $row1['add_incometax'];?>" size="100%"></td>
	  <?php
	  }
	  else
	  {
		  if($row1['chk_incometax']=='income_tax')
		  {
			  echo'<td><strong >INCOME TAX</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >INCOME TAX</strong></td><td >No</td>';	
		  }
		  echo'<td>'.$row1["add_incometax"].'</td>';
	  }
	  ?>
	 </tr>
	 
	 <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		  <td><strong>LICENSE FEE</strong></td>
	<td>
	<select  style="width:100%;" id="chk_license_fee"  name="chk_license_fee">
	         <option <?php if($row1['chk_license_fee']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_license_fee']=="license_fee") { echo "selected='selected'"; } ?> value="license_fee">Yes</option>

			</select>
			</td>
			
			 <td><input type="text" id="add_license_fee"  name="add_license_fee" value="<?php echo $row1['add_license_fee'];?>" size="100%"></td>
  
	  <?php
	  }
	  else
	  {
		  if($row1['chk_license_fee']=='license_fee')
		  {
			  echo'<td><strong >LICENSE FEE</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >LICENSE FEE</strong></td><td >No</td>';	
		  }
		  echo'<td>'.$row1["add_license_fee"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 
	  <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		  <td><strong>EDU CESS</strong></td>
	<td>
	<select  style="width:100%;" id="chk_edu"  name="chk_edu">
	         <option <?php if($row1['chk_edu']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_edu']=="edu_cess") { echo "selected='selected'"; } ?> value="edu_cess">Yes</option>

			</select>
			</td>
			
			<td><input type="text" id="add_edu"  name="add_edu" value="<?php echo $row1['add_edu'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		  if($row1['chk_edu']=='edu_cess')
		  {
			  echo'<td><strong >EDU CESS</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >EDU CESS</strong></td><td >No</td>';	
		  }
		  echo'<td>'.$row1["add_edu"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 	  <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		   <td width="10"><strong>HEDU CESS</strong></td>
	<td>
	<select  style="width:100%;" id="chk_hedu"  name="chk_hedu">
	         <option <?php if($row1['chk_hedu']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_hedu']=="hedu_cess") { echo "selected='selected'"; } ?> value="hedu_cess">Yes</option>

			</select>
			</td>
			
			<td><input type="text" id="add_hedu"  name="add_hedu" value="<?php echo $row1['add_hedu'];?>" size="100%"></td>
  
  
  
	  <?php
	  }
	  else
	  {
		  if($row1['chk_hedu']=='hedu_cess')
		  {
			  echo'<td><strong >HEDU CESS</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >HEDU CESS</strong></td><td >No</td>';	
		  }
		  echo'<td>'.$row1["add_hedu"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		   <td><strong> LIC</strong></td>
	<td>
	<select  style="width:100%;" id="chk_lic"  name="chk_lic">
	         <option <?php if($row1['chk_lic']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_lic']=="lic") { echo "selected='selected'"; } ?> value="lic">Yes</option>

			</select>
			</td>
			
			<td><input type="text" id="add_lic"  name="add_lic" value="<?php echo $row1['add_lic'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		 if($row1['chk_lic']=='lic')
		  {
			  echo'<td><strong >LIC</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >LIC</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_lic"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 	 <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		    <td><strong>ICMREMPASS</strong></td>
	<td>
	<select  style="width:100%;" id="chk_icmrpass"  name="chk_icmrpass">
	         <option <?php if($row1['chk_icmrpass']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_icmrpass']=="ICMREMPASS") { echo "selected='selected'"; } ?> value="ICMREMPASS">Yes</option>

			</select>
			</td>
			
			 <td><input type="text" id="add_icmrpass"  name="add_icmrpass" value="<?php echo $row1['add_icmrpass'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		 if($row1['chk_icmrpass']=='ICMREMPASS')
		  {
			  echo'<td><strong >ICMREMPASS</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >ICMREMPASS</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_icmrpass"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 	 	 <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		    <td><strong>EAT</strong></td>
	<td>
	<select  style="width:100%;" id="chk_eat"  name="chk_eat">
	         <option <?php if($row1['chk_eat']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_eat']=="EAT") { echo "selected='selected'"; } ?> value="EAT">Yes</option>

			</select>
			</td>
			
			 <td><input type="text" id="add_eat"  name="add_eat" value="<?php echo $row1['add_eat'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		 if($row1['chk_eat']=='EAT')
		  {
			  echo'<td><strong >EAT</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >EAT</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_eat"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 
	  	 	 <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		     <td><strong>EHS</strong></td>
	<td>
	<select  style="width:100%;" id="chk_ehs"  name="chk_ehs">
	         <option <?php if($row1['chk_ehs']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_ehs']=="EHS") { echo "selected='selected'"; } ?> value="EHS">Yes</option>

			</select>
			</td>
			
			 <td><input type="text" id="add_ehs"  name="add_ehs" value="<?php echo $row1['add_ehs'];?>" size="100%"></td>
  
  
  
	  <?php
	  }
	  else
	  {
		if($row1['chk_ehs']=='EHS')
		  {
			  echo'<td><strong >EHS</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >EHS</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_ehs"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		   <td><strong>GSLI</strong></td>
	<td>
	<select  style="width:100%;" id="chk_gsli"  name="chk_gsli">
	         <option <?php if($row1['chk_gsli']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_gsli']=="GSLI") { echo "selected='selected'"; } ?> value="GSLI">Yes</option>

			</select>
			</td>
			
			 <td><input type="text" id="add_gsli"  name="add_gsli" value="<?php echo $row1['add_gsli'];?>" size="100%"></td>
  
  
  
	  <?php
	  }
	  else
	  {
		 if($row1['chk_gsli']=='GSLI')
		  {
			  echo'<td><strong>GSLI</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong>GSLI</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_gsli"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 
	  <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		  <td><strong>MISC DED</strong></td>
	<td>
	<select  style="width:100%;" id="chk_misc_ded"  name="chk_misc_ded">
	         <option <?php if($row1['chk_misc_ded']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_misc_ded']=="recovery") { echo "selected='selected'"; } ?> value="recovery">Yes</option>

			</select>
			</td>
			
			 <td><input type="text" id="add_misc_ded"  name="add_misc_ded" value="<?php echo $row1['add_misc_ded'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		 if($row1['chk_misc_ded']=='recovery')
		  {
			  echo'<td><strong >MISC DED</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >MISC DED</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_misc_ded"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	<tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		 <td><strong>PLI</strong></td>
	<td>
	<select  style="width:100%;" id="chk_pli"  name="chk_pli">
	         <option <?php if($row1['chk_pli']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_pli']=="pli") { echo "selected='selected'"; } ?> value="pli">Yes</option>

			</select>
			</td>
			
			 <td><input type="text" id="add_pli"  name="add_pli" value="<?php echo $row1['add_pli'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		if($row1['chk_pli']=='pli')
		  {
			  echo'<td><strong >PLI</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >PLI</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_pli"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		 <td><strong>PA RECOVERY</strong></td>
	<td>
	<select  style="width:100%;" id="chk_pa_recovery"  name="chk_pa_recovery">
	         <option <?php if($row1['chk_pa_recovery']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_pa_recovery']=="PA Recovery") { echo "selected='selected'"; } ?> value="PA Recovery">Yes</option>

			</select>
			</td>
			
			 <td><input type="text" id="add_pa_recovery"  name="add_pa_recovery" value="<?php echo $row1['add_pa_recovery'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		if($row1['chk_pa_recovery']=='PA Recovery')
		  {
			  echo'<td><strong >PA RECOVERY</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >PA RECOVERY</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_pa_recovery"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	  <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		  <td><strong>PM RELIEF</strong></td>
	<td>
	<select  style="width:100%;" id="chk_pm_relief"  name="chk_pm_relief">
	         <option <?php if($row1['chk_pm_relief']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_pm_relief']=="1") { echo "selected='selected'"; } ?> value="1">Yes</option>

			</select>
			</td>
			
			<td><input type="text" id="add_pm_relief"  name="add_pm_relief" value="<?php echo $row1['add_pm_relief'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		if($row1['chk_pm_relief']=='1')
		  {
			  echo'<td><strong >PM RELIEF</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >PM RELIEF</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_pm_relief"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 	  <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		  <td><strong>PT</strong></td>
	<td>
	<select  style="width:100%;" id="chk_pt"  name="chk_pt">
	         <option <?php if($row1['chk_pt']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_pt']=="1") { echo "selected='selected'"; } ?> value="1">Yes</option>

			</select>
			</td>
			
			 <td><input type="text" id="add_pt"  name="add_pt" value="<?php echo $row1['add_pt'];?>" size="100%"></td>
  
	  <?php
	  }
	  else
	  {
		  if($row1['chk_pt']=='1')
		  {
			  echo'<td><strong >PT</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >PT</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_pt"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 
	   <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		<td><strong>OFFICIAL RECOVERY</strong></td>
	<td>
	<select  style="width:100%;" id="chk_off_recovery"  name="chk_off_recovery">
	         <option <?php if($row1['chk_off_recovery']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_off_recovery']=="Official Recovery") { echo "selected='selected'"; } ?> value="Official Recovery">Yes</option>

			</select>
			</td>
			
			<td><input type="text" id="add_off_recovery"  name="add_off_recovery" value="<?php echo $row1['add_off_recovery'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		  if($row1['chk_off_recovery']=='Official Recovery')
		  {
			  echo'<td><strong >OFFICIAL RECOVERY</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >OFFICIAL RECOVERY</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_off_recovery"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		<td><strong>MONSBCATC</strong></td>
	<td>
	<select  style="width:100%;" id="chk_MONSBCATC"  name="chk_MONSBCATC">
	         <option <?php if($row1['chk_MONSBCATC']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_MONSBCATC']=="MONSBCATC") { echo "selected='selected'"; } ?> value="MONSBCATC">Yes</option>

			</select>
			</td>
			
			<td><input type="text" id="add_MONSBCATC"  name="add_MONSBCATC" value="<?php echo $row1['add_MONSBCATC'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		 if($row1['chk_MONSBCATC']=='MONSBCATC')
		  {
			  echo'<td><strong >MONSBCATC</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >MONSBCATC</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_MONSBCATC"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 	 <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		<td><strong>CAR ADV</strong></td>
	<td>
	<select  style="width:100%;" id="chk_car_adv"  name="chk_car_adv">
	         <option <?php if($row1['chk_car_adv']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_car_adv']=="car_Advance") { echo "selected='selected'"; } ?> value="car_Advance">Yes</option>

			</select>
			</td>
			
			<td><input type="text" id="add_caradv"  name="add_caradv" value="<?php echo $row1['add_caradv'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		 if($row1['chk_car_adv']=='car_Advance')
		  {
			  echo'<td><strong >CAR ADV</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >CAR ADV</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_caradv"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	  	 <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		  <td><strong>CAR INT</strong></td>
	<td>
	<select  style="width:100%;" id="chk_car_int"  name="chk_car_int">
	         <option <?php if($row1['chk_car_int']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_car_int']=="car_Interest") { echo "selected='selected'"; } ?> value="car_Interest">Yes</option>

			</select>
			</td>
			
			<td><input type="text" id="add_carint"  name="add_carint" value="<?php echo $row1['add_carint'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		  if($row1['chk_car_int']=='car_Interest')
		  {
			  echo'<td><strong >CAR INT</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >CAR INT</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_carint"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 	  	 <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		  <td><strong>GPF ADV</strong></td>
	<td>
	<select  style="width:100%;" id="chk_gpf_adv"  name="chk_gpf_adv">
	         <option <?php if($row1['chk_gpf_adv']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_gpf_adv']=="gpf_Advance") { echo "selected='selected'"; } ?> value="gpf_Advance">Yes</option>

			</select>
			</td>
			
			 <td><input type="text" id="add_gpfadv"  name="add_gpfadv" value="<?php echo $row1['add_gpfadv'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		 if($row1['chk_gpf_adv']=='gpf_Advance')
		  {
			  echo'<td><strong >GPF ADV</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >GPF ADV</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_gpfadv"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		 <td><strong>GPF INT</strong></td>
	<td>
	<select  style="width:100%;" id="chk_gpf_int"  name="chk_gpf_int">
	         <option <?php if($row1['chk_gpf_int']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_gpf_int']=="gpf_Interest") { echo "selected='selected'"; } ?> value="gpf_Interest">Yes</option>

			</select>
			</td>
			
			<td><input type="text" id="add_gpfint"  name="add_gpfint" value="<?php echo $row1['add_gpfint'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		 if($row1['chk_gpf_int']=='gpf_Interest')
		  {
			  echo'<td><strong >GPF INT</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >GPF INT</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_gpfint"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		 <td><strong>HBA ADV</strong></td>
	<td>
	<select  style="width:100%;" id="chk_hba_adv"  name="chk_hba_adv">
	         <option <?php if($row1['chk_hba_adv']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_hba_adv']=="hba_Advance") { echo "selected='selected'"; } ?> value="hba_Advance">Yes</option>

			</select>
			</td>
			
			<td><input type="text" id="add_hbaadv"  name="add_hbaadv" value="<?php echo $row1['add_hbaadv'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		if($row1['chk_hba_adv']=='hba_Advance')
		  {
			  echo'<td><strong >HBA ADV</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >HBA ADV</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_hbaadv"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	  <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		  <td><strong>HBA INT</strong></td>
	<td>
	<select  style="width:100%;" id="chk_hba_int"  name="chk_hba_int">
	         <option <?php if($row1['chk_hba_int']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_hba_int']=="hba_Interest") { echo "selected='selected'"; } ?> value="hba_Interest">Yes</option>

			</select>
			</td>
			
			<td><input type="text" id="add_hbaint"  name="add_hbaint" value="<?php echo $row1['add_hbaint'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		 if($row1['chk_hba_int']=='hba_Interest')
		  {
			  echo'<td><strong >HBA INT</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >HBA INT</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_hbaint"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	   <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
			  <td><strong>FAN ADV</strong></td>
	<td>
	<select  style="width:100%;" id="chk_fan_adv"  name="chk_fan_adv">
	         <option <?php if($row1['chk_fan_adv']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_fan_adv']=="fan_Advance") { echo "selected='selected'"; } ?> value="fan_Advance">Yes</option>

			</select>
			</td>
			
		<td><input type="text" id="add_fanadv"  name="add_fanadv" value="<?php echo $row1['add_fanadv'];?>" size="100%"></td>
	  <?php
	  }
	  else
	  {
		   if($row1['chk_fan_adv']=='fan_Advance')
		  {
			  echo'<td  width="10"><strong >FAN ADV</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td  width="10"><strong >FAN ADV</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_fanadv"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	    <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
			 <td><strong>FAN INT</strong></td>
	<td>
	<select  style="width:100%;" id="chk_fan_int"  name="chk_fan_int">
	         <option <?php if($row1['chk_fan_int']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_fan_int']=="fan_Interest") { echo "selected='selected'"; } ?> value="fan_Interest">Yes</option>

			</select>
			</td>
			
			 <td><input type="text" id="add_fanint"  name="add_fanint" value="<?php echo $row1['add_fanint'];?>" size="100%"></td>
	  <?php
	  }
	  else
	  {
		  if($row1['chk_fan_int']=='fan_Interest')
		  {
			  echo'<td><strong >FAN INT</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >FAN INT</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_fanint"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	     <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
			 <td><strong>CYCLE ADV</strong></td>
	<td>
	<select  style="width:100%;" id="chk_cycle_adv"  name="chk_cycle_adv">
	         <option <?php if($row1['chk_cycle_adv']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_cycle_adv']=="cycle_Advance") { echo "selected='selected'"; } ?> value="cycle_Advance">Yes</option>

			</select>
			</td>
			
		<td><input type="text" id="add_cycleadv"  name="add_cycleadv" value="<?php echo $row1['add_cycleadv'];?>" size="100%"></td>
  
	  <?php
	  }
	  else
	  {
		   if($row1['chk_cycle_adv']=='cycle_Advance')
		  {
			  echo'<td><strong >CYCLE ADV</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >CYCLE ADV</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_cycleadv"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 
	     <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
			<td><strong>CYCLE INT</strong></td>
	<td>
	<select  style="width:100%;" id="chk_cycle_int"  name="chk_cycle_int">
	         <option <?php if($row1['chk_cycle_int']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_cycle_int']=="cycle_Interest") { echo "selected='selected'"; } ?> value="cycle_Interest">Yes</option>

			</select>
			</td>
			
			<td><input type="text" id="add_cycleint"  name="add_cycleint" value="<?php echo $row1['add_cycleint'];?>" size="100%"></td>
  
			
	  <?php
	  }
	  else
	  {
		   if($row1['chk_cycle_int']=='cycle_Interest')
		  {
			  echo'<td><strong >CYCLE INT</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >CYCLE INT</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_cycleint"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 
	      <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		<td><strong>SCOOTER ADV</strong></td>
	<td>
	<select  style="width:100%;" id="chk_scooter_adv"  name="chk_scooter_adv">
	         <option <?php if($row1['chk_scooter_adv']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_scooter_adv']=="scooter_Advance") { echo "selected='selected'"; } ?> value="scooter_Advance">Yes</option>

			</select>
			</td>
			
			 <td><input type="text" id="add_scooteradv"  name="add_scooteradv" value="<?php echo $row1['add_scooteradv'];?>" size="100%"></td>
			
	  <?php
	  }
	  else
	  {
		   if($row1['chk_scooter_adv']=='scooter_Advance')
		  {
			  echo'<td><strong >SCOOTER ADV</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >SCOOTER ADV</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_scooteradv"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 
	    <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		<td><strong>SCOOTER INT</strong></td>
	<td>
	<select  style="width:100%;" id="chk_scooter_int"  name="chk_scooter_int">
	         <option <?php if($row1['chk_scooter_int']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_scooter_int']=="scooter_Interest") { echo "selected='selected'"; } ?> value="scooter_Interest">Yes</option>

			</select>
			</td>
			
			 <td><input type="text" id="add_scooterint"  name="add_scooterint" value="<?php echo $row1['add_scooterint'];?>" size="100%"></td>
  
	  <?php
	  }
	  else
	  {
		  if($row1['chk_scooter_int']=='scooter_Interest')
		  {
			  echo'<td><strong >SCOOTER INT</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >SCOOTER INT</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_scooterint"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 
	 
	    <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		 <td><strong>COMPUTER ADV</strong></td>
	<td>
	<select  style="width:100%;" id="chk_computer_adv"  name="chk_computer_adv">
	         <option <?php if($row1['chk_computer_adv']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_computer_adv']=="computer_Advance") { echo "selected='selected'"; } ?> value="computer_Advance">Yes</option>

			</select>
			</td>
			
			<td><input type="text" id="add_computeradv"  name="add_computeradv" value="<?php echo $row1['add_computeradv'];?>" size="100%"></td>
  
	  <?php
	  }
	  else
	  {
		   if($row1['chk_computer_adv']=='computer_Advance')
		  {
			  echo'<td><strong >COMPUTER ADV</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >COMPUTER ADV</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_computeradv"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 
	 
	    <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		<td><strong>COMPUTER INT</strong></td>
	<td>
	<select  style="width:100%;" id="chk_computer_int"  name="chk_computer_int">
	         <option <?php if($row1['chk_computer_int']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_computer_int']=="computer_Interest") { echo "selected='selected'"; } ?> value="computer_Interest">Yes</option>

			</select>
			</td>
			
			 <td><input type="text" id="add_computerint"  name="add_computerint" value="<?php echo $row1['add_computerint'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		  if($row1['chk_computer_int']=='computer_Interest')
		  {
			  echo'<td><strong >COMPUTER INT</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >COMPUTER INT</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_computerint"].'</td>';  
	  }
	  ?>
	 </tr>
	 
	 
	    <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		 <td><strong>FESTIVAL ADV</strong></td>
	<td>
	<select  style="width:100%;" id="chk_festival_adv"  name="chk_festival_adv">
	         <option <?php if($row1['chk_festival_adv']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_festival_adv']=="festival_Advance") { echo "selected='selected'"; } ?> value="festival_Advance">Yes</option>

			</select>
			</td>
			
			 <td><input type="text" id="add_festivaladv"  name="add_festivaladv" value="<?php echo $row1['add_festivaladv'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		  if($row1['chk_festival_adv']=='festival_Advance')
		  {
			  echo'<td><strong >FESTIVAL ADV</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >FESTIVAL ADV</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_festivaladv"].'</td>'; 
	  }
	  ?>
	 </tr>
	 
	 <tr>
	 <?php
	  if(@$_GET['service_emp']=='outgoing')
	  {
	  ?>
		  <td><strong>FESTIVAL INT</strong></td>
	<td>
	<select  style="width:100%;" id="chk_festival_int"  name="chk_festival_int">
	         <option <?php if($row1['chk_festival_int']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
			<option <?php if($row1['chk_festival_int']=="festival_Interest") { echo "selected='selected'"; } ?> value="festival_Interest">Yes</option>

			</select>
			</td>
			
			<td><input type="text" id="add_festivalint"  name="add_festivalint" value="<?php echo $row1['add_festivalint'];?>" size="100%"></td>
  
  
	  <?php
	  }
	  else
	  {
		   if($row1['chk_festival_int']=='festival_Interest')
		  {
			  echo'<td><strong >FESTIVAL INT</strong></td><td >Yes</td>';	
		  }
		  else
		  {
			  echo'<td><strong >FESTIVAL INT</strong></td><td >No</td>';	
		      
		  }
		  echo'<td>'.$row1["add_festivalint"].'</td>'; 
	  }
	  ?>
	 </tr>
   <tr  style="text-align:center">
 <td colspan="5">
		<input type="hidden" name="emp_id" value="<?php echo $emp_id; ?>" size="20">
				<?php
 if(@$_SESSION['prevelege1']=='admin' || @$_SESSION['prevelege1']== $row1['billcat'])
  {
	  if(@$_GET['service_emp']=='outgoing')
	  {
		  echo'<input type="submit" name="outgoingupdate" value="Update"/>
		  <a href="edit_employee.php?emp_id='.$_GET['emp_id'].'&verify='.$_GET['verify'].'"><input name="cmdCancel" type="button"  value="Cancel"></a>
		  <a href="view_employee.php?verify='.$_GET['verify'].'" ><input name="cmdCancel" type="button"  value="Back to View Employee Details"></a>';
	  }
	  else
	  {
		 echo' <a href="edit_employee.php?emp_id='.$_GET['emp_id'].'&service_emp=outgoing&verify='.$_GET['verify'].'"><input type="button" name="edit" value="Edit"/></a>
		 <a href="view_employee.php?verify='.@$_GET['verify'].'" ><input name="cmdCancel" type="button"  value="Back to View Employee Details"></a></td></tr>'; 
	  }
  }
  ?>
  </td>
  </tr>

     
	  
	  </form>
</table>

<script src="jquery.min.js"></script>
<script>
$(document).ready(function(){	

    $('#chk_gpf').on('change', function() {
		
      if ( this.value == 'GPF')
      {
        $("#add_gpf").show();
      }
       else  
      {
        $("#add_gpf").hide();
      }
    });
});

</script>

<script>
$(document).ready(function(){

    var chk_gpf=document.getElementById("chk_gpf").value;
	
      if ( chk_gpf == 'GPF')
      //.....................^.......
      {
        $("#add_gpf").show();
      }
       else  
      {
        $("#add_gpf").hide();
      }
    
});
</script>

<script>
$(document).ready(function(){	
    $('#chk_cpf').on('change', function() {
      if ( this.value == 'CPF')
      {
        $("#add_cpf").show();
      }
       else  
      {
        $("#add_cpf").hide();
      }
    });
});

</script>

<script>
$(document).ready(function(){

    var chk_cpf=document.getElementById("chk_cpf").value;
      if ( chk_cpf == 'CPF')
      //.....................^.......
      {
        $("#add_cpf").show();
      }
       else  
      {
        $("#add_cpf").hide();
      }
    
});
</script>

<script>
$(document).ready(function(){	
    $('#chk_nps').on('change', function() {
      if ( this.value == 'NPS')
      {
        $("#add_nps").show();
      }
       else  
      {
        $("#add_nps").hide();
      }
    });
});

</script>

<script>
$(document).ready(function(){

    var chk_nps=document.getElementById("chk_nps").value;
      if ( chk_nps == 'NPS')
      //.....................^.......
      {
        $("#add_nps").show();
      }
       else  
      {
        $("#add_nps").hide();
      }
    
});
</script>

<script>
$(document).ready(function(){

    var chk_cgehis=document.getElementById("chk_cgehis").value;
      if (chk_cgehis == 'CGEGIS')
      //.....................^.......
      {
        $("#add_cgehis").show();
      }
       else  
      {
        $("#add_cgehis").hide();
      }
    
});
</script>

<script>
$(document).ready(function(){	
    $('#chk_cgehis').on('change', function() {
      if ( this.value == 'CGEGIS')
      {
        $("#add_cgehis").show();
      }
       else  
      {
        $("#add_cgehis").hide();
      }
    });
});

</script>


<script>
$(document).ready(function(){

    var chk_cghs=document.getElementById("chk_cghs").value;
      if (chk_cghs == 'CGHS')
      //.....................^.......
      {
        $("#add_cghs").show();
      }
       else  
      {
        $("#add_cghs").hide();
      }
    
});
</script>

<script>
$(document).ready(function(){	
    $('#chk_cghs').on('change', function() {
      if ( this.value == 'CGHS')
      {
        $("#add_cghs").show();
      }
       else  
      {
        $("#add_cghs").hide();
      }
    });
});

</script>


<script>
$(document).ready(function(){

    var chk_incometax=document.getElementById("chk_incometax").value;
      if (chk_incometax == 'income_tax')
      //.....................^.......
      {
        $("#add_incometax").show();
      }
       else  
      {
        $("#add_incometax").hide();
      }
    
});
</script>

<script>
$(document).ready(function(){	
    $('#chk_incometax').on('change', function() {
      if ( this.value == 'income_tax')
      {
        $("#add_incometax").show();
      }
       else  
      {
        $("#add_incometax").hide();
      }
    });
});

</script>

<script>
$(document).ready(function(){

    var chk_edu=document.getElementById("chk_edu").value;
      if (chk_edu == 'edu_cess')
      //.....................^.......
      {
        $("#add_edu").show();
      }
       else  
      {
        $("#add_edu").hide();
      }
    
});
</script>

<script>
$(document).ready(function(){	
    $('#chk_edu').on('change', function() {
      if ( this.value == 'edu_cess')
      {
        $("#add_edu").show();
      }
       else  
      {
        $("#add_edu").hide();
      }
    });
});

</script>


<script>
$(document).ready(function(){

    var chk_hedu=document.getElementById("chk_hedu").value;
      if (chk_hedu == 'hedu_cess')
      //.....................^.......
      {
        $("#add_hedu").show();
      }
       else  
      {
        $("#add_hedu").hide();
      }
    
});
</script>

<script>
$(document).ready(function(){	
    $('#chk_hedu').on('change', function() {
      if ( this.value == 'hedu_cess')
      {
        $("#add_hedu").show();
      }
       else  
      {
        $("#add_hedu").hide();
      }
    });
});

</script>

<script>
$(document).ready(function(){

    var chk_lic=document.getElementById("chk_lic").value;
      if (chk_lic == 'lic')
      //.....................^.......
      {
        $("#add_lic").show();
      }
       else  
      {
        $("#add_lic").hide();
      }
    
});
</script>

<script>
$(document).ready(function(){	
    $('#chk_lic').on('change', function() {
      if ( this.value == 'lic')
      {
        $("#add_lic").show();
      }
       else  
      {
        $("#add_lic").hide();
      }
    });
});

</script>

<script>
$(document).ready(function(){	
    $('#chk_icmrpass').on('change', function() {
      if ( this.value == 'ICMREMPASS')
      {
        $("#add_icmrpass").show();
      }
       else  
      {
        $("#add_icmrpass").hide();
      }
    });
});

</script>
<script>
$(document).ready(function(){

    var chk_icmrpass=document.getElementById("chk_icmrpass").value;
      if (chk_icmrpass == 'ICMREMPASS')
      //.....................^.......
      {
        $("#add_icmrpass").show();
      }
       else  
      {
        $("#add_icmrpass").hide();
      }
    
});
</script>


<script>
$(document).ready(function(){	
    $('#chk_eat').on('change', function() {
      if ( this.value == 'EAT')
      {
        $("#add_eat").show();
      }
       else  
      {
        $("#add_eat").hide();
      }
    });
});

</script>
<script>
$(document).ready(function(){

    var chk_eat=document.getElementById("chk_eat").value;
      if (chk_eat == 'EAT')
      //.....................^.......
      {
        $("#add_eat").show();
      }
       else  
      {
        $("#add_eat").hide();
      }
    
});
</script>

<script>
$(document).ready(function(){	
    $('#chk_ehs').on('change', function() {
      if ( this.value == 'EHS')
      {
        $("#add_ehs").show();
      }
       else  
      {
        $("#add_ehs").hide();
      }
    });
});

</script>
<script>
$(document).ready(function(){

    var chk_ehs=document.getElementById("chk_ehs").value;
      if (chk_ehs == 'EHS')
      //.....................^.......
      {
        $("#add_ehs").show();
      }
       else  
      {
        $("#add_ehs").hide();
      }
    
});
</script>


<script>
$(document).ready(function(){	
    $('#chk_gsli').on('change', function() {
      if ( this.value == 'GSLI')
      {
        $("#add_gsli").show();
      }
       else  
      {
        $("#add_gsli").hide();
      }
    });
});

</script>
<script>
$(document).ready(function(){

    var chk_gsli=document.getElementById("chk_gsli").value;
      if (chk_gsli == 'GSLI')
      //.....................^.......
      {
        $("#add_gsli").show();
      }
       else  
      {
        $("#add_gsli").hide();
      }
    
});
</script>

<script>
$(document).ready(function(){	
    $('#chk_misc_ded').on('change', function() {
      if ( this.value == 'recovery')
      {
        $("#add_misc_ded").show();
      }
       else  
      {
        $("#add_misc_ded").hide();
      }
    });
});

</script>
<script>
$(document).ready(function(){

    var chk_misc_ded=document.getElementById("chk_misc_ded").value;
      if (chk_misc_ded == 'recovery')
      //.....................^.......
      {
        $("#add_misc_ded").show();
      }
       else  
      {
        $("#add_misc_ded").hide();
      }
    
});
</script>

<script>
$(document).ready(function(){	
    $('#chk_pa_recovery').on('change', function() {
      if ( this.value == 'PA Recovery')
      {
        $("#add_pa_recovery").show();
      }
       else  
      {
        $("#add_pa_recovery").hide();
      }
    });
});

</script>
<script>
$(document).ready(function(){

    var chk_pa_recovery=document.getElementById("chk_pa_recovery").value;
      if (chk_pa_recovery == 'PA Recovery')
      //.....................^.......
      {
        $("#add_pa_recovery").show();
      }
       else  
      {
        $("#add_pa_recovery").hide();
      }
    
});
</script>

<script>
$(document).ready(function()
{	
    $('#chk_pli').on('change', function() {
      if ( this.value == 'pli')
      {
        $("#add_pli").show();
      }
       else  
      {
        $("#add_pli").hide();
      }
    });
});

</script>
<script>
$(document).ready(function(){

    var chk_pli=document.getElementById("chk_pli").value;
      if (chk_pli == 'pli')
      //.....................^.......
      {
        $("#add_pli").show();
      }
       else  
      {
        $("#add_pli").hide();
      }
    
});
</script>

<script>
$(document).ready(function(){	
    $('#chk_pm_relief').on('change', function() {
      if ( this.value == 1)
      {
        $("#add_pm_relief").show();
      }
       else  
      {
        $("#add_pm_relief").hide();
      }
    });
});

</script>
<script>
$(document).ready(function(){

    var chk_pm_relief=document.getElementById("chk_pm_relief").value;
      if (chk_pm_relief == '1')
      //.....................^.......
      {
        $("#add_pm_relief").show();
      }
       else  
      {
        $("#add_pm_relief").hide();
      }
    
});
</script>
<script>
$(document).ready(function(){	
    $('#chk_pt').on('change', function() {
      if ( this.value == 1)
      {
        $("#add_pt").show();
      }
       else  
      {
        $("#add_pt").hide();
      }
    });
});

</script>
<script>
$(document).ready(function(){

    var chk_pt=document.getElementById("chk_pt").value;
      if (chk_pt == '1')
      //.....................^.......
      {
        $("#add_pt").show();
      }
       else  
      {
        $("#add_pt").hide();
      }
    
});
</script>

<script>
$(document).ready(function(){	
    $('#chk_off_recovery').on('change', function() {
      if ( this.value == 'Official Recovery')
      {
        $("#add_off_recovery").show();
      }
       else  
      {
        $("#add_off_recovery").hide();
      }
    });
});

</script>
<script>
$(document).ready(function(){

    var chk_off_recovery=document.getElementById("chk_off_recovery").value;
      if (chk_off_recovery == 'Official Recovery')
      //.....................^.......
      {
        $("#add_off_recovery").show();
      }
       else  
      {
        $("#add_off_recovery").hide();
      }
    
});
</script>

<script>
$(document).ready(function(){	
    $('#chk_MONSBCATC').on('change', function() {
      if ( this.value == 'MONSBCATC')
      {
        $("#add_MONSBCATC").show();
      }
       else  
      {
        $("#add_MONSBCATC").hide();
      }
    });
});

</script>
<script>
$(document).ready(function(){

    var chk_MONSBCATC=document.getElementById("chk_MONSBCATC").value;
      if (chk_MONSBCATC == 'MONSBCATC')
      //.....................^.......
      {
        $("#add_MONSBCATC").show();
      }
       else  
      {
        $("#add_MONSBCATC").hide();
      }
    
});
</script>


<script>
$(document).ready(function(){	
    $('#chk_license_fee').on('change', function() {
      if ( this.value == 'license_fee')
      {
        $("#add_license_fee").show();
      }
       else  
      {
        $("#add_license_fee").hide();
      }
    });
});

</script>
<script>
$(document).ready(function(){

    var chk_MONSBCATC=document.getElementById("chk_license_fee").value;
      if (chk_MONSBCATC == 'license_fee')
      //.....................^.......
      {
        $("#add_license_fee").show();
      }
       else  
      {
        $("#add_license_fee").hide();
      }
    
});
</script>

<script>
$(document).ready(function(){	
    $('#chk_car_adv').on('change', function() {
      if ( this.value == 'car_Advance')
      {
        $("#add_caradv").show();
      }
       else  
      {
        $("#add_caradv").hide();
      }
    });
});

</script>
<script>
$(document).ready(function(){

    var chk_car_adv=document.getElementById("chk_car_adv").value;
      if (chk_car_adv == 'car_Advance')
      //.....................^.......
      {
        $("#add_caradv").show();
      }
       else  
      {
        $("#add_caradv").hide();
      }
    
});
</script>


<script>
$(document).ready(function(){	
    $('#chk_car_int').on('change', function() {
      if ( this.value == 'car_Interest')
      {
        $("#add_carint").show();
      }
       else  
      {
        $("#add_carint").hide();
      }
    });
});

</script>
<script>
$(document).ready(function(){

    var chk_car_int=document.getElementById("chk_car_int").value;
      if (chk_car_int == 'car_Interest')
      //.....................^.......
      {
        $("#add_carint").show();
      }
       else  
      {
        $("#add_carint").hide();
      }
    
});
</script>


<script>
$(document).ready(function(){	
    $('#chk_gpf_adv').on('change', function() {
      if ( this.value == 'gpf_Advance')
      {
        $("#add_gpfadv").show();
      }
       else  
      {
        $("#add_gpfadv").hide();
      }
    });
});

</script>
<script>
$(document).ready(function(){

    var chk_gpf_adv=document.getElementById("chk_gpf_adv").value;
      if (chk_gpf_adv == 'gpf_Advance')
      //.....................^.......
      {
        $("#add_gpfadv").show();
      }
       else  
      {
        $("#add_gpfadv").hide();
      }
    
});
</script>


<script>
$(document).ready(function(){	
    $('#chk_gpf_int').on('change', function() {
      if ( this.value == 'gpf_Interest')
      {
        $("#add_gpfint").show();
      }
       else  
      {
        $("#add_gpfint").hide();
      }
    });
});

</script>
<script>
$(document).ready(function(){

    var chk_gpf_int=document.getElementById("chk_gpf_int").value;
      if (chk_gpf_int == 'gpf_Interest')
      //.....................^.......
      {
        $("#add_gpfint").show();
      }
       else  
      {
        $("#add_gpfint").hide();
      }
    
});
</script>


<script>
$(document).ready(function(){	
    $('#chk_hba_adv').on('change', function() {
      if ( this.value == 'hba_Advance')
      {
        $("#add_hbaadv").show();
      }
       else  
      {
        $("#add_hbaadv").hide();
      }
    });
});

</script>
<script>
$(document).ready(function(){

    var chk_hba_adv=document.getElementById("chk_hba_adv").value;
      if (chk_hba_adv == 'hba_Advance')
      //.....................^.......
      {
        $("#add_hbaadv").show();
      }
       else  
      {
        $("#add_hbaadv").hide();
      }
    
});
</script>


<script>
$(document).ready(function(){	
    $('#chk_hba_int').on('change', function() {
      if ( this.value == 'hba_Interest')
      {
        $("#add_hbaint").show();
      }
       else  
      {
        $("#add_hbaint").hide();
      }
    });
});

</script>

<script>
$(document).ready(function(){

    var chk_hba_int=document.getElementById("chk_hba_int").value;
      if (chk_hba_int == 'hba_Interest')
      //.....................^.......
      {
        $("#add_hbaint").show();
      }
       else  
      {
        $("#add_hbaint").hide();
      }
    
});
</script>



<script>
$(document).ready(function(){	
    $('#chk_fan_adv').on('change', function() {
      if ( this.value == 'fan_Advance')
      {
        $("#add_fanadv").show();
      }
       else  
      {
        $("#add_fanadv").hide();
      }
    });
});

</script>

<script>
$(document).ready(function(){

    var chk_fan_adv=document.getElementById("chk_fan_adv").value;
      if (chk_fan_adv == 'fan_Advance')
      //.....................^.......
      {
        $("#add_fanadv").show();
      }
       else  
      {
        $("#add_fanadv").hide();
      }
    
});
</script>


<script>
$(document).ready(function(){	
    $('#chk_fan_int').on('change', function() {
      if ( this.value == 'fan_Interest')
      {
        $("#add_fanint").show();
      }
       else  
      {
        $("#add_fanint").hide();
      }
    });
});

</script>

<script>
$(document).ready(function(){

    var chk_fan_int=document.getElementById("chk_fan_int").value;
      if (chk_fan_int == 'fan_Interest')
      //.....................^.......
      {
        $("#add_fanint").show();
      }
       else  
      {
        $("#add_fanint").hide();
      }
    
});
</script>



<!--// Start Cycle Adv/Int////-->
<script>
$(document).ready(function(){	
    $('#chk_cycle_adv').on('change', function() {
      if ( this.value == 'cycle_Advance')
      {
        $("#add_cycleadv").show();
      }
       else  
      {
        $("#add_cycleadv").hide();
      }
    });
});

</script>

<script>
$(document).ready(function(){

    var chk_cycle_adv=document.getElementById("chk_cycle_adv").value;
      if (chk_cycle_adv == 'cycle_Advance')
      //.....................^.......
      {
        $("#add_cycleadv").show();
      }
       else  
      {
        $("#add_cycleadv").hide();
      }
    
});
</script>


<script>
$(document).ready(function(){	
    $('#chk_cycle_int').on('change', function() {
      if ( this.value == 'cycle_Interest')
      {
        $("#add_cycleint").show();
      }
       else  
      {
        $("#add_cycleint").hide();
      }
    });
});

</script>

<script>
$(document).ready(function(){

    var chk_cycle_int=document.getElementById("chk_cycle_int").value;
      if (chk_cycle_int == 'cycle_Interest')
      //.....................^.......
      {
        $("#add_cycleint").show();
      }
       else  
      {
        $("#add_cycleint").hide();
      }
    
});
</script>

<!--// End Cycle Adv/Int////


<!--// Start Scooter Adv/Int////-->
<script>
$(document).ready(function(){	
    $('#chk_scooter_adv').on('change', function() {
      if ( this.value == 'scooter_Advance')
      {
        $("#add_scooteradv").show();
      }
       else  
      {
        $("#add_scooteradv").hide();
      }
    });
});

</script>

<script>
$(document).ready(function(){

    var chk_scooter_adv=document.getElementById("chk_scooter_adv").value;
      if (chk_scooter_adv == 'scooter_Advance')
      //.....................^.......
      {
        $("#add_scooteradv").show();
      }
       else  
      {
        $("#add_scooteradv").hide();
      }
    
});
</script>


<script>
$(document).ready(function(){	
    $('#chk_scooter_int').on('change', function() {
      if ( this.value == 'scooter_Interest')
      {
        $("#add_scooterint").show();
      }
       else  
      {
        $("#add_scooterint").hide();
      }
    });
});

</script>

<script>
$(document).ready(function(){

    var chk_scooter_int=document.getElementById("chk_scooter_int").value;
      if (chk_scooter_int == 'scooter_Interest')
      //.....................^.......
      {
        $("#add_scooterint").show();
      }
       else  
      {
        $("#add_scooterint").hide();
      }
    
});
</script>

<!--// End Scooter Adv/Int////



<!--// Start Computer Adv/Int////-->
<script>
$(document).ready(function(){	
    $('#chk_computer_adv').on('change', function() {
      if ( this.value == 'computer_Advance')
      {
        $("#add_computeradv").show();
      }
       else  
      {
        $("#add_computeradv").hide();
      }
    });
});

</script>

<script>
$(document).ready(function(){

    var chk_computer_adv=document.getElementById("chk_computer_adv").value;
      if (chk_computer_adv == 'computer_Advance')
      //.....................^.......
      {
        $("#add_computeradv").show();
      }
       else  
      {
        $("#add_computeradv").hide();
      }
    
});
</script>


<script>
$(document).ready(function(){	
    $('#chk_computer_int').on('change', function() {
      if ( this.value == 'computer_Interest')
      {
        $("#add_computerint").show();
      }
       else  
      {
        $("#add_computerint").hide();
      }
    });
});

</script>

<script>
$(document).ready(function(){

    var chk_computer_int=document.getElementById("chk_computer_int").value;
      if (chk_computer_int == 'computer_Interest')
      //.....................^.......
      {
        $("#add_computerint").show();
      }
       else  
      {
        $("#add_computerint").hide();
      }
    
});
</script>

<!--// End Computer Adv/Int////


<!-- Start Festival Adv/Int////-->
<script>
$(document).ready(function(){	
    $('#chk_festival_adv').on('change', function() {
      if ( this.value == 'festival_Advance')
      {
        $("#add_festivaladv").show();
      }
       else  
      {
        $("#add_festivaladv").hide();
      }
    });
});

</script>

<script>
$(document).ready(function(){

    var chk_festival_adv=document.getElementById("chk_festival_adv").value;
      if (chk_festival_adv == 'festival_Advance')
      //.....................^.......
      {
        $("#add_festivaladv").show();
      }
       else  
      {
        $("#add_festivaladv").hide();
      }
    
});
</script>


<script>
$(document).ready(function(){	
    $('#chk_festival_int').on('change', function() {
      if ( this.value == 'festival_Interest')
      {
        $("#add_festivalint").show();
      }
       else  
      {
        $("#add_festivalint").hide();
      }
    });
});

</script>

<script>
$(document).ready(function(){

    var chk_festival_int=document.getElementById("chk_festival_int").value;
      if (chk_festival_int == 'festival_Interest')
      //.....................^.......
      {
        $("#add_festivalint").show();
      }
       else  
      {
        $("#add_festivalint").hide();
      }
    
});
</script>

<!--// End Festival Adv/Int////-->



