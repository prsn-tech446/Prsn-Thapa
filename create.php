<?php
include  "db.php";
$name = $_POST ['Name'];
$class = $_POST ['Class'];
$roll = $_POST ['Roll'];

$sql = "INSERT INTO students (Name, Class, Roll) VALUES ('$name','$class','$roll')";

mysqli_query($con, $sql);

header("Location: index.php");
?>