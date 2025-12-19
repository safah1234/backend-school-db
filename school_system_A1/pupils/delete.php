<?php
include '../db.php';
include '../authenticate_admin.php';
include '../db.php';

$pupil_id = $_GET['pupil_id'];

$sql = "DELETE FROM pupils WHERE pupil_id = $pupil_id";

if ($conn->query($sql) === TRUE) {
    header("Location: list.php");
    exit();
} else {
    echo "ERROR: " . $conn->error;
}
?>
