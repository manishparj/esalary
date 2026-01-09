<?php

			$url = "upload/PAYSLIP052018000000.xml";
				$xml=simplexml_load_file($url);
				echo'<table>';
				foreach($xml->SAL as $row)
				{
				echo "<b>". $row->EH->NPA ."</b> ||  <b>". $row->EH->BILLCAT. "</b><br>";
				}
				echo'</table>'
?>

