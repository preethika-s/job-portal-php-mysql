<html>
<head>
<link rel="stylesheet" type="text/css" href="style.css" />
</head>
<body>
<?php
$conn=mysqli_connect("localhost","root","","hirelink");
if($conn->connect_error)
die("connection failed:".$conn->connect_error);
if(isset($_GET['sno'])&&isset($_GET['emp_id']))
{
$sno=$_GET['sno'];
$emp_id=$_GET['emp_id'];
$sql="UPDATE job_list SET status='posted' WHERE sno='$sno' and emp_id='$emp_id'";
if($conn->query($sql)===TRUE)
{
echo"<script>alert('Success!Job Posted Sucessfully');</script>";
header('Location:admin_jobpost.php');
}
}
?>
</body>
</html>
