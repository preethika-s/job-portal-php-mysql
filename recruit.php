<html>
<head>
<link rel="stylesheet" type="text/css" href="style.css" />
</head>
<style>
body
{background-image:url("user.jpg");
background-size:cover;}
</style>
<body>
<div id="recruit-form">
<h2>Recruitment Form</h2>
<form action="recruit.php" method="post">
<label>Job Title:</label>
<input type="text" name="job_title"><br><br>
<label>Job Description:</label>
<textarea name="job_description"></textarea><br><br>
<label>Company Name:</label>
<input type="text" name="company_name"><br><br>
<label>Location:</label>
<input type="text" name="location"><br><br>
<label>Job Type:</label>
<select name="job_type">
<option value="full-time">Full-time</option>
<option value="part-time">Part-time</option>
<option value="intern">Intern</option>
<option value="work-from-home">Work-From-Home</option>
</select><br><br>
<label>Category:</label>
<select name="category">
<option value="software-development">Software Development</option>
<option value="marketing">Marketing</option>
<option value="finance">Finance</option>
</select><br><br>
<label>Minimum Qualification</label>
<input type="text" name="qualification" placeholder="minimum qualification required">
</label>
<label>Salary:</label>
<input type="number" name="salary" placeholder="Salary"><br><br>
<label>Offer Availability Till Date:</label>
<input type="date" name="expiration_date"><br><br>
<label>Company Logo:</label>
<input type="file" name="company_logo" accept=".jpeg,.gif,.png"><br><br>
<input type="submit" name="submit" value="submit job details">
</form>
</div>
<?php
if(isset($_POST["submit"]))
{
$conn=mysqli_connect("localhost","root","","hirelink");
if($conn->connect_error)
die("connection failed:".$conn->connect_error);
$job_title = $_POST['job_title'];
$job_description = $_POST['job_description'];
$company_name = $_POST['company_name'];
$location = $_POST['location'];
$job_type = $_POST['job_type'];
$category = $_POST['category'];
$qualification=$_POST['qualification'];
$salary=$_POST['salary'];
$expiration_date = $_POST['expiration_date'];
$company_logo=$_FILES['company_logo']['name'];
$targetDir="D:\wamp64\www\project\uploads";
$targetFile=$targetDir.basename($company_logo);
$uniqueFilename=time().'_'.basename($company_logo);
$targetFile=$targetDir.$uniqueFilename;
if(!is_dir($targetDir))
mkdir($targetDir,0755,true);
if(move_uploaded_file($_FILES['company_logo']['tmp_name'],$targetFile))
{
$query = "INSERT INTO jobs (job_title, job_description, company_name,location, job_type, category,qualification,salary, expiration_date,company_logo) VALUES ('$job_title', '$job_description', '$company_name', '$location', '$job_type', '$category','$qualification','$salary', '$expiration_date', '$uniqueFilename')";
$res=$conn->query($query);
if($res)
{
echo'<script>alert("Job Posted");</script>';
header("Location:employerhome.html");
}
else
{
echo'<script>alert("Error posting job");</script>';
}
}
}
?>
</body>
</html>

