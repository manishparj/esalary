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

<table border ='0' style="width:95%; font-size:14px;">
<tr class = 'tr1'>
<th colspan='7' style="border:none; ">
<h2>INDIAN COUNCIL OF MEDICAL RESEARCH<br>
TUTIOB FEE BILL IN R/O GAZETTED STAFF<BR><BR></h2></th>
</tr>
<tr class='subdisptable'>
<th class='subdisptable1' style="text-align:left;" >SNo.</th>
<th class='subdisptable1' style="text-align:left;" >Employee Name</th>
<th class='subdisptable1'>Amount</th>
<th class='subdisptable1'>I. TAX</th>
<th class='subdisptable1'>E CESS</th>
<th class='subdisptable1'>T.De</th>
<th class='subdisptable1'>N. PAYMENT</th>
</tr>


<?php
$tfeeamount=0;
$titax=0;
$tecess=0;
$ttde=0;
$tnpayment=0;

$sqldisp = "select * from tutionbill where del='n' ";
if($id!='')
{
$sqldisp = $sqldisp. " and id = $id";
}

if($month!='')
{
$sqldisp = $sqldisp. " and month(sandate)='" .$month. "'";
}


if($year!='')
{
$sqldisp = $sqldisp. " and year(sandate)='" .$year. "'";
}

$sqldisp = $sqldisp. " order by id desc";

//echo "<hr>" .$sqldisp. "<hr>";

$resultdisp=mysqli_query($conn,$sqldisp);
$cnt=1;
while($rowdisp=$resultdisp->fetch_assoc())
{

	//$npayment=($rowdisp["itax"]+$rowdisp["ecess"]+$rowdisp["tde"]);
	$tfeeamount=$tfeeamount+$rowdisp["feeamount"];
	$titax		= $titax + $rowdisp["itax"];
	$tecess		= $tecess + $rowdisp["ecess"];
	$ttde		= $ttde + $rowdisp["tde"];
	$tnpayment	= $tnpayment + $rowdisp["npayment"];
	
?>
<tr class = 'tr1'>
<td class = 'subdisptable' style="text-align:left;"> <?php echo $cnt++?></td>
<td class = 'subdisptable' style="text-align:left;"> <?php echo $rowdisp["emp_name"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["feeamount"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["itax"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["ecess"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["tde"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["npayment"]?></td>
</tr>
<?php 
}
?>
<tr>
<th  class = 'subdisptable1' colspan='2'>TOTAL</Th>
<th class = 'subdisptable1'> <?php echo $tfeeamount?></th>
<th class = 'subdisptable1'> <?php echo $titax?></th>
<th class = 'subdisptable1'> <?php echo $tecess?></th>
<th class = 'subdisptable1'> <?php echo $ttde?></th>
<th class = 'subdisptable1'> <?php echo $tnpayment?></th>
</tr>
</table>

<BR><BR	>Rs. <?php echo $tnpayment?>/-
<BR><BR><BR><BR><BR><BR>
Drawing & Disbursing Officer


</form>
</div>


<style>
select
{
padding:12px 12px 12px 12px;
font-family:cambria;
margin-top:1px;

}

input
{
padding:6px 10px 6px 10px;
color:#000000;
margin-top:.5px;
width:auto;

}
.div1
{

margin-top:2px;
top:120px;
position:relative;
color:#660000;
float:right;
height:75%;
overflow:scroll;
width:73%;

}

.divleft
{
margin-left:2px;
margin-top:2px;
top:120px;
//position:relative;
color:#660000;
float:left;
height:auto;
width:auto;
height:75%;
border-right:2px solid #000066;

}

.div2
{
margin-left:2px;
margin-top:2px;
top:120px;
position:relative;
color:#660000;
text-align:center;
}

.maindiv
{
margin-left:2px;
text-align:center; 
background:#660000; 
padding:2px 20px 2px 0px; 
color:#FFFFFF; 
font-family:cambria; 
width:99.8%; 
height:auto; 
//position:fixed; 
}




.tr1 {

color:#000000;
background:none;
padding:6px 2px 6px 2px;
font-weight:800;
border-bottom:1px solid black;
}


.td1 {

color:#000000;
background:none;
padding:6px 2px 6px 2px;
font-weight:800;
border-bottom:1px solid black;
}

.subdisptable
{
border-bottom:1px solid black;
text-align:right;
font-weight:200;
font-size:16px;
}


.subdisptable1
{
border-bottom:1px solid black;
text-align:right;
font-size:16px;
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

