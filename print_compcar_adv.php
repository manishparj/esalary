<?php
error_reporting(0);
include 'connections/mysqlconn.php';
$id = $_GET["id"];
$month = $_GET["month"];
$year = $_GET["year"];

/*
echo "Id is :" .$id. "<BR>";
echo "month is " .$month. "<br>";
echo "Year is " .$year. "<br>";
*/
?>


<table border ='1' style="width:95%; font-size:14px;">
<tr class = 'tr1'>
<th colspan='7' style="border:none; ">
<h2 style="text-align:center";>INDIAN COUNCIL OF MEDICAL RESEARCH<br>
Computer/Car Advance<BR><BR></h2></th>
</tr>
<tr class='subdisptable'>
<th class='subdisptable1' style="text-align:left;" >SNo.</th>
<th class='subdisptable1' style="text-align:left;" >Employee Name</th>
<th class='subdisptable1'>Advance Type</th>
<th class='subdisptable1'>Total Advance</th>
<th class='subdisptable1'>No. of Installment</th>
<th class='subdisptable1'>Installment Amt</th>
<th class='subdisptable1'>Date of Installment Start</th>
<th class='subdisptable1'>Remarks</th>
</tr>





<?php
$ttotaladv=0;
$tinst_amount=0;
$tecess=0;
$ttde=0;
$tnpayment=0;

$sqldisp = "select * from comp_car_adv where del='n' ";
if($id!='')
{
$sqldisp = $sqldisp. " and id = $id";
}

if($month!='')
{
$sqldisp = $sqldisp. " and month(startdate)='" .$month. "'";
}


if($year!='')
{
$sqldisp = $sqldisp. " and year(startdate)='" .$year. "'";
}

$sqldisp = $sqldisp. " order by id desc";

//echo "<hr>" .$sqldisp. "<hr>";

$resultdisp=mysqli_query($conn,$sqldisp);
$cnt=1;
while($rowdisp=$resultdisp->fetch_assoc())
{
	


	//$npayment=($rowdisp["itax"]+$rowdisp["ecess"]+$rowdisp["tde"]);
	$ttotaladv=$ttotaladv+$rowdisp["totaladv"];
	$tinst_amount		= $tinst_amount + $rowdisp["inst_amount"];
//	$tecess		= $tecess + $rowdisp["ecess"];
//	$ttde		= $ttde + $rowdisp["tde"];
//	$tnpayment	= $tnpayment + $rowdisp["npayment"];

?>
<tr class = 'tr1'>
<td class = 'subdisptable' style="text-align:left;"> <?php echo $cnt++?></td>
<td class = 'subdisptable' style="text-align:left;"> <?php echo $rowdisp["emp_name"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["advtype"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["totaladv"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["totalinst"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["inst_amount"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["startdate"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["remarks"]?></td>
</tr>



<?php 
}
?>
<tr>
<th  class = 'subdisptable1' colspan='3'>TOTAL</Th>
<th class = 'subdisptable1'> <?php echo $ttotaladv?></th>
<th class = 'subdisptable1'> </th>
<th class = 'subdisptable1'> <?php echo $tinst_amount?></th>
<th class = 'subdisptable1'> </th>

<th class = 'subdisptable1'> </th>
</tr>
</table>


<BR><BR><BR><BR><BR><BR>
Drawing & Disbursing Officer


</form>
</div>


<style>
<style>
table {
  width:100%;
}
table, th, td {
  border: 1px solid black;
  border-collapse: collapse;
}
th, td {
  padding: 10px;
  text-align: left;
}

</style>

<script>
function myFunction() {
  var x = document.getElementById("myDIV");
  if (x.style.display === "none") {
    x.style.display = "block";
  } else {
    x.style.display = "none";
  }
}


function hidefunc() {
  var x = document.getElementById("editdiv");
  x.style.display = "none";
}



function showfunc() {
  var x = document.getElementById("editdiv");
  x.style.display = "block";
}

</script>
	
	
</body>
<html>

