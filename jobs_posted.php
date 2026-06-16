<html>
<head>
<link rel="stylesheet" type="text/css" href="jobs_posted.css" />
</head>
<body>
<?php include 'navbar.php'; ?>
<?php
$conn = mysqli_connect("localhost", "root", "", "hirelink");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$emp_id = isset($_GET['emp_id']) ? intval($_GET['emp_id']) : 0;

$query = "SELECT job_list.job_title, job_list.job_description, job_list.expiration_date, job_list.qualification, job_list.salary,job_list.total_openings
          FROM job_list
          WHERE job_list.emp_id = $emp_id";

$result = mysqli_query($conn, $query);
?>
<h2><font color="white">JOBS POSTED</font></h2>
<div class="job-container">
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <div class="job-card">
        <h3><?php echo htmlspecialchars($row['job_title']); ?></h3>
        <p><strong>Description:</strong> <?php echo htmlspecialchars($row['job_description']); ?></p>
        <p><strong>Expiration Date:</strong> <?php echo date('Y-m-d', strtotime($row['expiration_date'])); ?></p>
        <p><strong>Qualifications:</strong> <?php echo htmlspecialchars($row['qualification']); ?></p>
        <p><strong>Salary:</strong> RS.<?php echo $row['salary']; ?></p>
        <p><strong>Total Openings:</strong> <?php echo $row['total_openings']; ?></p>

    </div>
    <?php endwhile; ?>
</div>
</body>
</html>

