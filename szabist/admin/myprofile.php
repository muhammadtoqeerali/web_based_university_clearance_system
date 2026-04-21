<?php 
include_once "links.php";
$success="<div class='alert alert-success alert-dismissable'>
<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
  <strong>Updated!</strong> Data Updated Successfully
</div>";
?>
<div class="col-md-12 col-sm-12 col-xs-12" id="mainadd">

<div class="col-md-6 col-sm-12 col-xs-12 col-md-offset-3" style="margin-top:2%;">
<?php
if(isset($_REQUEST['success']))
{
echo $success;
}
?>
</div>

<div id="view" class="col-md-12 col-sm-12 col-xs-12">
<h4 style="text-align:center; text-transform:uppercase; margin-top:30px;">My Profile</h4>

<div class="table-responsive col-md-12 col-sm-12 col-xs-12">
<table class="table table-striped table-bordered table-hover" id="dataTables-example">
<thead style="background-color:#333;">
<tr>
<th>Role</th>
<th>RegID</th>
<th>Pin</th>
<th>Edit</th>
</tr>
</thead>
<tbody>
<?php $rowa=$db->getRows("SELECT * FROM `administrator` WHERE `id`='$id'");
foreach($rowa as $row){?>
<tr>
<form action="updateprofile.php" method="post">
<input type="hidden" value="<?php echo $row['id']; ?>" name="id">
<td><input type="text" value="<?php echo $row['role']; ?>" style=" height:35px;border:none;background:none; text-align:center;width:200px; outline:none;" readonly></td>

<td><input type="text" value="<?php echo $row['RegID']; ?>" style=" height:35px;border:none;background:none; text-align:center;width:300px; outline:none;" readonly></td>

<td><input type="text" value="<?php echo $row['Pin']; ?>" name="Pin" id="txt1<?php echo $row['id']; ?>" style=" height:35px;width:250px;border:none;background:none; text-align:center; outline:none;" readonly></td>

<td>
<img src="img/edit.png" id="edit<?php echo $row['id']; ?>" onClick="editas('<?php echo $row['id']; ?>')" style="cursor:pointer;">
<input type="submit" value="Update" id="upa<?php echo $row['id']; ?>" class="btn btn-primary" name="updata" style="display:none; width:70px; height:35px;"></td>
</form>
</tr>
<?php } ?>
</tbody>
</table>

</div>
</div>
<script>
function editas(a)
{
  document.getElementById('upa'+a).style.display="inline";
  document.getElementById('edit'+a).style.display="none";
   
  for(b=1; b<=5; b++)
  {
	  document.getElementById('txt'+b+a).readOnly=false;
	  document.getElementById('txt'+b+a).style.background="yellow";
      document.getElementById('txt'+b+a).style.color="black";
	  }
	}
</script>
<?php 
include_once "footer.php";
?>