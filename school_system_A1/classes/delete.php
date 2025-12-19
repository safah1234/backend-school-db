<?php
include '../db.php';

$class_id = $_GET['class_id'];

$sql = "DELETE FROM classes WHERE class_id = $class_id";

if ($conn->query($sql) === TRUE) {
    header("Location: list.php");
    exit();
} else {
    echo "ERROR: " . $conn->error;
}
?>
