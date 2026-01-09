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
<script src="jquery.min.js"></script>
<script type="text/javascript">

function checkempcode()
{
 var emp_code=document.getElementById("empcode").value;
 if(emp_code)
 {

  $.ajax({

  type: 'post',

  url: 'ajax.php',

  data: {

   emp_code:emp_code,

  },

  success: function (response) {

   $( '#emp_code' ).html(response);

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



<script>
$(document).ready(function(){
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

<?php
@$usr_edit =$_GET["uid"];
@$s= "select * from user_table where uid='$usr_edit'";
@$rs=mysqli_query($conn,$s);
@$row1=mysqli_fetch_assoc($rs);
?>
<?php
if(isset($_POST['add']))
{
	$institute_name=str_ireplace(',','-',$_POST['institute_name']);
	$row2=mysqli_fetch_assoc($rs);
	$s="insert into employee_details set ";
	$s.="emp_code='".$_POST['emp_code']."',";
	$s.="employee_name='".$_POST['employee_name']."',";
	$s.="institute_name='".$institute_name."',";
	$s.="institute_id=".$_POST['institute_id'].",";
	$s.="emp_inst_code=".$_POST['emp_inst_code'].",";
	if ($_POST['govt_date_of_joining']!='') $s.="govt_date_of_joining='".$_POST['govt_date_of_joining']."',";
	if ($_POST['date_of_birth']!='') $s.="date_of_birth='".$_POST['date_of_birth']."',";
	if ($_POST['date_of_joining']!='') $s.="date_of_joining='".$_POST['date_of_joining']."',";
	$s.="pannumber='".$_POST['pannumber']."',";
	$s.="gpf_cpf_name='".$_POST['gpf_cpf_name']."',";
	$s.="gpf_cpf_ac_no='".$_POST['gpf_cpf_ac_no']."',";
	$s.="contact='".$_POST['contact']."',";
	$s.="address='".$_POST['address']."',";
	$s.="date1='".date('Y-m-d H:i:s')."'";
    $s."</br>";

		if(mysqli_query($conn, $s))
		{
			@$lastid=mysqli_insert_id($conn);
			
			$ss="insert into emp_basic_history set ";
			$ss.="lastid=".$lastid.",";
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
			<script>  alert('Record added') </script>
			<script>  window.location.href = "edit_employee.php?emp_id=<?php echo @$lastid ?>&verify=<?php echo @$_GET['verify'] ?>"; </script>
			
			<?php
		}
		else
		{
		
			
		}
}
?>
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
				
				<?php
				}
				?>
				
	  </td>
	 </tr>

<tr><td width="500px"><strong>Employee Code</strong></td><td ><input  type="text" name="emp_code" onkeyup="checkempcode();" id="empcode" value="" size="15"></td>

<td width="500px"><strong>Employee Name</strong></td><td><input  type="text" name="employee_name" value="" size="50"></td>	
</tr>	



    
	 
	 <tr>
		<td width="10"><strong>Date Of Joining Govt Service</strong></td><td><input  style="width:100%;" type="date" name="date_of_joining" value="" size="50"></td>
		<td width="10"><strong>Date Of Joining Present Office</strong></td><td><input  style="width:100%;" type="date" name="govt_date_of_joining" value="" size="50"></td>
	 </tr>
	 
	  

	  <tr>
		<td width="10"><strong>Date Of Birth </strong></td><td><input  style="width:100%;" type="date" name="date_of_birth" value="" size="50"></td>
		<td width="10"><strong>Pan Number</strong></td><td><input type="text"  name="pannumber" value="" size="50">
	 </tr>
	 
	 <tr>
		<td width="10"><strong>Employee Phone</strong></td><td><input  style="width:100%;" type="text" name="contact" value="" size="50"></td>
		<td width="10"><strong>Employee Address</strong></td><td>
		<textarea  name="address" cols="38" rows="2"></textarea>
	 </tr>
	 
	 <tr> 
	 
<td width="10"><strong>GPF / CPF</strong></td>

	<td>
	<select  style="width:100%;" id="gpf_cpf_name" name="gpf_cpf_name">
	  
	        <option  value="GPF">GPF</option>
			<option  value="CPF">CPF</option>
			<option  value="NPS">NPS</option>
	

			
			</select>
			</td>
			<td width="10"><strong id="gpf">GPF Acc No</strong><strong style="display:none" id="nps">NPS Pran No</strong><strong style="display:none" id="cpf">CPF Acc No</strong></td><td><input  type="text" name="gpf_cpf_ac_no" value="" size="50"></td>

</tr>
	 
		
		<input type="hidden" name="usr_edit" value="" size="20">
  <tr style="text-align:center"><td colspan="5"><input type="submit" id="submit" name="add" value="Submit"/>
   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <a href="view_employee.php?verify=<?php echo @$_GET['verify'] ?>" ><input name="cmdCancel" type="button"  value="Back to View Employee Details"></a></td></tr>
</table>
</form>