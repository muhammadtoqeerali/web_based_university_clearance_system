<?php 
include_once "links.php";
?>
<div class="col-md-12 col-sm-12 col-xs-12"  id="mainadd">
<div class="col-md-6 col-sm-12 col-xs-12 col-md-offset-3" style="margin-top:2%;"></div>

<div id="view" class="col-md-12 col-sm-12 col-xs-12">
<h4 style="text-align:center; color:#000; text-transform:uppercase;">Pending Students</h4>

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
$rowa=$db->getRows("SELECT * FROM `students` WHERE `$role` = 'Pending'");
foreach($rowa as $row){
?>
<tr>
<td><?php echo $count; ?></td>
<td><?php echo $row['Department']; ?></td>
<td><?php echo $row['RegID']; ?></td>
<td><?php echo $row['Name']; ?></td>
<td><?php echo $row['Phone']; ?></td>
<td>
<button type="button" class="btn btn-success" data-toggle="modal" data-target="#myModal<?php echo $count?>" style="width:90px; margin-bottom:5px;">Approve</button>

<button type="button" class="btn btn-danger" data-toggle="modal" data-target="#myModalb<?php echo $count?>" style="width:90px; margin-bottom:5px;">Cancel</button>
</td>
</tr>
<!-- Modal -->
<div id="myModal<?php echo $count?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">APPROVE CLEARANCE</h4>
      </div>
      <div class="modal-body">
      
        <form action="update_status_dept.php" method="post">
        <input type="hidden" name="dept" value="<?php echo $role;?>">
        <input type="hidden" name="st" value="Cleared">
        <input type="hidden" name="id" value="<?php echo $row['id'];?>">
        <div class="form-group">
        <label>Comment (Optional)</label>
        <textarea name="comment" class="form-control" placeholder="Add Comment (Max 300 Charahters)" autofocus rows="4" maxlength="300"></textarea>
        </div>
        <div class="form-group">
        <input type="submit" name="submit" class="btn btn-success" value="Approve">
        </div>
        </form>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<!-- Modal -->

<!-- Modal -->
<div id="myModalb<?php echo $count?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">CANCEL CLEARANCE</h4>
      </div>
      <div class="modal-body">
      
        <form action="update_status_dept.php" method="post">
        <input type="hidden" name="dept" value="<?php echo $role;?>">
        <input type="hidden" name="st" value="Cancelled">
        <input type="hidden" name="id" value="<?php echo $row['id'];?>">
        <div class="form-group">
        <label>Comment (Optional)</label>
        <textarea name="comment" class="form-control" placeholder="Add Comment (Max 300 Charahters)" autofocus rows="4" maxlength="300"></textarea>
        </div>
        <div class="form-group">
        <input type="submit" name="submit" class="btn btn-danger" value="CANCEL">
        </div>
        </form>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<!-- Modal -->
<?php $count++; } ?>
</tbody>
</table>
</div>
</div>
<?php 
include_once "footer.php";
?>