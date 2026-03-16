<?php

$conn = new mysqli("localhost","root","","portfolio_db");

if(isset($_POST['send'])){

$name=$_POST['name'];
$email=$_POST['email'];
$message=$_POST['message'];

$conn->query("INSERT INTO contacts(name,email,message)
VALUES('$name','$email','$message')");

$success="Message sent!";
}

?>

<!DOCTYPE html>
<html>
<head>
<title>Contact</title>
<link rel="stylesheet" href="asset/style.css"></head>

<body>

<div class="container">

<h1>Contact Me</h1>

<?php if(isset($success)) echo "<p>$success</p>"; ?>

<form method="POST">

<label>Name</label>
<input type="text" name="name" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Message</label>
<textarea name="message" required></textarea>

<button name="send">Send</button>

</form>

<br>

<a href="index.php">Back</a>

</div>

</body>
</html>
