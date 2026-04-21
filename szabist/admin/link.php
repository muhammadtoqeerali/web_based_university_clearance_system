<?php
include_once "../config.php";
$db=new Db();
?>
<head>
<meta charset="utf-8">
<title>Control Panel</title>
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
<style>
input{
	height:35px;border:none;background:none;
}
td input{
	text-align:center;
	}
</style>
</head>
<body style="background-color:#f1f1f1;">