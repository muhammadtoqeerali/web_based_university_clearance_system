<?php session_start();
require_once '../config.php';
$db=new Db(); 

$regid = mysqli_real_escape_string($con,$_POST['regid']);
$pin   = mysqli_real_escape_string($con,$_POST['pin']);

$q=mysqli_query($con,"SELECT * FROM `administrator` WHERE `RegID` = '$regid' AND `Pin` = '$pin'");
if($row=mysqli_fetch_array($q))
{
$_SESSION['admin']=$row['id'];
header('Location: home.php');	
}
else
{
header('Location: index.php?error');
}
?>