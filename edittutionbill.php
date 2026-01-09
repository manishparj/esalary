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
$feetype			=$_POST['feetype'];
$feeamount			=$_POST['feeamount'];
$itax				=$_POST['itax'];
$ecess				=$_POST['ecess'];
$tde				=$_POST['tde'];
$npayment			=$_POST['npayment'];
$sandate			=$_POST['sandate'];
$remarks			=$_POST['remarks'];	

echo "New the value of id is : " .$id. "<hr>";

$updatequery = "update  tutionbill set  
feetype 		=	'$feetype', 
feeamount 		=	'$feeamount', 
itax			=	'$itax',
ecess 			=	'$ecess', 	
tde 			=	'$npayment',
npayment		=	'$npayment', 
sandate 		=	'$sandate', 
remarks			=	'$remarks'
where id = '" .$id. "'";
if($conn->query($updatequery))
{
	//echo "Sucessfully submitted";
	echo "<script>  window.location.href = 'tutionbill.php'; </script>";
	//header("Location: tutionbill.php");
}
else
{
//echo "<script>  window.location.href = 'tutionbill.php'; </script>";
}
//echo "<hr>" .$updatequery. "<hr>";
}
$sqledit= "select * from tutionbill where id = '" .$id. "'";
$resultedit=mysqli_query($conn,$sqledit);
while($rowedit=$resultedit->fetch_assoc())
{
?>
<tr>
<td class = 'disptable'>
<form method = 'POST' action = 'tutionbill.php'> 
<table>
<input type = 'hidden' 	name = 'id' value = '<?php echo $id ?>'>
<tr><td class = 'td1'>Employee Name : </td><td> <label 	name = 'emp_name'><?php echo $rowedit['emp_name'] ?></label></td></tr>
<td>
<tr><td class = 'td1'>Tution Fee/Leave Enchashment : </td>
<td> 
<select name = 'feetype' id = 'feetype' required>
<option value = 'Tution Fee' <?php if($rowedit['feetype']=='Tution Fee') { echo "selected"; } ?> >Tution Fee</option>
</td></tr>

<tr><td class = 'td1'>Amount : </td><td> <input type = 'text' 	name = 'feeamount' id = 'feeamount' value = '<?php echo $rowedit['feeamount'] ?>' onkeyup = "netamount();"></td></tr>
<tr><td class = 'td1'>Tax : </td><td>  <input type = 'text' 	name = 'itax' id = 'itax' value = '<?php echo $rowedit['itax'] ?>' onkeyup = "netamount();"></td></tr>
<tr><td class = 'td1'>E. Cess : </td><td> <input type = 'text' 	name = 'ecess' id = 'ecess' value = '<?php echo $rowedit['ecess'] ?>' onkeyup = "netamount();"> </td></tr>
<tr><td class = 'td1'>T.D. : </td><td> <input type = 'text' 	name = 'tde' id = 'tde' value = '<?php echo $rowedit['tde'] ?>' onkeyup = "netamount();" readonly> </td></tr>
<tr><td class = 'td1'>Net : </td><td> <input type = 'text' 		name = 'npayment' id = 'npayment' value = '<?php echo $rowedit['npayment'] ?>' onkeyup = "netamount();"> </td></tr>
<tr><td class = 'td1'>Date of Sanction : </td><td><input type = 'Date' name = 'sandate' id = 'sandate' value = '<?php echo $rowedit['sandate'] ?>' required >  </td></tr>
<tr><td class = 'td1'>Remark : </td><td><input type = 'text' name = 'remarks' id = 'remarks' value = '<?php echo $rowedit['remarks'] ?>'> </td></tr>

<tr><td></td><td>
<input type='hidden' value = '<?php echo $rowedit["id"]?>' name = 'newid' id = 'newid'>
<input type = 'Submit' name = 'updatebtn' value = 'Submit' class = 'submit' onclick="hidefunc();" >
<a href = "tutionbill.php"><input type = 'button' class = 'reset' value = 'Cancel'></a></td>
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

