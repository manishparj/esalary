<?php
include 'top.php';
include 'connections/mysqlconn.php';
@session_start();
$arrears_id=$_REQUEST['rid'];
$old_da_rate=12;
$new_da_rate=17;
?>
<html>
	<head>
<script>
function chagneda()
{
   var bp =Number(document.getElementById("bp").value);
   var npa =Number(document.getElementById("npa").value);
   var old_da_rate =Number(document.getElementById("old_da_rate").value);
   var new_da_rate =Number(document.getElementById("new_da_rate").value);
   var old_da  =(bp+npa)*old_da_rate/100;
   var new_da  =(bp+npa)*new_da_rate/100;
   
   document.getElementById("old_da").value= Math.round(old_da);
   document.getElementById("new_da").value= Math.round(new_da);
	

}
</script>
	
	</head>
	
	<body>
<br>
	
<p style="text-align:center">
<a style="text-decoration: none !important; font-size: 14px; color: #000;" href="da_arrears_paybill.php"><input type="button" name="edit" value="Back"/></a></p>
	<br>
	<?php
$sql="select * from da_arrears where arrears_id='".$arrears_id."'";
@$res=mysqli_query($conn,$sql);
$result=mysqli_fetch_assoc($res);

$monthff = date("F", mktime(0, 0, 0, $result['monthf'], 10));
$monthf = date("F", mktime(0, 0, 0, $result['monthfrom'], 10));
$montht = date("F", mktime(0, 0, 0, $result['monthto'], 10));

$sql1="select * from employee_details where billcat='".$result['billcat']."' and emp_code='".$result['emp_code']."' and emp_verified=1 order by emp_code asc";
@$rssss=mysqli_query($conn,$sql1);
$row1=mysqli_fetch_assoc($rssss);


if(@$_REQUEST['page']=='1')
{
$bp=$_REQUEST['bp'];
$npa=$_REQUEST['npa'];
$old_da =round(($bp+$npa)*$old_da_rate/100);
$new_da =round(($bp+$npa)*$new_da_rate/100);
$da_diffrance=round(($new_da-$old_da)); 

//-----------------------------TA Arrears -----------------------------//
// $sqlsalary="select * from salary_2019_old where paymonth='".$result['monthfrom']."' and payyear='".$result['year']."' and e_code='".$result['emp_code']."'";
 $sqlsalary="select * from salary_2021 where paymonth='".$result['monthfrom']."' and payyear='".$result['year']."' and e_code='".$result['emp_code']."'";
$rssalary=mysqli_query($conn,$sqlsalary);
$salary=mysqli_fetch_assoc($rssalary);


if($salary['ta']!='0')

					{
							$old_drawn_ta=(($salary['ta']*$old_da_rate)/100);
							echo $drawn_ta=$salary['ta']+$old_drawn_ta;
							
							if($salary['pay_level']>=9)
							{
								
								 @$ta=$salary['ta'];
								@$daonta=(($ta*$new_da_rate)/100);
								 @$due_ta.=round($ta+$daonta);		
							}
							else if($salary['pay_level']>=3 && $salary['pay_level']<=8 || $salary['bp']>24200)
							{
								echo 2;
								@$ta=$salary['ta'];
								@$daonta=(($ta*$new_da_rate)/100);
								@$due_ta.=$ta+$daonta;
							}
							else
							{
								echo 3;
								@$ta=$salary['ta'];
								@$daonta=(($ta*$new_da_rate)/100);
								@$due_ta.=$ta+$daonta;
							}
					
				   $ta_diffrance = round($due_ta) - round($drawn_ta);
					}
					else
					{
						$old_drawn_ta=(($salary['ta']*$old_da_rate)/100);
					    $drawn_ta=$salary['ta']+$old_drawn_ta;
						@$due_ta.='0';
						$ta_diffrance = round($due_ta) - round($drawn_ta);

					}

//-----------------------------NPS-----------------------------//	
$nps='';

if($salary['nps']!='0')
					{
						$nps.= round((($da_diffrance*10)/100));
					}
					else
					{
						$nps.='0';
					}	


@$da_arrears = $ta_diffrance+$da_diffrance;
@$totalded= $nps+$result['income_tax']+$result['educess']+$result['heducess']+$result['gpf_sub']+$result['cpf_sub'];	
@$netarrear= $da_arrears - $totalded;	
}

