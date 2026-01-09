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
if(isset($_POST['update']))
{
	$row2=mysqli_fetch_assoc($rs);
	$s="update user_table set ";
	$s.="username='".$_POST['username']."',";
	$s.="user_password='".$_POST['password']."',";
	$s.="prevelege1='".$_POST['prevelege1']."',";
	$s.="user_name='".$_POST['user_name']."',";
	$s.="email='".$_POST['email']."',";
	$s.="mobile='".$_POST['mobile']."',";
	$s.="dept_code='".$_POST['dept_code']."',";
	$s.="del1='".$_POST['del1']."'";
	$s.=" where uid=".$_POST['usr_edit'];
    $s."</br>";

		if(mysqli_query($conn, $s))
		{
		?>
			<script>  alert('Record updated') </script>
			<script>  window.location.href = "view_user.php"; </script>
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
  <tr><td width="10"><strong>User Name</strong></td><td><input type="text" name="username" value="<?php echo $row1["username"];?>" size=="20"></td></tr>

  <tr><td width="10"><strong>Password</strong></td><td><input type="text" name="password" value="<?php echo $row1["user_password"];?>" size=="20"></td></tr>
<tr>
  <td><strong>Prevelege</strong></td>
  <td>
  <select name="prevelege1" id="prevelege1">
			<?php
				$rs2=mysqli_query($conn,"select distinct(prevelege1) from user_table");
			while($row12=mysqli_fetch_assoc($rs2))
			{
			?>
			<option value="<?php echo $row12['prevelege1'];?>" <?php if (trim($row12['prevelege1'])==trim($row1['prevelege1'])) echo "selected=\"selected\""; ?>><?php echo $row12["prevelege1"];?></option>
			<?php
			}
			?>
			</select>
  </td>
 </tr>
 <tr><td width="10"><strong>Name</strong></td><td><input type="text" name="user_name" value="<?php echo $row1["user_name"];?>" size=="50"></td></tr>
 <tr><td width="10"><strong>Email</strong></td><td><input type="email" name="email" value="<?php echo $row1["email"];?>" size=="50"></td></tr>
 <tr><td width="10"><strong>Phone</strong></td><td><input type="text" name="mobile" value="<?php echo $row1["mobile"];?>" size=="20"></td></tr>
 <tr><td width="10"><strong>Dept Code</strong></td><td><input type="text" name="dept_code" value="<?php echo $row1["dept_code"]; ?>" size="20"> </td></tr>
 <?php
	  $sql = "select * from user_prevelege where id='".$_SESSION['prevelege1']."'";
	  $result = mysqli_query($conn,$sql); 
      $row = mysqli_fetch_assoc($result);
     if(strpos($row['user_prevelege'],'Delete')!==false)
	 {
    ?>
  <tr>
	<td width="10"><strong>To Be Deleted</strong></td>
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
		<input type="hidden" name="usr_edit" value="<?php echo $usr_edit; ?>" size="20">
  <tr><td colspan="2"><input type="submit" name="update" value="Update"/>
   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <a href="view_user.php" ><input name="cmdCancel" type="button"  value="Back to View Users Details"></a></td></tr>
</table>
</form>