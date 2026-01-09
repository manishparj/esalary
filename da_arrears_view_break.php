<?php
include 'top.php';
include 'connections/mysqlconn.php';
$monthfrom=$_REQUEST['mf'];
$monthto=$_REQUEST['mt'];
$year=$_REQUEST['y'];
$billcatt=$_REQUEST['billcat'];
$empcode =$_REQUEST['empcode'];
$monthf = date("F", mktime(0, 0, 0, $monthfrom, 10));

$montht = date("F", mktime(0, 0, 0, $monthto, 10));

$rs=mysqli_query($conn,"select * from employee_details where emp_code=".$empcode);
$row1=mysqli_fetch_assoc($rs);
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
		<script>
		(function($){
	$.fn.tableSearch = function(options){
		if(!$(this).is('table')){
			return;
		}
		var tableObj = $(this),
			searchText = (options.searchText)?options.searchText:'Search: ',
			searchPlaceHolder = (options.searchPlaceHolder)?options.searchPlaceHolder:'',
			divObj = $('<div style="float:left; padding-left:400px">'+searchText+'</div><br /><br />'),
			inputObj = $('<input type="text" placeholder="'+searchPlaceHolder+'" />'),
			caseSensitive = (options.caseSensitive===true)?true:false,
			searchFieldVal = '',
			pattern = '';
		inputObj.off('keyup').on('keyup', function(){
			searchFieldVal = $(this).val();
			pattern = (caseSensitive)?RegExp(searchFieldVal):RegExp(searchFieldVal, 'i');
			tableObj.find('tbody tr').hide().each(function(){
				var currentRow = $(this);
				currentRow.find('td').each(function(){
					if(pattern.test($(this).html())){
						currentRow.show();
						return false;
					}
				});
			});
		});
		tableObj.before(divObj.append(inputObj));
		return tableObj;
	}
}(jQuery));
		</script>
	</head>
	
	<body>
