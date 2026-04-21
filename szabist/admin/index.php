<?php
include_once "link.php";
include_once "headera.php";
$error="<div class='alert alert-danger alert-dismissable'>
<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
<strong>Error !</strong> Login details are Invalid.
</div>";
$passdone="<div class='alert alert-success alert-dismissable'>
<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
<strong>Success !</strong> Password Updated.
</div>";
?>
<div class="col-md-12 col-sm-12 col-xs-12" id="main">

<div class="col-md-4 col-md-offset-4" style="margin-top:20px;">
<?php 
if(isset($_REQUEST['error']))
{
echo $error;
}
if(isset($_REQUEST['passdone']))
{
echo $passdone;
}
?>
</div>

<div id="loginpanel" class="col-md-4 col-sm-6 col-xs-12 col-md-offset-4 col-sm-offset-3">
<h4 style="text-align:center; ">Login to Access</h4>

<form action="login.php" method="post">
  <div class="form-group">
    <label for="formGroupExampleInput">Reg ID</label>
    <input type="text" class="form-control" id="formGroupExampleInput" placeholder="Reg ID" name="regid">
  </div>
  <div class="form-group">
    <label for="formGroupExampleInput2">Pin</label>
    <input type="password" class="form-control" id="formGroupExampleInput2" placeholder="Pin" name="pin">
  </div>
  <br>
  <div class="form-group">
    <input type="submit" class="form-control center-block btn-success" id="formGroupExampleInput2" value="Login Your Account">  
  </div>
</form>
</div>
</div>