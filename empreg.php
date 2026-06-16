<html>
<head>
<link rel="stylesheet" type="text/css" href="style.css" />
<script>
        function validateForm() {
            const companyname = document.forms["signupForm"]["companyname"].value;
            const contactperson = document.forms["signupForm"]["contactperson"].value;
            const email = document.forms["signupForm"]["email"].value;
            const mobnum = document.forms["signupForm"]["mobnum"].value;
            const password = document.forms["signupForm"]["password"].value;
            const confirmpassword = document.forms["signupForm"]["confirmpassword"].value;

            const nameRegex = /^[a-zA-Z\s]+$/; // Letters and spaces only
            const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/; 
            const phoneRegex = /^\d{10}$/; 
	    const passwordRegex = ^(?=.[a-zA-Z])(?=.\d).{8,}$

            if (!nameRegex.test(companyname)) {
                alert("Company Name should only contain letters and spaces.");
                return false;
            }
            if (!nameRegex.test(contactperson)) {
                alert("Contact Person Name should only contain letters and spaces.");
                return false;
            }
            if (!emailRegex.test(email)) {
                alert("Invalid email format.");
                return false;
            }
            if (!phoneRegex.test(mobnum)) {
                alert("Mobile Number must be 10 digits.");
                return false;
            }
            if (!passwordRegex.test(password)) {
                alert("Password must be at least 8 characters long, including letters, numbers, and symbols.");
                return false;
            }
            if (password !== confirmpassword) {
                alert("Passwords do not match.");
                return false;
            }
            return true;
        }
    </script>
</head>
<body>
<?php include 'home.php'; ?>
<div id="reg-form">
<h2>Sign Up as Employer</h2>
<form name="signupForm" action="empreg.php" method="post" onsubmit="return validateForm()">
<label for="companyname">Company Name</label>
<input type="text" name="companyname" autocomplete="off" placeholder="Company Name" required><br><br>
<label for="contactperson">Contact Person Name</label>
<input type="text" name="contactperson" autocomplete="off" placeholder="Contact Person Name" required><br><br>
<label for="email">Email</label>
<input type="text" name="email" autocomplete="off" placeholder="Official Email" required><br><br>
<label for="mobnum">Mobile Number</label>
<input type="text" name="mobnum" autocomplete="off" placeholder="Official Mobile Number" required><br><br>
<label for="username">Username</label>
<input type="text" name="username" autocomplete="off" placeholder="Username" required><br><br>
<label for="password">Password</label>
<input type="password" name="password" autocomplete="off" placeholder="Password" required><br><br>
<label for="confirmpassword">Confirm Password</label>
<input type="password" name="confirmpassword" autocomplete="off" placeholder="Confirm Password" required><br><br>
<input type="submit" name="submit" value="Signup">
</form>
</div>
<?php
$conn=mysqli_connect("localhost","root","","hirelink");
if($conn->connect_error)
die("connection failed:".$conn->connect_error);
if(isset($_POST["submit"]))
{
$companyname=$_POST['companyname'];
$contactperson=$_POST['contactperson'];
$email=$_POST['email'];
$mobnum=$_POST['mobnum'];
$username=$_POST['username'];
$password=$_POST['password'];
$confirmpassword=$_POST['confirmpassword'];
if($password!=$confirmpassword)
{
echo'<center><font color="red" size="6">Passwords do not match!</font></center>';
}
else
{
$query = "SELECT username FROM emplog WHERE username='$username'";
$res=mysqli_query($conn,$query);
if(mysqli_num_rows($res)>0)
echo'<script>alert("Details already exists!Try loging in.");</script>';
else
{
$sql="insert into emplog(companyname,contactperson,email,mobnum,username,password,confirmpassword) values('$companyname','$contactperson','$email','$mobnum','$username','$password','$confirmpassword')";
if($conn->query($sql)===TRUE)
{
$emp_id=$conn->insert_id;
header("Location:emplog.php?emp_id=$emp_id");
}
}
}
}
?>
</body>
</html>

