<?php
include 'top.php';
include 'connections/mysqlconn.php';
if ($_SESSION['uid']=='')
{
?>
<script>  window.location.href = "login.php"; </script>
<?php } 

$no_of_fields=2;
$dbname = "section";
$dbase = array
  (
		 // array("toa_id","type of advance",11,"n"),  //0
		  array("section_short_name","Section Short Form",20,"c"),  //1
		   array("section_full_name","Section Full Form",20,"c"),
		  array("del1","Delete advance",2,"n") 
  );

if (isset($_GET["search"]))    
$search=$_GET["search"];
else
$search="";

?>

		<style type="text/css">
			table{
				width:100%;
			}
			table, th, td{
				border:solid 1px gray;
			}
		</style>
		<script type="text/javascript" src="https://code.jquery.com/jquery-2.1.3.min.js"></script>
		<script type="text/javascript" src="html-table-search.js"></script>
		<script type="text/javascript">
			$(document).ready(function(){
				$('table.search-table').tableSearch({
					searchText:'Search Table',
					searchPlaceHolder:'Input Value'
				});
			});
		</script>
	
	<br>
		<table class="search-table" width="100%" height="72" border="1" bgcolor="#bedf9e">
			<thead>
				<tr>
					<th>Name</th>
					<th>Gender</th>
					<th>DOB</th>
					<th>Class</th>
					<th>English</th>
					<th>Maths</th>
					<th>Science</th>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td>Allen</td>
					<td>Male</td>
					<td>11 Jan, 1999</td>
					<td>VI</td>
					<td>98</td>
					<td>76</td>
					<td>86</td>
				</tr>
				<tr>
					<td>James Mark</td>
					<td>Male</td>
					<td>30 Aug, 2001</td>
					<td>IV</td>
					<td>70</td>
					<td>79</td>
					<td>89</td>
				</tr>
				<tr>
					<td>Christine Augilera</td>
					<td>Female</td>
					<td>01 Mar, 2003</td>
					<td>II</td>
					<td>90</td>
					<td>75</td>
					<td>80</td>
				</tr>
			</tbody>
		</table>
	</body>
<html>