<!doctype html>
<html>
    <head>
        <title>How to delete file with jQuery AJAX</title>
        
        <script src='jquery-3.2.1.min.js' type='text/javascript'></script>
        <script src='select2/dist/js/select2.min.js' type='text/javascript'></script>

        <link href='select2/dist/css/select2.min.css' rel='stylesheet' type='text/css'>
    </head>
  
<body>
<?php
error_reporting(0);
include 'top.php';
include 'connections/mysqlconn.php';
if ($_SESSION['uid']=='')
{	
?>
<script>  window.location.href = "login.php"; </script>
<?php 
} 

$id=$_GET["id"];

if(isset($_POST['submitbtn']))
{

$emp_code			= explode('[',$_POST['emp_name'], 2)[1]; 
$emp_name			= explode('[',$_POST['emp_name'], -1)[0];
$advtype			=$_POST['advtype'];
$totaladv			=$_POST['totaladv'];
$totalinst			=$_POST['totalinst'];
$inst_amount		=$_POST['inst_amount'];
$startdate			=$_POST['startdate'];
$remarks			=$_POST['remarks'];

$query = "insert into comp_car_adv (e_code, emp_name, advtype, totaladv, totalinst, inst_amount, startdate, remarks) values
								('$emp_code', '$emp_name', '$advtype', '$totaladv', '$totalinst', '$inst_amount', '$startdate', '$remarks')";

								
if($conn->query($query))
{
	//echo "Sucessfully submitted";
	echo "<script>  window.location.href = 'comp_car_adv.php'; </script>";
	//header("Location: tutionbill.php");

}
else
{
//echo "<script>  window.location.href = 'tutionbill.php'; </script>";
echo $query. "<hr>";
}


}
?>



<form method = 'POST'> 
<div id = "divleft" class="divleft" <?php if($id!='') { ?> style="display:none;" <?php } ?>>
<table style="border:0px solid #003399;" border="0">
<tr><th style="background:#990000; color:#FFFFFF; text-align:center;" colspan="4">Add information</th></tr>



<tr><td class = 'td1'>Select Employee : </td>
<td>

<select name = 'emp_name' id = 'emp_name' required>
<option value=''>-Select Employee-</option>
<?php

$sql= "select * from employee_details where emp_code>0";
$result=mysqli_query($conn,$sql);
$cnt=1;
//$row=mysqli_fetch_assoc($result);
while($row=$result->fetch_assoc())
{
	echo "<option value = '".$row['employee_name']." [".$row['emp_code']. "'>" .$cnt++.". ".$row['employee_name']." [".$row['emp_code']. "]</option>";
}
?>

</select>


<tr><td class = 'td1'>Computer/Car Advance : </td>
<td> 
<select name = 'advtype' id = 'advtype' required>
<option value=''>-Select one-</option>
<option value = 'Computer Advance' >Computer Advance</option>
<option value = 'Car Advance' >Car Advance</option>
</td></tr>


<tr><td class = 'td1'>Total Amt of Advance (Rs.) : </td><td> <input type = 'text' name = 'totaladv' id = 'totaladv' Onkeyup="cntinst();"></td></tr>
<tr><td class = 'td1'>No. of Installement : </td><td>  <input type = 'text' name = 'totalinst'  id = 'totalinst' Onkeyup="cntinst();"></td></tr>
<tr><td class = 'td1'>Installement Amount (Rs.): </td><td> <input type = 'text' name = 'inst_amount' id = 'inst_amount'  > </td></tr>

<tr><td class = 'td1'>Date of Start of Installement : </td><td><input type = 'Date' name = 'startdate'  required>  </td></tr>
<tr><td class = 'td1'>Remark : </td><td><input type = 'text' name = 'remarks' > </td></tr>

<tr><td></td><td><input type = 'Submit' name = 'submitbtn' value = 'Submit' class = 'submit'> 
<a href = "comp_car_adv.php"><input type = 'button' class = 'reset' value = 'Cancel'></a></td></tr>



</table>
</form>
</div>


<Script language = 'Javascript'>
function cntinst()
{
var adv = document.getElementById("totaladv").value;
var inst = document.getElementById("totalinst").value;
var instamt = adv/inst;
document.getElementById("inst_amount").value=instamt.toFixed(1);
}

function cntinst1()
{
alert('hi');
}


</script>



<style>
select
{
padding:12px 12px 12px 12px;
font-family:cambria;
margin-top:1px;
font-size:16px;

}

input
{
padding:6px 10px 6px 10px;
color:#000000;
margin-top:.5px;
width:auto;
font-size:16px;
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
<script>

        $(document).ready(function(){
            
            // Initialize select2
            $("#emp_name").select2();

            // Read selected option
            $('#but_read').click(function(){
                var username = $('#emp_name option:selected').text();
                var userid = $('#emp_name').val();
           
                $('#result').html("id : " + userid + ", name : " + username);
            });
        });
       

</script>	
	
</body>
<html>

