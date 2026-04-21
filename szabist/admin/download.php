<?php include_once "../config.php";
$db=new Db();
if(isset($_REQUEST['std_id']))
{
$file = mysqli_real_escape_string($con,strval($_REQUEST['file']));
$std_id=mysqli_real_escape_string($con,strval($_REQUEST['std_id']));
	
$filez=$db->getValue("SELECT `$file` FROM `degrees` WHERE `std_id` = '$std_id'");

$filezb="../std_docs/".$filez;

if (file_exists($filezb)) {
    header('Content-Description: File Transfer');
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="'.basename($filezb).'"');
    header('Expires: 0');
    header('Cache-Control: must-revalidate');
    header('Pragma: public');
    header('Content-Length: ' . filesize($filezb));
    readfile($filezb);
    exit;
}

}
?>