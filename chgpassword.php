<?php
//include 'top.php';
include 'connections/mysqlconn.php';
?>

<?php
$str="";
if (isset($_POST["MM_update"]))
{
session_start();
	if ($_POST["MM_update"]=="form1")
	{
		if($_POST["ipassword"]=="") 
		{
		$str="**New Password is empty";
		}
		else
		{
			if($_POST["ipassword"]!=$_POST["cpassword"])
			{
			$str="**New Password & Confirm Password are not matching";
			}
			else
			{
			$sql="update user_table set user_password = '".$_POST["ipassword"]."' where uid = ".$_POST["MM_recordId"];
			// execute the update
			$conn->query($sql);
			//$result=mysqli_query($conn,$sql);
			header("Location: index.php");
			//$str=$sql;
			}
		}
	}
}
?>

<?php
include 'top.php';
//include 'connections\\mysqlconn.php';
?>

<style>
.style20 {
	color: #003399;
	font-weight: bold;
	font-size: 14px;
	font-family: Arial, Helvetica, sans-serif;
}
.style21 {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 14px;
	color: #006600;
}
</style>
<table width="100%" height="100%" bgcolor="#E6EEF1" id="main">
  <tr><td align="left" valign="top">

<table width="792" border=0 cellpadding="5" cellspacing=5 bgcolor="#e6eef1" style="border-collapse:collapse">
 <tr><td>

<form method="post"  action="chgpassword.php" name="form1">
  <table align="left">
    <tr valign="baseline">
      <td width="192" align="right" nowrap class="style20"><div align="left">User Name </div></td>
      <td> <?php echo $_SESSION["username"] ?></td>
    </tr>
    <tr valign="baseline">
      <td align="right" nowrap class="style20"><div align="left">New Password</div></td>
      <td><input type="password" name="ipassword" value="" size="32"><span style="font-weight: bold; color: #FF0000"></span>      </td>
    </tr>
    <tr valign="baseline">
      <td align="right" nowrap class="style20"><div align="left">Confirm Password</div></td>
      <td><input type="password" name="cpassword" value="" size="32">
        <span style="font-weight: bold; color: #FF0000"><?php echo $str ?></span> </td>
    </tr>
    <tr valign="baseline">
      <td align="right" nowrap class="style20"><div align="left"></div></td>
      <td><input type="submit" value="Update record"> &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <input name="cmdCancel" type="button"  onClick="if (history.length > 0){history.back()}" value="Cancel">     </td>
    </tr>
  </table>
  <input type="hidden" name="MM_update" value="form1">
  <input type="hidden" name="MM_recordId" value="<?php echo $_SESSION["uid"] ?>">
  <input type="hidden" name="uid" value="<?php echo $_SESSION["uid"] ?>">
</form>
</td></tr>
</table>

</td></tr></table>