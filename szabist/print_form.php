<?php session_start();
include_once 'links.php';
require_once 'config.php';
$db=new Db(); 
if(!isset($_SESSION['student'])){header('Location:logout.php');}

$id=$_SESSION['student'];
$q=mysqli_query($con,"SELECT * FROM `students` WHERE `id` = '$id'");
$row=mysqli_fetch_array($q);
$status=$row['Status'];

$qb=mysqli_query($con,"SELECT * FROM `form` WHERE `std_id` = '$id'");
$rowb=mysqli_fetch_array($qb);
$name=$rowb['Name'];
$relation=$rowb['Relation'];
?>
<body onload="window.print()">
<style>
#transcript{
	text-align:center; font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif; font-size:19px; margin-top:20px; margin-bottom:0
	}
#para{
	padding:2px; padding-top:20px; font-size:13px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif; line-height:20px;
	}
#note{
	padding:2px; font-size:12px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif; line-height:10px;
	}
#parab{
	padding:2px; font-size:13px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif;margin-bottom: 0px;
	}
#parac{
	text-align:right; margin-bottom:2px;
	}
#parad{
	text-align:center; border-top:2px solid #000;  border-bottom:2px solid #000; padding-bottom:4px; padding-top:4px;
	}
#head{
	text-align:center; font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif; font-size:15px; margin-top:5px; margin-bottom:5px;
	}
#parae{
	padding:2px; font-size:13px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif; margin-bottom:0;
	}	
#paraf{
	text-align:right; border-bottom:2px solid #000; padding-bottom:5px;
	}
#parag{
	text-align:left; border-bottom:2px solid #000; padding-bottom:5px; font-size:12px;
	}
#parah{
	text-align:right; padding-bottom:0; margin-bottom:0;
	}
th{
	font-size:12px
	}						
	
@media print{
#transcript{
	text-align:center; font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif; font-size:19px; margin-top:0px; margin-bottom:0;
	}
#para{
	padding:2px; padding-top:20px; font-size:13px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif; line-height:20px;
	}
#note{
	padding:2px; font-size:12px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif; line-height:10px;
	}
#parab{
	padding:2px; font-size:13px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif;margin-bottom: 0px;
	}
#parac{
	text-align:right; margin-bottom:2px;
	}
#parad{
	text-align:center; border-top:2px solid #000;  border-bottom:2px solid #000; padding-bottom:4px; padding-top:4px;
	}
#head{
	text-align:center; font-family:Cambria, 'Hoefler Text', 'Liberation Serif', Times, 'Times New Roman', serif; font-size:15px; margin-top:-5px; margin-bottom:5px;
	}
#parae{
	padding:2px; font-size:13px; text-align:justify; font-family:Baskerville, 'Palatino Linotype', Palatino, 'Century Schoolbook L', 'Times New Roman', serif; margin-bottom:0;
	}	
#paraf{
	text-align:right; border-bottom:2px solid #000; padding-bottom:5px;
	}
#parag{
	text-align:left; border-bottom:2px solid #000; padding-bottom:5px; font-size:12px;
	}
#parah{
	text-align:right; padding-bottom:0; margin-bottom:0;
	}
th{
	font-size:12px;
	}		
	
	}
</style>
<div class="col-md-12" style="text-align:center;">
<p id="transcript">Final Transcript and Degree Clearance Form</p>
</div>

<div class="col-md-12">

<div class="col-md-8 col-md-offset-2" style="border-radius:5px; margin-bottom:10px; border:3px solid #000;">

<p id="para">
I <span><?php echo $row['Name']; ?></span> Registration # <span><?php echo $row['RegID']; ?></span> of <span><?php echo $row['Department']; ?></span>, have completed all degree requirements. Please issue cheque in favor of <span><?php echo $name; ?></span> Relation is <span><?php echo $relation; ?></span>.
</p>

<p id="note"><i>
*Cheque will be issued in the name of student or parents only which must be picked up within six months of issue date, after which the cheque will be forfeited.
</i></p>

<p id="parab">
Student Cell #: <?php echo $row['Phone']; ?>
</p>

<p id="parab">
Email ID: <?php echo $row['Email']; ?>
</p>

<p id="parac">Student (Sign and Date)</p>

<p id="parad">For Office use only (Do not write below this line)</p>

<h3 id="head">Program Manager <b>(Cleared)</b></h3>

<p id="parae">
Alumni database entry made <input type="checkbox">
</p>

<p id="parae">
One passport size picture for Alumni Card <input type="checkbox">
</p>

<p id="paraf">Program Manager (Sign and Date)</p>

<h3 id="head">Library <b>(Cleared)</b></h3>

<p id="parae">
No outstanding dues <input type="checkbox">
</p>

<p id="paraf">Librarian (Sign and Date)</p>

<h3 id="head">Computer Lab <b>(Cleared)</b></h3>

<p id="parae">
Lab Domain Account is disabled <input type="checkbox">
</p>

<p id="parae">
Software copyright submitted <input type="checkbox"> (for BS-Computing/MCS only)
</p>


<p id="parae">
Remarks _______________________
</p>

<p id="paraf">Lab Administrator (Sign and Date)</p>

<h3 id="head">Finance Office <b>(Cleared)</b></h3>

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


<p id="parae">
Payable Rs __________ paid with cheque # _________ dated ________.
</p>

<p id="parae">
Receivable Rs __________ paid with cheque # _________ dated ________.
</p>

<p id="paraf">Finance Officer (Sign and Date)</p>

<p id="parag">
Note: Validity of clearance date is ONE month. ASO office will not accept this form, if the clearances are more that a month old at the date of submission.
</p>

<h3 id="head">ASO Office <b>(Cleared)</b></h3>

<p id="parae">
Records file of the student has been closed <input type="checkbox">
</p>

<p id="parae">
Graduating Student Survey Form send to PM <input type="checkbox">
</p>
<p id="parah">ASO Records (Sign and Date)</p>
</div>
</div>

</body>
</html>