<?php include_once "../config.php";
$db=new Db();
if(isset($_POST['updata']))
{
$id = mysqli_real_escape_string($con,strval($_POST['id']));
$Pin = mysqli_real_escape_string($con,strval($_POST['Pin']));

$q=$db->execute("UPDATE `administrator` SET `Pin`='$Pin' WHERE `id`='$id'");
if($q)
{
	header('Location:myprofile.php?success');
	}
else
{
	
	echo "Error";
	}

}
?>