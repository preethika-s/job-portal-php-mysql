<html>
<head>
<link rel="stylesheet" type="text/css" href="applications.css" />
<script>
 function validateForm() {
            const firstname = document.forms["applicationForm"]["firstname"].value;
            const lastname = document.forms["applicationForm"]["lastname"].value;
            const email = document.forms["applicationForm"]["email"].value;
            const address = document.forms["applicationForm"]["address"].value;
            const city = document.forms["applicationForm"]["city"].value;
            const state = document.forms["applicationForm"]["state"].value;
            const zip = document.forms["applicationForm"]["zip"].value;
            const phone = document.forms["applicationForm"]["phone"].value;

            const namePattern = /^[a-zA-Z]+$/; // Only letters
            const emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            const addressPattern = /^[a-zA-Z0-9 ,.\/-]+$/; 
            const cityStatePattern = /^[a-zA-Z ]+$/; 
            const zipPattern = /^\d{1,6}$/; 
            const phonePattern = /^\d{10}$/; 

            if (!namePattern.test(firstname)) {
                alert("First name should not contain numbers or special characters.");
                return false;
            }

            if (!namePattern.test(lastname)) {
                alert("Last name should not contain numbers or special characters.");
                return false;
            }

            if (!emailPattern.test(email)) {
                alert("Invalid email format.");
                return false;
            }

            if (!addressPattern.test(address)) {
                alert("Address should not contain special characters other than . / -.");
                return false;
            }

            if (!cityStatePattern.test(city)) {
                alert("City should not contain numbers.");
                return false;
            }

            if (!cityStatePattern.test(state)) {
                alert("State should not contain numbers.");
                return false;
            }

            if (!zipPattern.test(zip)) {
                alert("Postal code should contain only numbers and not exceed 6 digits.");
                return false;
            }

            if (!phonePattern.test(phone)) {
                alert("Phone number should be exactly 10 digits.");
                return false;
            }

            return true;         }
    </script>
</head>
<body>
<?php include 'nav_candidate.php'; ?>
<?php
$sno=isset($_GET['sno'])?intval($_GET['sno']):0;
$emp_id=isset($_GET['emp_id'])?intval($_GET['emp_id']):0;
echo "emp_id captured:",htmlspecialchars($emp_id);
$user_id=isset($_GET['user_id'])?intval($_GET['user_id']):0;
echo "user_id captured:",htmlspecialchars($user_id);

?>
<form name="applicationForm" action="apply.php" method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">
  <h2>Job Seekers Application</h2>
  <label for="firstname">First Name</label>
  <input type="text" name="firstname" required><br>

  <label for="lastname">Last Name</label>
  <input type="text" name="lastname" required><br>
   <label for="email">Email</label>
  <input type="text" name="email" required><br>
  <label for="address">Street Address</label>
  <input type="text" name="address" required><br>
  <label for="city">City</label>
  <input type="text" name="city" required><br>

  <label for="state">State / Province</label>
  <input type="text" name="state" required><br>

  <label for="zip">Postal / Zip Code</label>
  <input type="text" name="zip" required><br>

  <label for="phone">Phone Number</label>
  <input type="text" name="phone" required><br>

  <label for="resume">Upload Your CV</label>
  <input type="file" name="resume" required><br>
  <input type="hidden" name="sno" value="<?php echo htmlspecialchars($sno); ?>">
  <input type="hidden" name="emp_id" value="<?php echo htmlspecialchars($emp_id); ?>">
  <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user_id); ?>">

<button type="submit" name="submit">Submit</button>
</form>
<?php
$conn = mysqli_connect("localhost", "root", "", "hirelink");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if(isset($_POST["submit"]))
{
$sno=$_POST['sno'];
$emp_id=$_POST['emp_id'];
echo "emp_id captured from post:",htmlspecialchars($emp_id);
$user_id=$_POST['user_id'];
echo "user_id captured from post:",htmlspecialchars($user_id);
$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$email=$_POST['email'];
$address= $_POST['address'];
$city = $_POST['city'];
$state = $_POST['state'];
$zip = $_POST['zip'];
$phone = $_POST['phone'];
$target_dir = "resumes/";
$resume = $target_dir . basename($_FILES["resume"]["name"]);
move_uploaded_file($_FILES["resume"]["tmp_name"], $resume);
$sql = "INSERT INTO applications (firstname, lastname,email, address, city, state, zip, phone, resume,sno,emp_id,user_id) 
        VALUES ('$firstname', '$lastname','$email', '$address', '$city', '$state', '$zip', '$phone', '$resume','$sno','$emp_id','$user_id')";

if ($conn->query($sql) === TRUE) {
echo '<a href="applied_jobs.php?user_id=' . htmlspecialchars($user_id) . '" class="button-link">Go to status</a>';

} else {
    echo "Error: " . $conn->error;
}
}
$conn->close();
?>