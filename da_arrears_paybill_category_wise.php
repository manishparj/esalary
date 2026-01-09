<?php
include 'top.php';
include 'connections/mysqlconn.php';
@session_start();
$monthfrom=$_REQUEST['mf'];
$monthto=$_REQUEST['mt'];
$year=$_REQUEST['year'];
$billcatt=$_REQUEST['billcat'];
$monthf = date("F", mktime(0, 0, 0, $monthfrom, 10));
$montht = date("F", mktime(0, 0, 0, $monthto, 10));
?>
<html>
	<head>
		
		<script type="text/javascript" src="js/table-script.js"></script>
		<script type="text/javascript">
			$(document).ready(function(){
				$('table.search-table').tableSearch({
					searchText:'Search Table',
					searchPlaceHolder:'Input Value'
				});
			});
		</script>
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

<p style="text-align:center">
<strong>Bill Category</strong>
<select onchange="location = this.options[this.selectedIndex].value;" name="billcat" id="billcat">
	<option selected disabled>Select Bill Category</option>
	<?php
	$sqlquery="select * from bill_category where del1='0' and bill_category in ('14','15','16','17','22','24','25','26')";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);

	while(@$billcat=mysqli_fetch_assoc($rsss))
	{
		if($_GET['billcat']==$billcat['bill_category'])
		{
			$sel='selected';
		}
		else
		{
			$sel='';
		}
echo'<option value="da_arrears_paybill_category_wise.php?mf='.$monthfrom.'&mt='.$monthto.'&billcat='.$billcat['bill_category'].'&year='.$year.'" '.$sel.'>'.$billcat['bill_category'].'</option>';
	}
	?>
	
	
</select>
</p>	
<p style="text-align:center">
<button  onclick="PrintDiv();">Print DA Arrears</button>
<a style="text-decoration: none !important; font-size: 14px; color: #000;" href="da_arrears_paybill.php"><input type="button" name="edit" value="Back"/></a>


</p>
<

