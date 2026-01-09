<?php 
include 'connections/mysqlconn.php';
$id = $_GET[id];
echo "Value is : " .$id;

echo $querydel = "update leaveenbill set del ='y' where id = '" .$id. "'";
echo $querydel;								

if($conn->query($querydel))
{
	echo "<script>  window.location.href = 'leaveenbill.php'; </script>";
}
else
{
echo $query;
}


?>
