<?php
include 'top.php';
include 'connections/mysqlconn.php';

if ($_SESSION['uid']=='')
{
?>
<script>  window.location.href = "login.php"; </script>
<?php } 

$no_of_fields=5;
$dbname="pay_level";
$dbase = array
  (
		  array("level","Level",10,"n"),  //0
		  array("pay_index","Pay Index",20,"c"),  //1
		  array("basic_pay","Basic Pay",10,"n"),  //2
		  array("grade_pay","Grade Pay",10,"n"),
          array("pay_band","Pay Band",10,"n")
		  //3
  );

if (isset($_GET["search"]))    
$search=$_GET["search"];
else
$search="";

?>
<script type="text/javascript" src="js/table-script.js"></script>
		<script type="text/javascript" src="js/html-table-search.js"></script>
		<script type="text/javascript">
			$(document).ready(function(){
				$('table.search-table').tableSearch({
					searchText:'Search Table',
					searchPlaceHolder:'Input Value'
				});
			});
		</script>
<table width="100%">
	 <tr ><td>
	 
	 

<a style="text-decoration: none !important; font-size: 14px; color: #000;"  href="add_pay_level.php" ><input type='button'  value='Add Pay Level'></a>
	
	 

<table width="100%" class="search-table" height="72" border="1" bgcolor="#bedf9e">
  <tr bgcolor="#8dc654">
	<?php for ($i=0;$i<$no_of_fields;$i++) { ?>
      	<td ><strong><?php echo $dbase[$i][1]?></strong></td>
	<?php } ?>
	
	<td><strong>Edit Action</strong></td>
	
	 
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
		 
		<td><a style="text-decoration: none !important; font-size: 14px; color: #000;"  href="edit_pay_level.php?paylevel_id=<?php echo $row1['paylevel_id']; ?>" ><input type='button'  value='Edit'></a>
		</td>
		
	  </tr>
<?php
}
?>
</table>

</td></tr></table>
