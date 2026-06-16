<html>
<head>
<link rel="stylesheet" type="text/css" href="edit.css" />
</head>
<body>
<?php
$conn = mysqli_connect("localhost", "root", "", "hirelink");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if (isset($_GET['sno'])) {
    $sno = $_GET['sno'];
    $sql = "SELECT * FROM job_list WHERE sno = '$sno'";
    $res = $conn->query($sql);
    
    if ($res->num_rows > 0) {
        $job = $res->fetch_assoc();
    } else {
        $job = null;
        echo "<script>alert('No job found with the given ID!');</script>";
    }
}
if (isset($_POST['edit'])) {
    $job_title = $_POST['job_title'];
    $job_description = $_POST['job_description'];
    $company_name = $_POST['company_name'];
    $location = $_POST['location'];
    $job_type = $_POST['job_type'];
    $category = $_POST['category'];
    $qualification = $_POST['qualification'];
    $salary = $_POST['salary'];
    $expiration_date = $_POST['expiration_date'];
    $sql = "UPDATE job_list SET 
            job_title = '$job_title', 
            job_description = '$job_description', 
            company_name = '$company_name', 
            location = '$location', 
            job_type = '$job_type', 
            category = '$category', 
            qualification = '$qualification', 
            salary = '$salary', 
            expiration_date = '$expiration_date'
            WHERE sno = '$sno'";

    $res = $conn->query($sql);

    if ($res) {
        echo "<script>alert('Job updated successfully!');</script>";
        header('Location: admin_jobpost.php');
        exit();
    } else {
        echo "<script>alert('Error updating job!');</script>";
    }
}
?>
<form method="post" action="edit.php?sno=<?php echo $sno; ?>">
    <label>Job Title:</label>
    <input type="text" name="job_title" value="<?php echo $job['job_title']; ?>" required>
    <br>
    <label>Job Description:</label>
    <textarea name="job_description" required><?php echo $job['job_description']; ?></textarea>
    <br>
    <label>Company Name:</label>
    <input type="text" name="company_name" value="<?php echo $job['company_name']; ?>" required>
    <br>
    <label>Location:</label>
    <input type="text" name="location" value="<?php echo $job['location']; ?>" required>
    <br>
    <label>Job Type:</label>
    <select name="job_type">
        <option value="full-time" <?php if($job['job_type'] == 'full-time') echo 'selected'; ?>>Full-time</option>
        <option value="part-time" <?php if($job['job_type'] == 'part-time') echo 'selected'; ?>>Part-time</option>
        <option value="intern" <?php if($job['job_type'] == 'intern') echo 'selected'; ?>>Intern</option>
        <option value="work-from-home" <?php if($job['job_type'] == 'work-from-home') echo 'selected'; ?>>Work-From-Home</option>
    </select>
    <br>
    <label>Category:</label>
    <input type="text" name="category" value="<?php echo $job['category']; ?>" required>
    <br>
    <label>Minimum Qualification:</label>
    <input type="text" name="qualification" value="<?php echo $job['qualification']; ?>" required>
    <br>
    <label>Salary:</label>
    <input type="number" name="salary" value="<?php echo $job['salary']; ?>" required>
    <br>
    <label>Offer Availability Till Date:</label>
    <input type="date" name="expiration_date" value="<?php echo $job['expiration_date']; ?>" required>
    <br>
    <input type="submit" name="edit" value="Save Changes">
</form>
</body>
</html>