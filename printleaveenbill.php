<h1 style="text-align:center;">LEAVE ENCHASHMENT BILL</h1><br>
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

<table border ='0' style="width:100%; font-size:14px;">
<tr class = 'tr1'>
<th colspan='7' style="border:none; ">



<?php
$tbp=0;
$tnpa=0;
$tsubtotal=0;
$tda=0;
$ttotal=0;

$sqldisp = "select * from leaveenbill where del='n' ";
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
	$tbp=$tbp+$rowdisp["bp"];
	$tnpa		= $tnpa + $rowdisp["npa"];
	$tsubtotal		= $tsubtotal + $rowdisp["subtotal"];
	$tda		= $tda + $rowdisp["da"];
	$ttotal	= $ttotal + $rowdisp["total"];
	
?>





<h2 style="text-align:center;">
<?php echo $rowdisp["leave_duration"]?> days Earned Leave <br>
	in r/o of <?php echo $rowdisp["emp_name"]?></h2>
<h2 style="text-align:center;"><i><?php echo round($rowdisp["bp"])?></i></h2>
<Table border='1' width='100%'>
<tr>
<th></th>
<th>BP</th>
<th>NPA</th>
<th>TOTAL</th>
<th>DA</th>
<th>TOTAL</th>
</tr>
<td>Due</td>
<th class = 'subdisptable'> <?php echo round(($rowdisp["bp"]*$rowdisp["leave_duration"])/30)?></td>
<th class = 'subdisptable'> <?php echo round(($rowdisp["npa"]*$rowdisp["leave_duration"])/30)?></td>
<th class = 'subdisptable'> <?php echo round(($rowdisp["subtotal"]*$rowdisp["leave_duration"])/30)?></td>
<th class = 'subdisptable'> <?php echo round(($rowdisp["da"]*$rowdisp["leave_duration"])/30)?></td>
<th class = 'subdisptable'> <?php echo round(($rowdisp["total"]*$rowdisp["leave_duration"])/30)?></td>
</tr>
<tr>





<tr>
<th  class = 'subdisptable1' >TOTAL</Th>
<th class = 'subdisptable1'> <?php echo round(($tbp*$rowdisp["leave_duration"])/30) ?></th>
<th class = 'subdisptable1'> <?php echo round(($tnpa*$rowdisp["leave_duration"])/30) ?></th>
<th class = 'subdisptable1'> <?php echo round(($tsubtotal*$rowdisp["leave_duration"])/30) ?></th>
<th class = 'subdisptable1'> <?php echo round(($tda*$rowdisp["leave_duration"])/30) ?></th>
<th class = 'subdisptable1'> <?php echo round(($ttotal*$rowdisp["leave_duration"])/30) ?></th>
</tr>
</table>
<h2 style="float:right;">Total Rs. <?php echo (round(($ttotal*$rowdisp["leave_duration"])/30)); ?></h2>

<br><br><br>
<strong style="float:left;font-size:20px;">( <?php echo numToText1(round(($ttotal*$rowdisp["leave_duration"])/30)); ?>)</strong>
<br><br><br><br><br><br><br><br><br>
<strong style="float:right;font-size:20px;">Drawing & Disbursing Officer</strong>


</form>
</div>

<?php 
}
?>

<?php
function numToText1($n)
{
$n1=$n%100;
$n2=($n%1000-$n%100)/100;
$n3=($n%100000-$n%1000)/1000;
$n4=($n%10000000-$n%100000)/100000;
$n5=($n%1000000000-$n%10000000)/10000000;

$s="";
if ($n5>0) $s.=numToText($n5)." Crores ";
if ($n4>0) $s.=numToText($n4)." Lakhs ";
if ($n3>0) $s.=numToText($n3)." Thousand ";
if ($n2>0) $s.=numToText($n2)." Hundred ";
if ($n1>0) $s.=numToText($n1);
$s.=" Only";

return $s;
}

	function numToText($num)
	{
	$ones = array(1 => "One",2 => "Two",3 => "Three",4 => "Four",5 => "Five",6 => "Six",7 => "Seven",8 => "Eight",9 => "Nine",10 => "Ten",11 => "Eleven",12 => "Twelve",13 => "Thirteen",14 => "Fourteen",15 => "Fifteen",16 => "Sixteen",17 => "Seventeen",18 => "Eighteen",19 => "Nineteen",20 => "Twenty",30 => "Thirty",40 => "Forty",50 => "Fifty",60 => "Sixty",70 => "Seventy",80 => "Eighty",90 => "Ninety");
	
	$rettxt="";
	
		if ($num<20)
		$rettxt=$ones[$num];
		else
		{
			$rettxt=$ones[$num-$num%10];
			@$rettxt.=" ".$ones[$num%10];
		}
	
	return $rettxt;
	}

?>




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

