
<?php
include 'top.php';
include 'connections/mysqlconn.php';
if ($_SESSION['uid']=='')
{
	echo'<script>  window.location.href = "login.php"; </script>';
}
@$payyear=$_REQUEST['payyear'];
@$paymonth=$_REQUEST['salary_month'];
$dbname = "salary_".$_SESSION['tablename']."";
?>

<script type="text/JavaScript">
<!--
function MM_jumpMenu1(targ,selObj,restore)
{ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}
//-->
</script>

<script type="text/javascript">
// Getgross function create the gross salary//
function getgross()
{

   var bp =Number(document.getElementById("bp").value);
   var npa =Number(document.getElementById("npa").value);
   var spay =Number(document.getElementById("spay").value);
   var da =Number(document.getElementById("da").value);
   var hra =Number(document.getElementById("hra").value);
   var ta =Number(document.getElementById("ta").value);
   var empshare =Number(document.getElementById("empshare").value);
   var da_on_ta =Number(document.getElementById("da_on_ta").value);
   var CONV_HCAP =Number(document.getElementById("CONV_HCAP").value);
   var dress_allowance =Number(document.getElementById("dress_allowance").value);
   var dep_allow =Number(document.getElementById("dep_allow").value);
   var epf =Number(document.getElementById("epf").value);
   var nps_emp_share_arrears =Number(document.getElementById("nps_emp_share_arrears").value);
   var chknps= Number(document.getElementById("chknps").value);  // added by manjeet

	if(chknps==1)
   var gsalary = bp+npa+spay+da+empshare+hra+ta+da_on_ta+CONV_HCAP+dress_allowance+nps_emp_share_arrears+dep_allow+epf; // by manjeet
	else
	{
   var nps_emp_share =Number(document.getElementById("nps_emp_share").value);  // added by manjeet
   var gsalary = bp+npa+spay+da+nps_emp_share+hra+ta+da_on_ta+CONV_HCAP+dress_allowance+nps_emp_share_arrears+dep_allow+epf; // replaced empshare with nps_emp_share by manjeet
	}
   //var gsalary = bp+npa+spay+da+empshare+hra+ta+da_on_ta+CONV_HCAP+dress_allowance+nps_emp_share_arrears+dep_allow+epf; // by manjeet
//   var gsalary = bp+npa+spay+da+nps_emp_share+hra+ta+da_on_ta+CONV_HCAP+dress_allowance+nps_emp_share_arrears+dep_allow+epf;  //replaced empshare with nps_emp_share
     document.getElementById("gross_salary").value= gsalary;

}
</script>

<script type="text/javascript">
// Getgross function create the gross salary//
function getnpsempshare()
{

if(empshare>0)
   {
   var empshare =Number(document.getElementById("empshare").value);
   var bp =Number(document.getElementById("bp").value);
   var npa =Number(document.getElementById("npa").value);
   var da =Number(document.getElementById("da").value);


   var empshare = (bp+npa+da*14)/100;
     document.getElementById("empshare").value= Math.round(empshare);
	 document.getElementById("empshare1").value= Math.round(empshare);

   }
   var empshare =Number(document.getElementById("empshare").value);
   var bp =Number(document.getElementById("bp").value);
   var npa =Number(document.getElementById("npa").value);
   var da =Number(document.getElementById("da").value);
	//var nsp_sub = (bp+npa+da*10)/100;
	var nps_sub = (bp+npa+da)*10/100
	 document.getElementById("nps").value= Math.round(nps_sub);
	// document.getElementById("empshare1").value= Math.round(nps_sub);
	// alert(nps_sub);
}
</script>


<script type="text/javascript">
function getalldedu()
{
// getalldedu function create the all Deduction//
   var subs_cpf =Number(document.getElementById("subs_cpf").value);
   var subs_gpf =Number(document.getElementById("subs_gpf").value);
   var nps =Number(document.getElementById("nps").value);
   var empshare1 =Number(document.getElementById("empshare1").value);
   var CGEGIS =Number(document.getElementById("CGEGIS").value);
   var CGHS =Number(document.getElementById("CGHS").value);
   var EAT =Number(document.getElementById("EAT").value);
   var EHS =Number(document.getElementById("EHS").value);
   var GSLI =Number(document.getElementById("GSLI").value);
   var ded_epf =Number(document.getElementById("ded_epf").value);
   var income_tax =Number(document.getElementById("income_tax").value);
   var edu_cess =Number(document.getElementById("edu_cess").value);
   var hedu_cess =Number(document.getElementById("hedu_cess").value);
   var lic =Number(document.getElementById("lic").value);
	 var license_fee =Number(document.getElementById("license_fee").value);
   var recovery =Number(document.getElementById("recovery").value);
  var other_ded_amt1 =Number(document.getElementById("other_ded_amt1").value);
  var other_ded_amt2 =Number(document.getElementById("other_ded_amt2").value);
  var other_ded_amt3 =Number(document.getElementById("other_ded_amt3").value);
  var other_ded_amt4 =Number(document.getElementById("other_ded_amt4").value);
  var other_ded_amt5 =Number(document.getElementById("other_ded_amt5").value);
  var icmrempass =Number(document.getElementById("icmrempass").value);

  // var govt_qtr =Number(document.getElementById("govt_qtr").value);
   //var hra_ded =Number(document.getElementById("hra_ded").value);

  // var security_fee =Number(document.getElementById("security_fee").value);
  // var water_bill =Number(document.getElementById("water_bill").value);
   //var electricity_bill =Number(document.getElementById("electricity_bill").value);

   var icar_amountt =Number(document.getElementById("icar_amountt").value);
   var icar_amountt =Number(document.getElementById("icar_amountt").value);
   var igpf_amountt =Number(document.getElementById("igpf_amountt").value);
   var ihba_amountt =Number(document.getElementById("ihba_amountt").value);
   var ifan_amountt =Number(document.getElementById("ifan_amountt").value);
   var icycle_amountt =Number(document.getElementById("icycle_amountt").value);
   var iscooter_amountt =Number(document.getElementById("iscooter_amountt").value);
   var ifestival_amountt =Number(document.getElementById("ifestival_amountt").value);
   var icomputer_amountt =Number(document.getElementById("icomputer_amountt").value);

   var nps_emp_share_arrears =Number(document.getElementById("nps_emp_share_arrears1").value);
   var nps_subscription_arrears =Number(document.getElementById("nps_subscription_arrears").value);

   var chknps= Number(document.getElementById("chknps").value);  // added by manjeet

	if(chknps==1)
	{
   var alldudection = subs_cpf+subs_gpf+nps+empshare1+CGEGIS+EAT+EHS+GSLI+CGHS+income_tax+edu_cess+hedu_cess+lic+recovery
       +icmrempass+license_fee+icar_amountt+igpf_amountt+ihba_amountt+ded_epf
	   +ifan_amountt+icycle_amountt+iscooter_amountt+ifestival_amountt+icomputer_amountt+other_ded_amt1+other_ded_amt2+
	   other_ded_amt3+other_ded_amt4+other_ded_amt5+nps_emp_share_arrears+nps_subscription_arrears;
	}
	else
	{
    var nps_emp_share1 =Number(document.getElementById("nps_emp_share1").value);  //added by manjeet

	var alldudection = subs_cpf+subs_gpf+nps+nps_emp_share1+CGEGIS+EAT+EHS+GSLI+CGHS+income_tax+edu_cess+hedu_cess+lic+recovery
       +icmrempass+license_fee+icar_amountt+igpf_amountt+ihba_amountt+ded_epf
	   +ifan_amountt+icycle_amountt+iscooter_amountt+ifestival_amountt+icomputer_amountt+other_ded_amt1+other_ded_amt2+
	   other_ded_amt3+other_ded_amt4+other_ded_amt5+nps_emp_share_arrears+nps_subscription_arrears;  //empshare1 is replaced by nps_emp_share1
	}

/*    var alldudection = subs_cpf+subs_gpf+nps+empshare1+CGEGIS+EAT+EHS+GSLI+CGHS+income_tax+edu_cess+hedu_cess+lic+recovery
       +icmrempass+license_fee+icar_amountt+igpf_amountt+ihba_amountt+ded_epf
	   +ifan_amountt+icycle_amountt+iscooter_amountt+ifestival_amountt+icomputer_amountt+other_ded_amt1+other_ded_amt2+
	   other_ded_amt3+other_ded_amt4+other_ded_amt5+nps_emp_share_arrears+nps_subscription_arrears;
  */
    document.getElementById("alldudection").value= alldudection;
}
</script>
<script type="text/javascript">
// getallvalue function make npa //
function getallvalue()
{

	var bp=Number(document.getElementById("bp").value);
	var resnpa=Number(document.getElementById("resnpa").value);
	if(resnpa==1)
	{
			var npabasic =  bp*20/100;
			var bpnap = bp+npabasic;
			   if(bpnap>237500)
			   {
				   var npaa=237500-bp;
				   if(npaa<0)
				   {
					   document.getElementById("npa").value= 0;

				   }
				   else
				   {
					   document.getElementById("npa").value= npaa;
				   }
			   }
			   else
			   {
				   document.getElementById("npa").value = npabasic;
			   }

			   //create da using npa//
				 var npa =Number(document.getElementById("npa").value);
				 var daa =Number(document.getElementById("daa").value);
				 var da  =(bp+npa)*daa/100;
				     document.getElementById("da").value= Math.round(da);

	}
	else
	{
			 var npa =Number(document.getElementById("npa").value);
			 var daa =Number(document.getElementById("daa").value);
			 var da  =(bp+npa)*daa/100;
				 document.getElementById("da").value= da;
	}
	//hra
	            var gaaa=document.getElementById("gaaa").value;
	            var hraa =Number(document.getElementById("hraa").value);
				var hra=bp*hraa/100;

				if(gaaa=='Yes')
				{
					document.getElementById("hra").value= 0;
					document.getElementById("hra_ded").value= hra;

				}
				else
				{
					document.getElementById("hra").value= hra;
					document.getElementById("hra_ded").value= 0;
				}

	//TA
	 var checkta=document.getElementById("checkta").value;
	 var paylevel =Number(document.getElementById("plevel").value);
	 var daa =Number(document.getElementById("daa").value);
	 var da =Number(document.getElementById("da").value);
	 if(checkta=='Yes')
	 {

		   if(paylevel==14)
			{

				var tta=15750;
				document.getElementById("ta").value= tta;
				var daonta=tta*daa/100;
				document.getElementById("da_on_ta").value= Math.round(daonta);
			}

	      else if(paylevel>=9)
			{

				var tta=3600;
				document.getElementById("ta").value= tta;
				var daonta=tta*daa/100;
				document.getElementById("da_on_ta").value= Math.round(daonta);
			}

			else if(paylevel>=3 && paylevel<=8)
			{

				var tta=1800;
				document.getElementById("ta").value= tta;
				var daonta=tta*daa/100;
				document.getElementById("da_on_ta").value= Math.round(daonta);

			}
			else
			{
				if(bp>=24200)
				{
					var tta=1800;
					document.getElementById("ta").value= tta;
					var daonta=tta*daa/100;
					document.getElementById("da_on_ta").value= Math.round(daonta);
				}
				else
				{
					var tta=900;
					document.getElementById("ta").value= tta;
					var daonta=tta*daa/100;
					document.getElementById("da_on_ta").value= Math.round(daonta);
				}

			}
	 }
	 else
	 {
		 document.getElementById("ta").value= 0;
		 document.getElementById("da_on_ta").value= 0;
	 }
	 /* edu_cess and hreedu_cess
	 var income_tax = Number(document.getElementById("income_tax").value);
	 if(income_tax==0)
	 {
		 document.getElementById("edu_cess").value= 0;
		 document.getElementById("hedu_cess").value= 0;
	 }
	 else
	 {
		var edu_cess = Math.round(income_tax*3/100);
		var hedu_cess = Math.round(income_tax*1/100);
		document.getElementById("edu_cess").value= edu_cess;
		document.getElementById("hedu_cess").value= hedu_cess;
	 }
	 */

}
</script>

<script type="text/javascript">
function getdaonta()
{
  var ta=Number(document.getElementById("ta").value);

  var daa=Number(document.getElementById("daa").value);

  var daonta=ta*daa/100;
  document.getElementById("da_on_ta").value= daonta;

}
</script>

<script>
function getnesalary()
{

   var gross_salary =Number(document.getElementById("gross_salary").value);
   var alldudection =Number(document.getElementById("alldudection").value);
   var net_salary = gross_salary - alldudection;
   document.getElementById("net_salary").value= net_salary;
}



