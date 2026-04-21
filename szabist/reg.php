<?php include_once "config.php";
$db=new Db();
if(isset($_POST['indata']))
{
$fname = mysqli_real_escape_string($con,trim($_POST['fname']));
$regid = mysqli_real_escape_string($con,trim($_POST['regid']));
$email = mysqli_real_escape_string($con,trim($_POST['email']));
$phone = mysqli_real_escape_string($con,trim($_POST['phone']));
$dept = mysqli_real_escape_string($con,trim($_POST['dept']));
$pin = mysqli_real_escape_string($con,trim($_POST['pin']));

$date=date('d-m-Y');

$qa=mysqli_query($con,"SELECT * FROM `students` WHERE `email`='$email'");
if($rowa=mysqli_fetch_array($qa))
{
header('Location: register.php?email_error');
}
else
{
$qa=mysqli_query($con,"SELECT * FROM `students` WHERE `phone`='$phone'");
if($rowa=mysqli_fetch_array($qa))
{
header('Location: register.php?phone_error');
}
else
{
$qa=mysqli_query($con,"SELECT * FROM `students` WHERE `regid`='$regid'");
if($rowa=mysqli_fetch_array($qa))
{
header('Location: register.php?regid_error');
}
else
{	

$status="Not Approved";
$q=$db->execute("INSERT INTO `students`(`date`, `Department`, `RegID`, `Email`, `Name`, `Phone`, `Pin`, `ProgramManager`, `FinanceOffice`, `Computerlab`, `library`, `RecordOffice`, `Status`, `Deptstatus`) VALUES ('$date', '$dept', '$regid', '$email', '$fname', '$phone', '$pin', '$status', '$status', '$status', '$status', '$status', '$status', '$status')");
if($q)
{
header('Location: index.php?success');
}
else
{
echo "There is an error";
}

}}}
}
?>