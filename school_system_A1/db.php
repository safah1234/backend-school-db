<?php
// A basic database connection structure referenced from PHP manual tutorials.
// Edited by <Safah Hashemi> for assignment use.

$host = "localhost";
$username = "root";
$password = "";
$database = "school_db";

// Creating the connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
