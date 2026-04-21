<?php session_start();
if(!isset($_SESSION['admin'])){header('Location:logout.php');}
include_once "../config.php";
$db=new Db();
if(isset($_SESSION['admin']))
{
$id=$_SESSION['admin'];
$rowa=$db->getRows("SELECT * FROM `administrator` WHERE `id`='$id'");
foreach($rowa as $radmin);
$role=$radmin['role'];
}

$qc=$db->execute("UPDATE `students` SET `Deptstatus`='Cleared' WHERE `ProgramManager`='Cleared' AND `FinanceOffice`='Cleared' AND `Computerlab`='Cleared' AND `library`='Cleared' AND `RecordOffice`='Cleared'");
?>
<head>
<meta charset="utf-8">
<title>CONTROL PANEL</title>
<link rel="stylesheet" type="text/css" href="assets/css/style.css">
<link rel="stylesheet" type="text/css" href="assets/css/bootstrap.min.css">
<link rel="icon" href="../img/favicon.ico">

    <!-- TABLE STYLES-->
  <link href="assets/js/dataTables/dataTables.bootstrap.css" rel="stylesheet" />
<!-- TABLE STYLES end-->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<script type="text/javascript" src="assets/js/jquery-3.2.0.min.js"></script>
<script type="text/javascript" src="assets/js/bootstrap.min.js"></script>

    <!-- DATA TABLE SCRIPTS -->
	<script src="assets/js/dataTables/jquery.dataTables.js"></script>
    <script src="assets/js/dataTables/dataTables.bootstrap.js"></script>
    <script>
            $(document).ready(function () {
                $('#dataTables-example').dataTable();
            });
    </script>
    <!--Data table end-->
    
<script>
$(document).ready(function(e) {
	
	var a=1;
	
	$('#nakryar').click(function(e) {
		
		if(a==1)
		{
		
			$('#sidepanel').css("display", "none");
			
			$('#frame').toggleClass('col-md-10 col-sm-10 col-xs-10 col-md-12 col-sm-12 col-xs-12');
			
			  a=2;

		}
		
		else{
			
			$('#sidepanel').css("display", "block");
			
			$('#frame').toggleClass('col-md-12 col-sm-12 col-xs-12 col-md-10 col-sm-10 col-xs-10');
			
		  a=1;
			
			}
		
    });
    
	
});


</script>    
<style>
input{
	height:35px;border:none;background:none;
}
td input{
	text-align:center;
	}
th{
	text-align:center;
	}	
</style>
</head>
<body style="background-color:#f1f1f1;">
<?php
include_once "header.php";
?>