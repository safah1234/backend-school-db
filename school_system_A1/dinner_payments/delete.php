<?php
include '../db.php';
$payment_id = $_GET['payment_id'];

$sql = "DELETE FROM dinner_payments WHERE payment_id=$payment_id";

if ($conn->query($sql) === TRUE) {
    header("Location: list.php");
    exit();
} else {
    echo "ERROR: " . $conn->error;
}
?>
