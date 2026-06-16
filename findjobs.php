<?php
$conn = mysqli_connect("localhost", "root", "", "hirelink");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "DELETE FROM job_list WHERE expiration_date < NOW()";
$conn->query($sql);

function displayJobs($result, $user_id) {
    while ($row = mysqli_fetch_assoc($result)) {
        echo '<div class="job-listing">';
        echo '<div class="logo-container">';
        echo '<img src="uploads/' . htmlspecialchars($row['company_logo']) . '" alt="Image">';
        echo '</div>';
        echo '<div class="job-details">';
        echo '<h2>' . htmlspecialchars($row['job_title']) . '</h2>';
        echo '<p>' . htmlspecialchars($row['job_description']) . '</p>';
        echo '<p>COMPANY: ' . htmlspecialchars($row['company_name']) . '</p>';
        echo '<p>LOCATION: ' . htmlspecialchars($row['location']) . '</p>';
        echo '<p>CATEGORY: ' . htmlspecialchars($row['category']) . '</p>';
        echo '<p>JOB TYPE: ' . htmlspecialchars($row['job_type']) . '</p>';
        echo '<p>QUALIFICATION: ' . htmlspecialchars($row['qualification']) . '</p>';
        echo '<p>SALARY: RS.' . htmlspecialchars($row['salary']) . ' per month</p>';
        echo '<p>TOTAL OPENINGS: ' . htmlspecialchars($row['total_openings']) . '</p>';
        echo '<p>APPLICATION DEADLINE: ' . htmlspecialchars($row['expiration_date']) . '</p>';
        echo "<a href='apply.php?sno=" . $row["sno"] . "&emp_id=" . $row['emp_id'] . "&user_id=" . $user_id . "' class='apply-btn'>APPLY</a>";
        echo '</div>';
        echo '</div>';
    }
}

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
?>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="findjob.css">
    <title>Find Jobs</title>
</head>
<body>
<?php include 'nav_candidate.php'; ?>

<div class="find-jobs-panel">
    <h1>Find Jobs</h1>
    <form method="get" action="findjobs.php">
        <input type="hidden" name="user_id" value="<?php echo htmlspecialchars($user_id); ?>">
        <input type="text" name="search" size="50" placeholder="Search jobs (Job Title, Location, Category, Qualification)">
        <input type="submit">
        <input type="submit" name="submit" value="Show all jobs">    
    </form>
</div>

<?php
if (isset($_GET['search'])) {
    $search_query = $_GET['search'];

        $search_query = mysqli_real_escape_string($conn, $search_query);

    if (!empty($search_query)) {
        $sql = "SELECT * FROM job_list 
                WHERE status = 'posted' 
                AND total_openings > 0 
                AND sno NOT IN (SELECT sno FROM applications WHERE user_id = $user_id)
                AND (job_title LIKE '%$search_query%' OR location LIKE '%$search_query%' OR category LIKE '%$search_query%' OR qualification LIKE '%$search_query%')";

        
        $result = $conn->query($sql);
        
        if ($result && $result->num_rows > 0) {
            echo '<h1><font color="white">Search Results</h1></font>';
            displayJobs($result, $user_id);
        } else {
            echo "<center><font color='white' size='5'><p>No jobs available matching your search criteria.</center></font></p>";
        }
    } else {
        echo "<p>Please enter a search term.</p>";
    }
}
if (isset($_GET['submit'])) {
    $sql = "SELECT * FROM job_list 
            WHERE status = 'posted' AND total_openings>0
            AND sno NOT IN (SELECT sno FROM applications WHERE user_id = $user_id)";

    $result = $conn->query($sql);
    if ($result && $result->num_rows > 0) {
        displayJobs($result, $user_id);
    } else {
        echo "<p>No jobs available.</p>";
    }
}

$conn->close();
?>
</body>
</html>
