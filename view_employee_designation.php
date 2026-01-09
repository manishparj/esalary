<?php
include 'top.php';
include 'connections/mysqlconn.php';

if ($_SESSION['uid']=='')
{
?>
<script>  window.location.href = "login.php"; </script>
<?php } 

$no_of_fields=6;
$dbname="emp_designation";
$dbase = array
  (
		  //array("designation_id","Designation Id",10,"n"),  //0
		  array("designation_code","Designation Code",15,"n"),  //1
		  array("desig_sdesc","Designation Short Form",10,"c"),  //3
		  array("desig_description","Designation Full Form",20,"c"),  //2
		  array("grade_pay","Grade Pay",20,"c"),
		  array("pay_level","Pay Level",5,"n"),
		  array("cadre","Cadre",15,"c")
		  //array("del1","Delete Designation",2,"n") 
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
	
<a   style="text-decoration: none !important; font-size: 14px; color: #000;" href="add_empolyee_designation.php" ><input type='button'  value='Add Employee Designation'></a>
	
	 
	 

<table width="100%" height="72" border="1" class="search-table" bgcolor="#bedf9e">
  <tr bgcolor="#8dc654">
	<?php for ($i=0;$i<$no_of_fields;$i++) { ?>
      	<td ><strong><?php echo $dbase[$i][1]?></strong></td>
	<?php } ?>
	
	<td><strong>Edit Action</strong></td>
	
	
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
		
		<td><a style="text-decoration: none !important; font-size: 14px; color: #000;"  href="edit_employee_designation.php?designation_id=<?php echo $row1['designation_id']; ?>" ><input type='button'  value='Edit'></a>
		</td>
	
	  </tr>
<?php
}
?>
</table>

</td></tr></table>
