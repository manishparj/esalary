<?php
include 'connections/mysqlconn.php';
session_start();
@$sqlquery="select * from institute_list where institute_id='".$_SESSION['institute_id']."'";
@$rss=mysqli_query($conn,$sqlquery);
@$institute=mysqli_fetch_assoc($rss);
@$dbname = "salary_".$_SESSION['tablename']."";
$e_code=$_REQUEST['e_code'];
$paymonth=$_REQUEST['paymonth'];
$payyear=$_REQUEST['payyear'];
$monthName = date("F", mktime(0, 0, 0, $paymonth, 10));
$sqlquery="select * from $dbname where paymonth='$paymonth' and payyear='$payyear' and e_code='$e_code'";
@$rsss=mysqli_query($conn,$sqlquery);
@$rows=mysqli_num_rows($rsss); 
@$salary=mysqli_fetch_assoc($rsss);


$sqlquery="select * from employee_details where emp_code='$e_code'";
@$rsss=mysqli_query($conn,$sqlquery);
@$row=mysqli_fetch_assoc($rsss);

?>
<html>
	<head>
	    <title>Pay Slip, <?php echo $monthName; ?> <?php echo $payyear; ?> </title>
		
		 <script type="text/javascript">     
        function PrintDiv() {    
           var divToPrint = document.getElementById('divToPrint');
           var popupWin = window.open('', '_blank', 'width=300,height=300');
           popupWin.document.open();
           popupWin.document.write('<html><body onload="window.print()">' + divToPrint.innerHTML + '</html>');
            popupWin.document.close();
                }
     </script>
	</head>
	<body>
	<br>
