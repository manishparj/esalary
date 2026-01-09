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
@$id =$_GET["id"];
@$s= "select * from user_prevelege where id='$id'";
@$rs=mysqli_query($conn,$s);
@$row1=mysqli_fetch_assoc($rs);
?>
<?php
if(isset($_POST['update']))
{
	$row2=mysqli_fetch_assoc($rs);
	$s="update user_prevelege set ";
	$s.="role='".$_POST['role']."',";
	$s.="user_prevelege='".@implode(',',@$_POST['user_prevelege'])."',";
	$s.="del1='".$_POST['del1']."'";
	$s.="where id=".$_POST['id'];
    $s."</br>";

		if(mysqli_query($conn, $s))
		{
		?>
		
		
			<script>  alert('Record updated') </script>
			<script>  window.location.href = "view_prevelege.php"; </script>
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
<tr><td width="10"><strong>User Role</strong></td><td><input type="text" name="role" value="<?php echo $row1['role'] ?>" size=="20"></td></tr>
<tr >
  <td width="120px"><strong>User Prevelege</strong></td>  <td>
  <select name="user_prevelege[]" multiple id="user_prevelege">
		
			<option value="Add">Add</option>
			<option value="Edit">Edit</option>
			<option value="Delete">Delete</option>
			<option value="View">View</option>
			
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


		<input type="hidden" name="id" value="<?php echo $id;?>" size="20">
  <tr><td colspan="2"><input type="submit" name="update" value="Update"/>
   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <a href="view_prevelege.php" ><input name="cmdCancel" type="button"  value="Back to View Prevelege Details"></a></td></tr>
</table>
</form>