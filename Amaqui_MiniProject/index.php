<?php

$conn=new mysqli("localhost","root","","portfolio_db");

?>

<!DOCTYPE html>
<html>
<head>

<title>My Portfolio</title>
<link rel="stylesheet" href="asset/style.css">

</head>

<body>

<div class="container">

<h1>My Portfolio</h1>

<div class="nav"
<a href="contact.php">Contact Me</a>
<a href="login.php">Admin Login</a>

</div>

<h2>Projects</h2>

<?php

$result=$conn->query("SELECT * FROM projects");
while($row=$result->fetch_assoc()){

?>

<div class="card">
<h3><?php echo $row['title']; ?></h3>
<p><?php echo $row['description']; ?></p>

</div>

<?php } ?>

<h2>Skills</h2>

<?php

$result=$conn->query("SELECT * FROM skills");
while($row=$result->fetch_assoc()){

?>

<div class="card">
<h3><?php echo $row['skill_name']; ?></h3>
<p><?php echo $row['experience']; ?></p>

</div>

<?php } ?>

</div>

</body>
</html>
