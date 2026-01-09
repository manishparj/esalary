<?php
//include 'top.php';
include 'connections/mysqlconn.php';
if ($_SESSION['uid']=='')
{	
?>
<script>  window.location.href = "login.php"; </script>
<?php 
} 
?>


<?php 
/*
if(isset($_POST['deletebtn']))
{
$id					=$_POST['id'];
echo $querydel = "update tutionbill set del ='y' where id = " .$id;
								
if($conn->query($querydel))
{
	echo "Sucessfully submitted";
}
else
{
echo $query;
}
}
*/
?>



<?php 
if(isset($_POST['submitbtn']))
{
$emp_code			= explode('[',$_POST['emp_name'], 2)[1]; 
$emp_name			= explode('[',$_POST['emp_name'], -1)[0];
$feetype			=$_POST['feetype'];
$feeamount			=$_POST['feeamount'];
$itax				=$_POST['itax'];
$ecess				=$_POST['ecess'];
$tde				=$_POST['tde'];
$npayment			=$_POST['npayment'];
$sandate			=$_POST['sandate'];
$remarks			=$_POST['remarks'];	
$query = "insert into tutionbill (e_code, emp_name, feetype, feeamount, itax, ecess, tde, npayment, sandate, remarks) values
								('$emp_code', '$emp_name', '$feetype', '$feeamount', '$itax', '$ecess', '$tde', '$npayment', '$sandate', '$remarks')";
								
if($conn->query($query))
{
	//echo "Sucessfully submitted";
	echo "<script>  window.location.href = 'tutionbill.php'; </script>";
	echo "<script>  window.location.href = 'tutionbill.php'; </script>";
	//header("Location: tutionbill.php");
}
else
{
//echo "<script>  window.location.href = 'tutionbill.php'; </script>";
}


}
?>

<table border = '1'>
<tr>
<td class = 'disptable'>

<form method = 'POST' action = 'tutionbill.php'> 
<table>
<tr><td class = 'td1' colspan='2'><h2>Tution Bill Entry </h2></td></tr>
<tr><td class = 'td1'>Select Employee : </td>
<td>

<select name = 'emp_name' id = 'emp_name' required>
<option value=''>-Select Employee-</option>
<?php

$sql= "select * from employee_details where emp_code>0";
$result=mysqli_query($conn,$sql);
$cnt=1;
$row=mysqli_fetch_assoc($result);
while($row=$result->fetch_assoc())
{
	echo "<option value = '".$row['employee_name']." [".$row['emp_code']. "'>" .$cnt++.". ".$row['employee_name']." [".$row['emp_code']. "]</option>";
}
?>

</select>


<tr><td class = 'td1'>Tution Fee/Leave Enchashment : </td>
<td> 
<select name = 'feetype' id = 'feetype' required>
<option value=''>-Select one-</option>
<option value = 'Tution Fee' >Tution Fee</option>
<option value = 'Leave Enchashment' >Leave Enchashment</option>
</td></tr>


<tr><td class = 'td1'>Amount : </td><td> <input type = 'text' name = 'feeamount' value = '1000'></td></tr>
<tr><td class = 'td1'>Tax : </td><td>  <input type = 'text' name = 'itax' value = '1000'></td></tr>
<tr><td class = 'td1'>E. Cess : </td><td> <input type = 'text' name = 'ecess' value = '1000'> </td></tr>
<tr><td class = 'td1'>T.D. : </td><td> <input type = 'text' name = 'tde' value = '1000'> </td></tr>
<tr><td class = 'td1'>Net : </td><td> <input type = 'text' name = 'npayment' value = '1000'> </td></tr>
<tr><td class = 'td1'>Date of Sanction : </td><td><input type = 'Date' name = 'sandate' value = '1000' required>  </td></tr>
<tr><td class = 'td1'>Remark : </td><td><input type = 'text' name = 'remarks' value = '1000'> </td></tr>
<tr><td></td><td><input type = 'Submit' name = 'submitbtn' value = 'Submit' class = 'submit'>
	<input type = 'reset' name = 'cancel' value = 'Cancel' class = 'reset'></td></tr>
</table>
</form>


</td>
<td class = 'disptable' style="width:70%;">



</td>
</tr></table>




<?php
$sqldisp= "select * from tutionbill order by id desc";
$resultdisp=mysqli_query($conn,$sqldisp);
$cnt=1;
$rowdisp=mysqli_fetch_assoc($resultdisp);
while($rowdisp=$resultdisp->fetch_assoc())
{
?>
<tr>
<td class = 'subdisptable'> <?php echo $rowdisp["e_code"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["emp_name"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["feetype"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["feeamount"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["sandate"]?></td> 
<td class = 'subdisptable'> 
<input type = 'Button' value = 'Edit' name = 'Edit'> | <input type = 'Button' value = 'Delete' name = 'deletebtn'>
</td>
</tr>
<?php 
}
echo "<hr>";
//include('viewtutionbill.php')
?>


<style>
.td1{
text-align: right;
font-size: 14px;
font-face: Courier;
}

input[type=text] {
  width: 100%;
  padding: 6px 2px;
  margin: .5px 0;
  box-sizing: border-box;
}


Select {
  width: 100%;
  padding: 6px 2px;
  margin: .5px 0;
  box-sizing: border-box;
  font-face:cambria;
  font-size:12px;
}

input[type=Date] {
  width:auto;
  padding: 6px 2px;
  margin: .5px 0;
  box-sizing: border-box;
}

.submit
{
  width: 100%;
  padding: 6px 2px;
  margin: 1px 0;
  box-sizing: border-box;
}

.reset
{
  width: 100%;
  padding: 6px 2px;
  margin: 1px 0;
  box-sizing: border-box;
}

.disptable
{
vertical-align: top;
border:1px solid black;
font-face:cambria;
font-size:12px;
}

.subdisptable
{
vertical-align: top;

font-face:cambria;
font-size:14px;

}
</style>
	
</body>
<html>

