<?php
include 'top.php';
include 'connections/mysqlconn.php';
if ($_SESSION['uid']=='')
{
	
?>
<script>  window.location.href = "login.php"; </script>
<?php } 

$no_of_fields=4;
$dbname = "da_table";
$dbase = array
  (
		 
		  array("dt_from","Date Form",100,"c"), 	  //1
		  array("effective_date","Effective Date",100,"c"),		  //1
		  array("da_implement","DA Implement",100,"c"),		  //1
		  array("da_total","DA Total",100,"n"),		  //1
		  
  );

if (isset($_GET["search"]))    
$search=$_GET["search"];
else
$search="";

?>

<table width="100%">
	 <tr ><td>
	 
	
	<a style="text-decoration: none !important; font-size: 14px; color: #000;" href="add_da.php" ><input type='button'  value='Add DA'></a>
	
	 

<table width="100%" height="72" border="1" bgcolor="#bedf9e">
  <tr bgcolor="#8dc654">
	<?php for ($i=0;$i<$no_of_fields;$i++) { ?>
      	<td ><strong><?php echo $dbase[$i][1]?></strong></td>
	<?php } ?>
	
	<td><strong>Edit Action</strong></td>
	
	 
  </tr>

<?php
$first=0;
$str1=" select * from $dbname where del1=0 order by da_id Asc";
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
		
	
		<td><a style="text-decoration: none !important; font-size: 14px; color: #000;"  href="edit_da.php?da_id=<?php echo $row1['da_id']; ?>" ><input type='button'  value='Edit'></a>
		</td>
	
	  </tr>
<?php
}
?>
</table>

</td></tr></table>


