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
@$usr_edit =$_GET["uid"];
@$s= "select * from user_table where uid='$usr_edit'";
@$rs=mysqli_query($conn,$s);
@$row1=mysqli_fetch_assoc($rs);
?>
<?php
if(isset($_POST['add']))
{
	$row2=mysqli_fetch_assoc($rs);
	$s="insert into institute_list set ";
	$s.="icode='".$_POST['icode']."',";
	$s.="institute_name='".$_POST['institute_name']."',";
	$s.="address1='".$_POST['address1']."',";
	$s.="address2='".$_POST['address1']."',";
	$s.="phone='".$_POST['phone']."',";
	$s.="website='".$_POST['website']."',";
	$s.="division='".$_POST['division']."',";
	$s.="section='".$_POST['section']."',";
	$s.="del1='".$_POST['del1']."',";
	$s.="added_date='".date('Y-m-d H:i:s')."'";
    $s."</br>";
	
	
		if(mysqli_query($conn, $s))
		{
		?>
			<script>  alert('Record added') </script>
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
<tr><td width="150px"><strong>Institute Code</strong></td><td><input required type="text" name="icode" value="" size=="20"></td></tr>
  <tr><td width="10"><strong>Institute Short Name</strong></td><td><input required type="text" name="institute_name" value="" size=="50"></td></tr>
<tr><td width="10"><strong>Institute Full Name</strong></td><td><input required type="text" name="institute_full_name" value="" size=="50"></td></tr>
  <tr><td width="10"><strong>Address1</strong></td><td><textarea name="address1" value=""></textarea></td></tr>
   <tr><td width="10"><strong>Address2</strong></td><td><textarea name="address2" value=""></textarea></td></tr>
 <tr><td width="10"><strong>Phone</strong></td><td><input type="text" name="phone" value="" size=="20"></td></tr>
 <tr><td width="10"><strong>Website</strong></td><td><input type="text" name="website" value="" size=="50"></td></tr>

 <tr>
  <td><strong>Division</strong></td>
  <td>
  <select name="division" id="division">
  
  <option>Select Division</option>
			<?php
				$rs2=mysqli_query($conn,"select distinct(division_short_name) from emp_division where del1=0");
			while($row12=mysqli_fetch_assoc($rs2))
			{
			?>
			<option value="<?php echo $row12['division_short_name'];?>"><?php echo $row12["division_short_name"];?></option>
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
  <option>Select Section</option>
			<?php
				$rs3=mysqli_query($conn,"select *from section where del1=0");
			while($row13=mysqli_fetch_assoc($rs3))
			{
			?>
			<option value="<?php echo $row13['section_short_name'];?>"><?php echo $row13["section_short_name"];?></option>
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
	<td align="right">To Be Deleted</td>
	<td>
	<select name="del1">
	        <option  value="0">No</option>
			<option value="1">Yes</option>
			
			</select>
			</td>
	</tr>
<?php
}
else
{
 echo'<input type="hidden" name="del1" value="0">';
}
?>
		<input type="hidden" name="usr_edit" value="" size="20">
  <tr style="text-align:center"><td colspan="2"><input type="submit" name="add" value="Submit"/>
   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <a href="view_institute.php" ><input name="cmdCancel" type="button"  value="Back to View Institute Details"></a></td></tr>
</table>
</form>