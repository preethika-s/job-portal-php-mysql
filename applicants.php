<html>
<head>
<link rel="stylesheet" type="text/css" href="applications.css" />
</head>
<body>
<?php include 'navbar.php'; ?>
<?php
$conn = mysqli_connect("localhost", "root", "", "hirelink");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$emp_id = isset($_GET['emp_id']) ? intval($_GET['emp_id']) : 0;
$query = "SELECT applications.application_id, job_list.job_title, applications.firstname, applications.lastname, applications.email, applications.resume,applications.submitted_at,applications.status
          FROM applications
          JOIN job_list ON applications.sno= job_list.sno
          WHERE applications.emp_id ='$emp_id' and not applications.status='accepted'"; 
$result = mysqli_query($conn, $query);
?>

<table border="1">
    <tr>
        <th>Application ID</th>
        <th>Job Title</th>
        <th>First Name</th>
        <th>Last Name</th>
        <th>Email</th>
        <th>Resume</th>
	<th>Applied at</th>
        <th>Status</th>
    </tr>
    <?php while($row = mysqli_fetch_assoc($result)): ?>
    <tr>
        <td><?php echo $row['application_id']; ?></td>
        <td><?php echo $row['job_title']; ?></td>
        <td><?php echo $row['firstname']; ?></td>
        <td><?php echo $row['lastname']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><a href="<?php echo $row['resume']; ?>" target="_blank">View Resume</a></td>  
         <td><?php echo $row['submitted_at']; ?></td>
      
<td>
            <form method="POST" action="update.php">
                <input type="hidden" name="application_id" value="<?php echo $row['application_id']; ?>" />
                     <select name="status">
                    <option value="applied" <?php if($row['status'] == 'applied') echo 'selected'; ?>>Applied</option>
                    <option value="reviewed" <?php if($row['status'] == 'reviewed') echo 'selected'; ?>>Reviewed</option>
                    <option value="accepted" <?php if($row['status'] == 'accepted') echo 'selected'; ?>>Accepted</option>
		    <option value="interviewed" <?php if($row['status'] == 'interviewed') echo 'selected'; ?>>Interviewed</option>
		    <option value="rejected" <?php if($row['status'] == 'rejected') echo 'selected'; ?>>Rejected</option>
                </select>
                <input type="submit" name="submit" value="submit">
            </form>
        </td>
    </tr>
    <?php endwhile;?>
</table>
</body>
</html>
