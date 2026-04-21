<?php include_once "../config.php";
$db=new Db();
if(isset($_POST['submit']))
{
$id = mysqli_real_escape_string($con,strval($_POST['id']));
$dept=mysqli_real_escape_string($con,strval($_POST['dept']));
$st=mysqli_real_escape_string($con,strval($_POST['st']));
$comment=mysqli_real_escape_string($con,strval($_POST['comment']));

$comment_column=$dept."_comment";
echo $comment_column;
$q=$db->execute("UPDATE `students` SET `$dept`='$st', `$comment_column`='$comment' WHERE `id`='$id'");
if($q)
{
header('Location:pending_stdnts.php?success');
}
else
{
echo "Error";
}

}
?>