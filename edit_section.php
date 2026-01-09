<?php
include 'top.php';
include 'connections/mysqlconn.php';

if ($_SESSION['uid']=='')
{
?>
<script>  window.location.href = "login.php"; </script>
<?php } 

$key="section_id";
$no_of_fields=2;
$dbname="section";
$action="edit_section.php";
$dbase = array
  (
		 // array("toa_id","Type of advance",11,"n"),  //0
		  
		  array("section_short_name","Section Short Form",20,"c"),  //  //1
		  array("section_full_name","Section Full Form",20,"c")
		  //array("del1","Delete advance",2,"n")
  );

//  array("uid","Unique ID",10,"n"),

if (isset($_POST["MM_update"]))    //----------- to check if save button  was pressed start---------
{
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

$str="update $dbname set del1=".$_POST['del1'].", division='".$_POST['division']."',";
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

$str=$str." where $key=".$_POST[$key];

//$flagUpdate=false;
//echo $str."<br>";
	if ($flagUpdate)
	{
		if($conn->query($str))   // insert data into master
		{
			?>
			<script>  window.location.href = "view_section.php"; </script>
			<?php		
		}
		else
		{
		echo "<br>Error...".$conn->error."  ".$str."<br>";
		}
	}
}
}    //----------- to check if save button  was pressed end---------

$rs=mysqli_query($conn,"select * from $dbname where $key=".$_GET[$key]);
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

     <form method="POST" action="<?php echo $action; ?>" name="form1">
  <table border="1" align="center" cellpadding="5" cellspacing="0">
	<?php
		for ($i=0;$i<$no_of_fields;$i++)
		{
	?>
    	<tr valign="baseline">
      	<td align="right"><?php echo $dbase[$i][1]?></td>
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
			<input type="date" required name="<?php echo $dbase[$i][0]?>" value="<?php echo $row1[$dbase[$i][0]]?>" >
		<?php } else { ?>
					<?php if ($dbase[$i][3]=="t") {?>
					<input required type="time" name="<?php echo $dbase[$i][0]?>" value="<?php echo $row1[$dbase[$i][0]]?>" >
					<?php } else { ?>
					<input required type="text" name="<?php echo $dbase[$i][0]?>" value="<?php echo $row1[$dbase[$i][0]]?>" size="<?php echo $dbase[$i][2]?>">
				<?php } ?>
		<?php } ?>
	<?php }	 ?>

		</td>
		</tr>
	<?php 
		} 
	?>
	<tr>
	<td align="right">Division</td>
	<td>
	<select name="division">
	 <option selected disabled >Select Division</option>
			
			<?php

$sqlqueryy=" select * from emp_division where del1=0";
	
	
$rss=mysqli_query($conn,$sqlqueryy);
while($row11=mysqli_fetch_assoc($rss))
{

	if($row11['division_short_name']==$row1['division'])
				{
					$sel="selected";
				}
				else
				{
					$sel='';
				}
	echo'<option value="'.$row11['division_short_name'].'"'.$sel.'>'.$row11['division_short_name'].'</option>';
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
    <tr valign="baseline">
      <td align="right">&nbsp;</td>
      <td><input type="submit" name="cmdUpd" value="Update record">
      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <a href="view_advance.php" ><input name="cmdCancel" type="button"  value="Back to View Records"></a></td>
    </tr>
  </table>
  <input type="hidden" name="MM_update" value="form1">
  <input type="hidden" name="MM_recordId" value="1">
  <input type="hidden" name="<?php echo $key;?>" value="<?php echo $_GET[$key];?>">
</form>


</table>

</td></tr></table>
</td></tr></table>

