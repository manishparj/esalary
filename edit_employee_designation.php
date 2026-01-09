<?php
include 'top.php';
include 'connections/mysqlconn.php';

if ($_SESSION['uid']=='')
{
?>
<script>  window.location.href = "login.php"; </script>
<?php } 
$key="designation_id";
$no_of_fields=3;
$dbname="emp_designation";
$action="edit_employee_designation.php";
$dbase = array
  (
//		  array("designation_id","Designation Id",10,"n"),  //0
		  array("designation_code","Designation Code",15,"n"),  //0
		  array("desig_sdesc","Designation Short Form",30,"c"),  //2
		  array("desig_description","Designation Full Form",50,"c"),  //
		  //4
		 // array("del1","Delete Designation",2,"n")   //5
  );

//  array("uid","Unique ID",10,"n"),

if (isset($_POST["MM_update"]))    //----------- to check if save button  was pressed start---------
{
	$porsy=explode('-',$_POST['pay_level']);
	
	if ($_POST["MM_update"]== "form1" && $_POST["MM_recordId"]!="") 
	{

$flagUpdate=true;
$err="";
	for ($i=0;$i<$no_of_fields;$i++)
	{
		if ($dbase[$i][3]=="d" || $dbase[$i][3]=="t")
		{
		}
		else				
		{		
			if ($dbase[$i][3]=="n")
			{
				if ($_POST[$dbase[$i][0]]!="")
				{
					 if (!is_numeric($_POST[$dbase[$i][0]]))
					 {
					 $flagUpdate=false;
					 $err="Value added for ".$dbase[$i][1]." is not valid...";
					 }
				}		
			}
		}
	}

$str="update $dbname set del1=".$_POST['del1'].",cadre='".$_POST['cadre']."',pay_level='".$porsy[0]."',grade_pay='".$porsy[1]."',";
$first=0;
	for ($i=0;$i<$no_of_fields;$i++)
	{
		if ($dbase[$i][3]=="d" || $dbase[$i][3]=="t")
		{
				 if ($first==0)  $first=1; else $str=$str.", ";
				 $str=$str.$dbase[$i][0]."='".$_POST[$dbase[$i][0]]."'";
		}
		else
		{
			if ($dbase[$i][3]=="n")
			{
				if ($_POST[$dbase[$i][0]]!="")
				{
					 if ($first==0)  $first=1; else $str=$str.", ";
					 $str=$str.$dbase[$i][0]."=".$_POST[$dbase[$i][0]];
				}
			}
			else
			{
				 if ($first==0)  $first=1; else $str=$str.", ";
				 $str=$str.$dbase[$i][0]."='".$_POST[$dbase[$i][0]]."'";
			}
		}
	}

$str=$str." where $key=".$_GET[$key];
//$flagUpdate=false;
$str."<br>";
		
		if($conn->query($str))   // insert data into master
		{
			
			//echo'<script>alert("Employee designation update successfully")</script>';
			echo'<script>  window.location.href = "view_employee_designation.php"; </script>';
		
		}
		else
		{
			echo "<br>Error...".$conn->error."  ".$str."<br>";
		}	
}
}    //----------- to check if save button  was pressed end---------
?>
<?php
$rs=mysqli_query($conn,"select * from $dbname where $key=".@$_GET[$key]);
//echo "select * from $dbname where $key=".$_POST[$key];
$row1=mysqli_fetch_assoc($rs);
?>

<table width="100%" height="100%" bgcolor="#E6EEF1" id="main">
  <tr><td align="left" valign="top">

