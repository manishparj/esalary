<?php
include 'top.php';
include 'connections/mysqlconn.php';

if($_SESSION['uid']==''){
 echo"<script>window.location='login.php'</script>";
 exit;
}

/* ===== REDIRECT HANDLERS ===== */

if(@$_POST['action']=='view'){
 $m=$_POST['month'];
 $y=$_POST['year'];
 echo"<script>
 window.location='function.php?add=View Salary&salary_month=$m&payyear=$y'
 </script>"; exit;
}

if(@$_POST['action']=='create'){
    $m = $_POST['month'];
    $y = $_POST['year'];
    // Check if creating for next year 1st month
    // if($m == 1 && $y === date('Y')){
    //     // Use NEW METHOD: create_new_salary for new year 1st month
    //     echo "<script>
    //     window.location='function.php?add=Create New Salary&create_salary_month=$m&payyear=$y';
    //     </script>";
    // } else {
        // Normal create salary foe month
        echo "<script>
        window.location='function.php?add=Create Salary&create_salary_month=$m&payyear=$y';
        </script>";
    // }
    exit;
}

/* ===== SETTINGS ===== */

$years=[2022,2023,2024,2025,2026];

$months=[
1=>'January',2=>'February',3=>'March',4=>'April',
5=>'May',6=>'June',7=>'July',8=>'August',
9=>'September',10=>'October',11=>'November',12=>'December'
];

$selectedYear=@$_POST['year'];
$selectedMonth=@$_POST['month'];
$status='';

/* ===== CHECK STATUS ===== */

if($selectedYear && $selectedMonth){

 $table="salary_$selectedYear";
 $chk=mysqli_query($conn,"SHOW TABLES LIKE '$table'");

 if(mysqli_num_rows($chk)){
  $q=mysqli_query($conn,"SELECT 1 FROM $table 
        WHERE payyear='$selectedYear' 
        AND paymonth='$selectedMonth' LIMIT 1");
  $status=mysqli_num_rows($q)?'created':'pending';
 }
 else $status='pending';
}
?>

<html>
<head>
<style>
.button{background:#008cba;color:white;padding:6px 20px;border:none;}
</style>
</head>

<body>

<form method="post">

<table width="500" border="1" align="center" bgcolor="#daffb3">

<tr>
<td>Select Year</td>
<td>
<select name="year" required>
<option value="">--Select--</option>
<?php
foreach($years as $y){
$sel=$selectedYear==$y?'selected':'';
echo"<option $sel>$y</option>";
}
?>
</select>
</td>
</tr>

<tr>
<td>Select Month</td>
<td>
<select name="month" required>
<option value="">--Select--</option>
<?php
foreach($months as $k=>$v){
$sel=$selectedMonth==$k?'selected':'';
echo"<option value='$k' $sel>$v</option>";
}
?>
</select>
</td>
</tr>

<tr>
<td colspan="2" align="center">
<button class="button" name="check">Check Status</button>
</td>
</tr>

<?php if($status){ ?>

<tr>
<td colspan="2" align="center">

<?php if($status=='created'){ ?>
<button class="button" name="action" value="view">
View Salary
</button>

<?php } else if($_SESSION['prevelege1']=='admin'){ ?>

<button class="button" name="action" value="create">
Create Salary
</button>

<?php } else echo"Salary not created yet"; ?>

</td>
</tr>

<?php } ?>

</table>
</form>

</body>
</html>
