<?php include_once "../config.php";
$db=new Db();
if(isset($_REQUEST['st']))
{
$id = mysqli_real_escape_string($con,strval($_REQUEST['id']));
$st=mysqli_real_escape_string($con,strval($_REQUEST['st']));

$q=$db->execute("UPDATE `students` SET `Status`='$st' WHERE `id`='$id'");
if($q)
{
header('Location:unapprovedstdnts.php?success');
}
else
{
echo "Error";
}

}
?>