<?php
session_start();

if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}

$conn = new mysqli("localhost","root","","portfolio_db");
if(isset($_POST['add_project'])){

$title = $_POST['title'];
$description = $_POST['description'];
$conn->query("INSERT INTO projects(title,description)
VALUES('$title','$description')");
}


if(isset($_GET['delete_project'])){
$id = $_GET['delete_project'];
$conn->query("DELETE FROM projects WHERE id=$id");
}


if(isset($_POST['update_project'])){

$id=$_POST['id'];
$title=$_POST['title'];
$description=$_POST['description'];

$conn->query("UPDATE projects SET
title='$title',
description='$description'
WHERE id=$id");

}


$edit_id="";
$edit_title="";
$edit_desc="";

if(isset($_GET['edit_project'])){

$id=$_GET['edit_project'];

$res=$conn->query("SELECT * FROM projects WHERE id=$id");

$row=$res->fetch_assoc();

$edit_id=$row['id'];
$edit_title=$row['title'];
$edit_desc=$row['description'];

}


if(isset($_POST['add_skill'])){

$skill=$_POST['skill'];
$exp=$_POST['experience'];

$conn->query("INSERT INTO skills(skill_name,experience)
VALUES('$skill','$exp')");
}


if(isset($_GET['delete_skill'])){
$id=$_GET['delete_skill'];
$conn->query("DELETE FROM skills WHERE id=$id");
}


if(isset($_POST['update_skill'])){

$id=$_POST['id'];
$skill=$_POST['skill'];
$exp=$_POST['experience'];

$conn->query("UPDATE skills SET
skill_name='$skill',
experience='$exp'
WHERE id=$id");

}


$edit_skill_id="";
$edit_skill="";
$edit_exp="";

if(isset($_GET['edit_skill'])){

$id=$_GET['edit_skill'];
$res=$conn->query("SELECT * FROM skills WHERE id=$id");
$row=$res->fetch_assoc();

$edit_skill_id=$row['id'];
$edit_skill=$row['skill_name'];
$edit_exp=$row['experience'];

}

?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="asset/style.css">
</head>

<body>

<div class="container">

<h1>Admin Dashboard</h1>

<div class="nav">
<a href="index.php">View Portfolio</a>
<a href="logout.php">Logout</a>
</div>

<h2><?php echo $edit_id ? "Edit Project" : "Add Project"; ?></h2>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $edit_id; ?>">
<input type="text" name="title"
placeholder="Project Title"
value="<?php echo $edit_title; ?>" required>

<textarea name="description"
placeholder="Description"><?php echo $edit_desc; ?></textarea>
<?php if($edit_id){ ?>
<button name="update_project">Update Project</button>
<?php } else { ?>

<button name="add_project">Add Project</button>

<?php } ?>

</form>

<h3>Project List</h3>

<table>

<tr>
<th>ID</th>
<th>Title</th>
<th>Description</th>
<th>Action</th>
</tr>

<?php

$result=$conn->query("SELECT * FROM projects");
while($row=$result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['title']; ?></td>
<td><?php echo $row['description']; ?></td>

<td>

<a href="?edit_project=<?php echo $row['id']; ?>">Edit</a>
<a href="?delete_project=<?php echo $row['id']; ?>">Delete</a>

</td>

</tr>

<?php } ?>

</table>

<hr>

<h2><?php echo $edit_skill_id ? "Edit Skill" : "Add Skill"; ?></h2>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $edit_skill_id; ?>">
<input type="text" name="skill"
placeholder="Skill Name"
value="<?php echo $edit_skill; ?>" required>

<textarea name="experience"
placeholder="Experience"><?php echo $edit_exp; ?></textarea>

<?php if($edit_skill_id){ ?>
<button name="update_skill">Update Skill</button>

<?php } else { ?>
<button name="add_skill">Add Skill</button>

<?php } ?>

</form>

<h3>Skills List</h3>

<table>

<tr>
<th>ID</th>
<th>Skill</th>
<th>Experience</th>
<th>Action</th>
</tr>

<?php

$result=$conn->query("SELECT * FROM skills");
while($row=$result->fetch_assoc()){

?>

<tr>

<td><?php echo $row['id']; ?></td>
<td><?php echo $row['skill_name']; ?></td>
<td><?php echo $row['experience']; ?></td>

<td>

<a href="?edit_skill=<?php echo $row['id']; ?>">Edit</a>
<a href="?delete_skill=<?php echo $row['id']; ?>">Delete</a>

</td>

</tr>

<?php } ?>

</table>

<hr>

<h2>Contact Messages</h2>

<table>

<tr>
<th>Name</th>
<th>Email</th>
<th>Message</th>
</tr>

<?php

$result=$conn->query("SELECT * FROM contacts");
while($row=$result->fetch_assoc()){

echo "<tr>";
echo "<td>".$row['name']."</td>";
echo "<td>".$row['email']."</td>";
echo "<td>".$row['message']."</td>";
echo "</tr>";

}

?>

</table>

</div>

</body>
</html>