if(isset($_REQUEST['update']))
{
	
$s="update da_arrears set ";
    $s.="bp='".$_GET['bp']."',";
	$s.="npa='".$_GET['npa']."',";
	$s.="da_due_new='".$_GET['da_due_new']."',";
	$s.="da_drawn_old='".$_GET['da_drawn_old']."',";
	$s.="da_diffrance='".$_GET['da_diffrance']."',";
	$s.="due_ta='".$_GET['due_ta']."',";
	$s.="drawn_ta='".$_GET['drawn_ta']."',";
	$s.="ta_diffrance='".$_GET['ta_diffrance']."',";
	$s.="nps='".$_GET['nps']."'";
	$s.=" where monthf=".$_GET['monthff']." and billcat=".$_GET['billcat']." and year=".$_GET['year']." and emp_code=".$_GET['emp_code']." ";
    $s."</br>";
		
	if(mysqli_query($conn, $s))
	{
		$ss="update da_arrear_calculator set ";
				$ss.="bp='".$_GET['bp']."',";
				$ss.="npa='".$_GET['npa']."',";
				$ss.="da_due_new='".$_GET['da_due_new']."',";
				$ss.="da_drawn_old='".$_GET['da_drawn_old']."',";
				$ss.="da_diffrance='".$_GET['da_diffrance']."',";
				$ss.="due_ta='".$_GET['due_ta']."',";
				$ss.="drawn_ta='".$_GET['drawn_ta']."',";
				$ss.="ta_diffrance='".$_GET['ta_diffrance']."',";
				$ss.="nps='".$_GET['nps']."'";
				$ss.=" where month=".$_GET['monthff']." and billcat=".$_GET['billcat']." and year=".$_GET['year']." and emp_code=".$_GET['emp_code']." ";
				
				mysqli_query($conn, $ss);
				
				
				echo'<script>window.location.href="da_arrears_paybill_category_wise.php?mf='.$_GET['monthf'].'&mt='.$_GET['monthto'].'&billcat='.$_GET['billcat'].'&year='.$_GET['year'].'"</script>';
	}

}

?>						
	
		<table align="center" width="700" height="60" border="1" bgcolor="#bedf9e">

			<tr>
				<td align="center" colspan="5"><strong>Month:</strong>  <?php echo $monthff ;?> </td>
					
				</tr>
		<tr>
				<td align="center" colspan="5"><strong>Emp Code:(<?php echo $row1['emp_code'] ;?>) <?php echo $row1['employee_name'] ;?>, <?php echo $row1['designation'] ;?> : DA Arrears <?php echo $monthf?> <?php echo $result['year']; ?> To <?php echo $montht?> <?php echo $result['year']?>
				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Bill Category <?php echo $result['billcat']; ?> </strong></td>
					
				</tr>
	
				<form name="update_da_arrears" action="update_da_arrears.php" method="GET">
				<input type="hidden" name="rid" value="<?php echo $_GET['rid'];?>">
				<input type="hidden" name="page" value="1">
				<tr>
				

<tr><td>Basic Pay</td><td><input type="text" name="bp"  id="bp" value="<?php if(@$_GET['bp']!='') { echo $_GET['bp']; } else { echo $result['bp']; } ?>"></td>



<tr><th>Month</th><input type="text" name="npa"  id="npa"  value="<?php if(@$_GET['npa']!='') { echo $_GET['npa']; } else { echo $result['npa']; } ?>"></td>
<tr><th>Basic Pay</th>
<input type="text" name="npa"  id="npa"  value="<?php if(@$_GET['bp']!='') { echo $_GET['bp']; } else { echo $result['bp']; } ?>"></td>

<tr><td>NPA</td>
<td><input type="text" name="npa"  id="npa"  value="<?php if(@$_GET['npa']!='') { echo $_GET['npa']; } else { echo $result['npa']; } ?>"></td>

<tr><th>DA Due</th>
<input type="text" name="da_due_new"  id="da_due_new"  value="<?php if(@$_GET['da_due_new']!='') { echo $_GET['da_due_new']; } else { echo $result['da_due_new']; } ?>"></td>

