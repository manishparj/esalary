<?php
include 'connections/mysqlconn.php';
include 'top.php';
$nextyear = $_SESSION['fy']+1;
$fy = $_SESSION['fy'].'-'.$nextyear;
$dbname = "salary_".$_SESSION['fy']."";

	// Start view salary code//
	if($_REQUEST['add']=='View Salary')
	{
		if($_REQUEST['salary_month']<=2)
		{
			$newyear=$_SESSION['fy']+1;
			$_SESSION['month']=$_REQUEST['salary_month'];
		    @$sqlquery="select salary_id from $dbname where paybilldel=0 and paymonth='".$_REQUEST['salary_month']."' and  payyear='".$newyear."' and icode='".$_SESSION['institute_id']."' order by salary_id asc limit 1";
			@$rss=mysqli_query($conn,$sqlquery);
			@$firstrecord=mysqli_fetch_assoc($rss);
		    echo'<script>window.location="view_paybill.php?salary_month='.$_REQUEST['salary_month'].'&payyear='.$newyear.'&salary_id='.$firstrecord['salary_id'].'&billcat=999"</script>';
		}
		else
		{
			$_SESSION['month']=$_REQUEST['salary_month'];
		    @$sqlquery="select salary_id from $dbname where paybilldel=0 and paymonth='".$_REQUEST['salary_month']."' and  payyear='".$_REQUEST['payyear']."' and icode='".$_SESSION['institute_id']."' order by salary_id asc limit 1";
			@$rss=mysqli_query($conn,$sqlquery);
			@$firstrecord=mysqli_fetch_assoc($rss);
			echo'<script>window.location="view_paybill.php?salary_month='.$_REQUEST['salary_month'].'&payyear='.$_REQUEST['payyear'].'&salary_id='.$firstrecord['salary_id'].'&billcat=999"</script>';
		}
	}
	// End view salary code//
	
	
	//START if salary create first time //
	
	else if($_REQUEST['add']=='Create Salary')
	{
		$_SESSION['month']=$_REQUEST['salary_month'];
		@$str1="select * from employee_details where del1=0 and emp_status='Regular' and emp_verified='1'";	
		@$rs=mysqli_query($conn,$str1);	
		while(@$row1=mysqli_fetch_assoc($rs))
		{
			@$payyear=$_REQUEST['payyear'];
			@$salary_month=$_REQUEST['salary_month'];
			@$basicpay=$row1['present_basic_pay'];
			@$paylevel=$row1['pay_level'];
			@$payindex=$row1['pay_index'];
			@$gradepay=$row1['gradepay'];
			@$gross_salary='';
			@$alldudection='';
			@$net_salary='';
			//Start Checknpa//
			@$npa='';
			if(@$row1['npa']=='Yes')
			{
				
				@$npabasic=$basicpay*20/100;
				@$bpnap=$npabasic+$basicpay;
				if(@$bpnap>237500)
				{ 
			  			@$npaa=237500-$basicpay;
						if(@$npaa<0)
						{
							
							@$npa.='0';
						}
						else
						{
							
							@$npa.=$npaa;
							
						}
				}
				else
				{
				
					@$npa.=$npabasic;
				}
			}
			else
		    {
			   @$npa.='0';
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
		if($row1['ga']=='Yes')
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
		if($row1['ta']=='Yes')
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
									@$s.="e_code='".$row1['emp_code']."',";
									@$s.="e_name='".$row1['employee_name']."',";
									@$s.="e_designation='".$row1['designation']."',";
									@$s.="icode='".$row1['emp_inst_code']."',";
									@$s.="paymonth='".$salary_month."',";
									@$s.="financial_year='".$fy."',";
									@$s.="payyear='".$payyear."',";
									@$s.="bp='".$basicpay."',";
									@$s.="pay_level='".$paylevel."',";
									@$s.="pay_index='".$payindex."',";
									@$s.="grade_pay='".$gradepay."',";
									@$s.="npa='".$npa."',";
									$s.="spay='0',";
									$s.="da='".$da."',";
									$s.="hra='".$hra."',";
									$s.="ta='".$ta."',";
									$s.="da_on_ta='".$daonta."',";
									$s.="CONV_HCAP='".$row1['CONV_HCAP']."',";
									$s.="subs_gpf='".$row1['subs_gpf']."',";
									$s.="subs_cpf='".$row1['subs_cpf']."',";
									$s.="EAT='".$row1['EAT']."',";
									$s.="EHS='".$row1['EHS']."',";
									$s.="GSLI='".$row1['GSLI']."',";
									$s.="CGEGIS='".$row1['CGEGIS']."',";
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
									$s.="added_date='".date('Y-m-d')."'";
									$s."</br>";	
								
									mysqli_query($conn,$s);
								  
			
		}
		
		    @$sqlquery="select  salary_id from $dbname where paybilldel=0 and paymonth='".$_REQUEST['salary_month']."' and  payyear='".$_REQUEST['payyear']."'  order by salary_id asc limit 1";
			@$rss=mysqli_query($conn,$sqlquery);
			@$firstrecord=mysqli_fetch_assoc($rss);
		   echo'<script>window.location="view_paybill.php?salary_month='.$_REQUEST['salary_month'].'&payyear='.$_REQUEST['payyear'].'&salary_id='.$firstrecord['salary_id'].'"</script>';
	}
		
	//END if salary create first time //
	
		
	//Start create salary using old month salary //
	else
	{
		$_SESSION['month']=$_REQUEST['create_salary_month'];
		if($_REQUEST['create_salary_month']==1)
		{
			@$lastmonth = 12;
		}
		else
		{
			@$lastmonth = @$_REQUEST['create_salary_month']-1;
		}
		
		
		@$str1="select * from $dbname where paybilldel=0 and paymonth='".@$lastmonth."' and icode='".$_SESSION['institute_id']."'";	
		@$rs=mysqli_query($conn,$str1);
		  @$row_cnt=mysqli_num_rows($rs);
		  $sno=1;
		while(@$row1=mysqli_fetch_assoc($rs))
		{
			echo $sno++*100/$row_cnt."%";
						@$sqlquery="select * from employee_details where del1=0 and emp_status='Regular' and emp_verified='1' and emp_code='".$row1['e_code']."'";
						
						@$rss=mysqli_query($conn,$sqlquery);
						@$row=mysqli_num_rows($rss);
						@$rows=mysqli_fetch_assoc($rss);
						if(@$row>0)
						{
							
			$payyear='';
				if($_REQUEST['create_salary_month']<=2)
				{
					$newyear=$_SESSION['fy']+1;
					$payyear.=$newyear;
				}
				else
				{
						$payyear.=$_REQUEST['payyear'];
				}
			$salary_month=$_REQUEST['create_salary_month'];
			$basicpay=$rows['present_basic_pay'];
			$paylevel=$rows['pay_level'];
			$payindex=$rows['pay_index'];
			$gradepay=$rows['gradepay'];
			$gross_salary='';
			$alldudection='';
			$net_salary='';
			//Start Checknpa//
			$npa='';
			if($rows['npa']=='Yes')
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
					@$PAYCOMM=$daa['da_total'];
					@$da_rate=$daa['da_total'];
					
				//start hra//
				@$sss="select * from hra_percentage where del1=0 and institute_id='".$_SESSION['institute_id']."'";
				@$rss=mysqli_query($conn,$sss);
				@$hr=mysqli_fetch_assoc($rss);
				$hra='';
				$hra_ded='';
				if($rows['ga']=='Yes')
				{
					$hra.='0';
					$hra_ded.=$hra;
				}
				else
				{
					$hra_ded.='0';
					@$hra.=$basicpay*$hr['hra_percentage']/100;
				}
				//End HRA//
				
				// Start TA and daonta//
				$ta='';
				$daonta='';
				if($rows['ta']=='Yes')
				{
					if($paylevel>=9)
					{
						
						$ta.=7200;
						$daonta.=$ta*$daa['da_total']/100;
						
					}
					else if($paylevel>=3 && $paylevel<=8)
					{
						$ta.=3600;
						$daonta.=$ta*$daa['da_total']/100;
					}
					else
					{
						if($basicpay>=24200)
						{
							$ta.=3600;
						    $daonta.=$ta*$daa['da_total']/100;
						}
						else
						{
							$ta.=1350;
						    $daonta.=$ta*$daa['da_total']/100;
						}
						
					}
				}
				else
				{
					$ta.='0';
					$daonta.='0';
						
				}
				// End TA and daonta//
				$edu_cess='';
				$hedu_cess='';
				if(@$row1['income_tax']!='')
				{
					
					$edu_cess .= $row1['income_tax']*3/100;
					$hedu_cess .= $row1['income_tax']*1/100;
					
				}
				else
				{
					
					$edu_cess.='0';
					$hedu_cess.='0';
				}
				
	          $gross_salary=$basicpay+$npa+$da+$hra+$ta+$daonta+$row1['spay']+$row1['dep_allow']+$row1['dress_allowance']+$row1['CONV_HCAP'];
				$alldudection=@$row1['EAT']+@$row1['EHS']+@$row1['GSLI']+@$row1['subs_gpf']+@$row1['subs_cpf']+@$row1['nps']+@$row1['CGEGIS']+@$row1['CGHS']+@$row1['income_tax']+@$edu_cess+@$hedu_cess+@$row1['lic']+@$row1['recovery']
				+@$row1['icmrempass']+@$row1['license_fee']+@$row1['icar_amount']+@$row1['igpf_amount']+@$row1['ihba_amount']
				+@$row1['ifan_amount']+@$row1['icycle_amount']+@$row1['iscooter_amount']+@$row1['ifestival_amount']+@$row1['icomputer_amount']+@$row1['other_ded_amt1']+@$row1['other_ded_amt2']+@$row1['other_ded_amt3']+@$row1['other_ded_amt4']+@$row1['other_ded_amt5'];
				$net_salary=$gross_salary-$alldudection;
									
							
							
							
										if(@$row1['total_i_no_car']>0)
										{
											if(@$row1['total_i_no_car']>$row1['i_no_car'])
											{
												$i_loan_car = $row1['i_no_car']+1;
											}
											else
											{
												$i_loan_car =  $row1['total_i_no_car'];
											}
										}
										else
										{
											$i_loan_car = 0;
										}
										
										if(@$row1['total_i_no_gpf']>0)
										{
											if(@$row1['total_i_no_gpf']>$row1['i_no_gpf'])
											{
												$i_loan_gpf = $row1['i_no_gpf']+1;
											}
											else
											{
												$i_loan_gpf =  $row1['total_i_no_gpf'];
											}
										}
										else
										{
											$i_loan_gpf = 0;
										}
										if(@$row1['total_i_no_hba']>0)
										{
											if(@$row1['total_i_no_hba']>$row1['i_no_hba'])
											{
												$i_loan_hba = $row1['i_no_hba']+1;
											}
											else
											{
												$i_loan_hba =  $row1['total_i_no_hba'];
											}
										}
										else
										{
											$i_loan_hba = 0;
										}
										
										if(@$row1['total_i_no_fan']>0)
										{
											if(@$row1['total_i_no_fan']>$row1['i_no_fan'])
											{
												$i_loan_fan = $row1['i_no_fan']+1;
											}
											else
											{
												$i_loan_fan =  $row1['total_i_no_fan'];
											}
										}
										else
										{
											$i_loan_fan = 0;
										}
										if(@$row1['total_i_no_cycle']>0)
										{
											if(@$row1['total_i_no_cycle']>$row1['i_no_cycle'])
											{
												$i_loan_cycle = $row1['i_no_cycle']+1;
											}
											else
											{
												$i_loan_cycle =  $row1['total_i_no_cycle'];
											}
										}
										else
										{
											$i_loan_cycle = 0;
										}
										
										if(@$row1['total_i_no_scooter']>0)
										{
											if(@$row1['total_i_no_scooter']>$row1['i_no_scooter'])
											{
												$i_loan_scooter = $row1['i_no_scooter']+1;
											}
											else
											{
												$i_loan_scooter =  $row1['total_i_no_scooter'];
											}
										}
										else
										{
											$i_loan_scooter = 0;
										}
										if(@$row1['total_i_no_festival']>0)
										{
											if(@$row1['total_i_no_festival']>$row1['i_no_festival'])
											{
												$i_loan_festival = $row1['i_no_festival']+1;
											}
											else
											{
												$i_loan_festival =  $row1['total_i_no_festival'];
											}
										}
										else
										{
											$i_loan_festival = 0;
										}
										
										if(@$row1['total_i_no_computer']>0)
										{
											if(@$row1['total_i_no_computer']>$row1['i_no_computer'])
											{
												$i_loan_computer = $row1['i_no_computer']+1;
											}
											else
											{
												$i_loan_computer =  $row1['total_i_no_computer'];
											}
										}
										else
										{
											$i_loan_computer = 0;
										}

																					  
											    $s="insert into $dbname set ";
												@$s.="e_code='".$row1['e_code']."',";
												@$s.="e_name='".$rows['employee_name']."',";
												@$s.="e_designation='".$rows['designation']."',";
												@$s.="BILLCAT='".$rows['billcat']."',";
												@$s.="icode='".$row1['icode']."',";
												@$s.="paymonth='".$salary_month."',";
												@$s.="payyear='".$payyear."',";
												@$s.="financial_year='".$fy."',";
												@$s.="bp='".$basicpay."',";
												@$s.="bp_rate='".$basicpay."',";
												@$s.="da_rate='".$da_rate."',";
												@$s.="PAYCOMM='".$PAYCOMM."',";
												@$s.="pay_level='".$paylevel."',";
									            @$s.="pay_index='".$payindex."',";
									            @$s.="grade_pay='".$gradepay."',";
												@$s.="npa='".$npa."',";
												$s.="spay='".$row1['spay']."',";
												$s.="da='".$da."',";
												$s.="hra='".$hra."',";
												$s.="ta='".$ta."',";
												$s.="da_on_ta='".$daonta."',";
												$s.="CONV_HCAP='".$row1['CONV_HCAP']."',";
												$s.="dress_allowance='".$row1['dress_allowance']."',";
												$s.="dep_allow='".$row1['dep_allow']."',";
												if($rows['gpf_cpf_name']=='GPF')
												{
													$s.="subs_gpf='".$row1['subs_gpf']."',";
												}

												if($rows['gpf_cpf_name']=='CPF')
												{
													$s.="subs_cpf='".$row1['subs_cpf']."',";
												}
												
												if($rows['gpf_cpf_name']=='NPS')
												{
													$s.="nps='".@$row1['nps']."',";
												}
													
												$s.="EAT='".$row1['EAT']."',";
												$s.="EHS='".$row1['EHS']."',";
												$s.="GSLI='".$row1['GSLI']."',";
												$s.="CGEGIS='".$row1['CGEGIS']."',";
												@$s.="CGHS='".$row1['CGHS']."',";
												@$s.="income_tax='".$row1['income_tax']."',";
												@$s.="edu_cess='".$edu_cess."',";
												@$s.="hedu_cess='".$hedu_cess."',";
												@$s.="lic='".@$row1['lic']."',";
												@$s.="recovery='".$row1['recovery']."',";
												@$s.="icmrempass='".$row1['icmrempass']."',";
												$s.="other_ded1='".$row1['other_ded1']."',";
												$s.="other_ded2='".$row1['other_ded2']."',";
												$s.="other_ded3='".$row1['other_ded3']."',";
												$s.="other_ded4='".$row1['other_ded4']."',";
												$s.="other_ded5='".$row1['other_ded5']."',";
												
												$s.="other_ded_amt1='".$row1['other_ded_amt1']."',";
												$s.="other_ded_amt2='".$row1['other_ded_amt2']."',";
												$s.="other_ded_amt3='".$row1['other_ded_amt3']."',";
												$s.="other_ded_amt4='".$row1['other_ded_amt4']."',";
												$s.="other_ded_amt5='".$row1['other_ded_amt5']."',";
												
												
												@$s.="hra_ded='".$hra_ded."',";
												@$s.="license_fee='".$row1['license_fee']."',";
												
												@$s.="loan_car='".$row1['loan_car']."',";
												@$s.="i_no_car='".$i_loan_car."',";
												@$s.="total_i_no_car='".$row1['total_i_no_car']."',";
												@$s.="icar_amount='".$row1['icar_amount']."',";
												@$icar_loan_amount=$row1['icar_amount']*$row1['total_i_no_car'];
												@$s.="icar_loan_amount='".$icar_loan_amount."',";
												
												@$s.="loan_computer='".$row1['loan_computer']."',";
												@$s.="i_no_computer='".$i_loan_computer."',";
												@$s.="total_i_no_computer='".$row1['total_i_no_computer']."',";
												@$s.="icomputer_amount='".$row1['icomputer_amount']."',";
												@$icomputer_loan_amount=$row1['icomputer_amount']*$row1['total_i_no_computer'];
												@$s.="icomputer_loan_amount='".$icomputer_loan_amount."',";
												
												@$s.="loan_cycle='".$row1['loan_cycle']."',";
												@$s.="i_no_cycle='".$i_loan_cycle."',";
												@$s.="total_i_no_cycle='".$row1['total_i_no_cycle']."',";
												@$s.="icycle_amount='".$row1['icycle_amount']."',";
												@$icycle_loan_amount=$row1['icycle_amount']*$row1['total_i_no_cycle'];
												@$s.="icycle_loan_amount='".$icycle_loan_amount."',";
												
												@$s.="loan_gpf='".$row1['loan_gpf']."',";
												@$s.="i_no_gpf='".$i_loan_gpf."',";
												@$s.="total_i_no_gpf='".$row1['total_i_no_gpf']."',";
												@$s.="igpf_amount='".$row1['igpf_amount']."',";
												@$igpf_loan_amount=$row1['igpf_amount']*$row1['total_i_no_gpf'];
												@$s.="igpf_loan_amount='".$igpf_loan_amount."',";
												
												@$s.="loan_hba='".$row1['loan_hba']."',";
												@$s.="i_no_hba='".$i_loan_hba."',";
												@$s.="total_i_no_hba='".$row1['total_i_no_hba']."',";
												@$s.="ihba_amount='".$row1['ihba_amount']."',";
												@$ihba_loan_amount=$row1['ihba_amount']*$row1['total_i_no_hba'];
												@$s.="ihba_loan_amount='".$ihba_loan_amount."',";
												
												@$s.="loan_scooter='".$row1['loan_scooter']."',";
												@$s.="i_no_scooter='".$i_loan_scooter."',";
												@$s.="total_i_no_scooter='".$row1['total_i_no_scooter']."',";
												@$s.="iscooter_amount='".$row1['iscooter_amount']."',";
												@$iscooter_loan_amount=$row1['iscooter_amount']*$row1['total_i_no_scooter'];
												@$s.="iscooter_loan_amount='".$iscooter_loan_amount."',";
												
												@$s.="loan_festival='".$row1['loan_festival']."',";
												@$s.="i_no_festival='".$i_loan_festival."',";
												@$s.="total_i_no_festival='".$row1['total_i_no_festival']."',";
												@$s.="ifestival_amount='".$row1['ifestival_amount']."',";
												@$ifestival_loan_amount=$row1['ifestival_amount']*$row1['total_i_no_festival'];
												@$s.="ifestival_loan_amount='".@$ifestival_loan_amount."',";
												
												@$s.="loan_fan='".$row1['loan_fan']."',";
												@$s.="i_no_fan='".$i_loan_fan."',";
												@$s.="total_i_no_fan='".$row1['total_i_no_fan']."',";
												@$s.="ifan_amount='".$row1['ifan_amount']."',";
												@$ifan_loan_amount=$row1['ifan_amount']*$row1['total_i_no_fan'];
												@$s.="ifan_loan_amount='".@$ifan_loan_amount."',";
												
												@$s.="gross_salary='".$gross_salary."',";
												@$s.="alldudection='".$alldudection."',";
												@$s.="net_salary='".$net_salary."',";
												@$s.="paybilldel='0',";
												@$s.="added_date='".date('Y-m-d')."',";
												@$s.="update_date='".date('Y-m-d')."'";
												@$s."</br>";
										
												
												mysqli_query($conn,$s);
						}
						else
						{
							
						}
			
			
		}
		if($_REQUEST['create_salary_month']<=2)
		{
			
			$newyear=$_SESSION['fy']+1;
			@$sqlquery="select  salary_id from $dbname where paybilldel=0 and paymonth='".$_REQUEST['create_salary_month']."' and  payyear='".$newyear."' and icode='".$_SESSION['institute_id']."' order by salary_id asc limit 1";
			@$rss=mysqli_query($conn,$sqlquery);
			@$firstrecord=mysqli_fetch_assoc($rss);
			echo'<script>window.location="view_paybill.php?salary_month='.$_REQUEST['create_salary_month'].'&payyear='.$newyear.'&salary_id='.$firstrecord['salary_id'].'&billcat=999"</script>';
		}
		else
		{
			
			@$sqlquery="select  salary_id from $dbname where paybilldel=0 and paymonth='".$_REQUEST['create_salary_month']."' and  payyear='".$_REQUEST['payyear']."' and icode='".$_SESSION['institute_id']."' order by salary_id asc limit 1";
			@$rss=mysqli_query($conn,$sqlquery);
			@$firstrecord=mysqli_fetch_assoc($rss);
			echo'<script>window.location="view_paybill.php?salary_month='.$_REQUEST['create_salary_month'].'&payyear='.$_REQUEST['payyear'].'&salary_id='.$firstrecord['salary_id'].'&billcat=999"</script>';
	
		}
		
	}
	//Start create salary using old month salary //
		
					
?>