</script>

<script src="jquery.min.js"></script>
<script type="text/javascript">
// Getgross function create the gross salary//
$(document).ready(function(){
/*    manjeet 12-01-2022
   var empshare =Number(document.getElementById("empshare").value);
   if(empshare>0)
   {
   var bp =Number(document.getElementById("bp").value);
   var npa =Number(document.getElementById("npa").value);
  // var da =Number(document.getElementById("da").value);
   var da =(bp+npa)*31/100;
   var totot= bp+npa+da;
   var empshare = (totot*14)/100;
   //alert(da);
   document.getElementById("empshare").value= Math.round(empshare);
   document.getElementById("empshare1").value= Math.round(empshare);

   }
*/
});
</script>
<script>
$(document).ready(function(){

	var ta=Number(document.getElementById("ta").value);
  var daa=Number(document.getElementById("daa").value);
  var daonta=ta*daa/100;
  document.getElementById("da_on_ta").value= daonta;
});
</script>
<script>
$(document).ready(function(){

	var bp=Number(document.getElementById("bp").value);
	var resnpa=Number(document.getElementById("resnpa").value);
	if(resnpa==1)
	{
			var npabasic =  bp*20/100;
			var bpnap = bp+npabasic;
			   if(bpnap>237500)
			   {
				   var npaa=237500-bp;
				   if(npaa<0)
				   {
					   document.getElementById("npa").value= 0;

				   }
				   else
				   {
					   document.getElementById("npa").value= npaa;
				   }
			   }
			   else
			   {
				   document.getElementById("npa").value = npabasic;
			   }
			   //create da using npa//
				 var npa =Number(document.getElementById("npa").value);
				 var daa =Number(document.getElementById("daa").value);
				 var da  =(bp+npa)*daa/100;
				     document.getElementById("da").value= Math.round(da);

	}
	else
	{
			 var npa =Number(document.getElementById("npa").value);
			 var daa =Number(document.getElementById("daa").value);
			 var da  =(bp+npa)*daa/100;
				 document.getElementById("da").value= da;
	}
//============================================  manjeet 12-02-2022==============
   var totot= bp+npa+da;
   var empshare = (totot*14)/100;
   //alert(da);
   document.getElementById("empshare").value= Math.round(empshare);
   document.getElementById("empshare1").value= Math.round(empshare);
//=================================================================================
	//hra



	            var gaaa=document.getElementById("gaaa").value;
	            var hraa =Number(document.getElementById("hraa").value);
				var hra=bp*hraa/100;

				if(gaaa=='Yes')
				{

				    document.getElementById("hra").value= 0;
					document.getElementById("hra_ded").value= hra;
				}
				else
				{

					document.getElementById("hra").value= hra;
					document.getElementById("hra_ded").value= 0;
				}

	//TA
	 var checkta=document.getElementById("checkta").value;
	 var paylevel =Number(document.getElementById("plevel").value);
	 var daa =Number(document.getElementById("daa").value);
	 var da =Number(document.getElementById("da").value);
	 if(checkta=='Yes')
	 {

		  if(paylevel==14)
			{

				var tta=15750;
				document.getElementById("ta").value= tta;
				var daonta=tta*daa/100;
				document.getElementById("da_on_ta").value= Math.round(daonta);
			}
	      else if(paylevel>=9)
			{

				var tta=3600;
				document.getElementById("ta").value= tta;
				var daonta=tta*daa/100;
				document.getElementById("da_on_ta").value= Math.round(daonta);
			}
			else if(paylevel>=3 && paylevel<=8 || bp>24200)
			{

				var tta=1800;
				document.getElementById("ta").value= tta;
				var daonta=tta*daa/100;
				document.getElementById("da_on_ta").value= Math.round(daonta);

			}
			else
			{
				var tta=900;
				document.getElementById("ta").value= tta;
				var daonta=tta*daa/100;
				document.getElementById("da_on_ta").value= Math.round(daonta);
			}
	 }
	 else
	 {
		 document.getElementById("ta").value= 0;
		 document.getElementById("da_on_ta").value= 0;
	 }
	 // edu_cess and hedu_cess
	/* var income_tax = Number(document.getElementById("income_tax").value);
	 if(income_tax==0)
	 {
		 document.getElementById("edu_cess").value= 0;
		 document.getElementById("hedu_cess").value= 0;
	 }
	 else
	 {
		var edu_cess = Math.round(income_tax*3/100);
		var hedu_cess = Math.round(income_tax*1/100);
		document.getElementById("edu_cess").value= edu_cess;
		document.getElementById("hedu_cess").value= hedu_cess;
	 }

 */

//getallvalue(); getalldedu(); getnesalary();  //by manjeet 12-01-2022

});
</script>

<script>
$(document).ready(function(){

   var bp =Number(document.getElementById("bp").value);
   var npa =Number(document.getElementById("npa").value);
   var spay =Number(document.getElementById("spay").value);
   var da =Number(document.getElementById("da").value);
   var empshare =Number(document.getElementById("empshare").value);
   var hra =Number(document.getElementById("hra").value);
   var ta =Number(document.getElementById("ta").value);
   var da_on_ta =Number(document.getElementById("da_on_ta").value);
   var CONV_HCAP =Number(document.getElementById("CONV_HCAP").value);
   var dress_allowance =Number(document.getElementById("dress_allowance").value);
   var epf =Number(document.getElementById("epf").value);
   var dep_allow =Number(document.getElementById("dep_allow").value);
   var nps_emp_share_arrears =Number(document.getElementById("nps_emp_share_arrears").value);
   var chknps= Number(document.getElementById("chknps").value);  // added by manjeet
	if(chknps=="1")
   var gsalary = bp+npa+spay+da+empshare+hra+ta+da_on_ta+CONV_HCAP+dress_allowance+nps_emp_share_arrears+dep_allow+epf; // by manjeet
	else
	{
   var nps_emp_share =Number(document.getElementById("nps_emp_share").value);  // added by manjeet
   var gsalary = bp+npa+spay+da+nps_emp_share+hra+ta+da_on_ta+CONV_HCAP+dress_allowance+nps_emp_share_arrears+dep_allow+epf; // replaced empshare with nps_emp_share by manjeet
	}

   document.getElementById("gross_salary").value=gsalary;

});
</script>



<script>
$(document).ready(function(){

   var subs_cpf =Number(document.getElementById("subs_cpf").value);
   var subs_gpf =Number(document.getElementById("subs_gpf").value);
   var nps =Number(document.getElementById("nps").value);
   var CGEGIS =Number(document.getElementById("CGEGIS").value);
   var CGHS =Number(document.getElementById("CGHS").value);
   var EAT =Number(document.getElementById("EAT").value);
   var EHS =Number(document.getElementById("EHS").value);
   var GSLI =Number(document.getElementById("GSLI").value);
   var ded_epf =Number(document.getElementById("ded_epf").value);
   var income_tax =Number(document.getElementById("income_tax").value);
    var empshare1 =Number(document.getElementById("empshare1").value);
   var edu_cess =Number(document.getElementById("edu_cess").value);
   var hedu_cess =Number(document.getElementById("hedu_cess").value);
   var lic =Number(document.getElementById("lic").value);
   var recovery =Number(document.getElementById("recovery").value);
   var license_fee =Number(document.getElementById("license_fee").value);
  var other_ded_amt1 =Number(document.getElementById("other_ded_amt1").value);
  var other_ded_amt2 =Number(document.getElementById("other_ded_amt2").value);
  var other_ded_amt3 =Number(document.getElementById("other_ded_amt3").value);
  var other_ded_amt4 =Number(document.getElementById("other_ded_amt4").value);
  var other_ded_amt5 =Number(document.getElementById("other_ded_amt5").value);
  var icmrempass =Number(document.getElementById("icmrempass").value);

   //var govt_qtr =Number(document.getElementById("govt_qtr").value);
   //var hra_ded =Number(document.getElementById("hra_ded").value);

   //var security_fee =Number(document.getElementById("security_fee").value);
  // var water_bill =Number(document.getElementById("water_bill").value);
  //var electricity_bill =Number(document.getElementById("electricity_bill").value);

   var icar_amountt =Number(document.getElementById("icar_amountt").value);
   var icar_amountt =Number(document.getElementById("icar_amountt").value);
   var igpf_amountt =Number(document.getElementById("igpf_amountt").value);
   var ihba_amountt =Number(document.getElementById("ihba_amountt").value);
   var ifan_amountt =Number(document.getElementById("ifan_amountt").value);
   var icycle_amountt =Number(document.getElementById("icycle_amountt").value);
   var iscooter_amountt =Number(document.getElementById("iscooter_amountt").value);
   var ifestival_amountt =Number(document.getElementById("ifestival_amountt").value);
   var icomputer_amountt =Number(document.getElementById("icomputer_amountt").value);

     var nps_emp_share_arrears =Number(document.getElementById("nps_emp_share_arrears1").value);
   var nps_subscription_arrears =Number(document.getElementById("nps_subscription_arrears").value);

   var chknps= Number(document.getElementById("chknps").value);  // added by manjeet

	if(chknps==1)
	{
   var alldudection = subs_cpf+subs_gpf+nps+empshare1+CGEGIS+EAT+EHS+GSLI+CGHS+income_tax+edu_cess+hedu_cess+lic+recovery
       +icmrempass+license_fee+icar_amountt+igpf_amountt+ihba_amountt+ded_epf
	   +ifan_amountt+icycle_amountt+iscooter_amountt+ifestival_amountt+icomputer_amountt+other_ded_amt1+other_ded_amt2+
	   other_ded_amt3+other_ded_amt4+other_ded_amt5+nps_emp_share_arrears+nps_subscription_arrears;
	}
	else
	{
    var nps_emp_share1 =Number(document.getElementById("nps_emp_share1").value);  //added by manjeet
	var alldudection = subs_cpf+subs_gpf+nps+nps_emp_share1+CGEGIS+EAT+EHS+GSLI+CGHS+income_tax+edu_cess+hedu_cess+lic+recovery
       +icmrempass+license_fee+icar_amountt+igpf_amountt+ihba_amountt+ded_epf
	   +ifan_amountt+icycle_amountt+iscooter_amountt+ifestival_amountt+icomputer_amountt+other_ded_amt1+other_ded_amt2+
	   other_ded_amt3+other_ded_amt4+other_ded_amt5+nps_emp_share_arrears+nps_subscription_arrears;  //empshare1 is replaced by nps_emp_share1
	}



    document.getElementById("alldudection").value= alldudection;
});
</script>


<script>
$(document).ready(function(){

   var gross_salary =Number(document.getElementById("gross_salary").value);
   var alldudection =Number(document.getElementById("alldudection").value);
   var net_salary = gross_salary - alldudection;
   document.getElementById("net_salary").value= net_salary;
});
</script>

