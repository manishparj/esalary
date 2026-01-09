<?php
include 'connections/mysqlconn.php';
$monthfrom=$_REQUEST['month_from'];
$monthto=$_REQUEST['month_to'];
$year=$_REQUEST['year'];
@$dbname = "salary_".$_REQUEST['year']."";
// start View DA Arrears//
	if(@$_REQUEST['view_da_arreras'])
	{
		$search_type='';
		if($monthfrom!='')
		{
			$from = $monthfrom; 
			$to = $monthto; 
			$search_type .= ' and month between '.$from.' and '.$to;
		}
		if($year!='')
		{
		    $search_type .= ' and year='.$year;	
			
		}
	   $sql="select * from da_arrear_calculator where status=1 $search_type";
	   $rs=mysqli_query($conn,$sql);
	   @$roww=mysqli_num_rows($rs);
	   if($roww>0)
	   {
		   echo'<script>window.location="da_arrears_view.php?errmsg=2&mf='.$monthfrom.'&mt='.$monthto.'&y='.$year.'&billcat=999"</script>';
		   
	   }
	   else
	   {
		   
		   echo'<script>window.location="da_arrears.php?errmsg=1&mf='.$monthfrom.'&mt='.$monthto.'&y='.$year.'"</script>';
	   }
	}
	
// End View DA Arrears//


//start Create DA Arrears//
if($_REQUEST['create_da_arreras'])
	{
		
			$sss="select *  from da_arrear_calculator where  monthfrom='".$monthfrom."' and monthto='".$monthto."'";
			$roo=mysqli_query($conn,$sss);
			@$rowss=mysqli_num_rows($roo);
	    if($rowss>0)
		 {
			 $monthf = date("F", mktime(0, 0, 0, $monthfrom, 10));
             $montht = date("F", mktime(0, 0, 0, $monthto, 10));
			echo'<script>alert("Sorry '.$monthf.' '.$year.' to '.$montht.' '.$year.' DA Arrears Is Allready Created");window.location="da_arrears_view.php?mf='.$monthfrom.'&mt='.$monthto.'&y='.$year.'&billcat=999"</script>';
		 }
		 else
		 {
			 $s="select * from da_table where del1=0 order by da_id desc limit 1";
			@$rs=mysqli_query($conn,$s);
			@$da=mysqli_fetch_assoc($rs);
			$dt_from=$da['dt_from'];
			$effective_date=$da['effective_date'];
			$new_da_rate=$da['da_total'];
			
			//$ss="select DISTINCT e_code from $dbname where  paymonth  between '".$monthfrom."' and '".$monthto."'";
			$ss="select DISTINCT e_code from $dbname where  paymonth  between '".$monthfrom."' and '".$monthto."'";
			$rs=mysqli_query($conn,$ss);
			
			while($employee=mysqli_fetch_assoc($rs))
			{
				for($i=$monthfrom;$i<=$monthto;$i++)
				{   
	      $sqll="select * from $dbname where paymonth='".$i."' and payyear='".$year."' and e_code='".$employee['e_code']."'";
		 // $sqll="select * from $dbname where paymonth in ('6', '8', '9', '10') and payyear='".$year."' and e_code='".$employee['e_code']."'";
					@$rssas=mysqli_query($conn,$sqll);
					@$salary=mysqli_fetch_assoc($rssas);	
					$bp=$salary['bp'];
					$npa=$salary['npa'];
					//$old_da=$salary['da'];
					$nps='0';
					$nps_tier='0';
					
					$old_da_rate=28;
					$new_da_rate=$da['da_total'];
					$old_da=round((($bp+$npa)*($old_da_rate/100)));	
					$new_da=round((($bp+$npa)*($new_da_rate/100)));	
					$da_diffrance = round($new_da) - round($old_da); 
					$due_ta='0';
					
					//echo "Handicape status is : " .$salary['handicap_status'];
					//die;
					
					
					if($salary['handicap_status']=='1')
					{
						
						$due_hta = $salary["due_ta"];
						$drawn_hta = $salary["drawn_ta"];;
						$hta_diffrance = $salary["hta_diffrance"];;
					}
					else
					{
						$due_hta = 0;
						$drawn_hta = 0;
						$hta_diffrance = 0;
					}
					
					
					if($salary['nps']!='0')
					{
						//$nps.= (($da_diffrance*10)/100);
						$nps.= (($da_diffrance*14)/100); //Revised in July 2021
						$nps_tier.= (($da_diffrance*10)/100); //Revised in July 2021, to be changed to 14% in 2022
					}
					else
					{
						$nps.='0';
						$nps_tier.='0';
					}
					
					
				    // TA Arrears
					if($salary['ta']!='0')
					{
							$old_drawn_ta=(($salary['ta']*$old_da_rate)/100);
							$drawn_ta=$salary['ta']+$old_drawn_ta;
							
							if($salary['pay_level']>=9)
							{
								@$ta=$salary['ta'];
								@$daonta=(($ta*$new_da_rate)/100);
								@$due_ta.=$ta+$daonta;		
							}
							else if($salary['pay_level']>=3 && $salary['pay_level']<=8 || $salary['bp']>24200)
							{
								@$ta=$salary['ta'];
								@$daonta=(($ta*$new_da_rate)/100);
								@$due_ta.=$ta+$daonta;
							}
							else
							{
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
					// TA Arrears End
					$totalsalary=$bp+$npa+$drawn_ta;	
					echo $sqlquery="insert into da_arrear_calculator set emp_nps='".$nps."',emp_nps_share='".$nps."',emp_nps_ded='".$nps."',emp_nps_share_ded='".$nps."', nps='".$nps_tier."', drawn_ta='".$drawn_ta."', due_ta='".$due_ta."', ta_diffrance='".$ta_diffrance."', monthfrom='".$monthfrom."', monthto='".$monthto."', ta='".$drawn_ta."', month='".$i."',year='".$year."',emp_code='".$employee['e_code']."',old_da_rate='".$old_da_rate."',bp='".$bp."',npa='".$npa."',old_da='".$old_da."',new_da_rate='".$new_da_rate."',new_da='".$new_da."',total_salary='".$totalsalary."',da_diffrance='".$da_diffrance."',billcat='".$salary['BILLCAT']."',due_hta='".$due_hta."',drawn_hta='".$drawn_hta."',hta_diffrance='".$hta_diffrance."'";
			
			
					@$rssss=mysqli_query($conn,$sqlquery);
					$sqlqueryy="insert into da_arrears set emp_nps='".$nps."',emp_nps_share='".$nps."',emp_nps_ded='".$nps."',emp_nps_share_ded='".$nps."', nps='".$nps_tier."', drawn_ta='".$drawn_ta."', due_ta='".$due_ta."', ta_diffrance='".$ta_diffrance."', bp='".$bp."',npa='".$npa."', ta='".$drawn_ta."', monthf='".$i."', monthfrom='".$monthfrom."', monthto='".$monthto."', year='".$year."',emp_code='".$employee['e_code']."', da_drawn_old='".$old_da."', da_due_new='".$new_da."', da_diffrance='".$da_diffrance."',billcat='".$salary['BILLCAT']."', added_date='".date('Y-m-d')."',due_hta='".$due_hta."',drawn_hta='".$drawn_hta."',hta_diffrance='".$hta_diffrance."'";
					@$roma=mysqli_query($conn,$sqlqueryy);

				}
				
				
				
			}
		
			echo'<script>window.location="da_arrears_view.php?mf='.$monthfrom.'&mt='.$monthto.'&y='.$year.'&billcat=999"</script>';
			 
		 }	
 }
	

	
?>