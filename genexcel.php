<?php
session_start();
include 'connections/mysqlconn.php';
@$dbname = "salary_".$_SESSION['tablename']."";
if(isset($_POST['submitt']))
{
	$month = $_REQUEST['paymonth'];
	$year = $_REQUEST['payyear'];
	$sql = "SELECT * FROM $dbname LEFT JOIN employee_details ON $dbname.e_code = employee_details.emp_code where paymonth='$month' and payyear = '$year' order by $dbname.BILLCAT";
	$result = mysqli_query($conn, $sql);
	if(mysqli_num_rows($result)>0)
	{
		header("content-type: application/xls");
		header("content-Disposition: attachment; filename=download.xls");
		?>
		<table border = "1">
	<tr>
	<td>Paybill Number</td>
	<td>Employee Code</td>
	<td>Receiving Party Code</td>
	<td>Receiving Party Name</td>
	<td>A/c Holder Name</td>
	<td>Transaction Code</td>
	<td>Transaction Key</td>
	<td>Component Code</td>
	<td>Expense Type</td>
	<td>Amount</td>
	<td>Remarks</td>
	<td>Action Type</td>
	<td>Account Number</td>
	<td>Payment Method</td>
	<td>NarrationForPassBook</td>
	<td>Total Deductions</td>
	<td>Net Payable</td>
	</tr>
	<?php
	$grossamount = 0;
	$TotalDeduction = 0;
	$netPayble =0;
	$grossamount2 = 0;
	$TotalDeduction2 = 0;
	$netPayble2 =0;
	$avi='';
	while($row = mysqli_fetch_array($result))
	{
		
		if($row['paymonth']==12)
			$month = 'December '. $row['payyear'];
		if($row['paymonth']==11)
			$month = 'November '. $row['payyear'];
		if($row['paymonth']==10)
			$month = 'October '. $row['payyear'];
		if($row['paymonth']==9)
			$month = 'September '. $row['payyear'];
		if($row['paymonth']==8)
			$month = 'August '. $row['payyear'];
		if($row['paymonth']==7)
			$month = 'July '. $row['payyear'];
		if($row['paymonth']==6)
			$month = 'June '. $row['payyear'];
		if($row['paymonth']==5)
			$month = 'May '. $row['payyear'];
		if($row['paymonth']==4)
			$month = 'April '. $row['payyear'];
		if($row['paymonth']==3)
			$month = 'March '. $row['payyear'];
		if($row['paymonth']==2)
			$month = 'February '. $row['payyear'];
		if($row['paymonth']==1)
			$month = 'January '. $row['payyear'];
		
		$grossamount2 = $row["gross_salary"];
		$TotalDeduction2 =  $row["alldudection"];
		$netPayble2 = $grossamount2 - $TotalDeduction2;
	?>
		<tr style="font-weight:bold;">
		<td> <?php echo $row["BILLCAT"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td> <?php echo $row["vendorcode"]; ?></td>
		<td> <?php echo $row["employee_name"]; ?></td>
		<td> <?php echo $row["accountholdername"]; ?></td>
		<td>GP</td>
		<td></td>
		<td>3.01</td>
		<td>R</td>
		<td> <?php echo $row["gross_salary"]; ?></td>
		<td></td>
		<td>A</td>
		<?php
		 $str = substr($row["account_number"], 0, 3);
		 if($str=='267')
		 {
			 $avi='0'.$row["account_number"];
		 }
	  else{
		    $avi=$row["account_number"];
	    }
		?>
		<td><?php echo "'".$avi; ?></td>
		<td>A</td>
		<td>Salary <?php echo $month; ?></td>
		<td> <?php echo $TotalDeduction2; ?></td>
		<td><?php echo $netPayble2; ?></td>
		</tr>
		<?php
		if(!empty($row["CGHS"]) or !empty($row["EHS"]))
		{
			?>
			<tr>
		<td><?php echo $row["BILLCAT"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td><?php echo $row["vendorcode"]; ?></td>
		<td><?php echo $row["employee_name"]; ?></td>
		<td> <?php echo $row["accountholdername"]; ?></td>
		<td>CGHS</td>
		<td></td>
		<td></td>
		<td></td>
		<td><?php echo $row["CGHS"] + $row["EHS"]; ?></td>
		<td></td>
		<td></td>
		<?php
		 $str = substr($row["account_number"], 0, 3);
		 if($str=='267')
		 {
			 $avi='0'.$row["account_number"];
		 }
	  else{
		    $avi=$row["account_number"];
	    }
		?>
		<td><?php echo "'".$avi; ?></td>
		<td></td>
		<td>Salary <?php echo $month; ?></td>
		<td></td>
		<td></td>
		</tr>
			<?php
		}
		else
		{
		}
		?>
		<?php
		if(!empty($row["CGEGIS"]))
		{
			?>
			<tr>
		<td><?php echo $row["BILLCAT"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td><?php echo $row["vendorcode"]; ?></td>
		<td><?php echo $row["employee_name"]; ?></td>
		<td> <?php echo $row["accountholdername"]; ?></td>
		<td>CGIS</td>
		<td></td>
		<td></td>
		<td></td>
		<td><?php echo $row["CGEGIS"]; ?></td>
		<td></td>
		<td></td>
		<?php
		 $str = substr($row["account_number"], 0, 3);
		 if($str=='267')
		 {
			 $avi='0'.$row["account_number"];
		 }
	  else{
		    $avi=$row["account_number"];
	    }
		?>
		<td><?php echo "'".$avi; ?></td>
		<td></td>
		<td>Salary <?php echo $month; ?></td>
		<td></td>
		<td></td>
		</tr>
			<?php
		}
		else
		{
		}
		?>
		<?php
		if(!empty($row["license_fee"]))
		{
			?>
			<tr>
		<td><?php echo $row["BILLCAT"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td><?php echo $row["vendorcode"]; ?></td>
		<td><?php echo $row["employee_name"]; ?></td>
		<td> <?php echo $row["accountholdername"]; ?></td>
		<td>LF</td>
		<td></td>
		<td></td>
		<td></td>
		<td><?php echo $row["license_fee"]; ?></td>
		<td></td>
		<td></td>
		<?php
		 $str = substr($row["account_number"], 0, 3);
		 if($str=='267')
		 {
			 $avi='0'.$row["account_number"];
		 }
	  else{
		    $avi=$row["account_number"];
	    }
		?>
		<td><?php echo "'".$avi; ?></td>
		<td></td>
		<td>Salary <?php echo $month; ?></td>
		<td></td>
		<td></td>
		</tr>
			<?php
		}
		else
		{
		}
		?>
		<?php
		if(!empty($row["income_tax"]))
		{
			?>
			<tr>
		<td><?php echo $row["BILLCAT"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td><?php echo $row["vendorcode"]; ?></td>
		<td><?php echo $row["employee_name"]; ?></td>
		<td> <?php echo $row["accountholdername"]; ?></td>
		<td>IT</td>
		<td></td>
		<td></td>
		<td></td>
		<td><?php echo $row["income_tax"]; ?></td>
		<td></td>
		<td></td>
		<?php
		 $str = substr($row["account_number"], 0, 3);
		 if($str=='267')
		 {
			 $avi='0'.$row["account_number"];
		 }
	  else{
		    $avi=$row["account_number"];
	    }
		?>
		<td><?php echo "'".$avi; ?></td>
		<td></td>
		<td>Salary <?php echo $month; ?></td>
		<td></td>
		<td></td>
		</tr>
			<?php
		}
		else
		{
		}
		?>
		<?php
		if(!empty($row["nps"]))
		{
			?>
			<tr>
		<td><?php echo $row["BILLCAT"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td><?php echo $row["vendorcode"]; ?></td>
		<td><?php echo $row["employee_name"]; ?></td>
		<td> <?php echo $row["accountholdername"]; ?></td>
		<td>NPS</td>
		<td></td>
		<td></td>
		<td></td>
		<td><?php echo $row["nps"]; ?></td>
		<td></td>
		<td></td>
		<?php
		 $str = substr($row["account_number"], 0, 3);
		 if($str=='267')
		 {
			 $avi='0'.$row["account_number"];
		 }
	  else{
		    $avi=$row["account_number"];
	    }
		?>
		<td><?php echo "'".$avi; ?></td>
		<td></td>
		<td>Salary <?php echo $month; ?></td>
		<td></td>
		<td></td>
		</tr>
			<?php
		}
		else
		{
		}
		?>
		
		<?php
		if(!empty($row["subs_cpf"]))
		{
			?>
			<tr>
		<td><?php echo $row["BILLCAT"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td><?php echo $row["vendorcode"]; ?></td>
		<td><?php echo $row["employee_name"]; ?></td>
		<td> <?php echo $row["accountholdername"]; ?></td>
		<td>CPF</td>
		<td></td>
		<td></td>
		<td></td>
		<td><?php echo $row["subs_cpf"]; ?></td>
		<td></td>
		<td></td>
		<?php
		 $str = substr($row["account_number"], 0, 3);
		 if($str=='267')
		 {
			 $avi='0'.$row["account_number"];
		 }
	  else{
		    $avi=$row["account_number"];
	    }
		?>
		<td><?php echo "'".$avi; ?></td>
		<td></td>
		<td>Salary <?php echo $month; ?></td>
		<td></td>
		<td></td>
		</tr>
			<?php
		}
		else
		{
		}
		?>
		<?php
		if(!empty($row["subs_gpf"]) OR ($row["igpf_amount"]!=0))
		{
			?>
			<tr>
		<td><?php echo $row["BILLCAT"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td><?php echo $row["vendorcode"]; ?></td>
		<td><?php echo $row["employee_name"]; ?></td>
		<td> <?php echo $row["accountholdername"]; ?></td>
		<td>GPF</td>
		<td></td>
		<td></td>
		<td></td>
		<td><?php echo $row["subs_gpf"] + $row["igpf_amount"]; ?></td>
		<td></td>
		<td></td>
		<?php
		 $str = substr($row["account_number"], 0, 3);
		 if($str=='267')
		 {
			 $avi='0'.$row["account_number"];
		 }
	  else{
		    $avi=$row["account_number"];
	    }
		?>
		<td><?php echo "'".$avi; ?></td>
		<td></td>
		<td>Salary <?php echo $month; ?></td>
		<td></td>
		<td></td>
		</tr>
			<?php
		}
		else
		{
		}
		?>
		
		<?php
		if(!empty($row["edu_cess"]))
		{
			?>
			<tr>
		<td><?php echo $row["BILLCAT"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td><?php echo $row["vendorcode"]; ?></td>
		<td><?php echo $row["employee_name"]; ?></td>
		<td> <?php echo $row["accountholdername"]; ?></td>
		<td>ES</td>
		<td></td>
		<td></td>
		<td></td>
		<td><?php echo $row["edu_cess"]; ?></td>
		<td></td>
		<td></td>
	<?php
		 $str = substr($row["account_number"], 0, 3);
		 if($str=='267')
		 {
			 $avi='0'.$row["account_number"];
		 }
	  else{
		    $avi=$row["account_number"];
	    }
		?>
		<td><?php echo "'".$avi; ?></td>
		<td></td>
		<td>Salary <?php echo $month; ?></td>
		<td></td>
		<td></td>
		</tr>
			<?php
		}
		else
		{
		}
		?>
		
		<?php
		if(!empty($row["hedu_cess"]))
		{
			?>
			<tr>
		<td><?php echo $row["BILLCAT"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td><?php echo $row["vendorcode"]; ?></td>
		<td><?php echo $row["employee_name"]; ?></td>
		<td> <?php echo $row["accountholdername"]; ?></td>
		<td>SEC</td>
		<td></td>
		<td></td>
		<td></td>
		<td><?php echo $row["hedu_cess"]; ?></td>
		<td></td>
		<td></td>
		<?php
		 $str = substr($row["account_number"], 0, 3);
		 if($str=='267')
		 {
			 $avi='0'.$row["account_number"];
		 }
	  else{
		    $avi=$row["account_number"];
	    }
		?>
		<td><?php echo "'".$avi; ?></td>
		<td></td>
		<td>Salary <?php echo $month; ?></td>
		<td></td>
		<td></td>
		</tr>
			<?php
		}
		else
		{
		}
		?>
		
		<?php
		if(!empty($row["lic"]))
		{
			?>
			<tr>
		<td><?php echo $row["BILLCAT"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td><?php echo $row["vendorcode"]; ?></td>
		<td><?php echo $row["employee_name"]; ?></td>
		<td> <?php echo $row["accountholdername"]; ?></td>
		<td>LIC</td>
		<td></td>
		<td></td>
		<td></td>
		<td><?php echo $row["lic"]; ?></td>
		<td></td>
		<td></td>
		<?php
		 $str = substr($row["account_number"], 0, 3);
		 if($str=='267')
		 {
			 $avi='0'.$row["account_number"];
		 }
	  else{
		    $avi=$row["account_number"];
	    }
		?>
		<td><?php echo "'".$avi; ?></td>
		<td></td>
		<td>Salary <?php echo $month; ?></td>
		<td></td>
		<td></td>
		</tr>
			<?php
		}
		else
		{
		}
		?>
		
		<?php
		if(!empty($row["icmrempass"]))
		{
			?>
			<tr>
		<td><?php echo $row["BILLCAT"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td><?php echo $row["vendorcode"]; ?></td>
		<td><?php echo $row["employee_name"]; ?></td>
		<td> <?php echo $row["accountholdername"]; ?></td>
		<td>EA</td>
		<td></td>
		<td></td>
		<td></td>
		<td><?php echo $row["icmrempass"]; ?></td>
		<td></td>
		<td></td>
		<?php
		 $str = substr($row["account_number"], 0, 3);
		 if($str=='267')
		 {
			 $avi='0'.$row["account_number"];
		 }
	  else{
		    $avi=$row["account_number"];
	    }
		?>
		<td><?php echo "'".$avi; ?></td>
		<td></td>
		<td>Salary <?php echo $month; ?></td>
		<td></td>
		<td></td>
		</tr>
			<?php
		}
		else
		{
		}
		?>
		
		<?php
		if(!empty($row["recovery"]))
		{
			?>
			<tr>
		<td><?php echo $row["BILLCAT"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td><?php echo $row["vendorcode"]; ?></td>
		<td><?php echo $row["employee_name"]; ?></td>
		<td> <?php echo $row["accountholdername"]; ?></td>
		<td>MSC</td>
		<td></td>
		<td></td>
		<td></td>
		<td><?php echo $row["recovery"]; ?></td>
		<td></td>
		<td></td>
		<?php
		 $str = substr($row["account_number"], 0, 3);
		 if($str=='267')
		 {
			 $avi='0'.$row["account_number"];
		 }
	  else{
		    $avi=$row["account_number"];
	    }
		?>
		<td><?php echo "'".$avi; ?></td>
		<td></td>
		<td>Salary <?php echo $month; ?></td>
		<td></td>
		<td></td>
		</tr>
			<?php
		}
		else
		{
		}
		?>
		
		<?php
		if(!empty($row["other_ded_amt1"]) or !empty($row["other_ded_amt2"]) or !empty($row["other_ded_amt3"]) or !empty($row["other_ded_amt4"]) or !empty($row["other_ded_amt5"]) or !empty($row["EAT"]) or !empty($row["GSLI"]))
		{
			?>
			<tr>
		<td><?php echo $row["BILLCAT"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td><?php echo $row["vendorcode"]; ?></td>
		<td><?php echo $row["employee_name"]; ?></td>
		<td> <?php echo $row["accountholdername"]; ?></td>
		<td>OTH</td>
		<td></td>
		<td></td>
		<td></td>
		<td><?php echo $row["other_ded_amt1"] + $row["other_ded_amt2"] + $row["other_ded_amt3"] + $row["other_ded_amt4"] + $row["other_ded_amt5"] + $row["EAT"] + $row["GSLI"]; ?></td>
		<td></td>
		<td></td>
		<?php
		 $str = substr($row["account_number"], 0, 3);
		 if($str=='267')
		 {
			 $avi='0'.$row["account_number"];
		 }
	  else{
		    $avi=$row["account_number"];
	    }
		?>
		<td><?php echo "'".$avi; ?></td>
		<td></td>
		<td>Salary <?php echo $month; ?></td>
		<td></td>
		<td></td>
		</tr>
		<?php
		}
		else
		{
		}
		?>
		
		<?php
		if($row["icomputer_amount"]!=0)
		{
			?>
			<tr>
		<td><?php echo $row["BILLCAT"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td><?php echo $row["vendorcode"]; ?></td>
		<td><?php echo $row["employee_name"]; ?></td>
		<td> <?php echo $row["accountholdername"]; ?></td>
		<td>CA</td>
		<td></td>
		<td></td>
		<td></td>
		<td><?php echo $row["icomputer_amount"]; ?></td>
		<td></td>
		<td></td>
		<?php
		 $str = substr($row["account_number"], 0, 3);
		 if($str=='267')
		 {
			 $avi='0'.$row["account_number"];
		 }
	  else{
		    $avi=$row["account_number"];
	    }
		?>
		<td><?php echo "'".$avi; ?></td>
		<td></td>
		<td>Salary <?php echo $month; ?></td>
		<td></td>
		<td></td>
		</tr>
			<?php
		}
		else
		{
		}
		?>
		
		<?php
		if($row["icar_amount"]!=0 OR $row["icycle_amount"]!=0 OR $row["iscooter_amount"]!=0)
		{
			?>
			<tr>
		<td><?php echo $row["BILLCAT"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td><?php echo $row["vendorcode"]; ?></td>
		<td><?php echo $row["employee_name"]; ?></td>
		<td> <?php echo $row["accountholdername"]; ?></td>
		<td>VA</td>
		<td></td>
		<td></td>
		<td></td>
		<td><?php echo $row["icar_amount"] + $row["icycle_amount"] + $row["iscooter_amount"];?></td>
		<td></td>
		<td></td>
		<?php
		 $str = substr($row["account_number"], 0, 3);
		 if($str=='267')
		 {
			 $avi='0'.$row["account_number"];
		 }
	  else{
		    $avi=$row["account_number"];
	    }
		?>
		<td><?php echo "'".$avi; ?></td>
		<td></td>
		<td>Salary <?php echo $month; ?></td>
		<td></td>
		<td></td>
		</tr>
			<?php
		}
		else
		{
		}
		?>
		
		<?php
		if($row["ihba_amount"]!=0)
		{
			?>
			<tr>
		<td><?php echo $row["BILLCAT"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td><?php echo $row["vendorcode"]; ?></td>
		<td><?php echo $row["employee_name"]; ?></td>
		<td> <?php echo $row["accountholdername"]; ?></td>
		<td>HBA</td>
		<td></td>
		<td></td>
		<td></td>
		<td><?php echo $row["ihba_amount"];?></td>
		<td></td>
		<td></td>
		<td><?php echo "'".$row["account_number"]; ?></td>
		<td></td>
		<td>Salary <?php echo $month; ?></td>
		<td></td>
		<td></td>
		</tr>
			<?php
		}
		else
		{
		}
		?>
		
		<?php
		if($row["ifestival_amount"]!=0)
		{
			?>
			<tr>
		<td><?php echo $row["BILLCAT"]; ?></td>
		<td><?php echo $row["emp_code"]; ?></td>
		<td><?php echo $row["vendorcode"]; ?></td>
		<td><?php echo $row["employee_name"]; ?></td>
		<td> <?php echo $row["accountholdername"]; ?></td>
		<td>FA</td>
		<td></td>
		<td></td>
		<td></td>
		<td><?php echo $row["ifestival_amount"]; ?></td>
		<td></td>
		<td></td>
		<td><?php echo "'".$row["account_number"]; ?></td>
		<td></td>
		<td>Salary <?php echo $month; ?></td>
		<td></td>
		<td></td>
		</tr>
			<?php
		}
		else
		{
		}
		?>
		<?php
		$grossamount = $grossamount + $row["gross_salary"];
		$TotalDeduction = $TotalDeduction + $row["CGHS"] + $row["CGEGIS"] + $row["license_fee"] + $row["income_tax"] +  $row["subs_gpf"] + $row["subs_cpf"] + $row["nps"]
		+ $row["lic"] + $row["edu_cess"] + $row["icmrempass"] + $row["hedu_cess"] + $row["recovery"] + $row["EAT"] + $row["EHS"] + $row["GSLI"] 
		+ $row["other_ded_amt1"] + $row["other_ded_amt2"] + $row["other_ded_amt3"] + $row["other_ded_amt4"] + $row["other_ded_amt5"] 
		+ $row["icar_amount"] + $row["igpf_amount"] + $row["ihba_amount"] + $row["icomputer_amount"] + $row["icycle_amount"] + $row["ifestival_amount"] + $row["iscooter_amount"];
		$netPayble = $grossamount - $TotalDeduction;
	}
	?>
		<tr>
		<td >gross_salary Amount</td>
		<td colspan="9"><?php echo $grossamount; ?></td>
		<td colspan="6"><?php echo $TotalDeduction; ?></td>
		<td> <?php echo $netPayble; ?></td>
		</tr>
		<?php
	}
}
?>