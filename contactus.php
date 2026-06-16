<html>
<head>
        <title>Contact Us</title>
    <link rel="stylesheet" href="contactus.css">

</head>
<body>
<?php include 'home.php'; ?>

    <h1>Contact Us</h1>
    <form action="contactus.php" method="POST">
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="message">Message:</label><br>
        <textarea id="messages" name="messages" rows="4" required></textarea><br><br>

        <button name="submit" type="submit">Send Message</button>
    </form>
<?php
$conn = mysqli_connect("localhost", "root", "", "hirelink");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
if (isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $messages = $_POST['messages'];

    $sql = "INSERT INTO messages(name, email, messages) VALUES ('$name', '$email', '$messages')";
    
    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Message sent successfully!');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
?>

</body>
</html>
