<html>
<head>
	<title>Job Portal</title>
	<link rel="stylesheet" href="recruitment.css">
<script>
        function validateForm() {
            const jobTitle = document.forms["jobForm"]["job_title"].value;
            const jobDescription = document.forms["jobForm"]["job_description"].value;
            const companyName = document.forms["jobForm"]["company_name"].value;
	    const Location=document.forms["jobForm"]["location"].value;
	    const jobType=document.forms["jobForm"]["job_type"].value;
	    const category=document.forms["jobForm"]["category"].value;
	    const qualification = document.forms["jobForm"]["qualification"].value;
            const salary = document.forms["jobForm"]["salary"].value;
            const expirationDate=document.forms["jobForm"]["expiration_date"].value;
            const errorMessages = [];
	    const regex = /^[a-zA-Z\s,.'0-9()/-]+$/;
	    if (!jobTitle || !jobDescription || !companyName || !location || !jobType || 
                !category || !qualification || !salary || !expirationDate) {
                errorMessages.push("All fields must be filled out.");
            }

            if (!regex.test(jobTitle)) {
                errorMessages.push("Job title should not contain numbers or special characters.");
            }
            if (!regex.test(jobDescription)) {
                errorMessages.push("Job description should not contain numbers or special characters.");
            }
            if (!regex.test(companyName)) {
                errorMessages.push("Company name should not contain numbers or special characters.");
            }
            if (!regex.test(qualification)) {
                errorMessages.push("Qualification should not contain numbers or special characters.");
            }
            if (salary > 200000) {
                errorMessages.push("Salary should not exceed 2,00,000.");
            }

            if (errorMessages.length > 0) {
                alert(errorMessages.join("\n"));
                return false;  }
           
	   
            return true;         }
    </script>
</head>
<body>
<?php include 'navbar.php'; ?>
<?php
$emp_id=isset($_GET['emp_id'])?intval($_GET['emp_id']):0;
echo "emp_id captured:",htmlspecialchars($emp_id);
?>


	<div class="container">
		<h1>Post a Job</h1>
		<form name="jobForm" method="post" enctype="multipart/form-data" action="recruitment.php" onsubmit="return validateForm()">
			<label>Job Title:</label>
			<input type="text" name="job_title" required><br><br>
			<label>Job Description:</label>
			<textarea name="job_description" required></textarea><br><br>
			<label>Company Name:</label>
			<input type="text" name="company_name" required><br><br>
			<label>Location:</label>
			<input type="text" name="location" required><br><br>
			<label>Job Type:</label>
			<select name="job_type" required>
				<option value="">Select Job Type</option>
				<option value="Full-time">Full-time</option>
				<option value="Part-time">Part-time</option>
				<option value="Internship">Internship</option>
			</select><br><br>
			<label>Category:</label>
			<select name="category" required>
				<option value="">Select Category</option>
				<option value="IT">IT</option>
				<option value="Finance">Finance</option>
				<option value="Marketing">Marketing</option>
				<option value="HealthCare">HealthCare/option>
				<option value="Construction">Construction</option>
				<option value="Education">Education</option>
				<option value="Fashion and Beauty">Fashion and Beauty</option>
				<option value="Delivery services">Delivery Services</option>
			</select><br><br>
			<label>Qualification:</label>
			<input type="text" name="qualification" required><br><br>
			<label>Salary:</label>
			<input type="number" name="salary" required><br><br>
			<label>Total Openings:</label>
			<input type="number" name="total_openings" required><br><br>
			<label>Application Deadline:</label>
			<input type="date" name="expiration_date" required min="<?php echo date('Y-m-d'); ?>"><br><br>
			<label>Company Logo:</label>
			<input type="file" name="company_logo" accept=".jpg,.jpeg,.png" required><br><br>
			<input type="hidden" name="emp_id" value="<?php echo htmlspecialchars($emp_id); ?>">
      			<input type="submit" name="submit" value="Post Job">
		</form>
	</div>
<?php
$conn = mysqli_connect("localhost", "root", "", "hirelink");

if ($conn->connect_error) {
	die("Connection failed: " . $conn->connect_error);
}
if (isset($_POST["submit"])) {

    $emp_id = isset($_POST['emp_id']) ? intval($_POST['emp_id']) : 0;
    echo "emp_id captured from post: " . htmlspecialchars($emp_id);
    $job_title = $_POST["job_title"];
    $job_description = $_POST["job_description"];
    $company_name = $_POST["company_name"];
    $location = $_POST["location"];
    $job_type = $_POST["job_type"];
    $category = $_POST["category"];
    $qualification = $_POST["qualification"];
    $salary = $_POST["salary"];
    $total_openings=$_POST["total_openings"];
    $expiration_date = $_POST["expiration_date"];
    $logo_name = $_FILES["company_logo"]["name"];
    $tmpname = $_FILES["company_logo"]["tmp_name"];
    $valid_image_extension = ["jpg", "jpeg", "png"];
    $image_extension = strtolower(pathinfo($logo_name, PATHINFO_EXTENSION));
    
    $sql = "INSERT INTO job_list (job_title, job_description, company_name, location, job_type, category, qualification, salary,total_openings, expiration_date,emp_id) VALUES ('$job_title', '$job_description', '$company_name', '$location', '$job_type', '$category', '$qualification', '$salary','$total_openings', '$expiration_date','$emp_id')";

    if ($conn->query($sql) === TRUE) {
        $sno = $conn->insert_id; 
	$new_image_name = $sno . '.' . $image_extension; 
        if (move_uploaded_file($tmpname, 'uploads/' . $new_image_name)) {
            $sql = "UPDATE job_list SET company_logo = '$new_image_name' WHERE sno = $sno";
            $conn->query($sql); 
            echo '<script>alert("Job posted successfully!");</script>';
            echo '<a href="jobs_posted.php?emp_id=' . htmlspecialchars($emp_id) . '" class="button-link">Go to jobs posted</a>';

            } else {
            echo "<script>alert('Error moving uploaded file.');</script>";
        }
    } else {
        echo "<script>alert('Error posting job: " . $conn->error . "');</script>";
    }
}
?>
</body>
</html>