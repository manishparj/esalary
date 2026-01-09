<?php
include 'connections/mysqlconn.php';
?>
		<table width="100%" height="72" border="1" bgcolor="#bedf9e" class="search-table">

			<thead bgcolor="#8dc654">
				<tr Style="text-align:left">
					<th>Employee Code</th>
					<th>Employee Name</th>
					<th>Vendor Code</th>
					<th>Account Number</th>
					<th>Account Holder Name</th>
				</tr>
			</thead>
			<tbody>
			<?php
			  $sql = "select * from employee_tbl_1";
			$rs=mysqli_query($conn,$sql);
			while($row1=mysqli_fetch_assoc($rs))
			{
			?>
				<tr>
					<td><?php echo $row1['emp_code']?></td>
					<td><?php echo $row1['Receiving_Party_Name']?></td>
					<td><?php echo $row1['Receving_Party_Code']?></td>
					<td><?php echo $row1['Account_Number']?></td>
					<td><?php echo $row1['accountholdername']?></td>
				</tr>
				
		<?php
		}
		?>
				
			</tbody>
		</table>
	</body>
</html>

