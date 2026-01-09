<?php
include 'top.php';
include 'connections/mysqlconn.php';
if($_SESSION['institute_id']!=$_GET['institute_id'])
{
	echo'<script> window.location.href = "edit_institute.php?institute_id='.$_SESSION['institute_id'].'"; </script>';
}

if ($_SESSION['uid']=='')
{
	echo'<script>  window.location.href = "login.php"; </script>';
}
?>
<script type="text/JavaScript">
<!--
function MM_jumpMenu1(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;

//-->
</script>
<?php
@$institute_id =$_GET["institute_id"];
@$s= "select * from institute_list where institute_id='$institute_id'";
@$rs=mysqli_query($conn,$s);
@$row1=mysqli_fetch_assoc($rs);
?>
<?php
if(isset($_POST['update']))
{
	$row2=mysqli_fetch_assoc($rs);
	$s="update institute_list set ";
	$s.="icode='".$_POST['icode']."',";
	$s.="institute_name='".$_POST['institute_name']."',";
	$s.="institute_full_name='".$_POST['institute_full_name']."',";
	$s.="address1='".$_POST['address1']."',";
	$s.="address2='".$_POST['address2']."',";
	$s.="phone='".$_POST['phone']."',";
	$s.="website='".$_POST['website']."',";
	$s.="division='".$_POST['division']."',";
	$s.="section='".@$_POST['section']."',";
	$s.="del1='".$_POST['del1']."',";
	$s.="update_date='".date('Y-m-d H:i:s')."'";
	$s.=" where institute_id=".$_POST['institute_id'];
    $s."</br>";

		if(mysqli_query($conn, $s))
		{
		?>
			<script>  alert('Record updated') </script>
			<script>  window.location.href = "view_institute.php"; </script>
			<?php
		}
		else
		{
			echo "Some Error";
		}
}
?>
<form action="#" method="post" id="form1">
<table border="1" align="center">
 <tr><td width="150px"><strong>Institute Code</strong></td><td><input required type="text" name="icode" readonly value="<?php echo $row1['icode']?>" size=="20"></td></tr>
  <tr><td width="10"><strong>Institute Short Name</strong></td><td><input required type="text" name="institute_name" value="<?php echo $row1['institute_name']?>" size=="50"></td></tr>
  <tr><td width="10"><strong>Institute Full Name</strong></td><td><input required type="text" name="institute_full_name" value="<?php echo $row1['institute_full_name']?>" size=="50"></td></tr>

  <tr><td width="10"><strong>Address1</strong></td><td><textarea name="address1"><?php echo $row1['address1'];?></textarea></td></tr>
   <tr><td width="10"><strong>Address2</strong></td><td><textarea name="address2"><?php echo $row1['address2'];?></textarea></td></tr>
 <tr><td width="10"><strong>Phone</strong></td><td><input type="text" name="phone" value="<?php echo $row1['phone'];?>" size=="20"></td></tr>
 <tr><td width="10"><strong>Website</strong></td><td><input type="text" name="website" value="<?php echo $row1['website'];?>" size=="50"></td></tr>

 <tr>
  <td><strong>Division</strong></td>
  <td>
  <select name="division" id="division">
  
  <option value=''>Select Division</option>
			<?php
				$rs2=mysqli_query($conn,"select distinct(division_short_name) from emp_division where del1=0");
			while($row12=mysqli_fetch_assoc($rs2))
			{
				if($row1['division']==$row12['division_short_name'])
				{
					$sel="selected";
				}
				else
				{
					$sel='';
				}
			?>
			<option value="<?php echo $row12['division_short_name'];?>" <?php echo $sel;?>><?php echo $row12["division_short_name"];?></option>
			<?php
			}
			?>
			</select>
  </td>
 </tr>
 
  <tr>
  <td><strong>Section</strong></td>
  <td>
  <select name="section" id="section">
  <option value=''>Select Section</option>
			<?php
				$rs3=mysqli_query($conn,"select *from section where del1=0");
			while($row13=mysqli_fetch_assoc($rs3))
			{
				if($row1['section']==$row13['section_short_name'])
				{
					$sel="selected";
				}
				else
				{
					$sel='';
				}
			?>
			<option value="<?php echo $row13['section_short_name'];?>" <?php echo $sel;?>><?php echo $row13["section_short_name"];?></option>
			<?php
			}
			?>
			</select>
  </td>
 </tr>
	<?php
	  $sql = "select * from user_prevelege where id='".$_SESSION['prevelege1']."'";
	  $result = mysqli_query($conn,$sql); 
      $row = mysqli_fetch_assoc($result);
     if(strpos($row['user_prevelege'],'Delete')!==false)
	 {
    ?>
  <tr>
	<td width="10">To Be Deleted</td>
	<td>
	<select name="del1">
	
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
		<input type="hidden" name="institute_id" value="<?php echo $institute_id;?>" size="20">
  <tr><td colspan="2"><input type="submit" name="update" value="Update"/>
   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <a href="view_institute.php" ><input name="cmdCancel" type="button"  value="Back to View Institute Details"></a></td></tr>
</table>
</form>