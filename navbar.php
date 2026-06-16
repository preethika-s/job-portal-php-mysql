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
<?php
$emp_id=isset($_GET['emp_id'])?intval($_GET['emp_id']):0;
echo "emp_id captured:",htmlspecialchars($emp_id);
?>
<nav>
<div id="topbar">
</div>
<div id="header">
<img src="logo.png"/>
<ul>
<li><a href="recruitment.php?emp_id=<?php echo $emp_id; ?>">Recruit</a></li>
<li><a href="applicants.php?emp_id=<?php echo $emp_id; ?>">Candidates</a></li>
<li><a href="jobs_posted.php?emp_id=<?php echo $emp_id; ?>">Posted Jobs</a></li>
<li><a href="logout.php">Logout</a></li>
</ul>
</div>
</nav>
</body>
</html>