<html>
<head>
<link rel="stylesheet" type="text/css" href="style.css" />
</head>
<?php
$conn=mysqli_connect("localhost","root","","hirelink");
if($conn->connect_error)
die("connection failed:".$conn->connect_error);
if(isset($_GET['sno']))
{
$sno=$_GET['sno'];
$sql="DELETE FROM job_list WHERE sno='$sno'";
if($conn->query($sql)==TRUE)
{
echo'<script>alert("Job deleted sucessfully");</script>';
header('Location:admin_jobpost.php');
}
}
?>
</html>
