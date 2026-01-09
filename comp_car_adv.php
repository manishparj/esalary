 
<body onload="hidefunc();">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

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


$id = $_GET["id"];
//$month = $_GET["month"];
$year = $_GET["year"];
$month = $_GET["mf"];
$year = $_GET["year"];
$yrs = "";
if($_GET["year"]=="")
{	$yrs = date('Y'); } else { $yrs = $_GET["year"]; }
//echo "The value of Yrs is : " .$yrs;



?>

<?php
if(isset($_REQUEST['printbtn']))
{
$month			=$_POST['month'];
$year			=$_POST['year'];
$id				=$_POST['id'];

echo "<script>  window.location.href = 'print_compcar_adv.php?month=$month&year=$year'; </script>";
}
?>



<?php
if(isset($_REQUEST['submitbtn']))
{
$month			=$_POST['month'];
$year			=$_POST['year'];
$id				=$_POST['id'];
echo "<script>  window.location.href = 'comp_car_adv.php?mf=$month&month=$month&year=$year'; </script>";
}
?>

<form method = 'POST'>

<table border='0'>


<tr>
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

<td><input type ="submit" value = 'Print' name = 'printbtn'></a></td>
<td><a href = 'addcompcaradv.php'><input type = 'button' value = 'Add New' ></td>

<td>
<input type="text" id="myInput" onkeyup="myFunction()" placeholder="Search for names.." title="Type in a name" style="width:100%">
</td>
</form>
</table>



<table border ='1' id ='myTable' width='100%'>
<tr>
<th class='th1'>SNo.</th>
<th class='th1'>Employee code</th>
<th class='th1'>Employee Name</th>
<th class='th1'>Advance Type</th>
<th class='th1'>Total Advance</th>
<th class='th1'>No. of Installments</th>
<th class='th1'>Installment Amt</th>
<th class='th1'>Date of Installment Start </th>
<th class='th1'>Remarks </th>
<th colspan='3' class='th1'>Action</th>
<th colspan='3' class='th1'>Installment Details</th>
</tr>
<?php




//$sqldisp= "select * from tutionbill where del='n' order by id desc";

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

//echo $sqldisp;




$resultdisp=mysqli_query($conn,$sqldisp);
$cnt=1;
while($rowdisp=$resultdisp->fetch_assoc())
{
?>
<tr>
<td class = 'subdisptable'> <?php echo $cnt++?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["e_code"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["emp_name"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["advtype"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["totaladv"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["totalinst"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["inst_amount"]?></td>
<td class = 'subdisptable'> <?php echo $rowdisp["startdate"]?></td>


<td class = 'subdisptable'> <?php echo $rowdisp["remarks"]?></td>
<td class = 'subdisptable'> 

<a href = "editcompcaradv.php?id=<?php echo $rowdisp["id"]?>"><i class="fa fa-edit" style="font-size:20px;color:Blue"></i>Edit</a> </td>
<td><a href = "del_comp_car_adv.php?id=<?php echo $rowdisp["id"]?>"><i class="fa fa-trash-o" style="font-size:24px;color:red"></i></a></td> 
<td><a href = "print_compcar_adv.php?id=<?php echo $rowdisp["id"]?>"><i class="fa fa-print" style="font-size:24px;color:Green"></i></a> </td>

<!--
<td><a href = "comp_car_inst.php?emp_code=<?php //echo $rowdisp["e_code"]?>">View</a> </td>
-->

</td>
</tr>
<?php 
}
?>

</table>


<hr>
<table><tr>
<td><a href = 'forwarding_letter_view_compcaradv.php?ded_month=<?php echo $month?>&ded_year=<?php echo $yrs?>'><input type = 'button' value = 'Forwarding letter' ></td>
<td><a href = 'compcaradv_bank_schedule.php?ded_month=<?php echo $month?>&ded_year=<?php echo $yrs?>'><input type = 'button' value = 'Bank Schedule' ></td>
</tr></table>


</form>
</div>


<style>

.tbl1
{
  border-collapse: collapse;
  border: 1px solid black;
}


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
color:White;
background:Blue;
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



</script>
	
	
</body>
<html>

