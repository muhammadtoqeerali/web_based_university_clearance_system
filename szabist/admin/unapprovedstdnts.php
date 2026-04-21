<?php 
include_once "links.php";
$success="<div class='alert alert-success alert-dismissable'>
<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
  <strong>Updated!</strong> Status Updated Successfully
</div>";
?>

<div class="col-md-12 col-sm-12 col-xs-12"  id="mainadd">

<div class="col-md-6 col-sm-12 col-xs-12 col-md-offset-3" style="margin-top:2%;">
<?php
if(isset($_REQUEST['success']))
{
echo $success;
}
?>
</div>

<div id="view" class="col-md-12 col-sm-12 col-xs-12">
<h4 style="text-align:center; color:#000; text-transform:uppercase;">UnApproved Students</h4>

<div class="panel-body">
<div class="table-responsive col-md-12 col-sm-12 col-xs-12">
<table class="table table-striped table-bordered table-hover" id="dataTables-example">
<thead style="background-color:#333;">
<tr>
<th>Sr#</th>
<th>Department</th>
<th>Reg ID</th>
<th>Name</th>
<th>Phone</th>
<th style="width:10%;">Action</th>
</tr>
</thead>
<tbody>
<?php $count=1;
$rowa=$db->getRows("SELECT * FROM `students` WHERE `Status` = 'Not Approved'");
foreach($rowa as $row){
?>
<tr>
<td><?php echo $count; ?></td>
<td><?php echo $row['Department']; ?></td>
<td><?php echo $row['RegID']; ?></td>
<td><?php echo $row['Name']; ?></td>
<td><?php echo $row['Phone']; ?></td>
<td>
<a href="update_status.php?st=Approved&id=<?php echo $row['id'];?>" onClick="return confirm('Are You Sure you want to Approve Student?');">
<button class="btn btn-success" type="button" style="width:90px; margin-bottom:5px;">Approve</button>
</a>
<a href="update_status.php?st=Cancelled&id=<?php echo $row['id'];?>" onClick="return confirm('Are You Sure you want to Cancel Student?');">
<button class="btn btn-danger" type="button" style="width:90px; margin-bottom:5px;">Cancel</button>
</a>
</td>
</tr>
<?php $count++; } ?>
</tbody>
</table>
</div>
</div>
<?php 
include_once "footer.php";
?>