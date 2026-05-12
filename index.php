<?php
include 'db.php';

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $age = $_POST['age'];

    $sql = "INSERT INTO users(name, age)
            VALUES('$name', '$age')";

    mysqli_query($conn, $sql);
}

$result = mysqli_query($conn, "SELECT * FROM users");

?>

<!DOCTYPE html>
<html>

<head>

<title>Personal Website</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<h1>Personal Website</h1>

<form method="POST">

<input type="text" name="name" placeholder="Name" required>

<input type="number" name="age" placeholder="Age" required>

<button type="submit" name="submit">
Submit
</button>

</form>

<br>

<table border="1">

<tr>
<th>ID</th>
<th>Name</th>
<th>Age</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['age']; ?></td>

<td><?php echo $row['status']; ?></td>

<td>

<a href="toggle.php?id=<?php echo $row['id']; ?>">

<button>
Toggle
</button>

</a>

</td>

</tr>

<?php } ?>

</table>

</body>
</html>