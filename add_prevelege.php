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
	$s="insert into user_prevelege set ";
	$s.="role='".$_POST['role']."',";
	$s.="user_prevelege='".implode(',',$_POST['user_prevelege'])."',";
	$s.="del1='".$_POST['del1']."'";
    $s."</br>";
	
		if(mysqli_query($conn, $s))
		{
		?>
			<script>  alert('Record added') </script>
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

  <tr><td width="10"><strong>User Role</strong></td><td><input type="text" name="role" value="" size=="20"></td></tr>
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
  <tr><td colspan="2"><input type="submit" name="add" value="Submit"/>
   &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <a href="view_prevelege.php" ><input name="cmdCancel" type="button"  value="Back to View Prevelege Details"></a></td></tr>
</table>
</form>