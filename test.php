 <?php
include 'connections/mysqlconn.php';

// Check connection
if (mysqli_connect_errno($conn))
  {
  echo "Failed to connect to MySQL: " . mysqli_connect_error();
  }
           $paymonth=$_REQUEST['paymonth'];
           $payyear=$_REQUEST['payyear'];
           $billcat=$_REQUEST['billcat'];
           $maxecode=$_REQUEST['maxecode'];
	
			$re11="na";
			$re22="na";
			$re33="na";
			$re44="na";
			
//*************************state*******************************************
			$first=0;
			$str11="select * from salary_2019 where paymonth=$paymonth and payyear=$payyear and billcat=$billcat and salary_id>$maxecode order by salary_id limit 0,10";
			$rs11=mysqli_query($conn,$str11);  
			while($row11=mysqli_fetch_array($rs11))
			{	
						  $json[]= array(
						  'e_code' => $row11['e_code'],
							'e_name' => $row11['e_name'],
							'salary_id' => $row11['salary_id']
						);
			}				

			
//********************************************************************
					$r["re11"]=$re11;  // delete all hhs_scd record from mobile
					$r["re22"]=$re22;  // insert records into mobile
					$r["re33"]=$re33;  // tells if insert exist or not
					$r["re44"]=$re44;  // number of records
					print(json_encode($json));
					

					
					/*$jsonstring = json_encode($json);
echo $jsonstring;
mysql_close();*/

		
?>  