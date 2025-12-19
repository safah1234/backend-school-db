<?php 
include '../db.php';
include '../authenticate_admin.php';
include '../db.php';

// Get all classes to show in the dropdown menu
$classSql = "SELECT class_id, class_name FROM classes";
$classResult = $conn->query($classSql);

if (isset($_POST['submit'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $class_id = $_POST['class_id'];
    $dob          = $_POST['dob'];
    $address      = $_POST['address'];
    $medical_info = $_POST['medical_info'] // can be empty/NULL if no class selected

    if (!empty($first_name) && !empty($last_name)) {
         $sql = "INSERT INTO pupils (first_name, last_name, dob, address, medical_info, class_id)
                VALUES ('$first_name', '$last_name', '$dob', '$address', '$medical_info', " . ($class_id !== '' ? $class_id : "NULL") . ")";

        if ($conn->query($sql) === TRUE) {
            header("Location: list.php");
            exit();
        } else {
            echo "ERROR: " . $conn->error;
        }
    } else {
        echo "Please fill in all required fields.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Pupil</title>
</head>
<body>

<h1>Add New Pupil</h1>

<form method="post" action="">
    <label>First Name:</label>
    <input type="text" name="first_name" required><br><br>

    <label>Last Name:</label>
    <input type="text" name="last_name" required><br><br>

    <label>Date of Birth:</label>
    <input type="date" name="dob"><br><br>

    <label>Address:</label>
    <textarea name="address"></textarea><br><br>

    <label>Medical Information:</label>
    <textarea name="medical_info" placeholder="Allergies, medical conditions, etc."></textarea><br><br>

    <label>Class:</label>
    <select name="class_id">
        <option value="">-- No class assigned --</option>
        <?php
        if ($classResult->num_rows > 0) {
            while ($classRow = $classResult->fetch_assoc()) {
                echo "<option value='" . $classRow['class_id'] . "'>" . $classRow['class_name'] . "</option>";
            }
        }
        ?>
    </select><br><br>

    <button type="submit" name="submit">Add Pupil</button>
</form>

<br>
<a href="list.php">Back to Pupils</a>

</body>
</html>
