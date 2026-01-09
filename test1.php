 <?php
 $paymonth=10;
 $payyear=2019;
 $billcat=15;
 $max=0;
 echo $txt='http://localhost:81/esalary/test.php?paymonth='.$paymonth.'&payyear='.$payyear.'&billcat='.$billcat.'&maxecode='.$max;
 // Takes raw data from the request
$json = file_get_contents('http://localhost:81/esalary/test.php?paymonth='.$paymonth.'&payyear='.$payyear.'&billcat='.$billcat.'&maxecode='.$max);

// Converts it into a PHP object
 $data = json_decode($json);
 //echo'<pre>';
print_r($data);

$arrlength = count($data);

for($y = 0; $y < $arrlength; $y++) {
    //$data= $cars[$x];
   // echo "<br>";
	foreach($data[$y] as $x => $x_value) {
    echo "Key=" . $x . ", Value=" . $x_value;
	if ($x=='salary_id') echo $max=$x_value;
    echo "<br>";
}
}


$json = file_get_contents('http://localhost:81/esalary/test.php?paymonth='.$paymonth.'&payyear='.$payyear.'&billcat='.$billcat.'&maxecode='.$max);

// Converts it into a PHP object
 $data = json_decode($json);
 //echo'<pre>';
print_r($data);

$arrlength = count($data);

for($y = 0; $y < $arrlength; $y++) {
    //$data= $cars[$x];
   // echo "<br>";
	foreach($data[$y] as $x => $x_value) {
    echo "Key=" . $x . ", Value=" . $x_value;
	if ($x=='salary_id') echo $max=$x_value;
    echo "<br>";
}
}
		
		
		
?>  