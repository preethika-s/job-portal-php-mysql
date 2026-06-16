<html>
<body>
<?php
$conn = mysqli_connect("localhost", "root", "", "hirelink");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST["submit"])) {
    $application_id = intval($_POST['application_id']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

   
    $query = "UPDATE applications SET status = '$status' WHERE application_id = $application_id";
    if (mysqli_query($conn, $query)) {
        if ($status === 'accepted') {
            $sno_query = "SELECT sno FROM applications WHERE application_id = $application_id";
            $result = mysqli_query($conn, $sno_query);
            if ($result && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $sno = $row['sno'];
                $update_openings_query = "UPDATE job_list SET total_openings = total_openings - 1 WHERE sno = $sno";
                mysqli_query($conn, $update_openings_query);
            }
        }
        echo '<script>alert("Updated Successfully!");</script>';
            } else {
        echo '<script>alert("Error updating status: ' . mysqli_error($conn) . '");</script>';
    }
}
mysqli_close($conn);
?>
</body>
</html>
