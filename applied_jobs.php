<html>
<head>
    <title>Applied Jobs</title>
    <link rel="stylesheet" href="applied_jobs.css"> </head>
<body>
<?php include 'nav_candidate.php'; ?>
<?php
$conn = mysqli_connect("localhost", "root", "", "hirelink");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

$query = "SELECT job_list.job_title, job_list.job_description, job_list.expiration_date,job_list.company_logo, 
                 job_list.qualification, job_list.salary, applications.status
          FROM applications
          JOIN job_list ON applications.sno= job_list.sno
          WHERE applications.user_id = $user_id";

$result = mysqli_query($conn, $query);
?>

<h2>Applied Jobs for User ID: <?php echo $user_id; ?></h2>
 <div class="job-container">
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
  <div class="job-card">
<div class="company-logo-container">
            <img src="uploads/<?php echo htmlspecialchars($row['company_logo']); ?>" alt="Company Logo" class="company-logo">
        </div>
        <h3><?php echo htmlspecialchars($row['job_title']); ?></h3>
        <p><strong>Description:</strong> <?php echo htmlspecialchars($row['job_description']); ?></p>
        <p><strong>Expiration Date:</strong> <?php echo date('Y-m-d', strtotime($row['expiration_date'])); ?></p>
        <p><strong>Qualifications:</strong> <?php echo htmlspecialchars($row['qualification']); ?></p>
        <p><strong>Salary:</strong> RS.<?php echo $row['salary']; ?></p>
        <p><strong>Status:</strong> <?php echo htmlspecialchars($row['status']); ?></p>
    </div>
    <?php endwhile; ?>
</div>
</body>
</html>