<div id="divToPrint">
	<br>
	<?php
    $sql2="select DISTINCT(emp_code) from da_arrears where billcat='".$billcatt."' and monthf  between '".$monthfrom."' and '".$monthto."' and year='".$year."'  GROUP by emp_code order by emp_code asc";
	@$rss2=mysqli_query($conn,$sql2);
	$tot_da=0;
	while($row2=mysqli_fetch_assoc($rss2))
			{
	$sql1="select * from employee_details where emp_code='".$row2['emp_code']."' order by emp_code asc";
	
	@$rssss=mysqli_query($conn,$sql1);
	$row1=mysqli_fetch_assoc($rssss)
	?>						
	
		<table align="center" width="700" height="60" border="1" bgcolor="#bedf9e">
		<thead bgcolor="#8dc654">
		<tr>
				<td align="center" colspan="25"><strong>Emp Code:(<?php echo $row1['emp_code'] ;?>) <?php echo $row1['employee_name'] ;?>, <?php echo $row1['designation'] ;?> : DA Arrears <?php echo $monthf?> <?php echo $year?> To <?php echo $montht?> <?php echo $year?>
				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Bill Category <?php echo $_GET['billcat']?> </td>
					
				</tr>
		</thead>
			<thead bgcolor="#8dc654">
				<tr>
					<th>Month</th>
					<th>Basic Pay</th>
					<th>NPA</th>
					<th>DA Due</th>
					<th>DA Drawn</th>
					<th>DA Arrears</th>
					<th>TA Due</th>
					<th>TA Drawn</th>
					<th>TA Arrears</th>
					<th>HTA Due</th>
					<th>HTA Drawn</th>
					<th>HTA Arrears</th>
				    
					
					
					<th>NPS Emp Share</th>
					
					<th>Total Arrears</th>
					<th>Emp.Tier 1</th>
					<th>Itax</th>
					<th>Educess</th>
					<th>Heduces</th>
					<th>GPF SUB</th>
					<th>CPF SUB</th>
					
					
					
					<th>NPS Emp Share</th>
					
					<th>Total Ded</th>
					<th>Net Payable</th>
					<th>Action</th>
				</tr>
			</thead>
			<tbody>
				<?php
				
						$daarrears='';
						$da_drawn='';
						$da_due='';
						$taarrears='';
						$ta_drawn='';
						$ta_due='';
						$htaarrears='';
						$hta_drawn='';
						$hta_due='';
						$totalarrears='';
						$icmrempass='';
						$itax='';
						$educess='';
						$heducess='';
						$gpf_sub='';
						$cpf_sub='';
						$nps='';
						$nps_tier='';
						$emp_nps_share='';
						$emp_nps_ded='';
						
						
$sql="select * from da_arrears where monthf  between '".$monthfrom."' and '".$monthto."' and year='".$year."' and billcat='".$billcatt."' and emp_code='".$row1['emp_code']."' order by emp_code asc, monthf";
	@$rss=mysqli_query($conn,$sql);
	$totalaaa=0;
							while($arrears=mysqli_fetch_assoc($rss))
							{

								@$daarrears+=$arrears['da_diffrance'];
								@$da_drawn+=$arrears['da_drawn_old'];
								@$da_due+=$arrears['da_due_new'];
								@$taarrears+=$arrears['ta_diffrance'];
								@$ta_drawn+=$arrears['drawn_ta'];
								@$ta_due+=$arrears['due_ta'];
								@$htaarrears+=$arrears['hta_diffrance'];
								@$hta_drawn+=$arrears['drawn_hta'];
								@$hta_due+=$arrears['due_hta'];
								@$nps+=$arrears['nps'];
								//@$nps_tier+=$arrears['nps_tier'];
								@$itax+=$arrears['income_tax'];
								@$educess+=$arrears['educess'];
								@$heducess+=$arrears['heducess'];
								@$gpf_sub+=$arrears['gpf_sub'];
								@$cpf_sub+=$arrears['cpf_sub'];
								
								@$emp_nps=$arrears['emp_nps'];
								@$emp_nps_ded+=$arrears['emp_nps_share'];
								//@$emp_nps_share=$arrears['emp_nps_ded'];
								@$emp_nps_share+=$arrears['emp_nps_share'];
								@$emp_nps_share_ded=$arrears['emp_nps_share_ded'];
								
								
								@$monthName = date("F", mktime(0, 0, 0, $arrears['monthf'], 10));
							 if(@$arrears['da_due_new']!='0')
							 {
								 // @$da_arrears = $arrears['ta_diffrance']+$arrears['da_diffrance']+$arrears['hta_diffrance'];
								   @$da_arrears = $arrears['ta_diffrance']+$arrears['da_diffrance']+$arrears['hta_diffrance']+$arrears['emp_nps_share'];
								 
								  @$totalarrears += $arrears['ta_diffrance']+$arrears['da_diffrance']+$arrears['hta_diffrance'];
								 
								 //@$totalded= $arrears['nps']+$arrears['income_tax']+$arrears['educess']+$arrears['heducess']+$arrears['gpf_sub']+$arrears['cpf_sub'];
								 
								 @$totalded= $arrears['nps']+$arrears['income_tax']+$arrears['educess']+$arrears['heducess']+$arrears['gpf_sub']+$arrears['cpf_sub']+$arrears['emp_nps_share_ded'];

								 @$netarrear= $da_arrears - $totalded;
						?>	
						<tr>
							<td><?php echo $monthName ;?>&nbsp;<?php echo $arrears['year'];?></td>
							<td align="right"><?php echo round($arrears['bp']) ;?></td>
							<td align="right"><?php echo round($arrears['npa']);?></td>
							<td align="right"><?php echo round($arrears['da_due_new']) ;?></td> 
							<td align="right"><?php echo round($arrears['da_drawn_old'] );?></td>
							<td align="right"><?php echo round($arrears['da_diffrance']) ;?></td>
							<td align="right"><?php echo round($arrears['due_ta'] );?></td> 
							<td align="right"><?php echo round($arrears['drawn_ta']) ;?></td>
							<td align="right"><?php echo round($arrears['ta_diffrance']) ;?></td>
							<td align="right"><?php echo round($arrears['due_hta']) ;?></td> 
							<td align="right"><?php echo round($arrears['drawn_hta']) ;?></td>
							<td align="right"><?php echo round($arrears['hta_diffrance']) ;?></td>
							<td align="right"><?php echo round($arrears['emp_nps_share']) ;?></td>
					
							<td align="right"><?php echo round($da_arrears) ;?></td>
							
							<td align="right"><?php echo round($arrears['nps'] ) ;?></td>
							<td align="right"><?php echo round($arrears['income_tax']) ;?></td>
							<td align="right"><?php echo round($arrears['educess']) ;?></td>
							<td align="right"><?php echo round($arrears['heducess'] );?></td>
							<td align="right"><?php echo round($arrears['gpf_sub']) ;?></td>
							<td align="right"><?php echo round($arrears['cpf_sub']) ;?></td>
							
							<td align="right"><?php echo round($arrears['emp_nps_share_ded']) ;?></td>
							<td align="right"><?php echo round($totalded) ;?></td>
							<td align="right"><?php echo round($netarrear) ;?></td>
							<td align="right">
							<a style="text-decoration: none !important; font-size: 14px; color: #000;" href="update_da_arrears.php?rid=<?php echo $arrears['arrears_id']; ?>"><input type="button" name="edit" value="Update">
							
							<a style="text-decoration: none !important; font-size: 14px; color: #000;" href="add_da_arrears.php?rid=<?php echo $arrears['arrears_id']; ?>&monthf=<?php echo $arrears['monthfrom']; ?>&year=<?php echo $arrears['year']; ?>&emp_code=<?php echo $arrears['emp_code']; ?>"><input type="button" name="edit" value="Copy">
							
							
							</a>
							</td>
						</tr>
					<?php
							 } 
							 $totalaaa=$totalaaa + round($da_arrears);
							 
							}
							if($row1['gpf_cpf_name']=='NPS')
							{
								$npss=$nps;
								$npss_tier=$nps_tier;
							}
							else
							{
								$npss=0;
							}
							
								 
							@$totalarrears=$daarrears+$taarrears+$htaarrears+$emp_nps_share;
							
							@$total_ded=$nps+$itax+$educess+$heducess+$gpf_sub+$cpf_sub+$emp_nps_ded; //Revised on 26.10.2021
							
							//@$total_ded=$npss+$itax+$educess+$heducess+$gpf_sub+$cpf_sub+$emp_nps_share_ded;
							/*print_r($npss);echo'</br>';
							print_r($itax);echo'</br>';
							print_r($educess);echo'</br>';
							print_r($heducess);echo'</br>';
							print_r($gpf_sub);echo'</br>';
							print_r($cpf_sub);echo'</br>';
							print_r($emp_nps_share_ded);*/
						    @$netpayable = $totalarrears - $total_ded;
							echo'<tr><td align="right" colspan="3"><strong>Total</strong></td>
							<td align="right"><strong>'.round($da_due).'</strong></td>
							<td align="right"><strong>'.round($da_drawn).'</strong></td>
							<td align="right"><strong>'.round($daarrears).'</strong></td>
							<td align="right"><strong>'.round($ta_due).'</strong></td>
							<td align="right"><strong>'.round($ta_drawn).'</strong></td>
							<td align="right"><strong>'.round($taarrears).'</strong></td> 
							<td align="right"><strong>'.round($hta_due).'</strong></td>
							<td align="right"><strong>'.round($hta_drawn).'</strong></td>
							<td align="right"><strong>'.round(@$htaarrears).'</strong></td>
							
							
							<td align="right"><strong>'.round($emp_nps_share).'</strong></td>
							
							<td align="right"><strong>'.round($totalarrears).'</strong></td>
							<td align="right"><strong>'.@$nps.'</strong></td>
							<td align="right"><strong>'.round($itax).'</strong></td>
							<td align="right"><strong>'.round($educess).'</strong></td>
							<td align="right"><strong>'.round($heducess).'</strong></td>
							<td align="right"><strong>'.round($gpf_sub).'</strong></td>
							<td align="right"><strong>'.round($cpf_sub).'</strong></td>
							<td align="right"><strong>'.round($emp_nps_ded).'</strong></td>
								
							
							<td align="right"><strong>'.round($total_ded).'</strong></td>
							<td align="right"><strong>'.round($netpayable).'</strong></td></tr>';		
							
					
				
				?>
				
			</tbody>
		</table>
		<br>
							<?php
							$tot_da=$tot_da+ $totalaaa;
							}
							
							 $sqlquery1="select sum(da_diffrance) as da_diff, sum(nps) as avi_nps, sum(ta_diffrance) as ta_diff, sum(hta_diffrance) as hta_diff, sum(emp_nps_share) as emp_nps_share, sum(cpf_sub) as cpf_sub from da_arrears where monthf  between '".$monthfrom."' and '".$monthto."' and year='".$year."' and billcat='".$billcatt."'";
							
							$rsss1=mysqli_query($conn,$sqlquery1);
							@$salary1=mysqli_fetch_assoc($rsss1);
							
							$totaldue = $salary1['da_diff'] +  $salary1['ta_diff'] ;
							?>
							
				<table align="center" width="1150px" height="60" border="0" bgcolor="#bedf9e">
				<thead bgcolor="#8dc654">
		       <tr>
			   
		       <td align="center" colspan="25"><strong>DA Arrears <?php echo $monthf?> <?php echo $year?> To <?php echo $montht?> <?php echo $year?>
				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Bill Category <?php echo $_GET['billcat']?> </strong></td>
					
				</tr>
		       </thead>
			   <thead bgcolor="#8dc654">
				<tr>
					<th style="text-align:left; font-size:20px">Dues</th>
					<th colspan="4" style="text-align:right; font-size:20px"><?php echo $tot_da;?></th>
				</tr>
				<tr>
					<td style="text-align:left"><b>Dearness Allowance<b></td>
					<td colspan="4" style="text-align:right"><b><?php echo round($salary1['da_diff']) ;?></td>
					
				</tr>
				<tr>
					<td style="text-align:left"><b>Transport Allowance</td>
					<td colspan="4" style="text-align:right"><b><?php echo round($salary1['ta_diff']) ;?></td>
					
				</tr>
				<tr>
					<td style="text-align:left"><b>Handicap TA</td>
					<td colspan="4" style="text-align:right"><b><?php echo round($salary1['hta_diff']) ;?></td>	
				</tr>
				
					<tr>
					<td style="text-align:left"><b>NPS Employer Share</td>
					<td colspan="4" style="text-align:right"><b><?php echo round($salary1['emp_nps_share']) ;?></td>	
				</tr>
				
				
				
				<tr>
					<th style="text-align:left; font-size:20px ">Deductions</th>
					<th style="text-align:left; font-size:20px">Insiders</th>
					<th style="text-align:left; font-size:20px">Deputationists</th>
					<th style="text-align:right; font-size:20px">Total</th>
				</tr>
				<tr>
					<td style="text-align:left"><b>Credited to G.P Fund</td>
					<td style="text-align:left"><b>0</td>
					<td style="text-align:left"><b>0</td>
					<td style="text-align:right"><b>0</td>
				</tr>
				<tr>
					<td style="text-align:left"><b>Credited to C.P Fund</td>
					<td style="text-align:left"><b>0</td>
					<td style="text-align:left"><b>0</td>
					<td style="text-align:right"><b>0</td>
				</tr>
				<tr>
					<td style="text-align:left"><b>Income Tax</td>
					<td style="text-align:left"><b>0</td>
					<td style="text-align:left"><b>0</td>
					<td style="text-align:right"><b>0</td>
				</tr>
				<tr>
					<td style="text-align:left"><b>Education Cess</td>
					<td style="text-align:left"><b>0</td>
					<td style="text-align:left"><b>0</td>
					<td style="text-align:right"><b>0</td>
				</tr>
				
				<tr>
					<td style="text-align:left"><b>Higher Education Cess</td>
					<td style="text-align:left"><b>0</td>
					<td style="text-align:left"><b>0</td>
					<td style="text-align:right"><b>0</td>
				</tr>
				
				
				
				
				<tr>
					<td style="text-align:left"><b>Contribution CPF</td>
					<td style="text-align:left"><b><?php echo round($salary1['cpf_sub']) ;?></td>
					<td style="text-align:left"><b>0</td>
					<td style="text-align:right"><b><?php echo round($salary1['cpf_sub']) ;?></td>
				</tr>
				
				
				
				
				<tr>
					<td style="text-align:left"><b>Employee Tier1 Constribution</td>
					<td style="text-align:left"><b><?php echo round($salary1['avi_nps']) ;?></td>
					<td style="text-align:left"><b>0</td>
					<td style="text-align:right"><b><?php echo round($salary1['avi_nps']) ;?></td>
				</tr>
				
				
				<tr>
					<td style="text-align:left"><b>NPS Employer share</td>
					<td style="text-align:left"><b><?php echo round($salary1['emp_nps_share']) ;?></td>
					<td style="text-align:left"><b>0</td>
					<td style="text-align:right"><b><?php echo round($salary1['emp_nps_share']) ;?></td>
				</tr>
				
				
				
				
				
				<tr><td colspan="6">&nbsp;</td><tr>
				<tr><td colspan="6">&nbsp;</td><tr>
				<tr>
					<td style="text-align:left"><b>Total Dues</td>
					<td colspan="5" style="text-align:right"><b><?php echo $tot_da ;?></td>
			     </tr>
				 <tr>
					<td style="text-align:left"><b>Total Deduction</td>
					<td colspan="5" style="text-align:right"><b><?php echo round($salary1['avi_nps'])+round($salary1['emp_nps_share'])+round($salary1['cpf_sub']) ;?></td>
			     </tr>
				 
				 
				 
				 <tr>
					<td style="text-align:left"><b>Net Payable</td>
					<td colspan="5" style="text-align:right"><b><?php echo $tot_da - $salary1['avi_nps']-$salary1['emp_nps_share']-$salary1['cpf_sub'] ;?></td>
					<?php
					$_SESSION['tot_da']=$tot_da;
					?>
			     </tr>
			</thead>
		
		
				</table>
				<br>
				<br>
				<br>
				
					<table width="95%" align="center">
	
	<tr>
	<td style="padding-left:3%">
	<br>
	Prepared By :  DA Arrears
	<br>
	Dated: <?php echo date('m-d-Y')?>
	</td>
	</tr>
		<tr>
	<td style="padding-left:3%">
	<br><br>
	Checked By : ..........................................<br><br>
	Section Officer / Division Head
	</td>
	</tr>
	<tr>
	<td style="padding-left:3%">
	<br><br>
	Second Checked By : ..........................................<br><br>
	DDO
	</td>
	</tr>

	</table>

					
		</div>
	</body>
<html>