<tr><th>DA Drawn</th>
<input type="text" name="da_drawn_old"  id="da_drawn_old"  value="<?php if(@$_GET['da_drawn_old']!='') { echo $_GET['da_drawn_old']; } else { echo $result['da_drawn_old']; } ?>"></td>

<tr><th>DA Arrears</th>
<input type="text" name="npa"  id="npa"  value="<?php if(@$_GET['da_diffrance']!='') { echo $_GET['da_diffrance']; } else { echo $result['da_diffrance']; } ?>"></td>

<tr><th>TA Due</th>
<input type="text" name="due_ta"  id="due_ta"  value="<?php if(@$_GET['due_ta']!='') { echo $_GET['due_ta']; } else { echo $result['due_ta']; } ?>"></td>

<tr><th>TA Drawn</th>
<input type="text" name="drawn_ta"  id="drawn_ta"  value="<?php if(@$_GET['drawn_ta']!='') { echo $_GET['drawn_ta']; } else { echo $result['drawn_ta']; } ?>"></td>

<tr><th>TA Arrears</th>
<input type="text" name="ta_diffrance"  id="ta_diffrance"  value="<?php if(@$_GET['ta_diffrance']!='') { echo $_GET['ta_diffrance']; } else { echo $result['ta_diffrance']; } ?>"></td>

<tr><th>HTA Due</th>
<input type="text" name="due_hta"  id="due_hta"  value="<?php if(@$_GET['due_hta']!='') { echo $_GET['due_hta']; } else { echo $result['due_hta']; } ?>"></td>

<tr><th>HTA Drawn</th>
<input type="text" name="drawn_hta"  id="drawn_hta"  value="<?php if(@$_GET['drawn_hta']!='') { echo $_GET['drawn_hta']; } else { echo $result['drawn_hta']; } ?>"></td>

<tr><th>HTA Arrears</th>
<input type="text" name="hta_diffrance"  id="hta_diffrance"  value="<?php if(@$_GET['hta_diffrance']!='') { echo $_GET['hta_diffrance']; } else { echo $result['hta_diffrance']; } ?>"></td>

<tr><th>NPS Emp Share</th>
<input type="text" name="emp_nps_share"  id="emp_nps_share"  value="<?php if(@$_GET['emp_nps_share']!='') { echo $_GET['emp_nps_share']; } else { echo $result['emp_nps_share']; } ?>"></td>

<tr><th>Total Arrears</th><input type="text" name="npa"  id="npa"  value="<?php if(@$_GET['npa']!='') { echo $_GET['npa']; } else { echo $result['npa']; } ?>"></td>

<tr><th>Emp.Tier 1</th>
<input type="text" name="npa"  id="npa"  value="<?php if(@$_GET['npa']!='') { echo $_GET['npa']; } else { echo $result['npa']; } ?>"></td>

<tr><th>Itax</th>
<input type="text" name="income_tax"  id="income_tax"  value="<?php if(@$_GET['income_tax']!='') { echo $_GET['income_tax']; } else { echo $result['income_tax']; } ?>"></td>

<tr><th>Educess</th>
<input type="text" name="educess"  id="educess"  value="<?php if(@$_GET['educess']!='') { echo $_GET['educess']; } else { echo $result['educess']; } ?>"></td>

<tr><th>Heduces</th>
<input type="text" name="heducess"  id="heducess"  value="<?php if(@$_GET['heducess']!='') { echo $_GET['heducess']; } else { echo $result['heducess']; } ?>"></td>

<tr><th>GPF SUB</th>
<input type="text" name="gpf_sub"  id="gpf_sub"  value="<?php if(@$_GET['gpf_sub']!='') { echo $_GET['gpf_sub']; } else { echo $result['gpf_sub']; } ?>"></td>

<tr><th>CPF SUB</th>
<input type="text" name="cpf_sub"  id="cpf_sub"  value="<?php if(@$_GET['cpf_sub']!='') { echo $_GET['cpf_sub']; } else { echo $result['cpf_sub']; } ?>"></td>

<tr><th>NPS Emp Share</th>
<input type="text" name="emp_nps_share_ded"  id="emp_nps_share_ded"  value="<?php if(@$_GET['emp_nps_share_ded']!='') { echo $_GET['emp_nps_share_ded']; } else { echo $result['emp_nps_share_ded']; } ?>"></td>

