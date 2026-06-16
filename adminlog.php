<html>
<head>
<link rel="stylesheet" type="text/css" href="style.css" />
</head>
<style>
body
{background-image:url("adminhome.jpg");
background-size:cover;}
</style>
<body>
<div id="login-form">
<h2>Admin Login</h2>
<form action="adminlog.php" method="post">
<label for="username">Username</label>
<input type="text" name="username" autocomplete="off" placeholder="Admin Name" required><br><br>
<label for="password">Password</label>
<input type="password" name="password" autocomplete="off" placeholder="Password" required><br><br>
<input type="submit" name="submit" value="Login">
</form>
</div>
<?php
session_start();
$conn=mysqli_connect("localhost","root","","hirelink");
if($conn->connect_error)
die("connection failed:".$conn->connect_error);
if(isset($_POST["submit"]))
{
$username=$_POST['username'];
$password=$_POST['password'];
$sql="select * from adminlog where username='$username' and password='$password'";
$res=mysqli_query($conn,$sql);
if(mysqli_num_rows($res)>0)
{
header("Location:prog_circle.php");
}
else
echo'<center><font color="red" size="6">Incorrect Name or Password</font></center>';
}
?>
</body>
</html>