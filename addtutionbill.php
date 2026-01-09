<!doctype html>
<html>
    <head>
        <title>How to delete file with jQuery AJAX</title>
        
        <script src='jquery-3.2.1.min.js' type='text/javascript'></script>
        <script src='select2/dist/js/select2.min.js' type='text/javascript'></script>

        <link href='select2/dist/css/select2.min.css' rel='stylesheet' type='text/css'>
    </head>
  
<body onload="hidefunc();">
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
   <div id='result'></div>
</select>


<tr><td class = 'td1'>Tution Fee : </td>
<td> 
<select name = 'feetype' id = 'feetype' required>
<option value = 'Tution Fee' >Tution Fee</option>
</td></tr>


<tr><td class = 'td1'>Amount : </td><td> <input type = 'text' name = 'feeamount' id = 'feeamount' onkeyup = "netamount();"></td></tr>
<tr><td class = 'td1'>Tax : </td><td>  <input type = 'text' name = 'itax' id = 'itax' value='0' onkeyup = "netamount();" ></td></tr>
<tr><td class = 'td1'>E. Cess : </td><td> <input type = 'text' name = 'ecess' id = 'ecess' value='0' onkeyup = "netamount();"> </td></tr>
<tr><td class = 'td1'>T.D. : </td><td> <input type = 'text' name = 'tde' id = 'tde' onkeyup = "netamount();" readonly> </td></tr>
<tr><td class = 'td1'>Net : </td><td> <input type = 'text' name = 'npayment' id = 'npayment' onkeyup = "netamount();"> </td></tr>
<tr><td class = 'td1'>Date of Sanction : </td><td><input type = 'Date' name = 'sandate'  required>  </td></tr>
<tr><td class = 'td1'>Remark : </td><td><input type = 'text' name = 'remarks' > </td></tr>

<tr><td></td><td><input type = 'Submit' name = 'submitbtn' value = 'Submit' class = 'submit'> 
<a href = "tutionbill.php"><input type = 'button' class = 'reset' value = 'Cancel'></a></td></tr>

</table>
</form>
</div>

<style>
table {
  border-collapse: collapse;
  border:0px;
}

table, td, th {
  border: 0px solid black;
}

select
{
padding:12px 12px 12px 12px;
font-family:cambria;
margin-top:1px;
font-size:14px;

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

<script>
function myFunction() {
  var x = document.getElementById("myDIV");
  if (x.style.display === "none") {
    x.style.display = "block";
  } else {
    x.style.display = "none";
  }
}


function netamount()
{
  var feeamount = document.getElementById("feeamount").value;
  var itax = document.getElementById("itax").value;
  var ecess = document.getElementById("ecess").value;
  var tde = document.getElementById("tde").value;
  var totald = parseInt(itax) +  parseInt(ecess);
  var total = feeamount - totald;
document.getElementById("tde").value=totald;
document.getElementById("npayment").value=total;
}


function hidefunc() {
  var x = document.getElementById("editdiv");
  x.style.display = "none";
}



function showfunc() {
  var x = document.getElementById("editdiv");
  x.style.display = "block";
}



function hidefunc() {
  var x = document.getElementById("editdiv");
  x.style.display = "none";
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


	<script>
function myFunction() {
  var input, filter, table, tr, td, i, txtValue;
  input = document.getElementById("myInput");
  filter = input.value.toUpperCase();
  table = document.getElementById("myTable");
  tr = table.getElementsByTagName("tr");
  for (i = 0; i < tr.length; i++) {
    td = tr[i].getElementsByTagName("td")[0];
    if (td) {
      txtValue = td.textContent || td.innerText;
      if (txtValue.toUpperCase().indexOf(filter) > -1) {
        tr[i].style.display = "";
      } else {
        tr[i].style.display = "none";
      }
    }       
  }
}
</script>
	
</body>
<html>

