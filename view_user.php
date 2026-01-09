<?php
include 'top.php';
include 'connections/mysqlconn.php';
if ($_SESSION['uid']=='')
{
	
?>
<script>  window.location.href = "login.php"; </script>
<?php } 

$no_of_fields=8;
$dbname = "user_table";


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
<a  style="text-decoration: none !important; font-size: 14px; color: #000;" href="add_user.php" ><input type='button'  value='Add User'></a>
	<?php
	 }
	 ?>
	 

<table width="100%" height="72" border="1" bgcolor="#bedf9e">
  <tr bgcolor="#8dc654">
	
      	<td ><strong>Institute Name</strong></td>
		<td ><strong>Username</strong></td>
		<td ><strong>Password</strong></td>
		<td ><strong>Name</strong></td>
		<td ><strong>Email</strong></td>
		<td ><strong>Phone</strong></td>
		<td ><strong>Department Code</strong></td>
		
	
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
	
	$sqlquery="select * from institute_list where institute_id='".$row1['institute_id']."'";
	$rss=mysqli_query($conn,$sqlquery);
    @$institute=mysqli_fetch_assoc($rss);
	
	
	$sqlqueryy="select * from section where section_id='".$row1['section']."'";
	$rsss=mysqli_query($conn,$sqlqueryy);
    @$section=mysqli_fetch_assoc($rsss);
	
	$sqlqueryyy="select * from user_prevelege where id='".$row1['prevelege1']."'";
	$rssss=mysqli_query($conn,$sqlqueryyy);
    @$prevelege=mysqli_fetch_assoc($rssss);
	
?>
	  <tr >
		
			<td><?php echo $institute['institute_name']?></td> 
			<td><?php echo $row1['username']?></td> 
			<td><?php echo $row1['user_password']?></td> 
			<td><?php echo $row1['user_name']?></td> 
			<td><?php echo $row1['email']?></td> 
			<td><?php echo $row1['mobile']?></td> 
			<td><?php echo $row1['dept_code']?></td> 
		<td><?php echo $row1['dept_code']?></td> 			
		
		<td><a style="text-decoration: none !important; font-size: 14px; color: #000;"  href="edit_user.php?uid=<?php echo $row1['uid']; ?>" ><input type='button'  value='Edit'></a>
		</td>
	
	  </tr>
<?php
}
?>
</table>

</td></tr></table>


