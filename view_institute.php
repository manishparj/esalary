<?php
include 'top.php';
include 'connections/mysqlconn.php';
if ($_SESSION['uid']=='')
{
	
?>
<script>  window.location.href = "login.php"; </script>
<?php 
} 

$no_of_fields=8;
$dbname = "institute_list";
$dbase = array
  (
		  array("icode","Institute Code",100,"c"),
		  array("institute_name","Institute Short Name",100,"c"), 
		  array("institute_full_name","Institute Name",100,"c"), 
          array("address1","Address1",100,"c"),		  //1
		  array("address2","Address2",100,"c"),		  //1
		  array("phone","Phone",100,"c"),		  //1
		  array("website","Website",100,"c"),
          array("division","Division",100,"c"),		  //1
		  array("section","Section",100,"c"),
		  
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
<a  style="text-decoration: none !important; font-size: 14px; color: #000;" href="add_institute.php" ><input type='button'  value='Add Institute'></a>
	<?php
	 }
	 ?>
	 

<table width="100%" height="72" border="1" bgcolor="#bedf9e">
  <tr bgcolor="#8dc654">
	<?php for ($i=0;$i<$no_of_fields;$i++) { ?>
      	<td ><strong><?php echo $dbase[$i][1]?></strong></td>
	<?php } ?>
	
	<td><strong>Edit Action</strong></td>
	
	 
  </tr>

<?php
$first=0;
$str1=" select * from $dbname where del1=0 and institute_id='".$_SESSION['institute_id']."'";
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
		if($_SESSION['prevelege1']=='admin')
	 {
		?>
		<td><a style="text-decoration: none !important; font-size: 14px; color: #000;"  href="edit_institute.php?institute_id=<?php echo $row1['institute_id']; ?>" ><input type='button'  value='Edit'></a>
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


