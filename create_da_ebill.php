<?php
include 'connections/mysqlconn.php';
include 'top.php';
?>
<?php
if($_SESSION["uid"]=='')
{
?>
<script type="text/javascript">
window.location.href="index.php";
</script>
<?php
}
if(isset($_REQUEST['submit']))
{
	echo'<script>window.location.href="view_da_ebill.php?billcat='.$_GET['billcat'].'&mf=7&mto=7&year=2021"</script>';
}

//SELECT DISTINCT count(ebill_uid) as no_fo_bill, sum(gross_amount) as gross_amount FROM `ebill_2019` where assignment_id='1' and del=0 and egovid!='' and pfms_id!='' and ppa_no!='' and utrno!='' 
?>

<!-- *****************************Basic Table*********************************************************** -->
<table width="100%" height="100%" border="0" align="center" cellpadding="0" cellspacing="0"  bgcolor="#CAE4A7">
<!-- Row for Top Margin -->
<tr bgcolor="#CAE4A7" height="5"><td>&nbsp;&nbsp;</td><td>&nbsp;</td></tr>
<!-- Column for Left Margin -->
<tr valign="top"><td>&nbsp;&nbsp;</td>
<td>

<!---------------------------------------------- Table for Main Content Start ------------------------>
<table align="center" height="100%">
<!---------------------- Table for Main Heading End ------------------------>

<!-- *****************************Main Content Start*********************************************************** -->	
<tr><td>
    <form name="ebill" action="create_da_ebill.php" method="GET">
	<table style="margin-bottom:500px;" width="100%" border="1" align="center" cellspacing="0" cellpadding="2">
	
		<tr>
		<td align="left" style="padding:3px;"><strong>Select Bill Category</strong></td>
		<td align="left" style="padding:3px;">
		<select name="billcat" id="billcat"> 
		<option value="14">14</option>
		<option value="15">15</option>
		<option value="16">16</option>
		<option value="17">17</option>
		<option value="22">22</option>
		<option value="23">23</option>
		<option value="24">24</option>
		<option value="25">25</option>	
		<option value="26">26</option>
		</select></td>
		<td><input type="submit" value="submit" name="submit"></td>
	</form>
		
		</tr>
		
	</table>
	
	
	
	

	</td></tr>
	
	
	
	
	
	
<!-- *****************************Main Content End*********************************************************** -->


<!-- *****************************Bottom Content Start*********************************************************** -->	
<tr><td>
	<table width="100%">
<tr valign="bottom"bgcolor="#669933" height="22"><td align="center"  width="100%"><span class="style10">
  <strong>Contact Us : eGovernance Cell (O/o Sr. DDG-A) Intercom - 307</strong> 
</span></td>
</tr>
	</table>
</td></tr>
<!-- *****************************Bottom Content End*********************************************************** -->



</table>
<!-- *****************************Main Content End*********************************************************** -->	
  
  
<!-- All Table End-->
</td></tr></table>