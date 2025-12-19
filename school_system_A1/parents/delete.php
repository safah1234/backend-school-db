<?php
include '../db.php';

$parent_id = $_GET['parent_id'];

$sql = "DELETE FROM parents WHERE parent_id=$parent_id";

if ($conn->query($sql) === TRUE) {
    header("Location: list.php");
    exit();
} else {
    echo "ERROR: " . $conn->error;
}
?>
