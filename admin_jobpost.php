<html>
<head>
<title>HireLink</title>
<link rel="stylesheet" type="text/css" href="style.css" />
</head>
<style>
body
{background-image:url("user.jpg");
background-size:cover;}
</style>
<body>
<?php include 'nav_admin.php'; ?>
<div id="jobs">
<table>
<tr>
 <th>Job ID</th>
 <th>Job__Title</th>
 <th>Company Name</th>
 <th>Location</th>
 <th>Category</th>
 <th>Salary</th>
 <th>Availablity</th>
 <th>Status</th>
 <th>Post/Edit/Delete</th>
</tr>
<?php
$conn=mysqli_connect("localhost","root","","hirelink");
if($conn->connect_error)
die("connection failed:".$conn->connect_error);
$sql="select * from job_list where status='pending'";
$res=$conn->query($sql);
if($res->num_rows>0)
{
while($row=$res->fetch_assoc())
{
echo"<tr>";
echo"<td>".$row["sno"]."</td>";
echo"<td>".$row["job_title"]."</td>";
echo"<td>".$row["company_name"]."</td>";
echo"<td>".$row["location"]."</td>";
echo"<td>".$row["category"]."</td>";
echo"<td>".$row["salary"]."</td>";
echo"<td>".$row["expiration_date"]."</td>";
echo"<td>".$row["status"]."</td>";
echo"<td>";
echo"<a href='post.php?sno=".$row["sno"]."&emp_id=".$row["emp_id"]."'class='post-btn'>POST</a>";
echo"<a href='edit.php?sno=".$row["sno"]."' class='edit-btn'>EDIT</a>";
echo"<a href='delete.php?sno=".$row["sno"]."'class='delete-btn'>DELETE</a>";
echo"</td>";
echo"</tr>";
}
}
else
{
echo"<tr><td colspan='8'><center>No Job Listings Found</center></td></tr>";
}
?>
</table>
</div>
</body>
</html>









