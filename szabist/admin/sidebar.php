<div id="sidepanel" class="col-md-2 col-sm-2 col-xs-2">

<a href="home.php">
<div class="col-md-12 col-sm-12 col-xs-12" id="menu"><span class="fa fa-dashboard"></span><span id="moveview">Dashboard</span></div>
</a>

<?php if($role=="Admin"){ ?>

<a href="unapprovedstdnts.php">
<div class="col-md-12 col-sm-12 col-xs-12" id="menu"><span class="glyphicon glyphicon-tasks"></span><span id="moveview">Unapproved Students</span></div>
</a>

<a href="approvedstdnts.php">
<div class="col-md-12 col-sm-12 col-xs-12" id="menu"><span class="glyphicon glyphicon-th-list"></span><span id="moveview">Approved Students</span></div>
</a>

<a href="cancelledstdnts.php">
<div class="col-md-12 col-sm-12 col-xs-12" id="menu"><span class="glyphicon glyphicon-tasks"></span><span id="moveview">Cancelled Students</span></div>
</a>

<a href="unclearedstdnts.php">
<div class="col-md-12 col-sm-12 col-xs-12" id="menu"><span class="glyphicon glyphicon-tasks"></span><span id="moveview">Uncleared Students</span></div>
</a>

<a href="clearedstdnts.php">
<div class="col-md-12 col-sm-12 col-xs-12" id="menu"><span class="glyphicon glyphicon-th-list"></span><span id="moveview">Cleared Students</span></div>
</a>

<?php } ?>

<?php if($role != "Admin"){ ?>
<a href="pending_stdnts.php">
<div class="col-md-12 col-sm-12 col-xs-12" id="menu"><span class="glyphicon glyphicon-tasks"></span><span id="moveview">Pending Students</span></div>
</a>

<a href="cancelled_stdnts_Dept.php">
<div class="col-md-12 col-sm-12 col-xs-12" id="menu"><span class="glyphicon glyphicon-tasks"></span><span id="moveview">Cancelled Students</span></div>
</a>

<a href="clearedstdnts_Dept.php">
<div class="col-md-12 col-sm-12 col-xs-12" id="menu"><span class="glyphicon glyphicon-th-list"></span><span id="moveview">Cleared Students</span></div>
</a>
<?php } ?>

<a href="myprofile.php">
<div class="col-md-12 col-sm-12 col-xs-12" id="menu"><span class="glyphicon glyphicon-user"></span><span id="moveview">My Profile</span></div>
</a>

<a href="logout.php">
<div class="col-md-12 col-sm-12 col-xs-12" id="menu"><span class="fa fa-power-off"></span><span id="moveview">Logout</span></div>
</a>

</div>