<?php
include 'connections/mysqlconn.php';


/*$dbhost= 'localhost';
$dbuser = 'root';
$dbpass = '';
$dbname = 'salary';
*/
$mysqli = new mysqli("$dbhost", "$dbuser", "$dbpass", "$dbname");
if($mysqli->connect_error) {
  exit('Could not connect');
}
//$emp_code			= explode('[',$_POST['emp_name'], 2)[1]; 

$sql = "SELECT e_name, bp, npa, da, (bp+npa) as bpnpa, (bp+npa+da) as total from salary_2020 WHERE paymonth=3 and payyear=2021 and e_code=?";

$stmt = $mysqli->prepare($sql);
$stmt->bind_param("s", $_GET['q']);
$stmt->execute();
$stmt->store_result();
$stmt->bind_result($e_name, $bp, $npa, $da, $bpnpa, $total);
$stmt->fetch();
$stmt->close();
//echo "bp".$bp."npa".$npa."da".$da;
echo "bp".$bp."npa".$npa."da".$da."subtot".$bpnpa."total".$total."end";
?>