<tr><th>Total Ded</th>
<input type="text" name="npa"  id="npa"  value="<?php if(@$_GET['npa']!='') { echo $_GET['npa']; } else { echo $result['npa']; } ?>"></td>

<tr><th>Net Payable</th>
<input type="text" name="npa"  id="npa"  value="<?php if(@$_GET['npa']!='') { echo $_GET['npa']; } else { echo $result['npa']; } ?>"></td>

							
							
							
				
			

			
				
				</tr>
				<tr>
					<td align="center" colspan="5"><input type="submit" name="submit" value="Submit"></td>
			   </tr>
			   </form>
		
							
		</table>
		<br>
		<?php
		if(@$_REQUEST['page']=='1')
		{
		?>
		<table align="center" width="700" height="60" border="1" bgcolor="#bedf9e">
		<tr>
		<td>Month</td>
		<td>Basic Pay</td>
		<td>NPA</td>
		<td>DA Due</td>
		<td>DA Drawn</td>
		<td>DA Arrears</td>
		<td>TA Due</td>
		<td>TA Drawn</td>
		<td>TA Arrears</td>
		<td>Total Arrears</td>
		<td>Emp-Tier1(NPS) Arrears</td>
		<td>Total Ded</td>
		<td>Net Payable</td>
		<td>Action</td>
		</tr>
		<form name="test" action="update_da_arrears.php" method="GET">
		<tr>
		<td><?php echo $monthff; ?>&nbsp;<?php echo $result['year'];?></td>
		<td><?php echo $_GET['bp']; ?><input type="hidden" name="bp" id="bp" value="<?php echo $_GET['bp']; ?>"></td>
		<td><?php echo $_GET['npa']; ?><input type="hidden" name="npa" id="npa" value="<?php echo $_GET['npa']; ?>"></td>
		<td><?php echo $new_da; ?><input type="hidden" name="da_due_new" id="da_due_new" value="<?php echo $new_da ; ?>"></td>
		<td><?php echo $old_da; ?><input type="hidden" name="da_drawn_old" id="da_drawn_old" value="<?php echo $old_da ; ?>"></td>
		<td><?php echo $da_diffrance; ?><input type="hidden" name="da_diffrance" id="da_diffrance" value="<?php echo $da_diffrance ; ?>"></td>
		<td><?php echo $due_ta; ?><input type="hidden" name="due_ta" id="due_ta" value="<?php echo $due_ta ; ?>"></td>
		<td><?php echo $drawn_ta; ?><input type="hidden" name="drawn_ta" id="drawn_ta" value="<?php echo $drawn_ta ; ?>"></td>
		<td><?php echo $ta_diffrance; ?><input type="hidden" name="ta_diffrance" id="ta_diffrance" value="<?php echo $ta_diffrance ; ?>"></td>
		<td><?php echo $da_arrears; ?><input type="hidden" name="da_arrears" id="da_arrears" value="<?php echo $da_arrears ; ?>"></td>
		<td><?php echo $nps; ?><input type="hidden" name="nps" id="nps" value="<?php echo $nps ; ?>"></td>
		<td><?php echo $totalded; ?><input type="hidden" name="totalded" id="totalded" value="<?php echo $totalded ; ?>"></td>
		<td><?php echo $netarrear; ?><input type="hidden" name="netarrear" id="netarrear" value="<?php echo $netarrear ; ?>"></td>
		<td><input type="submit" name="update" id="update" value="Update"></td>
		<input type="hidden" name="monthf" value="<?php echo $result['monthfrom']; ?>">
		<input type="hidden" name="monthff" value="<?php echo $result['monthf']; ?>">
		
		<input type="hidden" name="monthto" value="<?php echo $result['monthto']; ?>">
		<input type="hidden" name="year" value="<?php echo $result['year']; ?>">
		<input type="hidden" name="rid" value="<?php echo $result['arrears_id']; ?>">
		<input type="hidden" name="billcat" value="<?php echo $result['billcat']; ?>">
		<input type="hidden" name="emp_code" value="<?php echo $result['emp_code']; ?>">
		</tr>
		</form>
	
		</table>
		<?php } ?>
		
		
						
							
		
				


	</body>
<html>

