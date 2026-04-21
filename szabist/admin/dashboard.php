<div class="col-md-12 col-sm-12 col-xs-12" style="padding:0;">

<div class="col-md-12 col-sm-12 col-xs-12" id="dashboard_head">
<h2>Dashboard</h2>
<p>Overview & Stats</p>
</div>

<?php if($role=="Admin"){ ?>

<div class="col-md-12 col-sm-12 col-xs-12" id="dashmain">

<?php $q=mysqli_query($con,"SELECT * FROM `students` WHERE `Status` = 'Not Approved'");
$NotApprovedst=mysqli_num_rows($q); ?>
<div class="col-md-3 col-sm-6 col-xs-12">
<div class="panel col-md-12 col-sm-12 col-xs-12" id="panelc">
<h1><?php echo $NotApprovedst ?></h1>
<h2>UnApproved Students</h2>
<a href="unapprovedstdnts.php"><p>More Info</p></a>
</div>
</div>

<?php $q=mysqli_query($con,"SELECT * FROM `students` WHERE `Status` = 'Approved'");
$Approvedst=mysqli_num_rows($q); ?>
<div class="col-md-3 col-sm-6 col-xs-12">
<div class="panel col-md-12 col-sm-12 col-xs-12" id="paneld">
<h1><?php echo $Approvedst ?></h1>
<h2>Approved Students</h2>
<a href="approvedstdnts.php"><p>More Info</p></a>
</div>
</div>

<?php $q=mysqli_query($con,"SELECT * FROM `students` WHERE `Deptstatus` = 'Not Approved' || `Deptstatus` = 'Pending'");
$NotApproved=mysqli_num_rows($q); ?>
<div class="col-md-3 col-sm-6 col-xs-12">
<div class="panel col-md-12 col-sm-12 col-xs-12" id="panela">
<h1><?php echo $NotApproved ?></h1>
<h2>UnCleared Students</h2>
<a href="unclearedstdnts.php"><p>More Info</p></a>
</div>
</div>

<?php $q=mysqli_query($con,"SELECT * FROM `students` WHERE `Deptstatus` = 'Cleared'");
$Cleared=mysqli_num_rows($q); ?>
<div class="col-md-3 col-sm-6 col-xs-12">
<div class="panel col-md-12 col-sm-12 col-xs-12" id="panelb">
<h1><?php echo $Cleared ?></h1>
<h2>Cleared Students</h2>
<a href="clearedstdnts.php"><p>More Info</p></a>
</div>
</div>

</div>

<?php } ?>