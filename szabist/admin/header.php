<div id="header" class="container-fluid" style="padding:0;">

<div class="col-md-2 col-sm-2 col-xs-10" style="background-color:#000; color:#fff;">
<h3>CONTROL PANEL</h3>
</div>

<div class="col-md-1 col-sm-1 col-xs-2">
<span class="glyphicon glyphicon-menu-hamburger" style="font-size:24px;padding-top:20px; cursor:pointer;" onClick="nakryar()" id="nakryar"></span>
</div>

<div class="col-md-9 col-sm-9 col-xs-12" id="headerb">
<p>
<a href="myprofile.php" style="color:#fff;">
<i class="fa fa-user"></i>
<span><?php echo $role; ?></span>
</a>

<a href="logout.php" style="color:#fff;">
<i class="fa fa-power-off"></i>
<span>Logout</span>
</a>

</p>
</div>
</div>
<?php
include_once "sidebar.php";
?>
<div class="col-md-10 col-sm-10 col-xs-10" id="frame">