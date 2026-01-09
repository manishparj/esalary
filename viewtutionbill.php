<?php
include 'connections/mysqlconn.php';
?>
<table border = '1'>

<tr><th>Employee code</th><th>Employee Name</th><th>Bill Type</th><th>Bill Amount</th><th>Sacntioned Date</th><th>Action</th></tr>
<?php
$sqldisp= "select * from tutionbill";
$resultdisp=mysqli_query($conn,$sqldisp);
//$rowdisp=mysqli_fetch_assoc($resultdisp);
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

</td>
</tr>
<?php 
}
?>

</table>

</body>
<html>

