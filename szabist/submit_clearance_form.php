<?php session_start();
require_once 'config.php';
$db=new Db(); 
if(!isset($_SESSION['student'])){header('Location:logout.php');}

$std_id=$_SESSION['student'];

if(isset($_POST['indata']))
{
$name = mysqli_real_escape_string($con,trim($_POST['name']));
$relation = mysqli_real_escape_string($con,trim($_POST['relation']));

$folder="std_docs/";

if(isset($_FILES['file']['name'])){
$temp = explode(".", $_FILES['file']["name"]);
$rand=rand(11111,99999);
$today=date('siHYmd');
$ntoday=$today.$rand;
$newfilename = $ntoday.'.'.end($temp);

move_uploaded_file($_FILES['file']["tmp_name"], $folder.$newfilename);	  
$Intermediate=$newfilename;		
}else{
$Intermediate = "";
}

if(isset($_FILES['fileb']['name'])){
$temp = explode(".", $_FILES['fileb']["name"]);
$rand=rand(11111,99999);
$today=date('siHYmd');
$ntoday=$today.$rand;
$newfilename = $ntoday.'.'.end($temp);

move_uploaded_file($_FILES['fileb']["tmp_name"], $folder.$newfilename);	  
$Internship=$newfilename;		
}else{
$Internship = "";
}

if(isset($_FILES['filec']['name'])){
$temp = explode(".", $_FILES['filec']["name"]);
$rand=rand(11111,99999);
$today=date('siHYmd');
$ntoday=$today.$rand;
$newfilename = $ntoday.'.'.end($temp);

move_uploaded_file($_FILES['filec']["tmp_name"], $folder.$newfilename);	  
$MS=$newfilename;		
}else{
$MS = "";
}

if(isset($_FILES['filed']['name'])){
$temp = explode(".", $_FILES['filed']["name"]);
$rand=rand(11111,99999);
$today=date('siHYmd');
$ntoday=$today.$rand;
$newfilename = $ntoday.'.'.end($temp);

move_uploaded_file($_FILES['filed']["tmp_name"], $folder.$newfilename);	  
$Masters=$newfilename;		
}else{
$Masters = "";
}

if(isset($_FILES['filee']['name'])){
$temp = explode(".", $_FILES['filee']["name"]);
$rand=rand(11111,99999);
$today=date('siHYmd');
$ntoday=$today.$rand;
$newfilename = $ntoday.'.'.end($temp);

move_uploaded_file($_FILES['filee']["tmp_name"], $folder.$newfilename);	  
$GAT=$newfilename;		
}else{
$GAT = "";
}

if(isset($_FILES['filef']['name'])){
$temp = explode(".", $_FILES['filef']["name"]);
$rand=rand(11111,99999);
$today=date('siHYmd');
$ntoday=$today.$rand;
$newfilename = $ntoday.'.'.end($temp);

move_uploaded_file($_FILES['filef']["tmp_name"], $folder.$newfilename);	  
$SoftwareCopyright=$newfilename;		
}else{
$SoftwareCopyright = "";
}

if(isset($_FILES['fileg']['name'])){
$temp = explode(".", $_FILES['fileg']["name"]);
$rand=rand(11111,99999);
$today=date('siHYmd');
$ntoday=$today.$rand;
$newfilename = $ntoday.'.'.end($temp);

move_uploaded_file($_FILES['fileg']["tmp_name"], $folder.$newfilename);	  
$StudentIDCard=$newfilename;		
}else{
$StudentIDCard = "";
}

if(isset($_FILES['fileh']['name'])){
$temp = explode(".", $_FILES['fileh']["name"]);
$rand=rand(11111,99999);
$today=date('siHYmd');
$ntoday=$today.$rand;
$newfilename = $ntoday.'.'.end($temp);

move_uploaded_file($_FILES['fileh']["tmp_name"], $folder.$newfilename);	  
$surveyform=$newfilename;		
}else{
$surveyform = "";
}

$date=date('d-m-Y');
$status="Pending";

$q=$db->execute("INSERT INTO `form`(`std_id`, `Name`, `Relation`, `Status`) VALUES ('$std_id', '$name', '$relation', '$status')");

$qc=$db->execute("UPDATE `students` SET `ProgramManager`='$status', `FinanceOffice`='$status', `Computerlab`='$status', `library`='$status', `RecordOffice`='$status', `Deptstatus`='$status' WHERE `id`='$std_id'");

$qb=$db->execute("INSERT INTO `degrees`(`std_id`, `Intermediate`, `Internship`, `MS`, `Masters`, `GAT`, `SoftwareCopyright`, `StudentIDCard`, `surveyform`) VALUES ('$std_id', '$Intermediate', '$Internship', '$MS', '$Masters', '$GAT', '$SoftwareCopyright', '$StudentIDCard', '$surveyform')");
if($qb)
{
header('Location: home.php?success');
}
else
{
echo "There is an error";
}

}
?>