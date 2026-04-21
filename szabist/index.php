<?php
include_once 'links.php'; 
$success="<div class='alert alert-success alert-dismissable'>
<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
  <strong>Success!</strong> Account Registered Successfully.
</div>";
$error="<div class='alert alert-danger alert-dismissable'>
<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
  <strong>Error!</strong> Invalid Reg ID or Pin.
</div>";
?>
<div class="col-md-12" style="font-family:Constantia, 'Lucida Bright', 'DejaVu Serif', Georgia, serif; background-color:#018ed5;">  
<h2 style="text-align:center;padding:20px; margin:0; color:#FFF;">SZABIST INSTITUTE ISLAMABAD</h2>
</div>

<div class="col-md-12" style="text-align:center;">
<img src="img/logo.png" style="height:150px; margin-top:20px;">
<h3 style="color:#018ed5; font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;">ONLINE CLEARANCE PORTAL</h3>
</div>

<div class="col-md-12">
<div class="col-md-4 col-sm-12 col-xs-12 col-md-offset-4" style="margin-top:1%;">
<?php
if(isset($_REQUEST['success']))
{
echo $success;
}
if(isset($_REQUEST['error']))
{
echo $error;
}
?>
</div>

<div class="col-md-4 col-md-offset-4" style="background-color:#018ed5; border-radius:20px; margin-bottom:50px; color:#FFF;">
<h3 style="font-family:Constantia, 'Lucida Bright', 'DejaVu Serif', Georgia, serif; text-align:center; margin-bottom:20px; padding-top:10px;">Login</h3>
<form action="login.php" method="post">

<div class="form-group">
<label>Reg ID</label>
<input type="text" name="regid" required class="form-control" placeholder="Reg ID">
</div>

<div class="form-group">
<label>Pin</label>
<input type="password" name="pin" required class="form-control" placeholder="Pin">
</div>


<div class="form-group">
<button type="submit" class="btn btn-success form-control" style="margin-bottom:10px;height:40px; font-size:16px;">LOGIN YOUR ACCOUNT</button>
</div>
</form>
<a href="register.php" style="color:#FFF;">
<p style="padding-bottom:20px; font-family:Constantia, 'Lucida Bright', 'DejaVu Serif', Georgia, serif;">Do not have an Account?</p>
</a>

</div>
</div>

</body>
</html>