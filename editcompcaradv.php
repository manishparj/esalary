<?php
include 'top.php';
include 'connections/mysqlconn.php';
if ($_SESSION['uid']=='')
{	
?>
<script>  window.location.href = "login.php"; </script>
<?php 
$id=$_GET["id"];
} 



?>


  
<form method = 'POST'>
<div id = "divleft" class="divleft" >
<table style="border:0px solid #003399;" border="0">
<tr><th style="background:#990000; color:#FFFFFF; text-align:center;" colspan="4">Editt information</th></tr>
<?php 

$id=$_GET["id"];
//echo "the value of id is : " .$id. "<hr>";
if(isset($_POST['updatebtn']))
{
$advtype			=$_POST['advtype'];
$totaladv			=$_POST['totaladv'];
$totalinst			=$_POST['totalinst'];
$inst_amount		=$_POST['inst_amount'];
$startdate			=$_POST['startdate'];
$remarks			=$_POST['remarks'];

echo "New the value of id is : " .$id. "<hr>";

$updatequery = "update  comp_car_adv set  
advtype				='$advtype',
totaladv			='$totaladv',
totalinst			='$totalinst',
inst_amount			='$inst_amount',
startdate			='$startdate',
remarks				='$remarks'
where id = '" .$id. "'";
if($conn->query($updatequery))
{
	//echo "Sucessfully submitted";
	echo "<script>  window.location.href = 'comp_car_adv.php'; </script>";
	//header("Location: tutionbill.php");
}
else
{
//echo "<script>  window.location.href = 'tutionbill.php'; </script>";
}
echo "<hr>" .$updatequery. "<hr>";
}
$sqledit= "select * from comp_car_adv where id = '" .$id. "'";
$resultedit=mysqli_query($conn,$sqledit);
while($rowedit=$resultedit->fetch_assoc())
{
?>
<tr>
<td class = 'disptable'>
<form method = 'POST' action = 'comp_car_adv.php'> 
<table>
<tr><td class = 'td1'>Employee Name : </td><td> <label 	name = 'emp_name'><?php echo $rowedit['emp_name'] ?></label></td></tr>
<td>
<tr><td class = 'td1'>Computer/Car Advance : </td>
<td> 
<select name = 'advtype' id = 'advtype' required>
<option value=''>-Select one-</option>
<option value = 'Computer Advance' <?php if($rowedit['advtype']=='Computer Advance') { echo "selected"; } ?> >Computer Advance</option>
<option value = 'Car Advance' <?php if($rowedit['advtype']=='Car Advance') { echo "selected"; } ?> >Car Advance</option>
</td></tr>


<tr><td class = 'td1'>Total Amt of Advance : </td><td> <input type = 'text' 	name = 'totaladv' value = '<?php echo $rowedit['totaladv'] ?>'></td></tr>
<tr><td class = 'td1'>No. of Installement : </td><td>  <input type = 'text' 	name = 'totalinst' value = '<?php echo $rowedit['totalinst'] ?>'></td></tr>

<tr><td class = 'td1'>Installement Amount:  </td><td>  <input type = 'text' 	name = 'inst_amount' value = '<?php echo $rowedit['inst_amount'] ?>'></td></tr>


<tr><td class = 'td1'>Date of Start of Installement : </td><td><input type = 'Date' name = 'startdate' value = '<?php echo $rowedit['startdate'] ?>' required>  </td></tr>
<tr><td class = 'td1'>Remark : </td><td><input type = 'text' name = 'remarks' value = '<?php echo $rowedit['remarks'] ?>'> </td></tr>

<tr><td></td><td>
<input type='hidden' value = '<?php echo $rowedit["id"]?>' name = 'newid' id = 'newid'>
<input type = 'Submit' name = 'updatebtn' value = 'Submit' class = 'submit' onclick="hidefunc();" >
<a href = "comp_car_adv.php"><input type = 'button' class = 'reset' value = 'Cancel'></a></td>
</tr></table>
</form>

<?php
}
?>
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

color:#660000;
float:center;
height:auto;
width:100%;
height:75%;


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



.th1 {
background:#660000;
color:#000000;
background:none;
padding:6px 2px 6px 2px;
font-weight:800;
}

label
{
font-size:12px;
font-weight:500;
}
@media screen and (max-width: 1000px) {
  .ex4 a:not(:first-child) {display: none;}
  .ex4 a.icon {
    float: right;
    display: block;
  }
}

@media screen and (max-width: 1000px) {
  .ex4.responsive {position: relative;}
  .ex4.responsive .icon {
    position: absolute;
    right: 0;
    top: 0;
  }
  .ex4.responsive a {
    float: none;
    display: block;
    text-align: left;
  }
}



</style>

	
	
</body>
<html>

