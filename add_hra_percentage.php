<?php
include 'top.php';
include 'connections/mysqlconn.php';

if ($_SESSION['uid']=='')
{
	//$uid=0;
?>
<script>  window.location.href = "login.php"; </script>
<?php } 

$no_of_fields=2;
$dbname="hra_percentage";
$action="add_hra_percentage.php";
$dbase = array
  (
		 // array("toa_id","type of advance",11,"n"),  //0
		 	  //1
		  array("effective_date","Effective Date",10,"d"),		  //		  //1
		  array("hra_percentage","HRA Percentage(%)",20,"n")
          //array("del1","Delete group",2,"n")		  //1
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
		if ($dbase[$i][3]=="d")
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

$str="insert into $dbname ( del1, institute_id, ";
$first=0;
for ($i=0;$i<$no_of_fields;$i++)
{
		if ($dbase[$i][3]=="d" || $dbase[$i][3]=="t")
		{
				 if ($first==0)  $first=1; else $str=$str.", ";
				 $str=$str.$dbase[$i][0];
		}
		else
		{
			if ($dbase[$i][3]=="n")
			{
				if ($_POST[$dbase[$i][0]]!="")
				{
					 if ($first==0)  $first=1; else $str=$str.", ";
					 $str=$str.$dbase[$i][0];
				}		
			}
			else
			{
					 if ($first==0)  $first=1; else $str=$str.", ";
					 $str=$str.$dbase[$i][0];
			}
		}
}

$str=$str.") values (".$_POST['del1'].",".$_SESSION['institute_id'].",";

$first=0;
for ($i=0;$i<$no_of_fields;$i++)
{
		if ($dbase[$i][3]=="d" || $dbase[$i][3]=="t")
		{
				 if ($first==0)  $first=1; else $str=$str.", ";
				 $str=$str."'".$_POST[$dbase[$i][0]]."'";
		}
		else
		{
			if ($dbase[$i][3]=="n")
			{
				if ($_POST[$dbase[$i][0]]!="")
				{
					 if ($first==0)  $first=1; else $str=$str.", ";
					 $str=$str.$_POST[$dbase[$i][0]];
				}		
			}
			else
			{
					 if ($first==0)  $first=1; else $str=$str.", ";
					 $str=$str."'".$_POST[$dbase[$i][0]]."'";
			}
		}
}


	$str=$str." )";
	
//$flagUpdate=false;

//echo $str."<br>";
	if ($flagUpdate)
	{
		if($conn->query($str))   // insert data into master
		{
			?>
			<script>  window.location.href = "view_hra_percentage.php"; </script>
			<?php		
		}
		else
		{
		echo "<br>Error...".$conn->error."  ".$str."<br>";
		}
	}
}
}    //----------- to check if save button  was pressed end---------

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

     <form method="POST" action="<?php echo $action;?>" name="form1">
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
				<input required type="date" name="<?php echo $dbase[$i][0]?>" value="<?php echo(date("Y-m-d",time())); ?>" >
		<?php } else { ?>
			<?php if ($dbase[$i][3]=="t") {?>
			<input required type="time" name="<?php echo $dbase[$i][0]?>" value="<?php echo(date("H:i",time())); ?>" >
			<?php } else { ?>
					<input required type="text" name="<?php echo $dbase[$i][0]?>" size="<?php echo $dbase[$i][2]?>">
			<?php } ?>
		<?php } ?>
	<?php }	 ?>

		</td>
		</tr>
	<?php 
		} 
	?>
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
  <input type="hidden" name="MM_update" value="form1">
  <input type="hidden" name="MM_recordId" value="1">


    <tr valign="baseline">
      <td align="right">&nbsp;</td>
      <td><input type="submit" name="cmdUpd" value="Add record">      &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      <a href="view_hra_percentage.php" ><input name="cmdCancel" type="button"  value="Back to View Records"></a>
</td>
    </tr>
  </table>
</form>


</table>

</td></tr></table>
</td></tr></table>
