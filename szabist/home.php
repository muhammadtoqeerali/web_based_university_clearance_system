<?php session_start();
include_once 'links.php';
require_once 'config.php';
$db=new Db(); 
if(!isset($_SESSION['student'])){header('Location:logout.php');}

$id=$_SESSION['student'];

$qc=$db->execute("UPDATE `students` SET `Deptstatus`='Cleared' WHERE `ProgramManager`='Cleared' AND `FinanceOffice`='Cleared' AND `Computerlab`='Cleared' AND `library`='Cleared' AND `RecordOffice`='Cleared' AND `id`='$id'");

$qd=$db->execute("UPDATE `form` SET `Status`='Cleared' WHERE `std_id`='$id'");

$q=mysqli_query($con,"SELECT * FROM `students` WHERE `id` = '$id'");
$row=mysqli_fetch_array($q);
$status=$row['Status'];

$ProgramManager=$row['ProgramManager'];
$ProgramManager_comment=$row['ProgramManager_comment'];
$finance=$row['FinanceOffice'];
$finance_comment=$row['FinanceOffice_comment'];
$computerlab=$row['Computerlab'];
$computerlab_comment=$row['Computerlab_comment'];
$library=$row['library'];
$library_comment=$row['library_comment'];
$recordoffice=$row['RecordOffice'];
$recordoffice_comment=$row['RecordOffice_comment'];

$Deptstatus=$row['Deptstatus'];

$success="<div class='alert alert-success alert-dismissable'>
<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
  <strong>Success!</strong> Form Submitted Successfully.
</div>";
?>
<div class="col-md-12" style="font-family:Constantia, 'Lucida Bright', 'DejaVu Serif', Georgia, serif; background-color:#018ed5;">  
<h2 style="text-align:center;padding:20px; margin:0; color:#FFF;">SZABIST INSTITUTE ISLAMABAD</h2>
</div>

<div class="col-md-12" style="text-align:center;">
<img src="img/logo.png" style="height:150px; margin-top:20px;">
<h3 style="color:#018ed5; font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;">ONLINE CLEARANCE PORTAL</h3>
<a href="logout.php" style="float:right; margin-right:20px;">
<button type="button" class="btn btn-danger">Log Out</button>
</a>
</div>

<div class="col-md-12">

<div class="col-md-6 col-sm-12 col-xs-12 col-md-offset-3" style="margin-top:1%;">
<?php
if(isset($_REQUEST['success']))
{
echo $success;
}
?>
</div>

<?php if($status == 'Not Approved') {?>
<div class="col-md-6 col-md-offset-3" style="background-color:#018ed5; border-radius:20px; margin-bottom:50px; color:#FFF; margin-top:30px;">

<p style="padding:20px; font-size:18px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif; line-height:30px;">Your Registration for clearance is under process. Please contact administration department for more details.</p>

</div>
<?php } ?>

<?php if($status == 'Approved') {?>
<div class="col-md-6 col-md-offset-3" style="background-color:#018ed5; border-radius:20px; margin-bottom:50px; color:#FFF; margin-top:30px;">

<?php if($Deptstatus == 'Pending' || $Deptstatus == 'Cleared') {?>
<p style="padding:20px; font-size:18px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif; line-height:30px;">Welcome to online Clearance portal.</p>

<button type="button" class="btn btn-success" data-toggle="modal" data-target="#myModalb" style="margin-bottom:20px; margin-left:10px;">CHECK CLEARANCE RESULT</button>

<?php if($Deptstatus == 'Cleared') {?>
<a href="print_form.php" target="_blank">
<button type="button" class="btn btn-warning" style="margin-bottom:20px; margin-left:10px;">PRINT & DOWNLOAD FINAL TRANSCRIPT</button>
</a>
<?php } } ?>

<?php if($Deptstatus == 'Not Approved') {?>
<p style="padding:20px; font-size:18px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif; line-height:30px;">Welcome to online Clearance portal. Dear please submit your clearance form by clicking below button.</p>

<button type="button" class="btn btn-success" data-toggle="modal" data-target="#myModal" style="margin-bottom:20px; margin-left:10px;">START CLEARANCE</button>
<?php } ?>

</div>
<?php } ?>

</div>

<!-- Modal -->
<div id="myModal" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Add Name for Issuance of Cheque</h4>
      </div>
      <div class="modal-body">
        <form action="clearance_form.php" method="get">
        <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" class="form-control" placeholder="Name" autofocus>
        </div>
        <div class="form-group">
        <label>Relationship</label>
        <input type="text" name="relation" class="form-control" placeholder="Relationship">
        </div>
        <div class="form-group">
        <input type="submit" name="submit" class="btn btn-primary form-control" value="ADD">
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
<div id="myModalb" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">Department Status</h4>
      </div>
      <div class="modal-body">
        <table class="table table-bordered">
<tr><th>Program Manager</th><td><?php echo $ProgramManager; ?> <?php if(!empty($ProgramManager_comment)){echo "(".$ProgramManagercomment.")";} ?></td></tr>
<tr><th>FINANCE OFFICE</th><td><?php echo $finance; ?> <?php if(!empty($finance_comment)){echo "(".$finance_comment.")";} ?></td></tr>
<tr><th>COMPUTER LAB</th><td><?php echo $computerlab; ?> <?php if(!empty($computerlab_comment)){echo "(".$computerlab_comment.")";} ?></td></tr>
<tr><th>LIBRARY</th><td><?php echo $library; ?> <?php if(!empty($library_comment)){echo "(".$library_comment.")";} ?></td></tr>
<tr><th>ASO OFFICE</th><td><?php echo $recordoffice; ?> <?php if(!empty($recordoffice_comment)){echo "(".$recordoffice_comment.")";} ?></td></tr>
        </table>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
      </div>
    </div>

  </div>
</div>
<!-- Modal -->

</body>
</html>