<?php
include '../db.php';

$book_id = $_GET['book_id'];

$sql = "DELETE FROM library_books WHERE book_id=$book_id";

if ($conn->query($sql) === TRUE) {
    header("Location: books_list.php");
    exit();
} else {
    echo "ERROR: " . $conn->error;
}
?>
