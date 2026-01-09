<?php
$payyear2 = $_POST["salary_year"];
$lastmonth2 = $_POST["salary_month"];
$monthName2 = date("F", mktime(0, 0, 0, $lastmonth2, 10));

?>
<thead bgcolor="#8dc654">
			<tr>
			<th style="font-size:20px"  colspan="11">Change <?php echo $monthName2; ?> <?php echo $payyear2; ?>  Salary Status</th>
			</tr>
				<tr Style="text-align:left">
				<th><input type="checkbox" id="selectall"/></th>
				    <th>S.no</th>
					<th>Employee Code</th>
					<th>Employee Name</th>
					<th>Desgination</th>
					<th>Bill Category</th>
					<th>Paymonth/Payyear</th>
					<th width="200px">Pay Level(Grade Pay)</th>
					<th width="150px">Pay Index(Basic Pay)</th>
					<th width="150px">Verified</th>



				</tr>
			</thead>
			<tbody>
			<?php



			$first=0;
	        $str1="select * from $dbname where paymonth='$lastmonth2'and payyear='".$payyear2."'";

			$i=1;
			$rs=mysqli_query($conn,$str1);

			while($row1=mysqli_fetch_assoc($rs))
			{
			?>
				<tr class="testing">
				<td><input type="checkbox" class="case" name="case[]" value="<?php echo $row1['e_code']; ?>"/></td>
				<td><?php echo $i; ?></td>
					<td><?php echo $row1['e_code']?></td>
					<td><?php echo $row1['e_name']?></td>
					<td><?php echo $row1['e_designation']?></td>
					<td><?php echo $row1['BILLCAT']?></td>
					<td><?php echo $row1['paymonth']?>/<?php echo $row1['payyear']?></td>
					<td><?php echo $row1['pay_level']?>(<?php echo $row1['grade_pay']?>)</td>
					<td><?php echo $row1['pay_index']?>(<?php echo $row1['bp']?>)</td>
					<input type="hidden" class="s_id" name="e_code[]" value="<?php echo $row1['e_code']; ?>"/>
					<input type="hidden" class="s_id" name="s_id[]" value="<?php echo $row1['salary_id']; ?>"/>
					<?php
					if($row1['verify']==1)
					{
						echo'<td align="center"><img width="35px" height="35px" src="pics/right.png"></td>';
					}
					else
					{
						echo'<td align="center"><img width="35px" height="35px" src="pics/wrong.png"></td>';
					}
					?>
					<?php
                   if(@$_SESSION['prevelege1']=='admin' || @$_SESSION['prevelege1']=='user1' || @$_SESSION['prevelege1']== $row1['billcat'])

				   {
				   ?>

				   <?php
				   }
				   else
				   {
					   echo'<td></td>';
				   }
				   ?>

				</tr>


			<?php
			$i++;
			}
			?>

			</tbody>
