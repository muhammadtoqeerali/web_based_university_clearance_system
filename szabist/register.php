<?php
include_once 'links.php'; 
$phone_error="<div class='alert alert-danger alert-dismissable'>
<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
  <strong>Error!</strong> Phone Number Already Exists
</div>";
$email_error="<div class='alert alert-danger alert-dismissable'>
<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
  <strong>Error!</strong> Email Address Already Exists
</div>";
$regid_error="<div class='alert alert-danger alert-dismissable'>
<a href='#' class='close' data-dismiss='alert' aria-label='close'>&times;</a>
  <strong>Error!</strong> Reg ID Already Exists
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
if(isset($_REQUEST['phone_error']))
{
echo $phone_error;
}
if(isset($_REQUEST['email_error']))
{
echo $email_error;
}
if(isset($_REQUEST['regid_error']))
{
echo $regid_error;
}
?>
</div>

<div class="col-md-4 col-md-offset-4" style="background-color:#018ed5; border-radius:20px; margin-bottom:50px; color:#FFF;">
<h3 style="font-family:Constantia, 'Lucida Bright', 'DejaVu Serif', Georgia, serif; text-align:center; margin-bottom:20px; padding-top:10px;">REGISTRATION</h3>
<form action="reg.php" method="post" onSubmit="return check()">

<div class="form-group">
<label>Full Name</label>
<input type="text" name="fname" required class="form-control" placeholder="Full Name">
</div>

<div class="form-group">
<label>Reg ID</label>
<input type="text" name="regid" required class="form-control" placeholder="Reg ID">
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" required class="form-control" placeholder="Email">
</div>

<div class="form-group">
<label>Phone Number</label>
<input type="text" name="phone" required class="form-control" placeholder="Phone Number">
</div>

<div class="form-group">
<label>Department</label>
<input type="text" name="dept" required class="form-control" placeholder="Department" value="Computer Science">
</div>

<div class="form-group">
<label>Pin</label>
<input type="password" name="pin" id="pin" required class="form-control" placeholder="Pin">
</div>

<div class="form-group">
<label>Confirm Pin</label>
<input type="password" name="cpin" id="cpin" required class="form-control" placeholder="Confirm Pin">
</div>


<div class="form-group">
<button type="submit" onClick="check()" class="btn btn-success form-control" style="margin-bottom:10px;height:40px; font-size:16px;" name="indata">REGISTER YOUR ACCOUNT</button>
</div>
</form>
</div>
</div>

<script>
function check()
{
   var a=document.getElementById('pin').value;
   var b=document.getElementById('cpin').value;
   
   if(a!=b)
   {
	alert('Pin and Confirm Pin does not match');  
	return false; 
	}
   
}
</script>