<?php
$fy=$_SESSION['financialyear'];
@$paybill =$_GET["salary_id"];
@$s= "select * from $dbname where salary_id='".$paybill."' and paymonth='".$_REQUEST['salary_month']."' and payyear='".$_REQUEST['payyear']."'";
@$rs=mysqli_query($conn,$s);
@$row1=mysqli_fetch_assoc($rs);
$s= "select * from employee_details where emp_code='".$row1['e_code']."'";
@$rs=mysqli_query($conn,$s);
@$employee=mysqli_fetch_assoc($rs);
?>
<?php
if(isset($_POST['update']))
{

if($row1['e_code']!='')
	{
	$s="update $dbname set ";
	$s.="e_code='".$employee['emp_code']."',";
	$s.="e_name='".$employee['employee_name']."',";
	$s.="e_designation='".$employee['designation']."',";
	$s.="BILLCAT='".$employee['billcat']."',";
	$s.="paymonth='".$_REQUEST['salary_month']."',";
	$s.="financial_year='".$fy."',";
	$s.="payyear='".$_REQUEST['payyear']."',";
	$s.="icode='".$employee['emp_inst_code']."',";
	$s.="bp='".$_POST['bp']."',";
	$s.="npa='".$_POST['npa']."',";
	$s.="spay='".$_POST['spay']."',";
	$s.="da='".$_POST['da']."',";
	$s.="nps_emp_share='".$_POST['nps_emp_share']."',";
	$s.="nps_emp_share_arrears='".$_POST['nps_emp_share_arrears']."',";
	$s.="nps_emp_share_arrears_ded='".$_POST['nps_emp_share_arrears_ded']."',";
	$s.="nps_subscription_arrears='".$_POST['nps_subscription_arrears']."',";
	$s.="hra='".$_POST['hra']."',";
	$s.="ta='".@$_POST['ta']."',";
	$s.="da_on_ta='".$_POST['da_on_ta']."',";
	$s.="epf='".$_POST['epf']."',";
	$s.="ded_epf='".$_POST['ded_epf']."',";
	$s.="CONV_HCAP='".$_POST['CONV_HCAP']."',";
	$s.="dress_allowance='".$_POST['dress_allowance']."',";
	$s.="verify='".$_POST['verify']."',";
	$s.="subs_cpf='".$_POST['subs_cpf']."',";
	$s.="subs_gpf='".$_POST['subs_gpf']."',";
	$s.="nps='".$_POST['nps']."',";
	$s.="EAT='".$_POST['EAT']."',";
	$s.="EHS='".$_POST['EHS']."',";
	$s.="GSLI='".$_POST['GSLI']."',";
	$s.="CGEGIS='".$_POST['CGEGIS']."',";
	$s.="income_tax='".$_POST['income_tax']."',";
	$s.="edu_cess='".$_POST['edu_cess']."',";
	$s.="hedu_cess='".$_POST['hedu_cess']."',";
	$s.="lic='".@$_POST['lic']."',";
	$s.="recovery='".$_POST['recovery']."',";
	$s.="hra_ded='".$_POST['hra_ded']."',";
	$s.="license_fee='".$_POST['license_fee']."',";
	$s.="electricity_bill='".$_POST['electricity_bill']."',";
	$s.="loan_car='".$_POST['loan_car']."',";
			$s.="i_no_car='".$_POST['i_no_car']."',";
			$s.="total_i_no_car='".$_POST['total_i_no_car']."',";
			$s.="icar_loan_amount='".$_POST['icar_loan_amount']."',";
			$s.="icar_amount='".$_POST['icar_amount']."',";

			$s.="loan_computer='".$_POST['loan_computer']."',";
			$s.="i_no_computer='".$_POST['i_no_computer']."',";
			$s.="total_i_no_computer='".$_POST['total_i_no_computer']."',";
			$s.="icomputer_loan_amount='".$_POST['icomputer_loan_amount']."',";
			$s.="icomputer_amount='".$_POST['icomputer_amount']."',";

			$s.="loan_cycle='".$_POST['loan_cycle']."',";
			$s.="i_no_cycle='".$_POST['i_no_cycle']."',";
			$s.="total_i_no_cycle='".$_POST['total_i_no_cycle']."',";
			$s.="icycle_loan_amount='".$_POST['icycle_loan_amount']."',";
			$s.="icycle_amount='".$_POST['icycle_amount']."',";

			$s.="loan_gpf='".$_POST['loan_gpf']."',";
			$s.="i_no_gpf='".$_POST['i_no_gpf']."',";
			$s.="total_i_no_gpf='".$_POST['total_i_no_gpf']."',";
			$s.="igpf_loan_amount='".$_POST['igpf_loan_amount']."',";
			$s.="igpf_amount='".$_POST['igpf_amount']."',";

			$s.="loan_hba='".$_POST['loan_hba']."',";
			$s.="i_no_hba='".$_POST['i_no_hba']."',";
			$s.="total_i_no_hba='".$_POST['total_i_no_hba']."',";
			$s.="ihba_loan_amount='".$_POST['ihba_loan_amount']."',";
			$s.="ihba_amount='".$_POST['ihba_amount']."',";

			$s.="loan_scooter='".$_POST['loan_scooter']."',";
			$s.="i_no_scooter='".$_POST['i_no_scooter']."',";
			$s.="total_i_no_scooter='".$_POST['total_i_no_scooter']."',";
			$s.="iscooter_amount='".$_POST['iscooter_amount']."',";

			$s.="loan_festival='".$_POST['loan_festival']."',";
			$s.="i_no_festival='".$_POST['i_no_festival']."',";
			$s.="total_i_no_festival='".$_POST['total_i_no_festival']."',";
			$s.="ifestival_loan_amount='".$_POST['ifestival_loan_amount']."',";
			$s.="ifestival_amount='".$_POST['ifestival_amount']."',";
			$s.="loan_fan='".$_POST['loan_fan']."',";
			$s.="i_no_fan='".$_POST['i_no_fan']."',";
			$s.="total_i_no_fan='".$_POST['total_i_no_fan']."',";
			$s.="ifan_amount='".$_POST['ifan_amount']."',";
			$s.="ifan_loan_amount='".$_POST['ifan_loan_amount']."',";
			$s.="gross_salary='".$_POST['gross_salary']."',";
			$s.="icmrempass='".$_POST['icmrempass']."',";
			$s.="dep_allow='".$_POST['dep_allow']."',";

			$s.="CGHS='".$_POST['CGHS']."',";

	$s.="other_ded1='".$_POST['other_ded1']."',";
	$s.="other_ded2='".$_POST['other_ded2']."',";
	$s.="other_ded3='".$_POST['other_ded3']."',";
	$s.="other_ded4='".$_POST['other_ded4']."',";
	$s.="other_ded5='".$_POST['other_ded5']."',";
	$s.="other_ded_amt1='".$_POST['other_ded_amt1']."',";
	$s.="other_ded_amt2='".$_POST['other_ded_amt2']."',";
	$s.="other_ded_amt3='".$_POST['other_ded_amt3']."',";
	$s.="other_ded_amt4='".$_POST['other_ded_amt4']."',";
	$s.="other_ded_amt5='".$_POST['other_ded_amt5']."',";



	$s.="alldudection='".$_POST['alldudection']."',";
	$s.="net_salary='".$_POST['net_salary']."',";
	$s.="paybilldel='0',";
	$s.="update_date='".date('Y-m-d')."'";
	$s.=" where  salary_id=".$row1['salary_id']."";
	$s.=" and e_code=".$row1['e_code'];

    $s."</br>";
	}
	else
	{
			$s="insert into $dbname set ";
			$s.="e_code='".$employee['emp_code']."',";
			$s.="e_name='".$employee['employee_name']."',";
			$s.="e_designation='".$employee['designation']."',";
			$s.="icode='".$employee['emp_inst_code']."',";
			$s.="paymonth='".$_REQUEST['salary_month']."',";
			$s.="financial_year='".$fy."',";
			$s.="payyear='".$_REQUEST['payyear']."',";
			$s.="bp='".$_POST['bp']."',";
			$s.="npa='".$_POST['npa']."',";
			$s.="spay='".$_POST['spay']."',";
			$s.="da='".$_POST['da']."',";
			$s.="nps_emp_share='".$_POST['nps_emp_share']."',";
			$s.="nps_emp_share_arrears='".$_POST['nps_emp_share_arrears']."',";
			$s.="nps_emp_share_arrears_ded='".$_POST['nps_emp_share_arrears_ded']."',";
			$s.="nps_subscription_arrears='".$_POST['nps_subscription_arrears']."',";
			$s.="hra='".$_POST['hra']."',";
			$s.="ta='".@$_POST['ta']."',";
			$s.="da_on_ta='".$_POST['da_on_ta']."',";
			$s.="CONV_HCAP='".$_POST['CONV_HCAP']."',";
			$s.="subs_cpf='".$_POST['subs_cpf']."',";
			$s.="subs_gpf='".$_POST['subs_gpf']."',";
			$s.="nsp='".$_POST['nsp']."',";
			$s.="CGEGIS='".$_POST['CGEGIS']."',";
			$s.="EAT='".$_POST['EAT']."',";
			$s.="EHS='".$_POST['EHS']."',";
			$s.="GSLI='".$_POST['GSLI']."',";
			$s.="epf='".$_POST['epf']."',";
	        $s.="ded_epf='".$_POST['ded_epf']."',";
			$s.="income_tax='".$_POST['income_tax']."',";
			$s.="edu_cess='".$_POST['edu_cess']."',";
			$s.="lic='".@$_POST['lic']."',";
			$s.="recovery='".$_POST['recovery']."',";
			$s.="CGHS='".$_POST['CGHS']."',";
			$s.="other_ded1='".$_POST['other_ded1']."',";
			$s.="other_ded2='".$_POST['other_ded2']."',";
			$s.="other_ded3='".$_POST['other_ded3']."',";
			$s.="other_ded4='".$_POST['other_ded4']."',";
			$s.="other_ded5='".$_POST['other_ded5']."',";
			$s.="other_ded_amt1='".$_POST['other_ded_amt1']."',";
			$s.="other_ded_amt2='".$_POST['other_ded_amt2']."',";
			$s.="other_ded_amt3='".$_POST['other_ded_amt3']."',";
			$s.="other_ded_amt4='".$_POST['other_ded_amt4']."',";
			$s.="other_ded_amt5='".$_POST['other_ded_amt5']."',";

			$s.="hra_ded='".$_POST['hra_ded']."',";
			$s.="license_fee='".$_POST['license_fee']."',";

			$s.="loan_car='".$_POST['loan_car']."',";
			$s.="i_no_car='".$_POST['i_no_car']."',";
			$s.="total_i_no_car='".$_POST['total_i_no_car']."',";
			$s.="icar_loan_amount='".$_POST['icar_loan_amount']."',";
			$s.="icar_amount='".$_POST['icar_amount']."',";

			$s.="loan_computer='".$_POST['loan_computer']."',";
			$s.="i_no_computer='".$_POST['i_no_computer']."',";
			$s.="total_i_no_computer='".$_POST['total_i_no_computer']."',";
			$s.="icomputer_loan_amount='".$_POST['icomputer_loan_amount']."',";
			$s.="icomputer_amount='".$_POST['icomputer_amount']."',";

			$s.="loan_cycle='".$_POST['loan_cycle']."',";
			$s.="i_no_cycle='".$_POST['i_no_cycle']."',";
			$s.="total_i_no_cycle='".$_POST['total_i_no_cycle']."',";
			$s.="icycle_loan_amount='".$_POST['icycle_loan_amount']."',";
			$s.="icycle_amount='".$_POST['icycle_amount']."',";

			$s.="loan_gpf='".$_POST['loan_gpf']."',";
			$s.="i_no_gpf='".$_POST['i_no_gpf']."',";
			$s.="total_i_no_gpf='".$_POST['total_i_no_gpf']."',";
			$s.="igpf_loan_amount='".$_POST['igpf_loan_amount']."',";
			$s.="igpf_amount='".$_POST['igpf_amount']."',";

			$s.="loan_hba='".$_POST['loan_hba']."',";
			$s.="i_no_hba='".$_POST['i_no_hba']."',";
			$s.="total_i_no_hba='".$_POST['total_i_no_hba']."',";
			$s.="ihba_loan_amount='".$_POST['ihba_loan_amount']."',";
			$s.="ihba_amount='".$_POST['ihba_amount']."',";

			$s.="loan_scooter='".$_POST['loan_scooter']."',";
			$s.="i_no_scooter='".$_POST['i_no_scooter']."',";
			$s.="total_i_no_scooter='".$_POST['total_i_no_scooter']."',";
			$s.="iscooter_amount='".$_POST['iscooter_amount']."',";

			$s.="loan_festival='".$_POST['loan_festival']."',";
			$s.="i_no_festival='".$_POST['i_no_festival']."',";
			$s.="total_i_no_festival='".$_POST['total_i_no_festival']."',";
			$s.="ifestival_loan_amount='".$_POST['ifestival_loan_amount']."',";
			$s.="ifestival_amount='".$_POST['ifestival_amount']."',";
			$s.="loan_fan='".$_POST['loan_fan']."',";
			$s.="i_no_fan='".$_POST['i_no_fan']."',";
			$s.="total_i_no_fan='".$_POST['total_i_no_fan']."',";
			$s.="ifan_amount='".$_POST['ifan_amount']."',";
			$s.="ifan_loan_amount='".$_POST['ifan_loan_amount']."',";
			$s.="gross_salary='".$_POST['gross_salary']."',";
			$s.="icmrempass='".$_POST['icmrempass']."',";
			$s.="alldudection='".$_POST['alldudection']."',";
			$s.="net_salary='".$_POST['net_salary']."',";
			$s.="paybilldel='0',";
			$s.="added_date='".date('Y-m-d')."'";
			$s."</br>";


	}
		if(mysqli_query($conn, $s))
		{
		?>
			<script>  alert('Record updated') </script>
			<?php
			$search='';
			if($_GET['page']!='')
			{
				if($_GET['billcat']!='')
				{
					$search.='&billcat='.$_GET['billcat'].'';
				}
				if($_GET['emp_code']!='')
				{
					$search.='&emp_code='.$_GET['emp_code'].'';
				}
				if($_GET['empcode']!='')
				{
					$search.='&empcode='.$_GET['empcode'].'';
				}
			?>
			<script>  window.location.href = "employee_wise_paybill.php?salary_month=<?php echo $_REQUEST['salary_month'];?>&payyear=<?php echo $_REQUEST['payyear'];?>&salary_id=<?php echo $_REQUEST['salary_id'];?><?php echo $search ?>"; </script>
			<?php
			}
			else
			{
			?>
			<script>  window.location.href = "view_paybill.php?salary_month=<?php echo $_REQUEST['salary_month'];?>&payyear=<?php echo $_REQUEST['payyear'];?>&salary_id=<?php echo $_REQUEST['salary_id'];?>&billcat=<?php echo $_REQUEST['billcat'];?>"; </script>
			<?php
			}
		}
		else
		{
			echo "Some Error";
		}
}
$s="select * from employee_details where emp_code='".$row1['e_code']."'";
@$rs=mysqli_query($conn,$s);
@$employee=mysqli_fetch_assoc($rs);
?>

