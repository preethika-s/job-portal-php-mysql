<html>
<head>
    <title>Messages</title>
    <link rel="stylesheet" href="contactus.css">
</head>
<body>
<?php include 'nav_admin.php'; ?>

    <div class="container">
        <h1>Messages</h1>

        <?php
        $conn = mysqli_connect("localhost", "root", "", "hirelink");
        if (!$conn) {
            die("Connection failed: " . mysqli_connect_error());
        }

        $sql = "SELECT * FROM messages ORDER BY submitted_at DESC";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<div class='message'>";
                echo "<strong>Name:</strong> " . htmlspecialchars($row['name']) . "<br>";
                echo "<strong>Email:</strong> " . htmlspecialchars($row['email']) . "<br>";
                echo "<strong>Message:</strong> " . nl2br(htmlspecialchars($row['messages'])) . "<br>";
                echo "<strong>Submitted At:</strong> " . htmlspecialchars($row['submitted_at']) . "<br>";
                echo "</div>";
            }
        } else {
            echo "<p>No messages found.</p>";
        }

        mysqli_close($conn);
        ?>
    </div>
    <footer>
        <p>&copy; <?php echo date("Y"); ?> HIRELINK</p>
    </footer>
</body>
</html>
