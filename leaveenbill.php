<body onload="hidefunc();">


<?php
//error_reporting(0);
include 'top.php';
include 'connections/mysqlconn.php';
if ($_SESSION['uid']=='')
{	
?>
<script>  window.location.href = "login.php"; </script>
<?php 
} 

$id = $_GET["id"];
//$month = $_GET["month"];
$month = $_GET["mf"];
$year = $_GET["year"];

$yrs = "";
if($_GET["year"]=="")
{	$yrs = date('Y'); } else { $yrs = $_GET["year"]; }

?>

<?php
if(isset($_REQUEST['printbtn']))
{
$month			=$_POST['month'];
$year			=$_POST['year'];
$id				=$_POST['id'];

echo "<script>  window.location.href = 'printtutionbill.php?month=$month&year=$year'; </script>";
}
?>



<?php
if(isset($_REQUEST['submitbtn']))
{
$month			=$_POST['month'];
$year			=$_POST['year'];
$id				=$_POST['id'];
echo "<script>  window.location.href = 'leaveenbill.php?mf=$month&year=$year'; </script>";
}
?>

<form method = 'POST'>

<table border='0'><tr>
<td> Select Month & Year :
<select name = 'month' id = 'month'>
<option Value ='' >Select</option>
<option Value ='1' <?php if($month=='1') { echo 'selected'; } ?>>Jan</option>
<option Value ='2' <?php if($month=='2') { echo 'selected'; } ?>>Feb</option>
<option Value ='3' <?php if($month=='3') { echo 'selected'; } ?>>Mar</option>
<option Value ='4' <?php if($month=='4') { echo 'selected'; } ?>>Apr</option>
<option Value ='5' <?php if($month=='5') { echo 'selected'; } ?>>May</option>
<option Value ='6' <?php if($month=='6') { echo 'selected'; } ?>>Jun</option>
<option Value ='7' <?php if($month=='7') { echo 'selected'; } ?>>Jul</option>
<option Value ='8' <?php if($month=='8') { echo 'selected'; } ?>>Aug</option>
<option Value ='9' <?php if($month=='9') { echo 'selected'; } ?>>Sep</option>
<option Value ='10' <?php if($month=='10') { echo 'selected'; } ?>>Oct</option>
<option Value ='11' <?php if($month=='11') { echo 'selected'; } ?>>Nov</option>
<option Value ='121' <?php if($month=='12') { echo 'selected'; } ?>>Dec</option>
</select>

<select name = 'year' id = 'year'>
<option Value ='2022' <?php if($year=='2022') { echo 'selected'; } ?>>2022</option>
<option Value ='2021' <?php if($year=='2021') { echo 'selected'; } ?>>2021</option>
<option Value ='2020' <?php if($year=='2020') { echo 'selected'; } ?>>2020</option>
</select>

<td><input type='submit' name='submitbtn' value='Submit'> </td>


<td><a href = 'addleaveenbill.php'><input type = 'button' value = 'Add New' ></td>
</form>

<td>
<input type="text" id="myInput" onkeyup="myFunction()" placeholder="Search for names.." title="Type in a name" style="width:100%">
</td>
</tr></table>


<table border ='1' id ='myTable' width='100%'>
<tr style="background-color:gray; color:#ffffff">
<th>SNo.</th>
<th>Employee code</th>
<th>Employee Name</th>
<th>Basic Pay</th>
<th>NPA</th>
<th>Sub. Total</th>
<th>DA</th>
<th>TOTAL</th>
<th>Leave Duration</th>
<th>Sacntioned Date</th>
<th>Amount</th>
<th colspan='3'>Action</th>
</tr>
<?php


$tot=0;

//$sqldisp= "select * from tutionbill where del='n' order by id desc";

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






$resultdisp=mysqli_query($conn,$sqldisp);
$cnt=1;
while($rowdisp=$resultdisp->fetch_assoc())
{
	$tot=$tot+$rowdisp["camount"];
?>
<tr>
<td class = 'subdisptable'> <?php echo $cnt++?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["e_code"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["emp_name"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["bp"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["npa"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["subtotal"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["da"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["total"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["leave_duration"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["sandate"]?></td> 
<td class = 'subdisptable'> <?php echo $rowdisp["camount"]?></td> 
<td class = 'subdisptable'> 

<a href = "editleaveenbill.php?id=<?php echo $rowdisp["id"]?>">Edit</a> </td>
<td><a href = "delleaveenbill.php?id=<?php echo $rowdisp["id"]?>">Delete</a></td> 
<td><a href = "printleaveenbill.php?id=<?php echo $rowdisp["id"]?>">Print</a> </td>


</td>
</tr>
<?php 
}


?>
<tr style="background-color:gray; color:#ffffff"><th colspan='10' >TOTAL</th><th class = 'subdisptable'> <?php echo $tot; ?></td><th colspan='4'></th></tr>
</table>

<hr>
<table><tr>
<td><a href = 'forwarding_letter_view_leaveenbill.php?ded_month=<?php echo $month?>&ded_year=<?php echo $yrs?>'><input type = 'button' value = 'Forwarding letter' ></td>
<td><a href = 'leaveen_bank_schedule.php?ded_month=<?php echo $month?>&ded_year=<?php echo $yrs?>'><input type = 'button' value = 'Bank Schedule' ></td>


</tr>
</table>

</form>
</div>




<script>
function myFunction() {
  var x = document.getElementById("myDIV");
  if (x.style.display === "none") {
    x.style.display = "block";
  } else {
    x.style.display = "none";
  }
}
</script>
	

<style>


select
{
padding:8px 8px 8px 8px;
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




.th1 {
background:#660000;
color:#000000;
background:1px;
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


<script language = 'Javascript'>
function myFunction() {
  var input, filter, table, tr, td, i, txtValue;
  input = document.getElementById("myInput");
  filter = input.value.toUpperCase();
  table = document.getElementById("myTable");
  tr = table.getElementsByTagName("tr");
  for (i = 0; i < tr.length; i++) {
    td = tr[i].getElementsByTagName("td")[2];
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

