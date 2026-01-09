<?php 
include 'connections/mysqlconn.php';
$id = $_GET[id];
echo "Value is : " .$id;

echo $querydel = "update comp_car_adv set del ='y' where id = '" .$id. "'";
echo $querydel;								

if($conn->query($querydel))
{
	echo "<script>  window.location.href = 'comp_car_adv.php'; </script>";
}
else
{
echo $query;
}


?>