<table width="100%" border=0 cellpadding="5" cellspacing=5 bgcolor="#e6eef1" style="border-collapse:collapse">
 <tr><td>
	<?php 
	if (isset($flagUpdate))
	{
		if (!$flagUpdate) echo "<span style='font-weight: bold; color: #FF0000'>".$err."</span>";
	}
	?>

     <form method="POST" action="#" name="form1">
  <table border="1" align="center" cellpadding="5" cellspacing="0">
	<?php
		for ($i=0;$i<$no_of_fields;$i++)
		{
	?>
    	<tr valign="baseline">
      	<td width="150px" align="right"><?php echo $dbase[$i][1]?></td>
      	<td>

	<?php if (isset($flagUpdate)) { ?>
		<?php if ($dbase[$i][3]=="d") { ?>
			<input type="date" name="<?php echo $dbase[$i][0]?>" value="<?php echo $_POST[$dbase[$i][0]]?>" >
		<?php } else { ?>
			<?php if ($dbase[$i][3]=="t") {?>
			<input type="time" name="<?php echo $dbase[$i][0]?>" value="<?php echo $_POST[$dbase[$i][0]]?>" >
			<?php } else { ?>
				<input type="text" name="<?php echo $dbase[$i][0]?>" value="<?php echo $_POST[$dbase[$i][0]]?>" size="<?php echo $dbase[$i][2]?>">
			<?php } ?>
		<?php } ?>
	<?php } else { ?>
		<?php if ($dbase[$i][3]=="d") { ?>
			<input type="date" name="<?php echo $dbase[$i][0]?>" value="<?php echo $row1[$dbase[$i][0]]?>" >
		<?php } else { ?>
					<?php if ($dbase[$i][3]=="t") {?>
					<input type="time" name="<?php echo $dbase[$i][0]?>" value="<?php echo $row1[$dbase[$i][0]]?>" >
					<?php } else { ?>
					<input type="text" name="<?php echo $dbase[$i][0]?>" value="<?php echo $row1[$dbase[$i][0]]?>" size="<?php echo $dbase[$i][2]?>">
				<?php } ?>
		<?php } ?>
	<?php }	 ?>

		</td>
		</tr>
	<?php 
		} 
	?>
	<tr>
	<td align="right">Pay Level</td>
	<td>
	<select name="pay_level">
	 <option selected disabled >Select Paylevel</option>
			
			<?php

$sqlquery=" select DISTINCT level ,grade_pay from pay_level where del1=0";
	
	
$rs=mysqli_query($conn,$sqlquery);
while($row13=mysqli_fetch_assoc($rs))
{
	if($row13['level']==$row1['pay_level'])
				  {
					  $sel='selected';
				  }		
				  else
				  {
					  $sel=''; 
				  }		
	if($row1['grade_pay']!='')
	{
		echo'<option value="'.$row13['level'].'-'.$row13['grade_pay'].'" '.$sel.'>'.$row13['level'].'('.$row13['grade_pay'].')</option>';
	}
	else
	{
		echo'<option value="'.$row13['level'].'-'.$row13['grade_pay'].'" '.$sel.'>'.$row13['level'].'</option>';
	}		
}
?>
		
			</select>
			</td>
	</tr>
	<tr>
	<td align="right">Cadre</td>
	<td>
	<select name="cadre">
	 <option selected disabled >Select Cadre</option>
			
	<?php

			$sqlquery=" select * from emp_cadre where del1=0";
			$rs=mysqli_query($conn,$sqlquery);
			while($cadre=mysqli_fetch_assoc($rs))
			{
				if($cadre['cadre_id']==$row1['cadre'])
				{
					$sel="selected";
				}
				else
				{
					$sel='';
				}
				echo'<option value="'.$cadre['cadre_id'].'" '.$sel.'>'.$cadre['cadre'].'</option>';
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
	<td align="right" width="10">To Be Deleted</td>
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
    <tr valign="baseline">
      <td align="right">&nbsp;</td>
      <td><input type="submit" name="cmdUpd" value="Update record">
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <a href="view_employee_designation.php" ><input name="cmdCancel" type="button"  value="Back to View Records"></a></td>
    </tr>
  </table>
  
  <input type="hidden" name="MM_update" value="form1">
  <input type="hidden" name="MM_recordId" value="1">
  <input type="hidden" name="<?php echo @$key;?>" value="<?php echo @$_GET['designation_id'];?>">
</form>


</table>

</td></tr></table>
</td></tr></table>