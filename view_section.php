<?php
include 'top.php';
include 'connections/mysqlconn.php';
if ($_SESSION['uid']=='')
{
?>
<script>  window.location.href = "login.php"; </script>
<?php } 

$no_of_fields=3;
$dbname = "section";
$dbase = array
  (
		 // array("toa_id","type of advance",11,"n"),  //0
		  array("section_short_name","Section Short Form",20,"c"),  //1
		   array("section_full_name","Section Full Form",20,"c"),
		    array("division","Division",20,"c"),
		  array("del1","Delete advance",2,"n") 
  );

if (isset($_GET["search"]))    
$search=$_GET["search"];
else
$search="";

?>

<table width="100%">
	 <tr ><td>
	 <?php
	  $sql = "select * from user_prevelege where id='".$_SESSION['prevelege1']."'";
	  $result = mysqli_query($conn,$sql); 
      $row = mysqli_fetch_assoc($result);
     if(strpos($row['user_prevelege'],'Add')!==false)
	 {
	?>
<a style="text-decoration: none !important; font-size: 14px; color: #000;" href="add_section.php" ><input type='button'  value='Add Section'></a>
	<?php
	 }
	 ?>
	 

<table width="100%" height="72" border="1" bgcolor="#bedf9e">
  <tr bgcolor="#8dc654">
	<?php for ($i=0;$i<$no_of_fields;$i++) { ?>
      	<td ><strong><?php echo $dbase[$i][1]?></strong></td>
	<?php } ?>
	 <?php
	if(strpos($row['user_prevelege'],'Edit')!==false)
	 {
	?>
	<td><strong>Edit Action</strong></td>
	
	 <?php
	 }
	 ?>
  </tr>

<?php
$first=0;
$str1=" select * from $dbname where del1=0 ";
	if ($search<>"") {
		if ($first==0) 
		{ $str1.="where (patient_name LIKE '%".$search."%' or patient_id LIKE '%".$search."%') "; $first++; }
		else
		$str1.="and (patient_name LIKE '%".$search."%' or patient_id LIKE '%".$search."%') ";
	}
	
$rs=mysqli_query($conn,$str1);
while($row1=mysqli_fetch_assoc($rs))
{
?>
	  <tr >
		<?php for ($i=0;$i<$no_of_fields;$i++) { ?>
			<td >
			<?php 
				 echo $row1[$dbase[$i][0]];
			?> </td> 
		<?php } ?>
		 <?php
		 if(strpos($row['user_prevelege'],'Edit')!==false)
	 {
		?>
		<td><a style="text-decoration: none !important; font-size: 14px; color: #000;"  href="edit_section.php?section_id=<?php echo $row1['section_id'];?>"><input type='button'  value='Edit'></a>
		</td>
		<?php
	 }
	 ?>
	  </tr>
<?php
}
?>
</table>

</td></tr></table>


