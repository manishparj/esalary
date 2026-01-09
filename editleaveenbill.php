<!doctype html>
<html>
    <head>
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<div class="pricesection">
        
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

//$id=$_GET["id"];

if(isset($_POST['submitbtn']))
{

$emp_code			= explode('[',$_POST['emp_name'], 2)[1]; 
$emp_name			= explode('[',$_POST['emp_name'], -1)[0];
$bp					=$_POST['bp'];
$npa				=$_POST['npa'];
$subtotal			=$_POST['subtotal'];
$da					=$_POST['da'];
$total				=$_POST['total'];
$dtfrom				=$_POST['dtfrom'];
$dtto				=$_POST['dtto'];
$leave_duration		=$_POST['leave_duration'];
$camount			=$_POST['camount'];
$sandate			=$_POST['sandate'];
$remarks			=$_POST['remarks'];	
$query = "update leaveenbill set 

bp				='$bp', 
npa				='$npa', 
subtotal		='$subtotal', 
da				='$da', 
total			='$total', 
dtfrom			='$dtfrom',
dtto			='$dtto', 
leave_duration	='$leave_duration', 
camount			='$camount', 
sandate			='$sandate', 
remarks 		='$remarks'
where id = ".$_GET["id"];
								
if($conn->query($query))
{
	//echo "Sucessfully submitted";
	echo "<script>  window.location.href = 'leaveenbill.php'; </script>";
	//header("Location: leaveenbill.php");

}
else
{
//echo "<script>  window.location.href = 'leaveenbill.php'; </script>";
echo $query. "<hr>";
}
}

$sqledit= "select * from leaveenbill where id = '" .$_GET["id"]. "'";
$resultedit=mysqli_query($conn,$sqledit);
while($rowedit=$resultedit->fetch_assoc())
{
?>




<form method = 'POST'> 
<div id = "divleft" class="divleft" <?php if($id!='') { ?> style="display:none;margin-bottom:5px; padding:5px;" <?php } ?>>
<table border="1">
<tr><th style="background:#990000; color:#FFFFFF; text-align:center;margin-bottom:5px; padding:5px;	" colspan="5">Edit(Leave Enchashment)</th></tr>

<tr>



<?php
/*
$sql= "select * from employee_details where emp_code>0";
$result=mysqli_query($conn,$sql);
$cnt=1;
while($row=$result->fetch_assoc())
{
		echo "<option value = '".$row['employee_name']." [".$row['emp_code']. "' >" .$cnt++.". ".$row['employee_name']." [".$row['emp_code']. "]</option>";
}
*/

?>
<tr><td class = 'td1'>Employee Name : </td><td> <label 	name = 'emp_name'><?php echo $rowedit['emp_name'] ?></label></td></tr>
   <div id='result'></div>
</select>


<tr>
<td> 
<input type = 'hidden' name = 'feetype' id = 'feetype' required readonly value='Leave Enchashment' >
</td>
<input type="hidden" id = 'bp3' style="width:100%;">

<tr style="border:1px color:solid black">
<td class = 'td1'>Basic Pay</td>
<td class = 'td1'>NPA</td>
<td class = 'td1'>Sub Total</td>
<td class = 'td1'>D.A. </td>
<td class = 'td1'>TOTAL </td>
</tr>

<tr>
<td> <input type = 'text' name = 'bp' id = 'bp' readonly value = '<?php echo $rowedit['bp']?>'></td>
<td>  <input type = 'text' name = 'npa' id = 'npa' readonly onkeyup="subtot()" onchange="subtot()" value = '<?php echo $rowedit['npa']?>'></td>
<td> <input type = 'text' name = 'subtotal' id = 'subtotal' readonly onkeyup	 = "netamount();" value = '<?php echo $rowedit['subtotal']?>'> </td>
<td> <input type = 'text' name = 'da' id = 'da' readonly onkeyup = "netamount();" value = '<?php echo $rowedit['da']?>'> </td>
<td> <input type = 'text' name = 'total' id = 'total' readonly onkeyup = "netamount();" value = '<?php echo $rowedit['total']?>'> </td>
</tr>


</table>
<table>
<tr><td class = 'td1'>Leave Durationn : </td><td> <input type = 'number' name = 'leave_duration' id = 'leave_duration' onkeyup='calamount()' value = '<?php echo $rowedit['leave_duration']?>'> </td></tr>
<tr><td class = 'td1'>Calculated Amount : </td><td> <input type = 'text' name = 'camount' id = 'camount' value = '<?php echo $rowedit['camount']?>'> </td></tr>
<tr><td class = 'td1'>Date of Sanction : </td><td><input type = 'Date' name = 'sandate'  required value = '<?php echo $rowedit['sandate']?>'>  </td></tr>
<tr><td class = 'td1'>Remark : </td><td><input type = 'text' name = 'remarks' value = '<?php echo $rowedit['remarks']?>'> </td></tr>
<input type = 'hidden' name = 'dtfrom' id = 'dtfrom' required onChange=" dt_from();diff();datechk(); calamount()">  </td></tr>
<input type = 'hidden' name = 'dtto' id = 'dtto' required onChange="diff();datechk(); calamount()">  </td></tr>

<tr><td></td><td><input type = 'Submit' name = 'submitbtn' value = 'Submit' class = 'submit'> 
<a href = "leaveenbill.php"><input type = 'button' class = 'reset' value = 'Cancel'></a></td></tr>

</table>
</form>
</div>
<?php } ?>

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
padding:6px 6px 6px 10px;
color:#000000;
margin-top:5px;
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
var total = (feeamount) - (itax + ecess + tde);
document.getElementById("npayment").value=total;
}


