<!DOCTYPE html>
<?php
include 'top.php';
include 'connections/mysqlconn.php';

$monthfrom=$_REQUEST['mf'];
$monthto=$_REQUEST['mt'];
$year=$_REQUEST['y'];
@$dbname = "salary_".$_REQUEST['y']."";
$billcatt=$_REQUEST['billcat'];
@$monthf = date("F", mktime(0, 0, 0, $monthfrom, 10));

@$montht = date("F", mktime(0, 0, 0, $monthto, 10));

if ($_SESSION['uid']=='')
{
?>
<script>  window.location.href = "login.php"; </script>
<?php
}
?>
<html>
	<head>

		<script type="text/javascript" src="js/table-script.js"></script>
		<script type="text/javascript" src="js/html-table-search.js"></script>
		 <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
         <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
		<script type="text/javascript">
			$(document).ready(function(){
				$('table.search-table').tableSearch({
					searchText:'Search Value',
					searchPlaceHolder:'Input Value'
				});
			});
		</script>
		<script type="text/javascript">
			$(document).ready(function(){
				$('table.search-tables').tableSearch({
					searchText:'Search Value',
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
function scrollWin(x, y) {
    window.scrollBy(x, y);
}
</script>
	 <style>
buttonn {
    position: fixed;
}
</style>
	</head>
	<body>

<table width="100%" style="height: 100%;" cellpadding="10" cellspacing="0" border="0">

<tr>
<!-- ============ LEFT COLUMN (MENU) ============== -->
<td width="25%" valign="top" bgcolor="#999f8e">
<table width="100%" height="60" border="1" align="left"  bgcolor="#bedf9e" class="search-table">

			<thead bgcolor="#8dc654">
				<tr Style="text-align:Center">
				    <th colspan="2">DA Arrears <button class="overlay" data-toggle="modal" data-target="#modalForm">
    Add DA Arrears
</button>  </th>
				</tr>
			</thead>
			<tbody>


				<?php

				  $sql="select monthfrom, monthto, year from da_arrears GROUP BY monthfrom , monthto, year";
				  @$rss=mysqli_query($conn,$sql);
					while($arrears=mysqli_fetch_assoc($rss))
					{
						$mf=$arrears['monthfrom'];
						$mt=$arrears['monthto'];
						$y=$arrears['year'];

					$monthff = date("F", mktime(0, 0, 0, $mf, 10));
                    $monthtt = date("F", mktime(0, 0, 0, $mt, 10));
					echo'<tr bgcolor="#bfdf9f">
						 <td> '.$monthff.' '.$y.' To '.$monthtt.' '.$y.'</td>
						 <td><a href="da_arrears_view.php?billcat=999&mf='.$mf.'&mt='.$mt.'&y='.$y.'">View</a></td>
					      </tr>';
					}
				?>



			</tbody>
		</table>
</td>

<!-- ============ RIGHT COLUMN (CONTENT) ============== -->

<td width="80%" valign="top" >

		<p><button onclick="scrollWin(0, 10000)">Scroll down</button></p>
<button onclick="PrintDiv();">Print DA Arrears</button>
<div id="divToPrint">
<table border="1" height="100px"  width="100%" align="center"  class="search-table">
<span style="float:right;">Bill Category
<select  onChange="location = this.options[this.selectedIndex].value;" name="billcat" id="billcat">
	<?php
	echo'<option value="da_arrears_view.php?billcat=999&mf='.$monthfrom.'&mt='.$monthto.'&y='.$year.'">All Bills</option>';
	//$sqlquery="select billcat from da_arrears  group by billcat";
	$sqlquery="select billcat from da_arrears";
	$rsss=mysqli_query($conn,$sqlquery);
	@$roww=mysqli_num_rows($rsss);
	while(@$billcat=mysqli_fetch_assoc($rsss))
	{
		if($_GET['billcat']==$billcat['billcat'])
		{
			$sel='selected';
		}
		else
		{
			$sel='';
		}
		if($billcat['billcat']!='')
		{
			echo'<option value="da_arrears_view.php?billcat='.$billcat['billcat'].'&mf='.$monthfrom.'&mt='.$monthto.'&y='.$year.'" '.$sel.'>'.$billcat['billcat'].'</option>';
		}

	}
	?>


</select>
 <thead>
 <tr >
				<td align="center" colspan="8"><strong>DA Arrears <?php echo $monthf?> <?php echo $year?> To <?php echo $montht?> <?php echo $year?></strong></td>

				</tr>

				<tr>
				<th>S.No</th>
					<th width="110">Employee Code</th>
					<th>Employee Name</th>
					<th>Employee Designation</th>
					<th>DA Due</th>
					<th width="110">DA Drown</th>
					<th>Difference</th>
					<th width="110">Action</th>
				</tr>
	</thead>
			<tbody>

			<?php

						$da_due=null;
						$da_drawn=null;
						$da_diffrance=null;
						$i=1;
						if($billcatt!='999')
						{
							$sql="select sum(da_due_new) as da_due_new, sum(da_drawn_old) as da_drawn_old , sum(da_diffrance) as da_diffrance,emp_code from da_arrears where monthf  between '".$monthfrom."' and '".$monthto."' and year='".$year."' and billcat='".$billcatt."' GROUP BY emp_code order by cast(emp_code as unsigned)";

						}
						else
						{
							$sql="select sum(da_due_new) as da_due_new, sum(da_drawn_old) as da_drawn_old , sum(da_diffrance) as da_diffrance,emp_code from da_arrears where monthf  between '".$monthfrom."' and '".$monthto."' and year='".$year."' GROUP BY emp_code order by cast(emp_code as unsigned)";


						}

							@$rss=mysqli_query($conn,$sql);
							while($arrears=mysqli_fetch_assoc($rss))
							{
							$rs=mysqli_query($conn,"select * from employee_details where emp_code=".$arrears['emp_code']);
							$row1=mysqli_fetch_assoc($rs);
								@$da_diffrance+=$arrears['da_diffrance'];
								@$da_drawn+=$arrears['da_drawn_old'];
								@$da_due+=$arrears['da_due_new'];


						?>
						<tr>
						<td><?php echo $i ;?></td>
							<td><?php echo $arrears['emp_code'] ;?></td>
							<td><?php echo $row1['employee_name'] ;?></td>
							<td><?php echo $row1['designation'] ;?></td>
							<td align="right"><?php echo round($arrears['da_due_new']) ;?></td>
							<td align="right"><?php echo round($arrears['da_drawn_old']) ;?></td>
							<td align="right"><?php echo round($arrears['da_diffrance']) ;?></td>
							<td><?php echo'<a href="da_arrears_view_break.php?empcode='.$arrears['emp_code'].'&mf='.$monthfrom.'&mt='.$monthto.'&y='.$year.'&billcat='.$_GET['billcat'].'">';?>View Break-up</a></td>
						</tr>
					<?php
							  $i++;
							}
							echo'<tr>
							<td align="right" colspan="4"><strong>Total</strong></td>
							<td align="right"><strong>'.$da_due.'</strong></td>
							<td align="right"><strong>'.$da_drawn.'</strong></td>
							<td align="right" colspan="1"><strong>'.$da_diffrance.'</strong></td>
							<td align="right"><strong></strong></td>
							</tr>';



				?>

  </tbody>
</table>
<br><br>
</div>

</td>

</tr>

<style>
.modal fade {
    position: fixed;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
   background-color: black;
   background-color: rgba(0, 0, 0, 0.4);
   -webkit-transition: 0.5s;
overflow: auto;

	  transition: all 0.3s linear;;
    opacity: 0;
    visibility: hidden;
    transform: scale(1.1);
    transition: visibility 0s linear 0.25s, opacity 0.25s 0s, transform 0.25s;
}
.modal-content {
    position: absolute;
    top: 40%;
    left: 56%;
    transform: translate(-50%, -50%);
    background-color: white;
    padding: 1rem 1.5rem;
    width: 28rem;
    border-radius: 0.5rem;
	background-color: #fefefe;
}
.close-button {
    float: right;
    width: 1.5rem;
    line-height: 1.5rem;
    text-align: center;
    cursor: pointer;
    border-radius: 0.25rem;
    background-color: lightgray;
}
.close-button:hover {
    background-color: darkgray;
}
.show-modal {
    opacity: 1;
    visibility: visible;
    transform: scale(1.0);
    transition: visibility 0s linear 0s, opacity 0.25s 0s, transform 0.25s;
}
.modal-footer
{
	padding-left:164px;
}

.form-group
{
	padding-left:8px;

}
.modal-title
{
	padding-left:164px;

}


</style>
<script>
var modal = document.querySelector(".modalForm");
var trigger = document.querySelector(".trigger");
var closeButton = document.querySelector(".close-button");

function toggleModal() {
    modal.classList.toggle("show-modal");
}

function windowOnClick(event) {
    if (event.target === modal) {
        toggleModal();
    }
}


</script>
	<div style="display:none" class="modal fade" id="modalForm" role="dialog">

    <div class="modal-dialog">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header">




                <h4 class="modal-title" id="myModalLabel">Create DA Arrears</h4>
            </div>
            <hr>
            <!-- Modal Body -->
            <div class="modal-body">
                <p class="statusMsg"></p>
                <form  method="post" action="arrears_function.php">
                    <div id="modal-content" class="form-group">
                        <label for="inputName">Month From</label>
                       <select required name="month_from" id="month_from" required  id="month_from">
						<?php
						for($i=1;$i<=12;$i++)
						{
							$monthName = date("F", mktime(0, 0, 0, $i, 10));
							echo'<option value='.$i.'>'.$monthName.'</option>';
						}
						?>
					   </select>

                        <label for="inputName">Month To</label>
                        <select required name="month_to" id="month_to" required  id="month_to">

							<?php
							for($i=1;$i<=12;$i++)
							{
								$monthName = date("F", mktime(0, 0, 0, $i, 10));
								echo'<option value='.$i.'>'.$monthName.'</option>';
							}
							?>
						   </select>

						<label for="inputName">Year</label>
                       <select required name="year" id="year" required  id="year">
						<?php
						for($i=2021;$i<=2022;$i++)
						{

							echo'<option value='.$i.'>'.$i.'</option>';
						}
						?>
					   </select>

                    </div>



            <!-- Modal Footer -->
			<br><br>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
             <input type="submit" name="create_da_arreras" value="Create DA Arrears"/>
            </div>
			   </form>
        </div>
    </div>
</div>

</table>
<script type="text/javascript">
    function doPreview()
    {
       var month_from=document.getElementById('month_from').value;
		var month_to=document.getElementById('month_to').value;
		 var year=document.getElementById('year').value;
       $.ajax({

  type: 'post',

  url: 'ajax.php',

  data:{
   salary_month:salary_month,
   salary_year:salary_year,
  },
    }
</script>
<script>
function submitContactForm()
{
	var month_from = $('#month_from').val();
    var month_to = $('#month_to').val();
    var year = $('#year').val();
	alert(year);
  	window.location='arrears_function.php?create_da_arreras='+create_da_arreras+'&month_from='+month_from+'&month_to='+month_to+'&year='+year;

	$.post('arrears_function.php', {oauth_provider:'facebook',userData: JSON.stringify(userData)}, function(data){ return true; });
}
</script>


	</body>
<html>
