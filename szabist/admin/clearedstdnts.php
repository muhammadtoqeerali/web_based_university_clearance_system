<?php 
include_once "links.php";
?>
<div class="col-md-12 col-sm-12 col-xs-12"  id="mainadd">
<div class="col-md-6 col-sm-12 col-xs-12 col-md-offset-3" style="margin-top:2%;"></div>

<div id="view" class="col-md-12 col-sm-12 col-xs-12">
<h4 style="text-align:center; color:#000; text-transform:uppercase;">Cleared Students</h4>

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
<th>Attachments</th>
</tr>
</thead>
<tbody>
<?php $count=1;
$rowa=$db->getRows("SELECT * FROM `students` WHERE `Deptstatus` = 'Cleared'");
foreach($rowa as $row){
$std_id=$row['id'];	
$rowab=$db->getRows("SELECT * FROM `degrees` WHERE `std_id` = '$std_id'");
foreach($rowab as $rowb);	
$Intermediate=$rowb['Intermediate'];
$Internship=$rowb['Internship'];
$MS=$rowb['MS'];
$Masters=$rowb['Masters'];
$GAT=$rowb['GAT'];
$SoftwareCopyright=$rowb['SoftwareCopyright'];
$StudentIDCard=$rowb['StudentIDCard'];
$surveyform=$rowb['surveyform'];?>
<tr>
<td><?php echo $count; ?></td>
<td><?php echo $row['Department']; ?></td>
<td><?php echo $row['RegID']; ?></td>
<td><?php echo $row['Name']; ?></td>
<td><?php echo $row['Phone']; ?></td>
<td>
<button type="button" class="btn btn-info" data-toggle="modal" data-target="#myModal<?php echo $count?>">ATTACHMENTS</button>
</td>
</tr>
<!-- Modal -->
<div id="myModal<?php echo $count?>" class="modal fade" role="dialog">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <button type="button" class="close" data-dismiss="modal">&times;</button>
        <h4 class="modal-title">ATTACHMENTS</h4>
      </div>
      <div class="modal-body" style="height:360px;">

<?php if(!empty($Intermediate)){?>      
<div class="col-md-6" style="border:1px solid #000; font-weight:bold; height:40px; padding-top:10px">Intermediate</div>
<div class="col-md-6" style="border:1px solid #000; height:40px;"><a href="download.php?file=Intermediate&std_id=<?php echo $std_id; ?>"><button type="button" class="form-control btn btn-info" style="margin-top:2px;">Download</button></a></div>
<?php } ?>

<?php if(!empty($Internship)){?>      
<div class="col-md-6" style="border:1px solid #000; font-weight:bold; height:40px; padding-top:10px">Copy of Internship Certificate</div>
<div class="col-md-6" style="border:1px solid #000; height:40px;"><a href="download.php?file=Internship&std_id=<?php echo $std_id; ?>"><button type="button" class="form-control btn btn-info" style="margin-top:2px;">Download</button></a></div>
<?php } ?>

<?php if(!empty($MS)){?>      
<div class="col-md-6" style="border:1px solid #000; font-weight:bold; height:40px; padding-top:10px">MS and PhD</div>
<div class="col-md-6" style="border:1px solid #000; height:40px;"><a href="download.php?file=MS&std_id=<?php echo $std_id; ?>"><button type="button" class="form-control btn btn-info" style="margin-top:2px;">Download</button></a></div>
<?php } ?>

<?php if(!empty($Masters)){?>      
<div class="col-md-6" style="border:1px solid #000; font-weight:bold; height:40px; padding-top:10px">Masters</div>
<div class="col-md-6" style="border:1px solid #000; height:40px;"><a href="download.php?file=Masters&std_id=<?php echo $std_id; ?>"><button type="button" class="form-control btn btn-info" style="margin-top:2px;">Download</button></a></div>
<?php } ?>

<?php if(!empty($GAT)){?>      
<div class="col-md-6" style="border:1px solid #000; font-weight:bold; height:40px; padding-top:10px">Copy of GAT Score Certificate</div>
<div class="col-md-6" style="border:1px solid #000; height:40px;"><a href="download.php?file=GAT&std_id=<?php echo $std_id; ?>"><button type="button" class="form-control btn btn-info" style="margin-top:2px;">Download</button></a></div>
<?php } ?>

<?php if(!empty($SoftwareCopyright)){?>      
<div class="col-md-6" style="border:1px solid #000; font-weight:bold; height:40px; padding-top:10px">Software Copyright Form</div>
<div class="col-md-6" style="border:1px solid #000; height:40px;"><a href="download.php?file=SoftwareCopyright&std_id=<?php echo $std_id; ?>"><button type="button" class="form-control btn btn-info" style="margin-top:2px;">Download</button></a></div>
<?php } ?>

<?php if(!empty($StudentIDCard)){?>      
<div class="col-md-6" style="border:1px solid #000; font-weight:bold; height:40px; padding-top:10px">Student ID Card</div>
<div class="col-md-6" style="border:1px solid #000; height:40px;"><a href="download.php?file=StudentIDCard&std_id=<?php echo $std_id; ?>"><button type="button" class="form-control btn btn-info" style="margin-top:2px;">Download</button></a></div>
<?php } ?>

<?php if(!empty($surveyform)){?>      
<div class="col-md-6" style="border:1px solid #000; font-weight:bold; height:40px; padding-top:10px">Graduating Students Survey Form</div>
<div class="col-md-6" style="border:1px solid #000; height:40px;"><a href="download.php?file=surveyform&std_id=<?php echo $std_id; ?>"><button type="button" class="form-control btn btn-info" style="margin-top:2px;">Download</button></a></div>
<?php } ?>
        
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