<body <?php if($employee['gpf_cpf_name']=='NPS') { ?> onload="getnpsempshare();" <?php } ?>>
<form action="#" method="post" id="form1">
<table border="1" width="1140px" height="100px" align="center">
 <tr>
	<tr>
	<td align="center" colspan="10"><strong>Employee Details</strong></td>
	</tr>
   <td><strong>Employee Code</strong></td><td><?php echo $employee['emp_code']?></td>
   <td><strong>Employee Name</strong></td><td><?php echo $employee['employee_name']?></td>
   <td><strong>Employee Designation</strong></td><td><?php echo $employee['designation']?></td>

   </tr>

</table>


<table width="1100px" align="center" height="450px" cellspacing="1" cellpadding="1" border="1">
    <tbody>
	<tr>
	<td  align="center" colspan="12"><strong>Salary Details</strong></td>
	</tr>
	  <tr>
            <td  width="244px" align="center"><strong>Gross Salary</strong></td>
            <td  width="244px" align="center"><strong>General Deduction</strong></td>
            <td style="display:none"  width="244px" align="center"><strong>Govt Quarter Deduction</strong></td>
            <td  width="244px" align="center"><strong>Loan Deductions</strong></td>
        </tr>
<tr>
	<td valign="top" >
		<table border="1" bgcolor="#e6ffcc" style="margin-top:20px;" width="250px" height="100px" cellspacing="1" cellpadding="1">

		<tr>

		<?php
		if($employee['ga']=='Yes')
		{
			echo'<input type="hidden" name="gaa" id="gaaa" value="Yes">';
		}
		else
		{
			echo'<input type="hidden" name="gaa" id="gaaa" value="No">';
		}

		   echo'<td><strong>BASIC SALARY</strong></td>';

			if($row1['bp']==$employee['present_basic_pay'])
			{
				echo'<td>'.$row1['bp'].'</td>';
				?>
				<td><input size="6" type="text" id="bp" onkeyup="getallvalue(); getgross(); getnesalary();<?php if($employee['gpf_cpf_name']=='NPS') { ?> getnpsempshare();<?php } ?>"  name="bp" value="<?php echo @$row1['bp']?>"></td>
			<?php
			}
			else
			{
				echo'<td>'.$row1['bp'].'</td>';
				echo'<td><input size="6" type="text" id="bp" onkeyup="getallvalue(); getgross(); getnesalary();getnpsempshare();"  name="bp" value="'.@$employee['present_basic_pay'].'"></td>';
			}


			?>

		</tr>
		<tr>

		<?php
		echo'<td><strong>NPA</strong></td>';
		if($employee['npa']=='Yes')
		{
			echo'<td>'.$row1['npa'].'</td>';
			echo'<td><input size="6" id="npa" type="text" name="npa" value="'.$row1['npa'].'">
			<input type="hidden" name="resnpa" id="resnpa" value="1"></td>';
		}
		else
		{
			if($row1['bp']!=null){echo'<td>0</td>';}
			echo'<td>0<input size="6" id="npa" type="hidden" name="npa" value="0">
			     <input type="hidden" name="resnpa" id="resnpa" value="0"></td>';
		}
		?>
		</tr>
		<tr>
		<td><strong>SPA</strong></td>
		<?php
	   if($row1['spay']==null)
	   {
		   echo'<td><input size="6" type="text" name="spay" onkeyup="getgross(); getnesalary();" id="spay" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.$row1['spay'].'</td>';
		   echo'<td><input size="6" type="text" name="spay" onkeyup="getgross(); getnesalary();" id="spay" value="'.@$row1['spay'].'"></td>';
	   }
		?>

		</tr>

		<tr>
		<td><strong>DA</strong></td>
		<?php
		$s="select * from da_table where del1=0 and `effective_date`<='$payyear/$paymonth/01' order by da_id desc limit 1";
		@$rs=mysqli_query($conn,$s);
		@$da=mysqli_fetch_assoc($rs);

		    echo'<td>'.$row1['da'].'</td>';
		    echo'<td><input size="6" type="text" name="da" id="da" readonly value="'.@$row1['da'].'">
		         <input type="hidden" name="daa" id="daa" readonly value="'.$da['da_total'].'"</td>';

		?>
  </tr>
  <?php
  if($employee['gpf_cpf_name']=='NPS')
		{
  ?>
	<tr>
		<td><strong>NPS Employer Share</strong></td>
		<?php
			if($row1['nps_emp_share']=='0')
			echo'<td>0</td>';
			else
			echo'<td>'.$row1['nps_emp_share'].'</td>';

		   echo'<td><input size="6" type="text" name="nps_emp_share" onkeyup="getalldedu(); getnesalary();"  id="empshare" value="'.@$row1['nps_emp_share'].'">';
			echo'<input type="hidden" name="chknps" id="chknps" value="1"></td>';

	    ?>

   </tr>
<?php } else
//{ echo'<input type="hidden" name="nps_emp_share" id="empshare" value="0">'; } by manjeet on 12-01-2022
{ echo'<input type="hidden" name="nps_emp_share" id="nps_emp_share" value="0">';
echo'<input type="hidden" name="temp" id="empshare" value="0">';
			echo'<input type="hidden" name="chknps" id="chknps" value="0">';
} ?>



	  <tr>
			<td><strong>HRA</strong></td>
			<?php
			$s="select * from hra_percentage where del1=0 and institute_id='".$_SESSION['institute_id']."'";
				@$rs=mysqli_query($conn,$s);
				@$hr=mysqli_fetch_assoc($rs);
		   if($row1['hra']==null)
		   {
			   echo'<td><input size="6" type="text" name="hra" onkeyup="getgross(); getnesalary();" id="hra"  value="0">
			   <input type="hidden" name="hraa" id="hraa" readonly value="'.$hr['hra_percentage'].'"></td>';

		   }
		   else
		   {
			   echo'<td>'.$row1['hra'].'</td>';
				echo'<td><input size="6" type="text" name="hra" onkeyup="getgross(); getnesalary();" id="hra"  value="'.@$row1['hra'].'">
			   <input type="hidden" name="hraa" id="hraa" readonly value="'.$hr['hra_percentage'].'">
			   </td>';

		   }
			?>
	  </tr>
  <tr>
		<td><strong>TA</strong></td>
		<?php
		if($employee['ta']=='Yes')
		{
		 	   echo'<td>'.$row1['ta'].'</td>';
			   if($employee['pay_level']=='13a')
			   {
				  echo'<input type="hidden" name="plevel" id="plevel" value="13">';
			   }
			   else if($employee['pay_level']=='13o')
			   {
				   echo'<input type="hidden" name="plevel" id="plevel" value="13">';
			   }
			   else
			   {
				  echo'<input type="hidden" name="plevel" id="plevel" value="'.$employee['pay_level'].'">';
			   }

			   echo'<input type="hidden" name="checkta" id="checkta" value="Yes">';
			   echo'<td><input size="6" type="text" name="ta" onkeyup="getdaonta();getgross(); getnesalary();" id="ta" value="'.@$row1['ta'].'"></td>';
		}
		else
		{
			echo'<td>0</td>';
			echo'<input type="hidden" name="checkta" id="checkta" value="No">';
			echo'<input type="hidden" name="plevel" id="plevel" value="0">';
			echo'<td><input size="6" readonly type="text" name="ta" id="ta" value="0"></td></td>';
		}
		?>

		</tr>

		<tr>
		<td><strong>EPF Employer Share</strong></td>
		<?php
	   if(@$row1['epf']==null)
	   {
		   echo'<td><input size="6" type="text" name="epf" onkeyup="getgross(); getnesalary();" id="epf" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.@$row1['epf'].'</td>';
		   echo'<td><input size="6" type="text" name="epf" onkeyup="getgross(); getnesalary();" id="epf" value="'.@$row1['epf'].'"></td>';
	   }
		?>
		</tr>

	<tr>
		<td><strong>DA ON TA</strong></td>
		<?php

		if($employee['ta']=='Yes')
		{
				   echo'<td>'.$row1['da_on_ta'].'</td>';
				   echo'<td><input readonly size="6" type="text" name="da_on_ta"  id="da_on_ta" value="'.@$row1['da_on_ta'].'"></td>';
	     }
		else
		{
			echo'<td>0</td>';
			echo'<td><input size="6" readonly type="text" name="da_on_ta" id="da_on_ta" value="0"></td></td>';
		}
		?>

		</tr>

		<tr>
		<td><strong>Add TA</strong></td>
		<?php
	   if(@$row1['CONV_HCAP']==null)
	   {
		   echo'<td><input size="6" type="text" name="CONV_HCAP" onkeyup="getgross(); getnesalary();" id="CONV_HCAP" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.@$row1['CONV_HCAP'].'</td>';
		   echo'<td><input size="6" type="text" name="CONV_HCAP" onkeyup="getgross(); getnesalary();" id="CONV_HCAP" value="'.@$row1['CONV_HCAP'].'"></td>';
	   }
		?>

		</tr>


		<tr>
		<td><strong>NPS Employer Share Arrears </strong></td>
		<?php
	   if(@$row1['nps_emp_share_arrears']==null)   //=== by manjeet on 12-01-2022
		//if($employee['gpf_cpf_name']=='NPS')
		{
		   echo'<td><input size="6" type="text" name="nps_emp_share_arrears" onkeyup="getgross(); getnesalary();" id="nps_emp_share_arrears" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.@$row1['nps_emp_share_arrears'].'</td>';
		   echo'<td><input size="6" type="text" name="nps_emp_share_arrears" onkeyup="getgross(); getnesalary();" id="nps_emp_share_arrears" value="'.@$row1['nps_emp_share_arrears'].'"></td>';
	   }
		?>
		</tr>
		<tr>
		<td><strong>Dress Allowance</strong></td>
		<?php
	   if(@$row1['dress_allowance']==null)
	   {
		   echo'<td><input size="6" type="text" name="dress_allowance" onkeyup="getgross(); getnesalary();" id="dress_allowance" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.@$row1['dress_allowance'].'</td>';
		   echo'<td><input size="6" type="text" name="dress_allowance" onkeyup="getgross(); getnesalary();" id="dress_allowance" value="'.@$row1['dress_allowance'].'"></td>';
	   }
		?>

		</tr>

		<tr>
		<td><strong>Cash Allowance</strong></td>
		<?php
	   if(@$row1['dep_allow']==null)
	   {
		   echo'<td><input size="6" type="text" name="dep_allow" onkeyup="getgross(); getnesalary();" id="dep_allow" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.@$row1['dep_allow'].'</td>';
		   echo'<td><input size="6" type="text" name="dep_allow" onkeyup="getgross(); getnesalary();" id="dep_allow" value="'.@$row1['dep_allow'].'"></td>';
	   }
		?>
		</tr>







		</table>
	</td>
	<td valign="top" >
			<table border="1"  style="margin-top:20px;" width="250px" height="100px" cellspacing="1" cellpadding="1">
		<?php
		if($employee['gpf_cpf_name']=='GPF')
		{
		?>
		<tr>
		<td><strong>GPF SUBSCRIPTION</strong></td>
		<?php
	   if($row1['subs_gpf']==null)
	   {
		   echo'<td><input size="6" type="text" name="subs_gpf" onkeyup="getalldedu(); getnesalary(); " id="subs_gpf" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.$row1['subs_gpf'].'</td>';
		   echo'<td><input size="6" type="text" name="subs_gpf" onkeyup="getalldedu(); getnesalary();"  id="subs_gpf" value="'.@$row1['subs_gpf'].'"></td>';
	   }
	    ?>

		</tr>
		<?php
		}
		else
		{
			echo'<input size="6" type="hidden" name="subs_gpf" onkeyup="getalldedu(); getnesalary(); " id="subs_gpf" value="0">';
		}
		?>


		<?php
		if($employee['gpf_cpf_name']=='CPF')
		{
		?>
		<tr>
		<td><strong>CPF SUBSCRIPTION</strong></td>
		<?php
	   if($row1['subs_cpf']==null)
	   {
		   echo'<td><input size="6" type="text" name="subs_cpf" onkeyup="getalldedu(); getnesalary(); " id="subs_cpf" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.$row1['subs_cpf'].'</td>';
		   echo'<td><input size="6" type="text" name="subs_cpf" onkeyup="getalldedu(); getnesalary();"  id="subs_cpf" value="'.@$row1['subs_cpf'].'"></td>';
	   }
	    ?>

		</tr>
		<?php
		}
		else
		{
			echo'<input size="6" type="hidden" name="subs_cpf" onkeyup="getalldedu(); getnesalary(); " id="subs_cpf" value="0">';
		}
		?>

			<?php
		if($employee['gpf_cpf_name']=='NPS')
		{
		?>
		<tr>
		<td><strong>NPS SUBSCRIPTION</strong></td>
		<?php
	   if($row1['nps']==null)
	   {
		   echo'<td><input size="6" type="text" name="nps" onkeyup="getalldedu(); getnesalary(); " id="nps" value="0" ></td>';
	   }
	   else
	   {
		   echo'<td>'.$row1['nps'].'</td>';
		   echo'<td><input size="6" type="text" name="nps" onkeyup="getalldedu(); getnesalary();"  id="nps" value="'.@$row1['nps'].'" ></td>';
	   }
	    ?>

		</tr>
		<?php
		}
		else
		{
			echo'<input size="6" type="hidden" name="nps" onkeyup="getalldedu(); getnesalary(); " id="nps" value="0">';
		}
		?>

		<tr>
		<td><strong>EPF Employer Share</strong></td>
		<?php
	   if($row1['ded_epf']==null)
	   {
		   echo'<td><input size="6" type="text" name="ded_epf" onkeyup="getallvalue(); getalldedu(); getnesalary();"  id="ded_epf" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.$row1['ded_epf'].'</td>';
		   echo'<td><input size="6" type="text" name="ded_epf" onkeyup="getallvalue(); getalldedu(); getnesalary();"  id="ded_epf" value="'.@$row1['ded_epf'].'"></td>';
	   }
	    ?>

		</tr>


		<tr>
		<td><strong>NPS Subscription Arrears</strong></td>
		<?php
	   if(@$row1['nps_subscription_arrears']==null)
	   {
		   echo'<td><input size="6" type="text" name="nps_subscription_arrears" onkeyup="getalldedu(); getnesalary();" id="nps_subscription_arrears" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.@$row1['nps_subscription_arrears'].'</td>';
		   echo'<td><input size="6" type="text" name="nps_subscription_arrears" onkeyup="getalldedu(); getnesalary();" id="nps_subscription_arrears" value="'.@$row1['nps_subscription_arrears'].'"></td>';
	   }
		?>
		</tr>

		  <?php
  if($employee['gpf_cpf_name']=='NPS')
		{
  ?>
	<tr>
		<td><strong>NPS Employer Share</strong></td>
		<?php
			if($row1['nps_emp_share']=='0')
			echo'<td>0</td>';
			else
			echo'<td>'.$row1['nps_emp_share'].'</td>';
		   echo'<td><input size="6" type="text" name="nps_emp_share" onkeyup="getalldedu(); getnesalary();"  id="empshare1"
		   value="'.@$row1['nps_emp_share'].'"></td>';

	    ?>

   </tr>
<?php } else //{ echo'<input type="hidden" name="nps_emp_share" id="empshare1" value="0">'; } by manjeet 12-01-2022
{ echo'<input type="hidden" name="nps_emp_share" id="nps_emp_share1" value="0">';
echo'<input type="hidden" name="temp1" id="empshare1" value="0">';
}
 ?>
		<tr>
		<td><strong>GIS/CGEGIS</strong></td>
		<?php
	   if($row1['gis']==null)
	   {
		   echo'<td><input size="6" type="text" name="CGEGIS" onkeyup="getalldedu(); getnesalary();"  id="CGEGIS" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.$row1['CGEGIS'].'</td>';
		   echo'<td><input size="6" type="text" name="CGEGIS" onkeyup="getalldedu(); getnesalary();"  id="CGEGIS" value="'.@$row1['CGEGIS'].'"></td>';
	   }
	    ?>

		</tr>

		<tr>
		<td><strong>GSLI</strong></td>
		<?php
	   if($row1['GSLI']==null)
	   {
		   echo'<td><input size="6" type="text" name="GSLI" onkeyup="getallvalue(); getalldedu(); getnesalary();"  id="GSLI" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.$row1['GSLI'].'</td>';
		   echo'<td><input size="6" type="text" name="GSLI" onkeyup="getallvalue(); getalldedu(); getnesalary();"  id="GSLI" value="'.@$row1['GSLI'].'"></td>';
	   }
	    ?>

		</tr>

		<tr>
		<td><strong>CGHS</strong></td>
		<?php
	   if($row1['CGHS']==null)
	   {
		   echo'<td><input size="6" type="text" name="CGHS" onkeyup="getalldedu(); getnesalary();"  id="CGHS" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.$row1['CGHS'].'</td>';
		   echo'<td><input size="6" type="text" name="CGHS" onkeyup="getalldedu(); getnesalary();"  id="CGHS" value="'.@$row1['CGHS'].'"></td>';
	   }
	    ?>

		</tr>


		<tr>
		<td><strong>INCOME TAX</strong></td>
		<?php
	   if($row1['income_tax']==null)
	   {
		   echo'<td><input size="6" type="text" name="income_tax" onkeyup="getallvalue(); getalldedu(); getnesalary();"  id="income_tax" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.$row1['income_tax'].'</td>';
		   echo'<td><input size="6" type="text" name="income_tax" onkeyup="getallvalue(); getalldedu(); getnesalary();"  id="income_tax" value="'.@$row1['income_tax'].'"></td>';
	   }
	    ?>

		</tr>




		<tr>
		<td><strong>EDU. CESS</strong></td>
		<?php
	   if($row1['edu_cess']==null)
	   {
		   echo'<td><input size="6" type="text" name="edu_cess" onkeyup="getalldedu(); getnesalary();"  id="edu_cess" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.$row1['edu_cess'].'</td>';
		   echo'<td><input size="6" type="text" name="edu_cess" onkeyup="getalldedu(); getnesalary();"  id="edu_cess" value="'.@$row1['edu_cess'].'"></td>';
	   }
	    ?>

		</tr>

		<tr>
		<td><strong>HEDU. CESS</strong></td>
		<?php
	   if($row1['hedu_cess']==null)
	   {
		   echo'<td><input size="6" type="text" name="hedu_cess" onkeyup="getalldedu(); getnesalary();"  id="hedu_cess" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.$row1['hedu_cess'].'</td>';
		   echo'<td><input size="6" type="text" name="hedu_cess" onkeyup="getalldedu(); getnesalary();"  id="hedu_cess" value="'.@$row1['hedu_cess'].'"></td>';
	   }
	    ?>

		</tr>

		<tr>
		<td><strong>NPS Employer Share Arrears </strong></td>
		<?php
	   if(@$row1['nps_emp_share_arrears_ded']==null)
	   {
		   echo'<td><input size="6" type="text" name="nps_emp_share_arrears_ded" onkeyup="getalldedu(); getnesalary();" id="nps_emp_share_arrears1" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.@$row1['nps_emp_share_arrears_ded'].'</td>';
		   echo'<td><input size="6" type="text" name="nps_emp_share_arrears_ded" onkeyup="getalldedu(); getnesalary();" id="nps_emp_share_arrears1" value="'.@$row1['nps_emp_share_arrears_ded'].'"></td>';
	   }
		?>
		</tr>



		<tr>
		<td><strong>LIC</strong></td>
		<?php
	   if($row1['lic']==null)
	   {
		   echo'<td><input size="6" type="text" name="lic"  onkeyup=" getalldedu(); getnesalary();" id="lic" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.$row1['lic'].'</td>';
		   echo'<td><input size="6" type="text" name="lic" onkeyup=" getalldedu(); getnesalary();"  id="lic" value="'.@$row1['lic'].'"></td>';
	   }
	    ?>


		</tr>



		<tr>
		<td><strong>EMP. ASSOC</strong></td>
		<?php
	   if($row1['recovery']==null)
	   {
		   echo'<td><input size="6" type="text" name="icmrempass"  onkeyup="getalldedu(); getnesalary();" id="icmrempass" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.$row1['icmrempass'].'</td>';
		   echo'<td><input size="6" type="text" name="icmrempass" onkeyup="getalldedu(); getnesalary();"  id="icmrempass" value="'.@$row1['icmrempass'].'"></td>';
	   }
	    ?>


		</tr>

		<tr>
		<td><strong>LICENSE FEE</strong></td>
		<?php
		if($employee['ga']=='Yes')
		{
			if($row1['license_fee']==null)
			{

			    echo'<td><input readonly  size="6" type="text" name="license_fee" onkeyup="getalldedu(); getnesalary();"  id="license_fee" value="0"></td>';
			}
			else
			{

				echo'<td>'.$row1['license_fee'].'</td>';
			    echo'<td><input  size="6" type="text" name="license_fee" onkeyup="getalldedu(); getnesalary();" id="license_fee" value="'.@$row1['license_fee'].'"></td>';
			}

		}
		else
		{

			echo'<td>0 </td><td><input  size="6" type="text" readonly name="license_fee" id="license_fee" onkeyup="getalldedu(); getnesalary();" value="0"></td>';
		}
		?>

		</tr>


		<tr>
		<td><strong>EAT</strong></td>
		<?php
	   if(@$row1['EAT']==null)
	   {
		   echo'<td><input size="6" type="text" name="EAT" onkeyup="getallvalue(); getalldedu(); getnesalary();"  id="EAT" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.$row1['EAT'].'</td>';
		   echo'<td><input size="6" type="text" name="EAT" onkeyup="getallvalue(); getalldedu(); getnesalary();"  id="EAT" value="'.@$row1['EAT'].'"></td>';
	   }
	    ?>

		</tr>

		<tr>
		<td><strong>EHS</strong></td>
		<?php
	   if($row1['income_tax']==null)
	   {
		   echo'<td><input size="6" type="text" name="EHS" onkeyup="getallvalue(); getalldedu(); getnesalary();"  id="EHS" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.$row1['EHS'].'</td>';
		   echo'<td><input size="6" type="text" name="EHS" onkeyup="getallvalue(); getalldedu(); getnesalary();"  id="EHS" value="'.@$row1['EHS'].'"></td>';
	   }
	    ?>

		</tr>



		<tr>
		<td><strong>MISC DED</strong></td>
		<?php
	   if($row1['recovery']==null)
	   {
		   echo'<td><input size="6" type="text" name="recovery" onkeyup="getalldedu(); getnesalary();"  id="recovery" value="0"></td>';
	   }
	   else
	   {
		   echo'<td>'.$row1['recovery'].'</td>';
		   echo'<td><input size="6" type="text" name="recovery"  onkeyup="getalldedu(); getnesalary();" id="recovery" value="'.@$row1['recovery'].'"></td>';
	   }
	    ?>




		</tr>


		<tr>

		   <td>
		   <select name="other_ded1">
		   <option>NA</option>
		   <?php
		   $sqlquery="select * from type_of_deduction where del1=0";
			$rsss=mysqli_query($conn,$sqlquery);
			@$roww=mysqli_num_rows($rsss);
			while(@$deduction=mysqli_fetch_assoc($rsss))
			{

				if(@$row1['other_ded1']!='')
				{
					if($row1['other_ded1']==$deduction['deduction_full_name'])
					{
						$sel='selected';
					}
					else
					{
						$sel='';
					}
					echo'<option value="'.$deduction['deduction_full_name'].'" '.$sel.'>'.$deduction['deduction_full_name'].'</option>';
				}
				else
				{
					echo'<option value="'.$deduction['deduction_full_name'].'">'.$deduction['deduction_full_name'].'</option>';
				}


			}
			?>

		   </select>
		   </td>
		   <td><?php echo $row1['other_ded_amt1'];?></td>
		    <td>
			<input size="6" type="text" name="other_ded_amt1" id="other_ded_amt1"  onkeyup="getalldedu(); getnesalary();"  value="<?php echo $row1['other_ded_amt1'] ?>">
		   </td>


		</tr>


		<tr>

		   <td>
		   <select name="other_ded2">
		   <option>NA</option>
		   <?php
		   $sqlquery="select * from type_of_deduction where del1=0";
			$rsss=mysqli_query($conn,$sqlquery);
			@$roww=mysqli_num_rows($rsss);
			while(@$deduction=mysqli_fetch_assoc($rsss))
			{

				if(@$row1['other_ded2']!='')
				{
					if($row1['other_ded2']==$deduction['deduction_full_name'])
					{
						$sel='selected';
					}
					else
					{
						$sel='';
					}
					echo'<option value="'.$deduction['deduction_full_name'].'" '.$sel.'>'.$deduction['deduction_full_name'].'</option>';
				}
				else
				{
					echo'<option value="'.$deduction['deduction_full_name'].'">'.$deduction['deduction_full_name'].'</option>';
				}


			}
			?>

		   </select>
		   </td>
		   <td><?php echo $row1['other_ded_amt2'];?></td>
		    <td>
			<input size="6" type="text" name="other_ded_amt2" id="other_ded_amt2"  onkeyup="getalldedu(); getnesalary();"  value="<?php echo $row1['other_ded_amt2'] ?>">
		   </td>


		</tr>


		<tr>

		   <td>
		   <select name="other_ded3">
		   <option>NA</option>
		   <?php
		   $sqlquery="select * from type_of_deduction where del1=0";
			$rsss=mysqli_query($conn,$sqlquery);
			@$roww=mysqli_num_rows($rsss);
			while(@$deduction=mysqli_fetch_assoc($rsss))
			{

				if(@$row1['other_ded3']!='')
				{
					if($row1['other_ded3']==$deduction['deduction_full_name'])
					{
						$sel='selected';
					}
					else
					{
						$sel='';
					}
					echo'<option value="'.$deduction['deduction_full_name'].'" '.$sel.'>'.$deduction['deduction_full_name'].'</option>';
				}
				else
				{
					echo'<option value="'.$deduction['deduction_full_name'].'">'.$deduction['deduction_full_name'].'</option>';
				}


			}
			?>

		   </select>
		   </td>
		   <td><?php echo $row1['other_ded_amt3'];?></td>
		    <td>
			<input size="6" type="text" name="other_ded_amt3" id="other_ded_amt3"  onkeyup="getalldedu(); getnesalary();"  value="<?php echo $row1['other_ded_amt3'] ?>">
		   </td>


		</tr>


		<tr>

		   <td>
		   <select name="other_ded4">
		   <option>NA</option>
		   <?php
		   $sqlquery="select * from type_of_deduction where del1=0";
			$rsss=mysqli_query($conn,$sqlquery);
			@$roww=mysqli_num_rows($rsss);
			while(@$deduction=mysqli_fetch_assoc($rsss))
			{

				if(@$row1['other_ded4']!='')
				{
					if($row1['other_ded4']==$deduction['deduction_full_name'])
					{
						$sel='selected';
					}
					else
					{
						$sel='';
					}
					echo'<option value="'.$deduction['deduction_full_name'].'" '.$sel.'>'.$deduction['deduction_full_name'].'</option>';
				}
				else
				{
					echo'<option value="'.$deduction['deduction_full_name'].'">'.$deduction['deduction_full_name'].'</option>';
				}


			}
			?>

		   </select>
		   </td>
		    <td><?php echo $row1['other_ded_amt4'];?></td>
		    <td>
			<input size="6" type="text" name="other_ded_amt4" id="other_ded_amt4"  onkeyup="getalldedu(); getnesalary();"  value="<?php echo $row1['other_ded_amt4'] ?>">
		   </td>


		</tr>


		<tr>

		   <td>
		   <select name="other_ded5">
		   <option>NA</option>
		   <?php
		   $sqlquery="select * from type_of_deduction where del1=0";
			$rsss=mysqli_query($conn,$sqlquery);
			@$roww=mysqli_num_rows($rsss);
			while(@$deduction=mysqli_fetch_assoc($rsss))
			{

				if(@$row1['other_ded5']!='')
				{
					if($row1['other_ded5']==$deduction['deduction_full_name'])
					{
						$sel='selected';
					}
					else
					{
						$sel='';
					}
					echo'<option value="'.$deduction['deduction_full_name'].'" '.$sel.'>'.$deduction['deduction_full_name'].'</option>';
				}
				else
				{
					echo'<option value="'.$deduction['deduction_full_name'].'">'.$deduction['deduction_full_name'].'</option>';
				}


			}
			?>

		   </select>
		   </td>
		  <td><?php echo $row1['other_ded_amt5'];?></td>
		    <td>
			<input size="6" type="text" name="other_ded_amt5" id="other_ded_amt5"  onkeyup="getalldedu(); getnesalary();"  value="<?php echo $row1['other_ded_amt5'] ?>">
		   </td>


		</tr>










		</table>
	</td>


	<td style="display:none" valign="top">
		<table border="1" style="margin-top:20px;" align="center" width="250px" height="100px" cellspacing="1" cellpadding="1">
		<tr>

		<?php
		if($employee['ga']=='Yes')
		{
			if($row1['govt_qtr']==null)
			{
				echo'<td><strong>Govt.Qtr</strong></td>';
			echo'<td><input  size="6" type="text" name="govt_qtr" id="govt_qtr" onkeyup="getalldedu(); getnesalary();" value="0"></td>';
			}
			else
			{
				echo'<td><strong>Govt.Qtr</strong></td>';
			echo'<td><input  size="6" type="text" name="govt_qtr" id="govt_qtr" onkeyup="getalldedu(); getnesalary();" value="'.@$row1['govt_qtr'].'"></td>';
			}

		}
		else
		{
			echo'<td><strong>Govt.Qtr</strong></td>';
			echo'<td>0<input  size="6" type="hidden" name="govt_qtr" id="govt_qtr" onkeyup="getalldedu(); getnesalary();" value="0"></td>';
		}
		?>
		</tr>
		<tr>
		<?php
		if($employee['ga']=='Yes')
		{
			if($row1['hra_ded']==null)
			{
				echo'<td><strong>HRA Ded</strong></td>';
			echo'<td><input readonly  size="6" type="text" name="hra_ded" onkeyup="getalldedu(); " id="hra_ded" value="0"></td>';
			}
			else
			{
				echo'<td><strong>HRA Ded</strong></td>';
			echo'<td><input readonly size="6" type="text" name="hra_ded" onkeyup="getalldedu();" id="hra_ded" value="'.@$row1['hra_ded'].'"></td>';
			}

		}
		else
		{
			echo'<td><strong>HRA Ded</strong></td>';
			echo'<td>0<input  size="6" type="hidden" name="hra_ded" id="hra_ded" onkeyup="getalldedu();" value="0"> </td>';
		}
		?>

		</tr>

			<tr>
		<?php
		if($employee['ga']=='Yes')
		{
			if($row1['security_fee']==null)
			{
				echo'<td><strong>Sec Fee</strong></td>';
			    echo'<td><input  size="6" type="text" name="security_fee" onkeyup="getalldedu(); getnesalary();" id="security_fee" value="0"></td>';
			}
			else
			{
				echo'<td><strong>Sec Fee</strong></td>';
			    echo'<td><input  size="6" type="text" name="security_fee" onkeyup="getalldedu(); getnesalary();" id="security_fee" value="'.@$row1['security_fee'].'"></td>';
			}

		}
		else
		{
			echo'<td><strong>Sec Fee</strong></td>';

			echo'<td>0 <input  size="6" type="hidden" name="security_fee" id="security_fee" onkeyup="getalldedu(); getnesalary();" value="0"></td>';
		}
		?>

		</tr>

			<tr>
		<?php
		if($employee['ga']=='Yes')
		{
			if($row1['water_bill']==null)
			{
				echo'<td><strong>Water</strong></td>';
			    echo'<td><input  size="6" type="text" name="water_bill" onkeyup="getalldedu(); getnesalary();" id="water_bill" value="0"></td>';
			}
			else
			{
				echo'<td><strong>Water</strong></td>';
			    echo'<td><input  size="6" type="text" name="water_bill" onkeyup="getalldedu(); getnesalary();" id="water_bill" value="'.@$row1['water_bill'].'"></td>';
			}

		}
		else
		{
			echo'<td><strong>Water</strong></td>';
			echo'<td>0 <input  size="6" type="hidden" name="water_bill" id="water_bill" onkeyup="getalldedu(); getnesalary();" value="0"></td>';
		}
		?>


		</tr>
		<tr>
		<?php
		if($employee['ga']=='Yes')
		{
			if($row1['electricity_bill']==null)
			{
				echo'<td><strong>Electricity</strong></td>';
			    echo'<td><input  size="6" type="text" name="electricity_bill" onkeyup="getalldedu(); getnesalary();" id="electricity_bill" value="0"></td>';
			}
			else
			{
				echo'<td><strong>Electricity</strong></td>';
			    echo'<td><input  size="6" type="text" name="electricity_bill" onkeyup="getalldedu(); getnesalary();" id="electricity_bill" value="'.@$row1['electricity_bill'].'"></td>';
			}

		}
		else
		{
			echo'<td><strong>Electricity</strong></td>';
			echo'<td>0 <input  size="6" type="hidden" name="electricity_bill" id="electricity_bill" onkeyup="getalldedu(); getnesalary();" value="0"></td>';
		}
		?>

		</tr>

		</table>
	</td>
	<td valign="top" >
		<table border="1" bgcolor="#e6ffcc" style="margin-top:20px;" width="250px" height="100px" cellspacing="1" cellpadding="1">
		<tr>
		<td>Loan Type</td><td>Payment Type</td><td>Total Loan/Interest Amount</td><td>Installment Amount</td><td>Installment No.</td><td>Total Installment</td>
		</tr>
		<tr>
		<td><strong>CAR</strong></td>
		<td><select onchange="gatdata(this.value)" id="loan_car" name="loan_car">
				  <option <?php if($row1['loan_car']=="NA") { echo "selected='selected'"; } ?> value="NA">NA</option>
					<option <?php if($row1['loan_car']=="Advance") { echo "selected='selected'"; } ?> value="Advance">Advance</option>
					<option <?php if($row1['loan_car']=="Interest") { echo "selected='selected'"; } ?> value="Interest">Interest</option>
		</select></td>


		<td id="icar_loan_amount"><input type="text" size="8" name="icar_loan_amount" id="icar_loan_amounts" value="<?php echo $row1['icar_loan_amount'];?>" placeholder="Inst Amount"></td>
		<td id="icar_amount"><input type="text" size="8" onkeyup="getalldedu(); getnesalary(); gettotalloan();" name="icar_amount" id="icar_amountt" value="<?php echo $row1['icar_amount'];?>" placeholder="Inst Amount"></td>
				<td id="i_no_car"><input type="text" name="i_no_car" id="i_no_car" value="<?php echo $row1['i_no_car'];?>" size="6" placeholder="No Of Inst"></td>
				<td id="total_i_no_car"><input type="text" onkeyup="gettotalloan();" size="6" id="total_i_no_cars" name="total_i_no_car" value="<?php echo $row1['total_i_no_car'];?>" placeholder="Total Inst" ></td>
				</tr>

				<tr>

		<td><strong>GPF</strong></td>
		<td><select onchange="gatdata(this.value)" id="loan_gpf" name="loan_gpf">
			   <option <?php if($row1['loan_gpf']=="NA") { echo "selected='selected'"; } ?> value="NA">NA</option>
				<option <?php if($row1['loan_gpf']=="Advance") { echo "selected='selected'"; } ?> value="Advance">Advance</option>
				<option <?php if($row1['loan_gpf']=="Interest") { echo "selected='selected'"; } ?> value="Interest">Interest</option>
			</select></td>

		<td id="igpf_loan_amount"><input type="text" size="8" name="igpf_loan_amount" id="igpf_loan_amounts" value="<?php echo $row1['igpf_loan_amount'];?>" placeholder="Inst Amount"></td>
		<td id="igpf_amount"><input type="text" value="<?php echo $row1['igpf_amount'];?>" size="8" onkeyup="getalldedu(); getnesalary(); gettotalloan();" name="igpf_amount" id="igpf_amountt" placeholder="Inst Amount"></td>
			<td id="i_no_gpf"><input value="<?php echo $row1['i_no_gpf'];?>" type="text" name="i_no_gpf" size="6" id="i_no_gpf" placeholder="No Of Inst"></td>
			<td id="total_i_no_gpf"><input type="text" onkeyup="gettotalloan();"  value="<?php echo $row1['total_i_no_gpf'];?>" size="6" name="total_i_no_gpf" id="total_i_no_gpfs" placeholder="Total Inst"></td>
				</tr>


				<tr>

		<td><strong>HBA</strong></td>
		<td><select onchange="gatdata(this.value)" id="loan_hba" name="loan_hba">
				  <option <?php if($row1['loan_hba']=="NA") { echo "selected='selected'"; } ?> value="NA">NA</option>
					<option <?php if($row1['loan_hba']=="Advance") { echo "selected='selected'"; } ?> value="Advance">Advance</option>
					<option <?php if($row1['loan_hba']=="Interest") { echo "selected='selected'"; } ?> value="Interest">Interest</option>
				</select></td>
		<td id="ihba_loan_amount"><input type="text" size="8" name="ihba_loan_amount" id="ihba_loan_amounts" value="<?php echo $row1['ihba_loan_amount'];?>" placeholder="Inst Amount"></td>
		<td id="ihba_amount" ><input type="text" size="8" onkeyup="getalldedu(); getnesalary(); gettotalloan();" name="ihba_amount" id="ihba_amountt" value="<?php echo $row1['ihba_amount'];?>" placeholder="Inst Amount"></td>
			<td id="i_no_hba"><input type="text" name="i_no_hba" value="<?php echo $row1['i_no_hba'];?>" size="6" placeholder="No Of Inst"></td>
			<td id="total_i_no_hba"><input type="text" onkeyup="gettotalloan();" value="<?php echo $row1['total_i_no_hba'];?>" size="6" name="total_i_no_hba" id="total_i_no_hbas" placeholder="Total Inst"></td>


				</tr>


				<tr>

		<td><strong>FAN</strong></td>
		<td><select onchange="gatdata(this.value)" id="loan_fan" name="loan_fan">
				    <option <?php if($row1['loan_fan']=="NA") { echo "selected='selected'"; } ?> value="NA">NA</option>
					<option <?php if($row1['loan_fan']=="Advance") { echo "selected='selected'"; } ?> value="Advance">Advance</option>
					<option <?php if($row1['loan_fan']=="Interest") { echo "selected='selected'"; } ?> value="Interest">Interest</option>
				</select></td>
		<td id="ifan_loan_amount"><input type="text" size="8" name="ifan_loan_amount" id="ifan_loan_amounts" value="<?php echo $row1['ifan_loan_amount'];?>" placeholder="Inst Amount"></td>
		<td id="ifan_amount"><input type="text" size="8"  value="<?php echo $row1['ifan_amount'];?>" onkeyup="getalldedu(); getnesalary(); gettotalloan();" name="ifan_amount" id="ifan_amountt" placeholder="Inst Amount"></td>
			<td id="i_no_fan"><input value="<?php echo $row1['i_no_fan'];?>" type="text" name="i_no_fan" size="6" placeholder="No Of Inst"></td>
			<td id="total_i_no_fan"><input type="text" onkeyup="gettotalloan();" size="6" value="<?php echo $row1['total_i_no_fan'];?>" name="total_i_no_fan" id="total_i_no_fans" placeholder="Total Inst" ></td>

				</tr>

				<tr>

		<td><strong>CYCLE</strong></td>
		 <td>
				<select onchange="gatdata(this.value)" id="loan_cycle" name="loan_cycle">
				  <option <?php if($row1['loan_cycle']=="NA") { echo "selected='selected'"; } ?> value="NA">NA</option>
					<option <?php if($row1['loan_cycle']=="Advance") { echo "selected='selected'"; } ?> value="Advance">Advance</option>
					<option <?php if($row1['loan_cycle']=="Interest") { echo "selected='selected'"; } ?> value="Interest">Interest</option>
				</select></td>
				<td id="icycle_loan_amount"><input type="text" size="8" name="icycle_loan_amount" id="icycle_loan_amounts" value="<?php echo $row1['icycle_loan_amount'];?>" placeholder="Inst Amount"></td>
			<td id="icycle_amount"><input type="text" size="8" value="<?php echo $row1['icycle_amount'];?>" onkeyup="getalldedu(); getnesalary(); gettotalloan();" name="icycle_amount" id="icycle_amountt" placeholder="Inst Amount" ></td>
			<td id="i_no_cycle"><input type="text" value="<?php echo $row1['i_no_cycle'];?>" name="i_no_cycle" size="6" placeholder="No Of Inst" ></td>
			<td id="total_i_no_cycle"><input type="text" onkeyup="gettotalloan();"  size="6" name="total_i_no_cycle" id="total_i_no_cycles" value="<?php echo $row1['total_i_no_cycle'];?>" placeholder="Total Inst" ></td>
				</tr>



				<tr>

		<td><strong>SCOOTER</strong></td>
		<td>
				<select onchange="gatdata(this.value)" id="loan_scooter" name="loan_scooter">
	 <option <?php if($row1['loan_scooter']=="NA") { echo "selected='selected'"; } ?> value="NA">NA</option>
	  	<option <?php if($row1['loan_scooter']=="Advance") { echo "selected='selected'"; } ?> value="Advance">Advance</option>
		<option <?php if($row1['loan_scooter']=="Interest") { echo "selected='selected'"; } ?> value="Interest">Interest</option>
	</select></td>
	<td id="iscooter_loan_amount"><input type="text" size="8" name="iscooter_loan_amount" id="iscooter_loan_amounts" value="<?php echo $row1['iscooter_loan_amount'];?>" placeholder="Inst Amount"></td>
			<td id="iscooter_amount"><input type="text" size="8" onkeyup="getalldedu(); getnesalary(); gettotalloan();" name="iscooter_amount" id="iscooter_amountt" value="<?php echo $row1['iscooter_amount'];?>"  placeholder="Inst Amount"></td>
			<td id="i_no_scooter"><input type="text"  value="<?php echo $row1['i_no_scooter'];?>" name="i_no_scooter"  size="6" placeholder="No Of Inst"  ></td>
			<td id="total_i_no_scooter"><input type="text" onkeyup="gettotalloan();" value="<?php echo $row1['total_i_no_scooter'];?>" size="6" name="total_i_no_scooter" id="total_i_no_scooters" placeholder="Total Inst" ></td>
			</td>


			</tr>

				<tr>

		<td><strong>FESTIVAL</strong></td>
		<td>
				<select onchange="gatdata(this.value)" id="loan_festival" name="loan_festival">
	  <option <?php if($row1['loan_festival']=="NA") { echo "selected='selected'"; } ?> value="NA">NA</option>
	  	<option <?php if($row1['loan_festival']=="Advance") { echo "selected='selected'"; } ?> value="Advance">Advance</option>
		<option <?php if($row1['loan_festival']=="Interest") { echo "selected='selected'"; } ?> value="Interest">Interest</option>
	</select></td>
	<td id="ifestival_loan_amount"><input type="text" size="8" name="ifestival_loan_amount" id="ifestival_loan_amounts" value="<?php echo $row1['ifestival_loan_amount'];?>" placeholder="Inst Amount"></td>
			<td id="ifestival_amount"><input type="text" value="<?php echo $row1['ifestival_amount'];?>" size="8" onkeyup="getalldedu(); getnesalary(); gettotalloan();" name="ifestival_amount" id="ifestival_amountt" placeholder="Inst Amount"></td>
			<td id="i_no_festival"><input value="<?php echo $row1['i_no_festival'];?>" type="text" name="i_no_festival" size="6" placeholder="No Of Inst"  ></td>
			<td id="total_i_no_festival"><input onkeyup="gettotalloan();" type="text" size="6" value="<?php echo $row1['total_i_no_festival'];?>" name="total_i_no_festival" id="total_i_no_festivals" placeholder="Total Inst" ></td>



			</tr>


				<tr>

		<td><strong>COMPUTER</strong></td>
		<td>
				<select onchange="gatdata(this.value)" id="loan_computer" name="loan_computer">
	 <option <?php if($row1['loan_computer']=="NA") { echo "selected='selected'"; } ?> value="NA">NA</option>
	  	<option <?php if($row1['loan_computer']=="Advance") { echo "selected='selected'"; } ?> value="Advance">Advance</option>
		<option <?php if($row1['loan_computer']=="Interest") { echo "selected='selected'"; } ?> value="Interest">Interest</option>
	</select></td>
	<td id="icomputer_loan_amount"><input type="text" size="8" name="icomputer_loan_amount" id="icomputer_loan_amounts" value="<?php echo $row1['icomputer_loan_amount'];?>" placeholder="Inst Amount"></td>
			<td id="icomputer_amount"><input type="text" size="8" value="<?php echo $row1['icomputer_amount'];?>" onkeyup="getalldedu(); getnesalary(); gettotalloan();" name="icomputer_amount" id="icomputer_amountt" placeholder="Inst Amount" ></td>
			<td id="i_no_computer"><input type="text" value="<?php echo $row1['i_no_computer'];?>" name="i_no_computer" size="6" placeholder="No Of Inst"></td>
			<td id="total_i_no_computer"><input type="text" onkeyup="gettotalloan();" size="6" name="total_i_no_computer"  id="total_i_no_computers"   value="<?php echo $row1['total_i_no_computer'];?>" placeholder="Total Inst" ></td>


			</tr>
		</table>
	</td>
