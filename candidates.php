<html>
<head>
    <title>Applicants Overview</title>
    <link rel="stylesheet" type="text/css" href="candidates.css">
</head>
<body>
<?php include 'nav_admin.php';?>
<?php
$conn = mysqli_connect("localhost", "root", "", "hirelink");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$query="SELECT 
    applications.firstname, 
    applications.email, 
    job_list.job_title, 
    job_list.company_name, 
    job_list.company_logo, 
    job_list.job_description, 
    applications.submitted_at, 
    applications.status
FROM 
    applications
JOIN 
    job_list ON applications.sno = job_list.sno";

$result = mysqli_query($conn, $query);
?>


    <h1><font color="white">All Applicants</font></h1>
    <table border="1">
        <tr>
            <th>First Name</th>
            <th>Email</th>
            <th>Job Title</th>
            <th>Company Name</th>
            <th>Company Logo</th>
            <th>Job Description</th>
            <th>Application Date</th>
            <th>Status</th>
        </tr>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo htmlspecialchars($row['firstname']); ?></td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['job_title']); ?></td>
            <td><?php echo htmlspecialchars($row['company_name']); ?></td>
	     <td><img src="uploads/<?php echo htmlspecialchars($row['company_logo']); ?>" alt="Company Logo" width="50" class="company-logo"></td>
	    <td><?php echo htmlspecialchars($row['job_description']); ?></td>
            <td><?php echo date('Y-m-d', strtotime($row['submitted_at'])); ?></td>
            <td><?php echo htmlspecialchars($row['status']); ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>

<?php
mysqli_close($conn);
?>
