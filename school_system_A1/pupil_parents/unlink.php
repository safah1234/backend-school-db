<?php
include '../authenticate_admin.php';
include '../db.php';

// ID exists in the URL
if (!isset($_GET['pupil_parent_id']) || !is_numeric($_GET['pupil_parent_id'])) {
    die("Missing or invalid pupil_parent_id in the URL.");
}

$pupil_parent_id = (int)$_GET['pupil_parent_id'];

$sql = "DELETE FROM pupil_parents WHERE pupil_parent_id = $pupil_parent_id";

if ($conn->query($sql) === TRUE) {
    header("Location: link.php");
    exit();
} else {
    echo "ERROR: " . $conn->error;
}
?>
