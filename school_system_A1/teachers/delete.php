<?php
include '../db.php';

$teacher_id = $_GET['teacher_id'];

$sql = "DELETE FROM teachers WHERE teacher_id=$teacher_id";

if ($conn->query($sql) === TRUE) {
    header("Location: list.php");
    exit();
} else {
    echo "ERROR: " . $conn->error;
}
?>
