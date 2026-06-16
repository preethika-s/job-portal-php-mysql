<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" type="text/css" href="prog_circle.css">
</head>
<body>
<?php include 'nav_admin.php'; ?>

<?php
$conn = mysqli_connect("localhost", "root", "", "hirelink");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$total_users_emp = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM emplog"))['count'];
$total_users_cand = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM candlog"))['count'];
$total_users = $total_users_emp + $total_users_cand;

$total_jobs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM job_list"))['count'];

$active_jobs = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM job_list WHERE status='posted'"))['count'];

$total_candidates = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM applications"))['count'];

$total_companies = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT company_name) as count FROM job_list"))['count'];

$jobs_applied = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM applications"))['count'];

?>

    <h1><font color="white">Dashboard</font></h1>
    <div class="progress-circle">
        <div class="circle">
            <span><?php echo $total_users; ?></span>
            <p>Total number of Users</p>
        </div>
        <div class="circle">
            <span><?php echo $total_jobs; ?></span>
            <p>Total number of Jobs</p>
        </div>
        <div class="circle">
            <span><?php echo $active_jobs; ?></span>
            <p>Active Jobs</p>
        </div>
        <div class="circle">
            <span><?php echo $total_candidates; ?></span>
            <p>Candidates</p>
        </div>
        <div class="circle">
            <span><?php echo $total_companies; ?></span>
            <p>Companies</p>
        </div>
        <div class="circle">
            <span><?php echo $jobs_applied; ?></span>
            <p>Jobs Applied</p>
        </div>
    </div>
</body>
</html>