/*
$('#emp_name').change(function(){
  //var qty = $('#quantity').val();
  var subtotal = $('#bp').val();
  $("#subtotal").val(subtotal);
});

*/
function subtot()
{
var bp = document.getElementById("bp").value;
var npa = document.getElementById("npa").value;
var subtotal = parseInt(bp) + parseInt(npa);
document.getElementById("subtotal").value=subtotal;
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
	
	


<script>
function showpay(str) {
  var xhttp;  
  if (str == "00") {
    document.getElementById("txtHint").innerHTML = "";
    return;
  }
  xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
		//document.getElementById("bp3").innerHTML = this.responseText;
	  //document.getElementById("bp3").value = this.responseText;
	  document.getElementById("bp").value = ((this.responseText.substring(this.responseText.indexOf("bp")+2, this.responseText.indexOf("npa"))))
	  document.getElementById("npa").value = ((this.responseText.substring(this.responseText.indexOf("npa")+3, this.responseText.indexOf("da"))))
	  document.getElementById("subtotal").value = ((this.responseText.substring(this.responseText.indexOf("subtot")+6, this.responseText.indexOf("total")+0)))
	  document.getElementById("total").value = ((this.responseText.substring(this.responseText.indexOf("total")+5, this.responseText.indexOf("end")+0)))
	  document.getElementById("da").value = ((this.responseText.substring(this.responseText.indexOf("da")+2, this.responseText.indexOf("subtot"))))
	  document.getElementById("bp3").value = this.responseText
	  //this.responseText;	
	  
    }
  };
 xhttp.open("GET", "getpay.php?q="+(str.substring(str.indexOf("[")+1)), true);
 xhttp.send();
  //alert(str.substring(str.indexOf("[")+1));
  //alert(str.indexOf("[")-1);
  ;
}




function diff()
{
			
//				alert("hi");
	
				var dat1 = document.getElementById('dtfrom').value;
                var date1 = new Date(dat1)
               
                var dat2 = document.getElementById('dtto').value;
                var date2 = new Date(dat2)
             

                var oneDay = 24 * 60 * 60 * 1000; 
                var diffDays = Math.abs((date1.getTime() - date2.getTime()) / (oneDay));
             document.getElementById("leave_duration").value= diffDays+1;
}




function dt_from()
{
document.getElementById ("dtto").value = document.getElementById ("dtfrom").value;
//				alert("hi");
}

function datechk()
{

			var dtfrom = document.getElementById('dtfrom').value;
			document.getElementById('dtto').setAttribute("min",dtfrom);
}

function calamount()
{

			var total = document.getElementById('total').value;
			var leave_duration = document.getElementById('leave_duration').value;
			//alert(leave_duration);
//			document.getElementById('camount').value=(total*leave_duration)/30;
			document.getElementById('camount').value=(total*leave_duration)/(30);
}

</script>






</body>
<html>

