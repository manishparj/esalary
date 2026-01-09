<?php
include 'connections/mysqlconn.php';
include 'top.php';
$nextyear = $_SESSION['fy']+1;
$fy = $_SESSION['fy'].'-'.$nextyear;
$dbname = "salary_".$_SESSION['tablename']."";
$payyear = $_REQUEST['payyear'];
$paymonth = $_REQUEST['create_salary_month'];
$_SESSION['month']=$paymonth;

    $case = $_REQUEST['case'];
	foreach($case as $value)
	{
	@$str1="select * from employee_details where del1=0 and emp_status='Regular' and emp_verified='1' and emp_code='".$value."'";
	
	@$rs=mysqli_query($conn,$str1);
	@$row_cnt=mysqli_num_rows($rs);
	while(@$rowss=mysqli_fetch_assoc($rs))
	{
		@$str11="select count(*) as cnt from $dbname where paymonth='".@$paymonth."' and payyear='".@$payyear."' and e_code='".$rowss['emp_code']."'";	
		@$rss=mysqli_query($conn,$str11);	
		@$row1=mysqli_fetch_assoc($rss);
		if(@$row1['cnt']==0)
		{
			@$payyear=$payyear;
			@$salary_month=$paymonth;
			@$basicpay=$rowss['present_basic_pay'];
			@$paylevel=$rowss['pay_level'];
			@$payindex=$rowss['pay_index'];
			@$gradepay=$rowss['gradepay'];
			@$gross_salary='';
			@$alldudection='';
			@$net_salary='';
			$npa='';
			if($rowss['npa']=='Yes')
			{
				$npabasic=$basicpay*20/100;
				$bpnap=$npabasic+$basicpay;
				if($bpnap>237500)
				{
						@$npaa=237500-$basicpay;
						if(@$npaa<0)
						{
							$npa.='0';
						}
						else
						{
							$npa.=$npaa;
						}
				}
				else
				{
					$npa.=$npabasic;
				}
			}
			else
		    {
			   $npa.='0';
		    }
			
			//End Checknpa//
			
			//start Checkda//
			@$ss="select * from da_table where del1=0 and effective_date <= '$payyear/$salary_month/01' order by da_id desc limit 1";
			@$rss=mysqli_query($conn,$ss);
			@$daa=mysqli_fetch_assoc($rss);
			@$da=($basicpay+$npa)*$daa['da_total']/100;
			//End Checkda//
			
			//start hra//
			@$sss="select * from hra_percentage where del1=0 and institute_id='".$_SESSION['institute_id']."'";
			@$rss=mysqli_query($conn,$sss);
			@$hr=mysqli_fetch_assoc($rss);
			//@$hra=$basicpay*$hr['hra_percentage']/100;
			@$hra='';
			@$hra_ded='';
			if($rowss['ga']=='Yes')
			{
				@$hra.='0';
				@$hra_ded.=$hra;
			}
			else
			{
				@$hra_ded.='0';
				@$hra.=$basicpay*$hr['hra_percentage']/100;
			}
			//End HRA//
			
			// Start TA and daonta//
			@$ta='';
			@$daonta='';
			if($rowss['ta']=='Yes')
			{
				if($paylevel>=9)
				{
					
					@$ta.=7200;
					@$daonta.=$ta*$daa['da_total']/100;
					
				}
				else if($paylevel>=3 && $paylevel<=8 || $basicpay>24200)
				{
					@$ta.=3600;
					@$daonta.=$ta*$daa['da_total']/100;
				}
				else
				{
					@$ta.=1350;
					@$daonta.=$ta*$daa['da_total']/100;
				}
			}
			else
			{
				$ta.='0';
				$daonta.='0';
					
			}
			// End TA and daonta//
		
		
			@$gross_salary=$basicpay+$npa+$da+$hra+$ta+$daonta;
			@$alldudection=$hra_ded;
			@$net_salary=$gross_salary-$alldudection;
		
		
		
	
									@$s="insert into $dbname set ";
									@$s.="e_code='".$rowss['emp_code']."',";
									@$s.="e_name='".$rowss['employee_name']."',";
									@$s.="e_designation='".$rowss['designation']."',";
									@$s.="icode='".$rowss['emp_inst_code']."',";
									@$s.="paymonth='".$salary_month."',";
									@$s.="financial_year='".$fy."',";
									@$s.="payyear='".$payyear."',";
									@$s.="bp='".$basicpay."',";
									@$s.="pay_level='".$paylevel."',";
									@$s.="pay_index='".$payindex."',";
									@$s.="grade_pay='".$gradepay."',";
									@$s.="BILLCAT='".$rowss['billcat']."',";
									@$s.="npa='".$npa."',";
									$s.="spay='0',";
									$s.="da='".$da."',";
									$s.="hra='".$hra."',";
									$s.="ta='".$ta."',";
									$s.="da_on_ta='".$daonta."',";
									$s.="CONV_HCAP='0',";
									$s.="subs_gpf='0',";
									$s.="subs_cpf='0',";
									$s.="EAT='0',";
									$s.="EHS='0',";
									$s.="GSLI='0',";
									$s.="CGEGIS='0',";
									$s.="CGHS='0',";
									$s.="income_tax='0',";
									$s.="edu_cess='0',";
									$s.="hedu_cess='0',";
									$s.="lic='0',";
									$s.="recovery='0',";
									$s.="icmrempass='0',";

	
									$s.="other_ded1='NA',";
									$s.="other_ded2='NA',";
									$s.="other_ded3='NA',";
									$s.="other_ded4='NA',";
									$s.="other_ded5='NA',";
									
									$s.="other_ded_amt1='0',";
									$s.="other_ded_amt2='0',";
									$s.="other_ded_amt3='0',";
									$s.="other_ded_amt4='0',";
									$s.="other_ded_amt5='0',";
	
								    $s.="govt_qtr='0',";
									$s.="hra_ded='".$hra_ded."',";
									$s.="license_fee='0',";
									$s.="security_fee='0',";
									$s.="water_bill='0',";
									$s.="electricity_bill='0',";
									
									$s.="loan_car='NA',";
									$s.="i_no_car='0',";
									$s.="total_i_no_car='0',";
									$s.="icar_amount='0',";
									
									$s.="loan_computer='NA',";
									$s.="i_no_computer='0',";
									$s.="total_i_no_computer='0',";
									$s.="icomputer_amount='0',";
									
									$s.="loan_cycle='NA',";
									$s.="i_no_cycle='0',";
									$s.="total_i_no_cycle='0',";
									$s.="icycle_amount='0',";
									
									$s.="loan_gpf='NA',";
									$s.="i_no_gpf='0',";
									$s.="total_i_no_gpf='0',";
									$s.="igpf_amount='0',";
									
									$s.="loan_hba='NA',";
									$s.="i_no_hba='0',";
									$s.="total_i_no_hba='0',";
									$s.="ihba_amount='0',";
									
									$s.="loan_scooter='NA',";
									$s.="i_no_scooter='0',";
									$s.="total_i_no_scooter='0',";
									$s.="iscooter_amount='0',";
									
									$s.="loan_festival='NA',";
									$s.="i_no_festival='0',";
									$s.="total_i_no_festival='0',";
									$s.="ifestival_amount='0',";
									
									$s.="loan_fan='NA',";
									$s.="i_no_fan='0',";
									$s.="total_i_no_fan='0',";
									$s.="ifan_amount='0',";
									
									$s.="gross_salary='".$gross_salary."',";
									$s.="alldudection='".$alldudection."',";
									$s.="net_salary='".$net_salary."',";
									$s.="paybilldel='0',";
									$s.="added_date='".date('Y-m-d')."',";
									$s.="update_date='".date('Y-m-d')."'";
									$s."</br>";	
									
															
									mysqli_query($conn,$s);
		}
								  
	}
	}
		
		    @$sqlquery="select  salary_id from $dbname where paybilldel=0 and paymonth='".$paymonth."' and  payyear='".$payyear."'  order by salary_id asc limit 1";
			@$rss=mysqli_query($conn,$sqlquery);
			@$firstrecord=mysqli_fetch_assoc($rss);
		   echo'<script>window.location="view_paybill.php?salary_month='.$paymonth.'&payyear='.$payyear.'&salary_id='.$firstrecord['salary_id'].'&billcat=999"</script>';
	
				
?>
