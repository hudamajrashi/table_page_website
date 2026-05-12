<?php

include 'db.php';

$id = $_GET['id'];

$result = mysqli_query($conn,
"SELECT status FROM users WHERE id=$id");

$row = mysqli_fetch_assoc($result);

$newStatus = $row['status'] == 0 ? 1 : 0;

mysqli_query($conn,
"UPDATE users SET status=$newStatus WHERE id=$id");

header("Location: index.php");

?>