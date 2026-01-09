<?php
include 'top.php';
include 'connections/mysqlconn.php';
// error_reporting(0);

if ($_SESSION['uid']=='')
{

?>
<script>  window.location.href = "login.php"; </script>
<?php
}


$no_of_fields=8;
$dbname = "employee_details";


if (isset($_GET["search"]))
$search=$_GET["search"];
else
$search="";
//$payyear='2021';
$payyear= date("Y");
@$dbname = "salary_".$_SESSION['tablename']."";
$sql="select DISTINCT paymonth from $dbname where payyear=".$payyear." order by paymonth DESC";
@$rss=mysqli_query($conn,$sql);
@$salary=mysqli_fetch_assoc($rss);
$lastmonth=$salary['paymonth'];
$monthName = date("F", mktime(0, 0, 0, $lastmonth, 10));


if(isset($_POST['verify_all']))
{

	$check = $_POST['case'];
	$s_id = $_POST['s_id'];

	// print_r($s_id);
	// die();

	for ($i=0; $i<sizeof($check); $i++)
	{

	$s="update $dbname set ";
    $s.="verify='1'";
	$s.="where e_code='".$check[$i]."'";
	$s.=" and salary_id=".$s_id[$i];
    $s."</br>";
		if(mysqli_query($conn, $s))
		{
		?>

			<?php
		}
		else
		{
			echo "Some Error";
		}
		}

		?>
		<script>  alert('Status Change Successfully') </script>
		<script>  window.location.href = "edit_salary_verify.php?billcat=999&verified=all"; </script>
		<?php

}


if(isset($_POST['unverify_all']))
{

	$check = $_POST['case'];
	$s_id = $_POST['s_id'];

	// print_r($s_id);
	// die();

	for ($i=0; $i<sizeof($check); $i++)
	{

	$s="update $dbname set ";
    $s.="verify='0'";
	$s.="where e_code='".$check[$i]."'";
	$s.=" and salary_id=".$s_id[$i];
    $s."</br>";
		if(mysqli_query($conn, $s))
		{
		?>

			<?php
		}
		else
		{
			echo "Some Error";
		}
		}

		?>
		<script>  alert('Status Change Successfully') </script>
		<script>  window.location.href = "edit_salary_verify.php?billcat=999&verified=all"; </script>
		<?php

}

?>


<html>
	<head>

		<script type="text/javascript" src="js/table-script.js"></script>
		<script type="text/javascript" src="js/html-table-search.js"></script>
		<script type="text/javascript">
			$(document).ready(function(){
				$('table.search-table').tableSearch({
					searchText:'Search Table',
					searchPlaceHolder:'Input Value'
				});
			});
		</script>
		<script type="text/javascript">
$(function() {
$(".del_testing").click(function(){
var element = $(this);
var del_id = element.attr("id");
var info = 'id=' + del_id;
if(confirm("Are you sure you want to delete this?"))
{
 $.ajax({
   type: "POST",
   url: "delete_product.php",
   data: info,
   success: function(){
 }
});
  $(this).parents(".testing").animate({ backgroundColor: "#003" }, "slow")
  .animate({ opacity: "hide" }, "slow");
 }
return false;
});
});
</script>
<SCRIPT language="javascript">
$(function(){

	// add multiple select / deselect functionality
	$("#selectall").click(function () {
		  $('.case').attr('checked', this.checked);
	});

	// if all checkbox are selected, check the selectall checkbox
	// and viceversa
	$(".case").click(function(){

		if($(".case").length == $(".case:checked").length) {
			$("#selectall").attr("checked", "checked");
		} else {
			$("#selectall").removeAttr("checked");
		}

	});
});
</SCRIPT>

	</head>
	<body>


	<form name="insert" action="edit_salary_verify.php" method="post">


		<table width="100%" height="72" border="1" bgcolor="#bedf9e" class="search-table">


		<strong>&nbsp;Pay Year</strong>
<select  name="salary_year" id="salary_year">

	<?php
	?>
	<option value='<?php echo $payyear; ?>'>&nbsp;<?php echo $payyear; ?></option>
</select>








		<strong>&nbsp;Pay Month</strong>
		<select  name="salary_month" id="salary_month" >

			<?php
			$monthName = date("F", mktime(0, 0, 0, $paymonth, 10));


			$sql="select DISTINCT paymonth from $dbname where payyear=".$payyear." order by paymonth DESC";
			@$rss=mysqli_query($conn,$sql);


			while($row1 = mysqli_fetch_array($rss)){
				$monthName1 = date("F", mktime(0, 0, 0, $row1['paymonth'], 10));
				?>
			<option value='<?php echo $row1['paymonth']; ?>'>&nbsp;<?php echo $monthName1; ?></option>

			<?php

			}
			?>

</select>

&nbsp;&nbsp;&nbsp; <button type="submit" name="submit" class="">Submit</button>











</select></span>




		<?php include('./edit_salary_verify_table.php'); ?>

		</table>
		<div style="margin:20px;text-align:center;">
		<button name="verify_all" id="verify_all" value="verify_all"  class="button button2"><img width="20px" height="20px" src="pics/right.png"  />&nbsp;<strong>Verify All</strong></button>
		<button name="unverify_all" id="unverify_all" value="unverify_all"  class="button button2"><img width="20px" height="20px" src="pics/wrong.png" />&nbsp;<strong>Unverified All</strong></button>

		</div>
		</form>



	</body>
<html>
