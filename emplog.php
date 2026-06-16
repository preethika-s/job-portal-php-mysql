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
<?php include 'index.html'; ?>
<div id="login-form">
<h2>Login as Employer</h2>
<form action="emplog.php" method="post">
<label for="username">Username</label>
<input type="text" name="username" autocomplete="off" required><br><br>
<label for="password">Password</label>
<input type="password" name="password" autocomplete="off" required><br><br>
<input type="submit" name="submit" value="Login">
<p>Don't Have An Account?<a href="empreg.php">SignUp</a></p>
</form>
</div>
<?php
$conn=mysqli_connect("localhost","root","","hirelink");
if($conn->connect_error)
die("connection failed:".$conn->connect_error);
if(isset($_POST["submit"]))
{
$username=$_POST['username'];
$password=$_POST['password'];
$sql="select emp_id from emplog where username='$username' and password='$password'";
$res=mysqli_query($conn,$sql);
if(mysqli_num_rows($res)>0)
{
$row=mysqli_fetch_assoc($res);
$emp_id=$row['emp_id'];
header("Location:recruitment.php?emp_id=$emp_id");
}
else
echo'<center><font color="red" size="6">Username or Password does not exist!</font></center>';
}
?>
</body>
</html>