</tr>





		 <tr>
			<td align="center">
			<span>Verified</span>
		<select id="verify" name="verify">
	 <option <?php if($row1['verify']=="0") { echo "selected='selected'"; } ?> value="0">No</option>
	  	<option <?php if($row1['verify']=="1") { echo "selected='selected'"; } ?> value="1">Yes</option>

	</select>
			<input type="hidden" name="billcat" value="<?php echo $row1['BILLCAT'];?>">
			<input type="submit" name="update" value="Update"/>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a style="text-decoration: none !important;" href="view_paybill.php?salary_month=<?php echo $_REQUEST['salary_month'];?>&payyear=<?php echo $_REQUEST['payyear'];?>&salary_id=<?php echo $_REQUEST['salary_id'];?>&billcat=<?php echo $row1['BILLCAT'];?>" ><input name="cmdCancel" type="button"  value="Back"></a>
			</td>

			<td colspan="4">
			<table   align="center">

				<tr>

				<td><strong>Gross Salary :</td>
				<?php
			   if($row1['gross_salary']==null)
			   {
				   echo'<td><input style="background-color:#deeec8;" size="7" type="text"  readonly name="gross_salary" id="gross_salary" value="0"></td></td>';
			   }
			   else
			   {

				   echo'<td><input  style="background-color:#deeec8;" size="7"    type="text"  readonly name="gross_salary" id="gross_salary" value=""></td>';
			   }
				?>

				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>


				<td align="right"><strong>Total Deductions : </strong></td>

				<?php

			   if($row1['alldudection']==null)
			   {
				   echo'<td><input style="background-color:#deeec8;" size="7" type="text"  readonly name="alldudection" id="alldudection" value="0"></td></td>';
			   }
			   else
			   {

				   echo'<td><input  style="background-color:#deeec8;" size="7"    type="text"  readonly name="alldudection" id="alldudection" value=""></td>';
			   }
				?>

				<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
				<td align="right"><strong>Net Salary : </strong></td>

				<td align="right"><input  style="background-color:#deeec8;" size="7"    type="text"  readonly name="net_salary" id="net_salary" value=""></td>
				</tr>

			</table>
			</td>


		 </tr>







    </tbody>
