<?php
$conn = mysqli_connect("localhost", "root", "", "lab_5b");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$matric = $_GET['matric'];

$sql = "DELETE FROM users WHERE matric='$matric'";
mysqli_query($conn, $sql);

header("Location: index.php");
exit();
?>