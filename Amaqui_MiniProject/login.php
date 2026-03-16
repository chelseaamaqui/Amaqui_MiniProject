<?php
session_start();

$conn = new mysqli("localhost","root","","portfolio_db");

if(isset($_POST['login'])){

$user=$_POST['username'];
$pass=$_POST['password'];

$sql="SELECT * FROM admin WHERE username='$user' AND password='$pass'";
$result=$conn->query($sql);

if($result->num_rows>0){

$_SESSION['admin']=true;
header("Location: admin.php");

}else{

$error="Invalid login";

}

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<link rel="stylesheet" href="asset/style.css">
</head>

<body>

<div class="container">

<h2>Admin Login</h2>

<?php if(isset($error)) echo "<p>$error</p>"; ?>

<form method="POST">

<input type="text" name="username" placeholder="Username">
<input type="password" name="password" placeholder="Password">
<button name="login">Login</button>

</form>

</div>

</body>
</html>
