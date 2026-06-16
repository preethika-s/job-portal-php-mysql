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
$user_id=isset($_GET['user_id'])?intval($_GET['user_id']):0;
echo "user_id captured:",htmlspecialchars($user_id);
?>
<nav>
<div id="topbar">
</div>
<div id="header">
<img src="logo.png"/>
<ul>
<li><a href="findjobs.php?user_id=<?php echo $user_id; ?>">Find Jobs</a></li>
<li><a href="applied_jobs.php?user_id=<?php echo $user_id; ?>">Status</a></li>
<li><a href="logout.php">Logout</a></li>
</ul>
</div>
</nav>
</body>
</html>