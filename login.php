<?php
session_start();
//include 'top.php';
include 'connections/mysqlconn.php';
?>

<?php
$str="";
if(isset($_POST['ButtonName']))
{

	$username  = $_POST['username'];
	$password  = $_POST['password'];
	$sql  = "select * from user_table where username = '".$username."' and user_password = '".$password."'";
	$result = mysqli_query($conn, $sql);
	//print_r($result);
	if(mysqli_num_rows($result)>0)
	{
		@$sqlquery="select * from institute_list where activate=1";
		@$rss=mysqli_query($conn,$sqlquery);
		@$institute=mysqli_fetch_assoc($rss);
		$test=explode('-', $_POST['fy']);
		$statyear=$test[0];
		$endyear=$test[1];
	    //$mdate=date('n');
		$mdate=4;
		$fy='';
		$tablename='';
		/*if($mdate<4)
		{
		    $fy=$newyear;
		}
		else
		{
     		$fy=$newyear-1;
		}*/
		   if($mdate <= 3)
			{
				$fy=$endyear;
				$tablename=$endyear-1;
            }
			else
			{
				$fy=$statyear;
				$tablename=$statyear;
            }
		$rows=mysqli_fetch_array($result);
		$_SESSION['uid'] = $rows['uid'];
		$_SESSION['username'] = $rows['username'];
		$_SESSION['prevelege1'] = $rows['prevelege1'];
		$_SESSION['institute_id'] = $institute['institute_id'];
		$_SESSION['financialyear'] = $_POST['fy'];
		$_SESSION["fy"]=$fy;
		$_SESSION["tablename"]=$tablename;
		header('location:index.php');
	}
	else
	{
		$str = 'Invalid user id or password <br><br>';
	}

}


?>

<?php
include 'top.php';
//include 'connections\\mysqlconn.php';
?>


<html>

<table width="100%" height="100%" border="0" align="left" cellpadding="0" cellspacing="0"  bgcolor="#E8FFC6">
<tr valign="top" height="5"><td width="1"></td><td></td></tr>
<tr valign="top"><td width="1"></td><td>
<!-- ********************************8*********************************************************** -->

<table width="100%" height="500" border=0 align="left" cellspacing=5 bgcolor="#DEEEC8" style="border-collapse:collapse">
 <tr><td align="left" valign="top">
     <form action="login.php" method="POST" name="form1" id="form1">
  <table align="center" width="40%" border="2" cellspacing="0" cellpadding="1" class="TitleColor">

  <tr style="vertical-align: top">
		<td colspan="4" align="center"><strong>Salary Software</strong></td>
  </tr>

  <tr style="vertical-align: top">
		<td><strong>Financial Year : </strong></td>
		<td>
		<select class="form-control" required name="fy" id="fy" style="width:250px;">
			 <option selected disabled>Select Year</option>
			 <option selected value='2025-2026'>2025-2026</option>
			 <option value='2024-2025'>2024-2025</option>	
			 <option value='2023-2024'>2023-2024</option>
						<option value='2022-2023'>2022-2023</option>
           </select>
		</td>
  </tr>
<tr style="vertical-align: top">
		<td><strong>Username : </strong></td>
	    <td>
		<input required id="username" name="username" type="text" size="38" />
		</td>
  </tr>


<tr style="vertical-align: top">
		<td><strong>Password : </strong></td>
	    <td>
		<input required id="password" name="password" type="password" size="38" />
		</td>
  </tr>

  <tr style="vertical-align: top">
		<td colspan="4" align="center"><input type="submit" name="ButtonName" value="Log In" /></td>
  </tr>

  </table>
</form>
<p>&nbsp;</p>
     </td>
 </tr>
</table>


</td></tr></table>

<!-- ********************************8*********************************************************** -->
</td></tr>
</table>
				<!-- Right Column End-->
				</td>

		<!--Sub Table Bottom's Row End -->
		</tr>
		<!--Sub Table Bottom End -->
	  </table>

<!--Bottom Row End -->
</td></tr>
<!--Main Table End -->
</table>
