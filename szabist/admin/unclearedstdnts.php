<?php 
include_once "links.php";
?>
<div class="col-md-12 col-sm-12 col-xs-12"  id="mainadd">
<div class="col-md-6 col-sm-12 col-xs-12 col-md-offset-3" style="margin-top:2%;"></div>

<div id="view" class="col-md-12 col-sm-12 col-xs-12">
<h4 style="text-align:center; color:#000; text-transform:uppercase;">Uncleared Students</h4>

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
</tr>
</thead>
<tbody>
<?php $count=1;
$rowa=$db->getRows("SELECT * FROM `students` WHERE `Deptstatus` = 'Not Approved' || `Deptstatus` = 'Pending'");
foreach($rowa as $row){
?>
<tr>
<td><?php echo $count; ?></td>
<td><?php echo $row['Department']; ?></td>
<td><?php echo $row['RegID']; ?></td>
<td><?php echo $row['Name']; ?></td>
<td><?php echo $row['Phone']; ?></td>
</tr>
<?php $count++; } ?>
</tbody>
</table>
</div>
</div>
<?php 
include_once "footer.php";
?>