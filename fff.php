<?php  
$Startyear=date('Y');
$endYear=$Startyear-10;

// set start and end year range i.e the start year
$yearArray = range($Startyear,$endYear);
/*Array
(
    [from] => 2019-04-01
    [to] => 2020-03-31
    [days] => 351
    [fromyear] => 2019
    [toyear] => 2020
    [yesterday] => 2020-03-16
)*/

//Current Year
			$date=date('Y-m-d');
			
            $year = date("Y", strtotime($date));
            $month = date("n", strtotime($date));
            $fyearFrom = '';
            $fyearTo = '';
            if ($month <= 3) 
			{
                $fyearFrom = $year - 1;
                $fyearTo = $year;
            } 
			else 
			{
                $fyearFrom = $year;
                $fyearTo = $year + 1;
            }
            $fromDate = ($fyearFrom) . '-04-01';
            $toDate = ($fyearTo) . '-03-31';

            $diff = abs(strtotime($fromDate) - strtotime($date));
            $days = floor($diff / (60 * 60 * 24));
            $yesterday = date('Y-m-d', strtotime($date . "-1 days"));
            $returnArr = ['from' => $fromDate, 'to' => $toDate, 'days' => $days,
                'fromyear' => $fyearFrom, 'toyear' => $fyearTo, 'yesterday' => $yesterday
            ];
			echo'<pre>';
				print_r($returnArr);
				
				
				//Previous Year
		    $year = date("Y", strtotime($date));
            $month = date("n", strtotime($date));
            $fyearFrom = '';
            $fyearTo = '';
            if ($month <= 3) {
                $fyearFrom = $year - 1;
                $fyearTo = $year;
            } else {
                $fyearFrom = $year;
                $fyearTo = $year + 1;
            }
            $fromDate = ($fyearFrom - 1) . '-04-01';
            $toDate = ($fyearTo - 1) . '-03-31';
            $fromDateAlt = '01/04/' . ($fyearFrom - 1);
            $toDateAlt = '31/03/' . ($fyearTo - 1);
            $returnArr = ['from' => $fromDate, 'to' => $toDate, 'fromAlt' => $fromDateAlt, 'toAlt' => $toDateAlt];
            //return $returnArr;
			
			echo'<pre>';
				print_r($returnArr);
			
			
			$year = date("Y", strtotime($date));
            $month = date("n", strtotime($date));
            $fyearFrom = '';
            $fyearTo = '';
            if ($month <= 3) {
                $fyearFrom = $year - 1;
                $fyearTo = $year;
            } else {
                $fyearFrom = $year;
                $fyearTo = $year + 1;
            }
            $fromDate = $fyearFrom . '-04-01';
            $toDate = $fyearTo . '-03-31';

            $returnArr = ['from' => $fyearFrom, 'to' => $fyearTo, 'from_date' => $fromDate, 'to_date' => $toDate];
            echo'<pre>';
				print_r($returnArr);
			
  /*public static function getFinancialYearRange($date) 
  {
            //YYYY-MM-DD
            $year = date("Y", strtotime($date));
            $month = date("n", strtotime($date));
            $fyearFrom = '';
            $fyearTo = '';
            if ($month <= 3) {
                $fyearFrom = $year - 1;
                $fyearTo = $year;
            } else {
                $fyearFrom = $year;
                $fyearTo = $year + 1;
            }
            $fromDate = $fyearFrom . '-04-01';
            $toDate = $fyearTo . '-03-31';

            $returnArr = ['from' => $fyearFrom, 'to' => $fyearTo, 'from_date' => $fromDate, 'to_date' => $toDate];
            return $returnArr;
   }

        public static function getPrevFinancialYearRange($date) 
		{
            $year = date("Y", strtotime($date));
            $month = date("n", strtotime($date));
            $fyearFrom = '';
            $fyearTo = '';
            if ($month <= 3) {
                $fyearFrom = $year - 1;
                $fyearTo = $year;
            } else {
                $fyearFrom = $year;
                $fyearTo = $year + 1;
            }
            $fromDate = ($fyearFrom - 1) . '-04-01';
            $toDate = ($fyearTo - 1) . '-03-31';
            $fromDateAlt = '01/04/' . ($fyearFrom - 1);
            $toDateAlt = '31/03/' . ($fyearTo - 1);
            $returnArr = ['from' => $fromDate, 'to' => $toDate, 'fromAlt' => $fromDateAlt, 'toAlt' => $toDateAlt];
            return $returnArr;
        }

        public static function getCurrentFinancialYearRange($date) 
		{
            $year = date("Y", strtotime($date));
            $month = date("n", strtotime($date));
            $fyearFrom = '';
            $fyearTo = '';
            if ($month <= 3) {
                $fyearFrom = $year - 1;
                $fyearTo = $year;
            } else {
                $fyearFrom = $year;
                $fyearTo = $year + 1;
            }
            $fromDate = ($fyearFrom) . '-04-01';
            $toDate = ($fyearTo) . '-03-31';

            $diff = abs(strtotime($fromDate) - strtotime($date));
            $days = floor($diff / (60 * 60 * 24));
            $yesterday = date('Y-m-d', strtotime($date . "-1 days"));
            $returnArr = ['from' => $fromDate, 'to' => $toDate, 'days' => $days,
                'fromyear' => $fyearFrom, 'toyear' => $fyearTo, 'yesterday' => $yesterday
            ];
            return $returnArr;
        }
		*/
		
		

echo '<select name="fromYear">';
$cur_year = date('Y');
for($year = ($cur_year-10); $year <= ($cur_year+10); $year++) {
    if ($year == $cur_year) {
        echo '<option value="'.$year.'" selected="selected">'.$year.'</option>';
    } else {
        echo '<option value="'.$year.'">'.$year.'</option>';
    }
}               
echo '<select>';


?>

<select name="year">
    <option value="">Select Year</option>
    <?php
    foreach ($yearArray as $year) {
        // this allows you to select a particular year
        $selected = ($year == $Startyear) ? 'selected' : '';
        echo '<option '.$selected.' value="'.$year.'">'.$year.'</option>';
    }
    ?>
</select>


<label class="control-label" for='year'> Year</label>
<select name="year" class="form-control">
<option value="">Select</option>
<?php
$dates = range('2019', date('Y'));
foreach($dates as $date){

    if (date('m', strtotime($date)) <= 6) 
	{//Upto June
        $year = ($date-1) . '-' . $date;
    } 
	else 
	{//After June
        $year = $date . '-' . ($date + 1);
    }

    echo "<option value='$year'>$year</option>";
}
?>
</select>