<br>
<p style="text-align:center">
<button  onclick="PrintDiv();">Print DA Arrears</button>
<a style="text-decoration: none !important; font-size: 14px; color: #000;" href="da_arrears_view.php?mf=<?php echo $monthfrom ?>&mt=<?php echo $monthto?>&y=<?php echo $year?>&billcat=<?php echo $billcatt?>"><input type="button" name="edit" value="Back"/></a></p>
<div id="divToPrint">
	<br>
		<table align="center" width="700" height="60" border="1" bgcolor="#bedf9e">
		<thead bgcolor="#8dc654">
		<tr>
				<td align="center" colspan="25"><strong>Emp Code:(<?php echo $row1['emp_code'] ;?>) <?php echo $row1['employee_name'] ;?>, <?php echo $row1['designation'] ;?> : DA Arrears <?php echo $monthf?> <?php echo $year?> To <?php echo $montht?> <?php echo $year?></strong></td>
					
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
					
					<th>NPS</th>
					<th>NPS Emp Share</th>
					
					
				    <th>Total Arrears</th>
					<th>ICMREMPASS</th>
					<th>Itax</th>
					<th>Educess</th>
					<th>Heduces</th>
					<th>GPF SUB</th>
					<th>CPF SUB</th>
					
					<th>NPS</th>
					<th>NPS Emp Share</th>
					
					<th>Total Ded</th>
					<th>Net Payable</th>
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
						
						$nps = '';
						$npsempshare = '';
						
						
						$hta_drawn='';
						$hta_due='';
						$totalarrears='';
						$icmrempass='';
						$itax='';
						$educess='';
						$heducess='';
						$gpf_sub='';
						$cpf_sub='';
						
							$sql="select * from da_arrears where monthf  between '".$monthfrom."' and '".$monthto."' and year='".$year."' and emp_code='".$empcode."'";
					
							@$rss=mysqli_query($conn,$sql);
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
								@$icmrempass+=$arrears['icmrempass'];
								@$itax+=$arrears['income_tax'];
								@$educess+=$arrears['educess'];
								@$heducess+=$arrears['heducess'];
								@$gpf_sub+=$arrears['gpf_sub'];
								@$cpf_sub+=$arrears['cpf_sub'];
								
								
								$monthName = date("F", mktime(0, 0, 0, $arrears['monthf'], 10));
							 if($arrears['da_due_new']!='0')
							 {
								  @$da_arrears = $arrears['ta_diffrance']+$arrears['da_diffrance']+$arrears['hta_diffrance']+$arrears['emp_nps']+$arrears['emp_nps_share'];
								  
								  @$totalarrears += $arrears['ta_diffrance']+$arrears['da_diffrance']+$arrears['hta_diffrance'];
								  $totalded= $arrears['icmrempass']+$arrears['income_tax']+$arrears['educess']
								  +$arrears['heducess']+$arrears['gpf_sub']+$arrears['cpf_sub']+$arrears['emp_nps_ded']+$arrears['emp_nps_share_ded'];
								  
								  $netarrear= $da_arrears - $totalded;
						?>	
						<tr>
							<td><?php echo $monthName ;?>&nbsp;<?php echo $arrears['year'];?></td>
							<td align="right"><?php echo $arrears['bp'] ;?></td>
							<td align="right"><?php echo $arrears['npa'];?></td>
							<td align="right"><?php echo round($arrears['da_due_new']) ;?></td> 
							<td align="right"><?php echo round($arrears['da_drawn_old']) ;?></td>
							<td align="right"><?php echo round($arrears['da_diffrance']) ;?></td>
							<td align="right"><?php echo round($arrears['due_ta']) ;?></td> 
							<td align="right"><?php echo round($arrears['drawn_ta']) ;?></td>
							<td align="right"><?php echo round($arrears['ta_diffrance']) ;?></td>
							<td align="right"><?php echo round($arrears['due_hta']) ;?></td> 
							<td align="right"><?php echo round($arrears['drawn_hta']) ;?></td>
							<td align="right"><?php echo round($arrears['hta_diffrance']) ;?></td>
					
							
							<td align="right"><?php echo round($arrears['emp_nps']) ;?></td>
							<td align="right"><?php echo round($arrears['emp_nps_share']) ;?></td>
					
					
							<td align="right"><?php echo round($da_arrears) ;?></td>
							
							<td align="right"><?php echo round($arrears['icmrempass']) ;?></td>
							<td align="right"><?php echo round($arrears['income_tax']) ;?></td>
							<td align="right"><?php echo round($arrears['educess']) ;?></td>
							<td align="right"><?php echo round($arrears['heducess']) ;?></td>
							<td align="right"><?php echo round($arrears['gpf_sub']) ;?></td>
							<td align="right"><?php echo round($arrears['cpf_sub']) ;?></td>
							
							<td align="right"><?php echo round($arrears['emp_nps_ded']) ;?></td>
							<td align="right"><?php echo round($arrears['emp_nps_share_ded']) ;?></td>
							
							<td align="right"><?php echo round($totalded) ;?></td>
							<td align="right"><?php echo round($netarrear) ;?></td>
						</tr>
					<?php
							 } 
							}
							@$total_ded=$icmrempass+$itax+$educess+$heducess+$gpf_sub+$cpf_sub;
						    @$netpayable = $totalarrears - $total_ded;
							echo'<tr><td align="right" colspan="3"><strong>Total</strong></td><td align="right"><strong>'.round($da_due).'</strong></td><td align="right"><strong>'.round($da_drawn).'</strong></td><td align="right"><strong>'.round($daarrears).'</strong></td><td align="right"><strong>'.round($ta_due).'</strong></td><td align="right"><strong>'.round($ta_drawn).'</strong></td><td align="right"><strong>'.round($taarrears).'</strong></td> <td align="right"><strong>'.round($hta_due).'</strong></td><td align="right"><strong>'.round($hta_drawn).'</strong></td><td align="right"><strong>'.round(@$haarrears).'</strong></td><td align="right"><strong>'.round($totalarrears).'</strong></td><td align="right"><strong>'.round($icmrempass).'</strong></td><td align="right"><strong>'.round($itax).'</strong></td><td align="right"><strong>'.round($educess).'</strong></td><td align="right"><strong>'.round($heducess).'</strong></td><td align="right"><strong>'.round($gpf_sub).'</strong></td>
							<td align="right"><strong>'.round($cpf_sub).'</strong></td>
							<td align="right"><strong>'.round($total_ded).'</strong></td>
							<td align="right"><strong>'.round($netpayable).'</strong></td></tr>';		
							
					
				
				?>
				
			</tbody>
		</table>
		</div>
	</body>
<html>

