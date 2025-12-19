<?php
include '../db.php';

$class_id = $_GET['class_id'];

// If form submitted, update the record
if (isset($_POST['update'])) {
    $class_name = $_POST['class_name'];
    $capacity = $_POST['capacity'];

    $updateSql = "UPDATE classes 
                  SET class_name='$class_name', capacity='$capacity' 
                  WHERE class_id=$class_id";

    if ($conn->query($updateSql) === TRUE) {
        header("Location: list.php");
        exit();
    } else {
        echo "ERROR: " . $conn->error;
    }
}

// Always load current data to show in form
$sql = "SELECT * FROM classes WHERE class_id = $class_id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Class</title>
</head>
<body>

<h1>Edit Class</h1>

<form method="post" action="">
    <label>Class Name:</label>
    <input type="text" name="class_name"
           value="<?php echo $row['class_name']; ?>" required><br><br>

    <label>Capacity:</label>
    <input type="number" name="capacity"
           value="<?php echo $row['capacity']; ?>" required><br><br>

    <button type="submit" name="update">Update Class</button>
</form>

<br>
<a href="list.php">Back to Classes</a>

</body>
</html>
