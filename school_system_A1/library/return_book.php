<?php
include '../db.php';

$loan_id = $_GET['loan_id'];
$today = date('Y-m-d');

$sql = "UPDATE book_loans SET return_date='$today' WHERE loan_id=$loan_id";

if ($conn->query($sql) === TRUE) {
    header("Location: loans_list.php");
    exit();
} else {
    echo "ERROR: " . $conn->error;
}
?>