</table>
<script type="text/javascript">
function gettotalloan()
{
   var icar_amount =Number(document.getElementById("icar_amountt").value);
   var total_i_no_car =Number(document.getElementById("total_i_no_cars").value);
   var icar_loan_amount =icar_amount*total_i_no_car;
   document.getElementById("icar_loan_amounts").value= icar_loan_amount;

   var igpf_amount =Number(document.getElementById("igpf_amountt").value);
   var total_i_no_gpf =Number(document.getElementById("total_i_no_gpfs").value);
   var igpf_loan_amount =igpf_amount*total_i_no_gpf;
   document.getElementById("igpf_loan_amounts").value= igpf_loan_amount;

var ihba_amount =Number(document.getElementById("ihba_amountt").value);
   var total_i_no_hba =Number(document.getElementById("total_i_no_hbas").value);
   var ihba_loan_amount =ihba_amount*total_i_no_hba;
   document.getElementById("ihba_loan_amounts").value= ihba_loan_amount;

var ifan_amount =Number(document.getElementById("ifan_amountt").value);
   var total_i_no_fan =Number(document.getElementById("total_i_no_fans").value);
   var ifan_loan_amount =ifan_amount*total_i_no_fan;
   document.getElementById("ifan_loan_amounts").value= ifan_loan_amount;

var icycle_amount =Number(document.getElementById("icycle_amountt").value);
   var total_i_no_cycle =Number(document.getElementById("total_i_no_cycles").value);
   var icycle_loan_amount =icycle_amount*total_i_no_cycle;
   document.getElementById("icycle_loan_amounts").value= icycle_loan_amount;

var iscooter_amount =Number(document.getElementById("iscooter_amountt").value);
   var total_i_no_scooter =Number(document.getElementById("total_i_no_scooters").value);
   var iscooter_loan_amount =iscooter_amount*total_i_no_scooter;
   document.getElementById("iscooter_loan_amounts").value= iscooter_loan_amount;

var ifestival_amount =Number(document.getElementById("ifestival_amountt").value);
   var total_i_no_festival =Number(document.getElementById("total_i_no_festivals").value);
   var ifestival_loan_amount =ifestival_amount*total_i_no_festival;
   document.getElementById("ifestival_loan_amounts").value= ifestival_loan_amount;

var icomputer_amount =Number(document.getElementById("icomputer_amountt").value);
   var total_i_no_computer =Number(document.getElementById("total_i_no_computers").value);
   var icomputer_loan_amount =icomputer_amount*total_i_no_computer;
   document.getElementById("icomputer_loan_amounts").value= icomputer_loan_amount;

}
</script>

