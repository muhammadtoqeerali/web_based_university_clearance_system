<?php session_start();
include_once 'links.php';
require_once 'config.php';
$db=new Db(); 
if(!isset($_SESSION['student'])){header('Location:logout.php');}

$id=$_SESSION['student'];
$q=mysqli_query($con,"SELECT * FROM `students` WHERE `id` = '$id'");
$row=mysqli_fetch_array($q);
$status=$row['Status'];

$name=$_REQUEST['name'];
$relation=$_REQUEST['relation'];
?>
<div class="col-md-12" style="font-family:Constantia, 'Lucida Bright', 'DejaVu Serif', Georgia, serif; background-color:#018ed5;">  
<h2 style="text-align:center;padding:20px; margin:0; color:#FFF;">SZABIST INSTITUTE ISLAMABAD</h2>
</div>

<div class="col-md-12" style="text-align:center;">
<h3 style="color:#018ed5; font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;">ONLINE CLEARANCE PORTAL</h3>
<p style="text-align:center; font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif; font-size:19px;">Final Transcript and Degree Clearance Form</p>
</div>

<div class="col-md-12">

<div class="col-md-8 col-md-offset-2">
<a href="home.php" style="float:left;">
<button type="button" class="btn btn-info"> << Go Back </button>
</a>
</div>
<div class="clearfix"></div>

<div class="col-md-8 col-md-offset-2" style="border-radius:5px; margin-bottom:50px; margin-top:30px; border:3px solid #000;">


<p style="padding:2px; padding-top:20px; font-size:15px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif; line-height:30px;">
I <span><?php echo $row['Name']; ?></span> Registration # <span><?php echo $row['RegID']; ?></span> of <span><?php echo $row['Department']; ?></span>, have completed all degree requirements. Please issue cheque in favor of <span><?php echo $name; ?></span> Relation is <span><?php echo $relation; ?></span>.
</p>

<p style="padding:2px; font-size:16px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif; line-height:30px;"><i>
*Cheque will be issued in the name of student or parents only which must be picked up within six months of issue date, after which the cheque will be forfeited.
</i></p>

<p style="padding:2px; font-size:15px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif;">
Student Cell #: <?php echo $row['Phone']; ?>
</p>

<p style="padding:2px; font-size:15px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif;">
Email ID: <?php echo $row['Email']; ?>
</p>

<p style="text-align:right;">Student (Sign and Date)</p>

<p style="text-align:center; border-top:2px solid #000;  border-bottom:2px solid #000; padding-bottom:10px; padding-top:10px;">For Office use only (Do not write below this line)</p>

<h3 style="text-align:center; font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;">ASO</h3>

<p style="padding:2px; font-size:15px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif;">
Alumni database entry made <input type="checkbox">
</p>

<p style="padding:2px; font-size:15px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif;">
One passport size picture for Alumni Card <input type="checkbox">
</p>

<p style="text-align:right; border-bottom:2px solid #000; padding-bottom:15px;">ASO (Sign and Date)</p>

<h3 style="text-align:center; font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;">Library</h3>

<p style="padding:2px; font-size:15px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif;">
No outstanding dues <input type="checkbox">
</p>

<p style="text-align:right; border-bottom:2px solid #000; padding-bottom:15px;">Librarian (Sign and Date)</p>

<h3 style="text-align:center; font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;">Computer Lab</h3>

<p style="padding:2px; font-size:15px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif;">
Lab Domain Account is disabled <input type="checkbox">
</p>

<p style="padding:2px; font-size:15px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif;">
Software copyright submitted <input type="checkbox"> (for BS-Computing/MCS only)
</p>


<p style="padding:2px; font-size:15px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif;">
Remarks _______________________
</p>


<p style="text-align:right; border-bottom:2px solid #000; padding-bottom:15px;">Lab Administrator (Sign and Date)</p>

<h3 style="text-align:center; font-family:Cambria, 'Hoefler Text', 'Liberation Serif', padding-bottom:15px,
border-bottom:2px solid #000;Times, 'Times New Roman', serif;">PM</h3>

<p style="padding:2px; font-size:15px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif;">
</p>

<p style="padding:2px; font-size:15px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif;">
All Required Documents submitted <input type="checkbox"> (for BS-Computing/MCS only)
</p>


<p style="padding:2px; font-size:15px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif;">
Remarks _______________________
</p>




<p style="text-align:right; border-bottom:2px solid #000; padding-bottom:15px;">PM (Sign and Date)</p>

<h3 style="text-align:center; font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;">Finance Office</h3>

<table class="table table-bordered" style="border:2px solid #000;">
<tr>
<th>Security Deposit</th><td></td><td></td><th>Printing and other Charges</th><td></td>
</tr>
<tr>
<th>Other Payables</th><td></td><td></td><th>Library Dues</th><td></td>
</tr>
<tr>
<th></th><td></td><td></td><th>Degree Fee</th><td></td>
</tr>
<tr>
<th>Total Payable</th><td></td><td></td><th>Total Receivables</th><td></td>
</tr>
</table>


<p style="padding:2px; font-size:15px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif;">
Payable Rs __________ paid with cheque # _________ dated ________.
</p>

<p style="padding:2px; font-size:15px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif;">
Receivable Rs __________ paid with cheque # _________ dated ________.
</p>

<p style="text-align:right; border-bottom:2px solid #000; padding-bottom:15px;">Finance Officer (Sign and Date)</p>

<p style="text-align:left; border-bottom:2px solid #000; padding-bottom:15px;">
Note: Validity of clearance date is ONE month. PSO will not accept this form, if the clearances are more that a month old at the date of submission.
</p>

<h3 style="text-align:center; font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif;">ASO</h3>

<p style="padding:2px; font-size:15px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif;">
Records file of the student has been closed <input type="checkbox">
</p>

<p style="padding:2px; font-size:15px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif;">
Graduating Student Survey Form send to IR <input type="checkbox">
</p>


<p style="text-align:right; border-bottom:2px solid #000; padding-bottom:15px;">Controller Records (Sign and Date)</p>

<p style="font-weight:bold;">Please attach following mandatory documents:</p>

<p>*Bachelors: Copy of Intermediate (Markshet and Certificate)</p>

<p>OR</p>
<form action="submit_clearance_form.php" method="post" enctype="multipart/form-data">
<input type="hidden" name="name" value="<?php echo $name; ?>">
<input type="hidden" name="relation" value="<?php echo $relation; ?>">

<p>*A' Level results (A' Level students must submit an official or legal document with father's name correctly spelt in English)</p>
<input type="file" name="file" required>

<p style="padding-top:30px;">Masters: Copy of the Last Transcript and Degree issued</p>
<input type="file" name="fileb">

<p style="padding-top:30px;">MS and PhD: Copy of the Last Transcript and Degree issued</p>
<input type="file" name="filec">

<p style="padding-top:30px;">Copy of GAT Score Certificate (MS: GAT-General, PhD: GAT-Subject)</p>
<input type="file" name="filed">

<p style="padding-top:30px;">*Copy of Internship Certificate / Internship Waiver Form</p>
<input type="file" name="filee" required>

<p style="padding-top:30px;">Software Copyright Form (for MCS/BS-Computing only)</p>
<input type="file" name="filef">

<p style="padding-top:30px;">*Graduating Students Survey Form (Attached)</p>
<input type="file" name="fileg" required>

<p style="padding-top:30px;">*Student ID Card</p>
<input type="file" name="fileh" required style="margin-bottom:20px;">


<button type="submit" class="btn btn-success" name="indata" style="margin-bottom:20px;">SUBMIT FORM</button>
</form>
</div>
</div>

</body>
</html>