<?php
if($rows>0)
{
?>
	<p align="center" style="padding-left:595px"><button onClick="PrintDiv();">Print Pay Slip</button>&nbsp;<a href="salary_slip.php"><input type="submit" value="Back"></a></p>
<div id="divToPrint">
		<table width="800"  border="0" align="center" >
		<tr> <td width = "800" align="right" colspan="2"><hr width="800"/></td></tr>
			  <tr>	<td width="50" height="10"><img src="pics/icmrlogo.jpg" width="100" height="100" /></td>
			<td width="750" align="center"><b><font size="4" face="Verdana, Arial, Helvetica, sans-serif" color="#660066"><?php echo $institute['institute_full_name']?></font></b><br />
		<font face="Verdana, Arial, Helvetica, sans-serif" size=3 color="#660066"><?php echo $institute['address1']?></font><br>
		<font face="Verdana, Arial, Helvetica, sans-serif" size=3 color="#660066"><strong>Pay Slip - <?php echo $monthName; ?> <?php echo $payyear; ?></strong></font></td>
		  </tr>
		  
		</table> 
			<hr width="800"/>
			
			<TABLE BORDER="0" width="800" align="center">
			<TR>
				<TD width="400"><font color="#660066" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Name: <?php echo $row['employee_name'];?></strong></font></TD>
			   
				<td width="400">  <font color="#660066" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Designation: </strong> <?php echo $row['designation'];?></font></td> 
			</TR>
				<TR>
				
				<td width="400"> <font color="#660066" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Employee Code: </strong>
				<?php echo $row['emp_code'];?>
				</font></td> 
				
				<td width="400"> <font color="#660066" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Pay Level: </strong> <?php echo $row['pay_level'];?></font></td> 		
				</TR>
				<TR>
				
				<td width="400"> <font color="#660066" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong> <?php echo $row['gpf_cpf_name'];?> Acc No: </strong>
				<?php echo $row['gpf_ac_no'];?>
				</font></td> 
				
				<td width="400"> <font color="#660066" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>PAN No.: </strong> <?php echo $row['pannumber'];?></font></td> 		
				</TR>
				<tr>
				<td width="400"> <font color="#660066" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>SB.A/C No.:</strong> <?php echo $row['account_number'];?></font></td>
				<TD width="400"><font color="#660066" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Pay Index:</strong> <?php echo " ". $row['gradepay'];?></font></td> 
				</tr>
				</TR>
				<tr>
				<td width="400"> <font color="#660066" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Bank:</strong> <?php echo $row['bank_name']?></font></td>
				<TD width="400"><font color="#660066" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Present Basic Pay:</strong> <?php echo " ". $row['present_basic_pay'];?></font></TD> 
				</tr>
							<tr>
				<td width="400"> <font color="#660066" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>Address:</strong> <?php echo $row['address'];?></font></td>
				<TD width="400"><font color="#660066" size="2" face="Verdana, Arial, Helvetica, sans-serif"></font></TD> 
				</tr>
			</TABLE>
			
			<table width="800" border="1" cellpadding="3" cellspacing="0" bordercolor="#000000" align="center">
	  <tr>
		<td colspan="2" bgcolor="#FFFFFF"><div align="center"><font color="#000000" size="3" face="Verdana, Arial, Helvetica, sans-serif"><strong>Dues (in Rs.)</strong></font></div></td>
		<td colspan="4"><div align="center"><font color="#000000" size="3" face="Verdana, Arial, Helvetica, sans-serif"><strong>Deductions (in Rs.)</strong></font></div></td>
	  </tr>
	  <tr>
		<td colspan="2" width="33%" valign="top">
		
		<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" bordercolor="#000000">
		<?php
			if(!empty($salary['bp']) and $salary['bp'] !=0)
			{
			?>
			<tr>
			<td width="282" colspan="" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong> BASIC</strong></font> </td>
			<td width="242" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['bp'];?></font></td>
		  </tr>
				
			<?php
				
			}
			else
			{
				
			}
			if(!empty($salary['da']) and $salary['da'] !=0)
			{
			?>
			<tr>
			<td width="282" colspan="" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>DA</strong></font> </td>
			<td width="242" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['da'];?></font></td>
		  </tr>
				
			<?php
				
			}
			else
			{
				
			}
			if(!empty($salary['hra']) and $salary['hra'] !=0)
			{
			?>
			<tr>
			<td width="282" colspan="" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>HRA</strong></font> </td>
			<td width="242" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['hra'];?></font></td>
			</tr>
				
			<?php
				
			}
			else
			{
				
			}
			if(!empty($salary['ta']) and $salary['ta'] !=0)
			{
			?>
			<tr>
			<td width="282" colspan="" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>TA</strong></font> </td>
			<td width="242" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['ta']+ $salary['da_on_ta'];?></font></td>
			</tr>
				
			<?php
				
			}
			else
			{
				
			}
			if(!empty($salary['npa']) and $salary['npa']!=0)
			{
			?>
			<tr>
			<td width="282" colspan="" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>NPA</strong></font> </td>
			<td width="242" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['npa'];?></font></td>
			</tr>
			<?php	
			}
			else
			{
				
			}
			if(!empty($salary['spay']) and $salary['spay'] !=0)
			{
			?>
			<tr>
			<td width="282" colspan="" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>SPL PAY</strong></font> </td>
			<td width="242" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $row['spay'];?></font></td>
			</tr>
				
			<?php
				
			}
			else
			{
				
			}
			if(!empty($salary['dress_allowance']) and $salary['dress_allowance'] !=0)
			{
			?>
			<tr>
			<td width="282" colspan="" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>DRESS ALLOW</strong></font> </td>
			<td width="242" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['dress_allowance'];?></font></td>
			</tr>
				
			<?php
				
			}
			else
			{
				
			}
			if(!empty($salary['CONV_HCAP']) and $salary['CONV_HCAP'] !=0)
			{
			?>
			<tr>
			<td width="282" colspan="" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>CONV HCAP</strong></font> </td>
			<td width="242" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['CONV_HCAP'];?></font></td>
			</tr>
				
			<?php
				
			}
			else
			{
				
			}
			
			if(!empty($salary['dep_allow']) and $salary['dep_allow'] !=0)
			{
			?>
			<tr>
			<td width="282" colspan="" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>DEP ALLOW</strong></font> </td>
			<td width="242" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['dep_allow'];?></font></td>
			</tr>
				
			<?php
				
			}
			else
			{
				
			}
			?>	  
		</table>
		</td>
		<td colspan="4" width="33%">
		<table width="100%" border="0" align="center" cellpadding="0" cellspacing="0" bordercolor="#000000">
			<?php
			if(!empty($salary['subs_gpf']) and $salary['subs_gpf'] !=0)
			{
			?>
			<tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong> GPF SUB </strong></font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['subs_gpf'];?></font></td>
			</tr>
				
			<?php
				
			}
			else
			{
				
			}
			?>
			<?php
			if(!empty($salary['subs_cpf']) and $salary['subs_cpf'] !=0)
			{
			?>
			<tr>
			<?php if($e_code=='542' || $e_code=='684') { ?>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong> GPF SUB </strong></font></td>
			<?php } else { ?>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong> GPF SUB </strong></font></td>
			<?php } ?>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['subs_cpf'];?></font></td>		
			</tr>
				
			<?php	
			}
			else
			{
				
			}
			?>
			
			<?php
			if(!empty($salary['nps']) and $salary['nps'] !=0)
			{
			?>
			<tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong> NPS </strong></font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['nps'];?></font></td>
			</tr>
				
			<?php	
			}
			else
			{
				
			}
			?>
			<?php
			if(!empty($salary['CGHS']) and $salary['CGHS']!=0)
			{
			?>
			<tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>CGHS</strong></font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['CGHS'];?></font></td>
			</tr>
			<?php	
			}
			else
			{
				
			}
			if(!empty($salary['EHS']) and $salary['EHS']!=0)
			{
			?>
			<tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>EHS</strong></font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['EHS'];?></font></td>
			</tr>
			<?php	
			}
			else
			{
				
			}
			if(!empty($salary['EAT']) and $salary['EAT']!=0)
			{
			?>
			<tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>EAT</strong></font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['EAT'];?></font></td>
			</tr>
			<?php	
			}
			else
			{
				
			}
			if(!empty($salary['CGEGIS']) and $salary['CGEGIS']!=0)
			{
			?>
			<tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>CGEIS/GIS</strong></font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['CGEGIS'];?></font></td>
			</tr>
			<?php	
			}
			else
			{
				
			}
			if($salary['GSLI']!=0 and $salary['GSLI']!='')
			{
			?>
			<tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>GSLI </strong></font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['GSLI'];?></font></td>
			</tr>
				
			<?php	
			}
			else
			{
				
			}
			if($salary['income_tax']!=0 and $salary['income_tax']!='')
			{
			?>
			<tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>ITAX</strong></font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['income_tax'];?></font></td>
			</tr>
				
			<?php
				
			}
			else
			{
				
			}
			if(!empty($salary['LFEE']) and $salary['LFEE']!=0)
			{
			?>
			<tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>LFEE</strong></font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['license_fee'];?></font></td>
			</tr>
			<?php	
			}
			else
			{
				
			}
			if(!empty($salary['PA_REC']) and $salary['PA_REC']!=0)
			{
			?>
			<tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>PA_REC</strong></font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['PA_REC'];?></font></td>
			</tr>
			<?php	
			}
			else
			{
				
			}
			
			if(!empty($salary['lic']) and $salary['lic']!=0)
			{
			?>
			<tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>LIC</strong></font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['lic'];?></font></td>
			</tr>
			<?php	
			}
			else
			{
				
			}
					
			if(!empty($salary['edu_cess']) and $salary['edu_cess']!=0)
			{
			?>
			<tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>EDU CESS</strong></font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['edu_cess'];?></font></td>
			</tr>
			<?php	
			}
			else
			{
				
			}	
			if(!empty($salary['hedu_cess']) and $salary['hedu_cess']!=0)
			{
			?>
			<tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>HEDU CESS</strong></font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['hedu_cess'];?></font></td>
			</tr>
			<?php	
			}
			else
			{
				
			}
			if(!empty($salary['icmrempass']) and $salary['icmrempass']!=0)
			{
			?>
			<tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>ICMREMPASS</strong></font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['icmrempass'];?></font></td>
			</tr>
			<?php	
			}
			else
			{
				
			}
			
			
			if(!empty($salary['recovery']) and $salary['recovery']!=0)
			{
			?>
			<tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>MISC DED</strong></font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['recovery'];?></font></td>
			</tr>
			<?php	
			}
			else
			{
				
			}
			?>
			<?php
			if($salary['loan_car'] !='NA')
			{
			?>
			 <tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>CAR&nbsp;<?php echo strtoupper($salary['loan_car']);?></strong>&nbsp;&nbsp; [<?php echo $salary['i_no_car'];?>/<?php echo $salary['total_i_no_car'];?>]</font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['icar_amount'];?></font></td>
			</tr>	
			<?php
				
			}
			else
			{
				
			}
			?>
			
			
			<?php
			if(!empty($salary['loan_gpf']) and $salary['loan_gpf'] !='NA')
			{
			?>
			 <tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>GPF&nbsp;<?php echo strtoupper($salary['loan_gpf']);?></strong>&nbsp;&nbsp; [<?php echo $salary['i_no_gpf'];?>/<?php echo $salary['total_i_no_gpf'];?>]</font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['igpf_amount'];?></font></td>
			</tr>	
			<?php
				
			}
			else
			{
				
			}
			?>
			
			<?php
			if($salary['loan_hba']!='NA')
			{
			?>
			 <tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>HBA&nbsp;<?php echo strtoupper($salary['loan_hba']);?></strong>&nbsp;&nbsp; [<?php echo $salary['i_no_hba'];?>/<?php echo $salary['total_i_no_hba'];?>]</font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['ihba_amount'];?></font></td>
			</tr>	
			<?php
				
			}
			else
			{
				
			}
			?>
			
			
			<?php
			if(!empty($salary['loan_fan']) and $salary['loan_fan'] !='NA')
			{
			?>
			 <tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>FAN&nbsp;<?php echo strtoupper($salary['loan_fan']);?></strong>&nbsp;&nbsp; [<?php echo $salary['i_no_fan'];?>/<?php echo $salary['total_i_no_fan'];?>]</font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['ifan_amount'];?></font></td>
			</tr>	
			<?php
				
			}
			else
			{
				
			}
			?>
			
			<?php
			if(!empty($salary['loan_cycle']) and $salary['loan_cycle'] !='NA')
			{
			?>
			 <tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>CYCLE&nbsp;<?php echo strtoupper($salary['loan_cycle']);?></strong>&nbsp;&nbsp; [<?php echo $salary['i_no_cycle'];?>/<?php echo $salary['total_i_no_cycle'];?>]</font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['icycle_amount'];?></font></td>
			</tr>	
			<?php
				
			}
			else
			{
				
			}
			?>
			
			<?php
			if(!empty($salary['loan_scooter']) and $salary['loan_scooter'] !='NA')
			{
			?>
			 <tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>SCOOT&nbsp;<?php echo strtoupper($salary['loan_scooter']);?></strong>&nbsp;&nbsp; [<?php echo $salary['i_no_scooter'];?>/<?php echo $salary['total_i_no_scooter'];?>]</font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['iscooter_amount'];?></font></td>
			</tr>	
			<?php
				
			}
			else
			{
				
			}
			?>
			
			<?php
			if(!empty($salary['loan_computer']) and $salary['loan_computer'] !='NA')
			{
			?>
			 <tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>COM&nbsp;<?php echo strtoupper($salary['loan_computer']);?></strong>&nbsp;&nbsp; [<?php echo $salary['i_no_computer'];?>/<?php echo $salary['total_i_no_computer'];?>]</font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['icomputer_amount'];?></font></td>
			</tr>	
			<?php
				
			}
			else
			{
				
			}
			?>
			
			<?php
			if(!empty($salary['loan_festival']) and $salary['loan_festival'] !='NA')
			{
			?>
			 <tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>FEST<?php echo strtoupper($salary['loan_festival']);?></strong>&nbsp;&nbsp; [<?php echo $salary['i_no_festival'];?>/<?php echo $salary['total_i_no_festival'];?>]</font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['ifestival_amount'];?></font></td>
			</tr>	
			<?php
				
			}
			else
			{
				
			}
			?>
			
			<?php
			if(!empty($salary['other_ded_amt1']) and $salary['other_ded_amt1']!=0)
			{
			?>
			<tr>
			<td width="318" bordercolor="#CCCCCC"><font color="#000000" size="2" face="Verdana, Arial, Helvetica, sans-serif"><strong>OR</strong></font></td>
			<td width="464" align="right" bordercolor="#CCCCCC"><font size="2" face="Verdana, Arial, Helvetica, sans-serif"><?php echo $salary['other_ded_amt1']+$salary['other_ded_amt2']+$salary['other_ded_amt3']+$salary['other_ded_amt4']+$salary['other_ded_amt5'];?></font></td>
			</tr>
			<?php	
			}
			else
			{
				
			}
			?>
			
		</table>
		</td>
		</tr>
		<tr>
		<td colspan="2" width="33%">
		<table width="100%" border="0" cellspacing="0" cellpadding="0">
	  <tr>
		<td width="55%"><div align="left"><strong><font size="3"><font color="#000000" face="Verdana, Arial, Helvetica, sans-serif">Gross</font> </font></strong></div></td>
		<td width="45%"><div align="right"><strong><font size="3"><font color="#000000"><?php echo "Rs." .$salary['gross_salary'];?></font></font></strong></div></td>
	  </tr>
	</table>
	</td><td colspan="2" width="33%">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
	  <tr>
		<td width="52%"><div align="left"><strong><font size="4"><font color="#00000" face="Verdana, Arial, Helvetica, sans-serif">Deduction</font></font></strong></div></td>
		<td width="48%"><div align="right"><strong><font size="4"><font color="#000000"><?php echo "Rs." .$salary['alldudection'];?></font></font></strong></div></td>
	  </tr>
	</table></td>
	</tr>
	<tr>
	<td colspan="4" width="33%">
	<table width="100%" border="0" cellspacing="0" cellpadding="0">
	  <tr>
		<td width="55%"><div align="left"><strong><font size="3"><font color="#000000" face="Verdana, Arial, Helvetica, sans-serif">Net Salary: <?php echo "Rs." .$salary['net_salary'];?></font></font></strong></div></td>
	  </tr>
	</table>
	</td>
	</tr>
	  </table>
	  </div>
<?php
}
else
{
	echo'<table width="800" height="20" border="1" align="center">
		<tbody><tr>
		<td width="100%" height="20" align="center">No Such Record Found<br><font size="2" face="Arial Black"><a href="salary_slip.php">Back</a></font></td>
		</tr>
		</tbody></table>';
}
?>
	</body>
	
</html>	