<script>
$(document).ready(function()
{
	var icar_amount =Number(document.getElementById("icar_amountt").value);
   var total_i_no_car =Number(document.getElementById("total_i_no_cars").value);
   var icar_loan_amount =icar_amount*total_i_no_car;
   document.getElementById("icar_loan_amounts").value= icar_loan_amount;

   var igpf_amount =Number(document.getElementById("igpf_amountt").value);
   var total_i_no_gpf =Number(document.getElementById("total_i_no_gpfs").value);
   var igpf_loan_amount =igpf_amount*total_i_no_gpf;
   document.getElementById("igpf_loan_amounts").value= igpf_loan_amount;

var ihba_amount =Number(document.getElementById("ihba_amountt").value);
   var total_i_no_hba =Number(document.getElementById("total_i_no_hbas").value);
   var ihba_loan_amount =ihba_amount*total_i_no_hba;
   document.getElementById("ihba_loan_amounts").value= ihba_loan_amount;

var ifan_amount =Number(document.getElementById("ifan_amountt").value);
   var total_i_no_fan =Number(document.getElementById("total_i_no_fans").value);
   var ifan_loan_amount =ifan_amount*total_i_no_fan;
   document.getElementById("ifan_loan_amounts").value= ifan_loan_amount;

var icycle_amount =Number(document.getElementById("icycle_amountt").value);
   var total_i_no_cycle =Number(document.getElementById("total_i_no_cycles").value);
   var icycle_loan_amount =icycle_amount*total_i_no_cycle;
   document.getElementById("icycle_loan_amounts").value= icycle_loan_amount;

var iscooter_amount =Number(document.getElementById("iscooter_amountt").value);
   var total_i_no_scooter =Number(document.getElementById("total_i_no_scooters").value);
   var iscooter_loan_amount =iscooter_amount*total_i_no_scooter;
   document.getElementById("iscooter_loan_amounts").value= iscooter_loan_amount;

var ifestival_amount =Number(document.getElementById("ifestival_amountt").value);
   var total_i_no_festival =Number(document.getElementById("total_i_no_festivals").value);
   var ifestival_loan_amount =ifestival_amount*total_i_no_festival;
   document.getElementById("ifestival_loan_amounts").value= ifestival_loan_amount;

var icomputer_amount =Number(document.getElementById("icomputer_amountt").value);
   var total_i_no_computer =Number(document.getElementById("total_i_no_computers").value);
   var icomputer_loan_amount =icomputer_amount*total_i_no_computer;
   document.getElementById("icomputer_loan_amounts").value= icomputer_loan_amount;

});
</script>
<script>
$(document).ready(function()
{

    $('#loan_car').on('change', function()
	{
      if ( this.value == 'NA')
      //.....................^.......
      {
		$("#icar_loan_amount").hide();
        $("#icar_amount").hide();
		$("#i_no_car").hide();
		$("#total_i_no_car").hide();
      }
       else
      {
		$("#icar_loan_amount").show();
        $("#icar_amount").show();
		$("#i_no_car").show();
		$("#total_i_no_car").show();
      }
    });
});
</script>
<script>
$(document).ready(function(){

    var loan_car=document.getElementById("loan_car").value;
      if (loan_car == 'NA')
      //.....................^.......
      {
		 $("#icar_loan_amount").hide();
        $("#icar_amount").hide();
		$("#i_no_car").hide();
		$("#total_i_no_car").hide();
      }
       else
      {
		   $("#icar_loan_amount").show();
        $("#icar_amount").show();
		$("#i_no_car").show();
		$("#total_i_no_car").show();
      }

});
</script>

