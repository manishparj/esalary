<?php
include 'top.php';
include 'connections/mysqlconn.php';

if ($_SESSION['uid']=='')
{
?>
<script>  window.location.href = "login.php"; </script>
<?php } 

$no_of_fields=1;
$dbname = "bill_category";
$dbase = array
  (
		 // array("emp_group_id","Employee Group Id",11,"n"),  //0
		 array("bill_category","Bill Category",25,"c"),
         array("description","Description",250,"c") 		 //1
		  //array("del1","Delete group",2,"n") 
  );

if (isset($_GET["search"]))    
$search=$_GET["search"];
else
$search="";

?>

<table width="100%">
	 <tr ><td>
	 <?php
	  if($_SESSION['prevelege1']=='admin')
	 {
	?>
	<a  style="text-decoration: none !important; font-size: 14px; color: #000;" href="add_billcategory.php" ><input type='button'  value='Add Bill Category'></a>
	<?php
	 }
	 ?>
	 

<table width="100%" align="center" border="1" bgcolor="#bedf9e">
  <tr bgcolor="#8dc654">
	<?php for ($i=0;$i<$no_of_fields;$i++) { ?>
      	<td ><strong><?php echo $dbase[$i][1]?></strong></td>
	<?php } ?>
	
		 <?php
	 if($_SESSION['prevelege1']=='admin')
	 {
	?>
	<td><strong>Edit Action</strong></td>
	
	 <?php
	 }
	 ?>
  </tr>

<?php
$first=0;
$str1=" select * from $dbname where del1=0";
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
		<td>
		
		<a style="text-decoration: none !important; font-size: 14px; color: #000;" href="edit_billcategory.php?billcat_id=<?php echo $row1['billcat_id']; ?>" ><input type='button'  value='Edit'></a>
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