<script>
$(document).ready(function()
{

    $('#loan_gpf').on('change', function()
	{
      if ( this.value == 'NA')
      //.....................^.......
      {
		  $("#igpf_loan_amount").hide();
        $("#igpf_amount").hide();
		$("#i_no_gpf").hide();
		$("#total_i_no_gpf").hide();
      }
       else
      {
		  $("#igpf_loan_amount").show();
        $("#igpf_amount").show();
		$("#i_no_gpf").show();
		$("#total_i_no_gpf").show();
      }
    });
});
</script>
<script>
$(document).ready(function(){

    var loan_gpf=document.getElementById("loan_gpf").value;
      if (loan_gpf == 'NA')
      //.....................^.......
      {
		$("#igpf_loan_amount").hide();
        $("#igpf_amount").hide();
		$("#i_no_gpf").hide();
		$("#total_i_no_gpf").hide();
      }
       else
      {
		   $("#igpf_loan_amount").show();
        $("#igpf_amount").show();
		$("#i_no_gpf").show();
		$("#total_i_no_gpf").show();
      }

});
</script>



<script>
$(document).ready(function()
{
    $('#loan_hba').on('change', function()
	{
      if ( this.value == 'NA')
      //.....................^.......
      {
		$("#ihba_loan_amount").hide();
        $("#ihba_amount").hide();
		$("#i_no_hba").hide();
		$("#total_i_no_hba").hide();
      }
       else
      {
		$("#ihba_loan_amount").show();
        $("#ihba_amount").show();
		$("#i_no_hba").show();
		$("#total_i_no_hba").show();
      }
    });
});
</script>
<script>
$(document).ready(function()
{

    var loan_hba=document.getElementById("loan_hba").value;
      if (loan_hba == 'NA')
      //.....................^.......
      {
		$("#ihba_loan_amount").hide();
        $("#ihba_amount").hide();
		$("#i_no_hba").hide();
		$("#total_i_no_hba").hide();
      }
       else
      {
		$("#ihba_loan_amount").show();
        $("#ihba_amount").show();
		$("#i_no_hba").show();
		$("#total_i_no_hba").show();
      }

});
</script>


<script>
$(document).ready(function()
{

    $('#loan_fan').on('change', function()
	{
      if ( this.value == 'NA')
      //.....................^.......
      {
		   $("#ifan_loan_amount").hide();
        $("#ifan_amount").hide();
		$("#i_no_fan").hide();
		$("#total_i_no_fan").hide();
      }
       else
      {
		   $("#ifan_loan_amount").show();
        $("#ifan_amount").show();
		$("#i_no_fan").show();
		$("#total_i_no_fan").show();
      }
    });
});
</script>
<script>
$(document).ready(function(){

    var loan_fan=document.getElementById("loan_fan").value;
      if (loan_fan == 'NA')
      //.....................^.......
      {
		   $("#ifan_loan_amount").hide();
        $("#ifan_amount").hide();
		$("#i_no_fan").hide();
		$("#total_i_no_fan").hide();
      }
       else
      {
		   $("#ifan_loan_amount").show();
        $("#ifan_amount").show();
		$("#i_no_fan").show();
		$("#total_i_no_fan").show();
      }

});
</script>


<script>
$(document).ready(function()
{

    $('#loan_cycle').on('change', function()
	{
      if ( this.value == 'NA')
      //.....................^.......
      {
		   $("#icycle_loan_amount").hide();
        $("#icycle_amount").hide();
		$("#i_no_cycle").hide();
		$("#total_i_no_cycle").hide();
      }
       else
      {
		   $("#icycle_loan_amount").show();
        $("#icycle_amount").show();
		$("#i_no_cycle").show();
		$("#total_i_no_cycle").show();
      }
    });
});
</script>
<script>
$(document).ready(function(){

    var loan_cycle=document.getElementById("loan_cycle").value;
      if (loan_cycle == 'NA')
      //.....................^.......
      {
		  $("#icycle_loan_amount").hide();
        $("#icycle_amount").hide();
		$("#i_no_cycle").hide();
		$("#total_i_no_cycle").hide();
      }
       else
      {
		  $("#icycle_loan_amount").show();
        $("#icycle_amount").show();
		$("#i_no_cycle").show();
		$("#total_i_no_cycle").show();
      }

});
</script>

<script>
$(document).ready(function()
{

    $('#loan_scooter').on('change', function()
	{
      if ( this.value == 'NA')
      //.....................^.......
      {
		   $("#iscooter_loan_amount").hide();
        $("#iscooter_amount").hide();
		$("#i_no_scooter").hide();
		$("#total_i_no_scooter").hide();
      }
       else
      {
		  $("#iscooter_loan_amount").show();
        $("#iscooter_amount").show();
		$("#i_no_scooter").show();
		$("#total_i_no_scooter").show();
      }
    });
});
</script>
<script>
$(document).ready(function(){

    var loan_scooter=document.getElementById("loan_scooter").value;
      if (loan_scooter == 'NA')
      //.....................^.......
      {
		  $("#iscooter_loan_amount").hide();
        $("#iscooter_amount").hide();
		$("#i_no_scooter").hide();
		$("#total_i_no_scooter").hide();
      }
       else
      {
		  $("#iscooter_loan_amount").show();
        $("#iscooter_amount").show();
		$("#i_no_scooter").show();
		$("#total_i_no_scooter").show();
      }

});
</script>


<script>
$(document).ready(function()
{

    $('#loan_festival').on('change', function()
	{
      if ( this.value == 'NA')
      //.....................^.......
      {
		$("#ifestival_loan_amount").hide();
        $("#ifestival_amount").hide();
		$("#i_no_festival").hide();
		$("#total_i_no_festival").hide();
      }
       else
      {
		  $("#ifestival_loan_amount").show();
        $("#ifestival_amount").show();
		$("#i_no_festival").show();
		$("#total_i_no_festival").show();
      }
    });
});
</script>
<script>
$(document).ready(function(){

    var loan_festival=document.getElementById("loan_festival").value;
      if (loan_festival == 'NA')
      //.....................^.......
      {
		  $("#ifestival_loan_amount").hide();
        $("#ifestival_amount").hide();
		$("#i_no_festival").hide();
		$("#total_i_no_festival").hide();
      }
       else
      {
		  $("#ifestival_loan_amount").show();
        $("#ifestival_amount").show();
		$("#i_no_festival").show();
		$("#total_i_no_festival").show();
      }

});
</script>


<script>
$(document).ready(function()
{

    $('#loan_computer').on('change', function()
	{
      if ( this.value == 'NA')
      //.....................^.......
      {
		   $("#icomputer_loan_amount").hide();
        $("#icomputer_amount").hide();
		$("#i_no_computer").hide();
		$("#total_i_no_computer").hide();
      }
       else
      {
		   $("#icomputer_loan_amount").show();
        $("#icomputer_amount").show();
		$("#i_no_computer").show();
		$("#total_i_no_computer").show();
      }
    });
});
</script>
<script>
$(document).ready(function(){

    var loan_computer=document.getElementById("loan_computer").value;
      if (loan_computer == 'NA')
      //.....................^.......
      {
		$("#icomputer_loan_amount").hide();
        $("#icomputer_amount").hide();
		$("#i_no_computer").hide();
		$("#total_i_no_computer").hide();
      }
       else
      {
  $("#icomputer_loan_amount").show();
        $("#icomputer_amount").show();
		$("#i_no_computer").show();
		$("#total_i_no_computer").show();
      }

});
</script>


<p>&nbsp;</p>
</form>
