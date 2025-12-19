<?php
include '../db.php';
include '../authenticate_admin.php';

$pupil_id = $_GET['pupil_id'];

// If form submitted then update
if (isset($_POST['update'])) {
    $first_name = $_POST['first_name'];
    $last_name  = $_POST['last_name'];
    $dob          = $_POST['dob'];
    $address      = $_POST['address'];
    $medical_info = $_POST['medical_info'];
    $class_id   = $_POST['class_id'];

    $updateSql = "UPDATE pupils SET
     first_name='$first_name',
     last_name='$last_name',
     dob='$dob',
     address='$address',
     medical_info='$medical_info',
     class_id=" . ($class_id !== '' ? $class_id : "NULL") . "
    WHERE pupil_id=$pupil_id";

    if ($conn->query($updateSql) === TRUE) {
        header("Location: list.php");
        exit();
    } else {
        echo "ERROR: " . $conn->error;
    }
}

// Load current students data
$pupilSql = "SELECT * FROM pupils WHERE pupil_id = $pupil_id";
$pupilResult = $conn->query($pupilSql);
$pupil = $pupilResult->fetch_assoc();

// Load classes for dropdown
$classSql = "SELECT class_id, class_name FROM classes";
$classResult = $conn->query($classSql);
?>


<!DOCTYPE html>
<html>
<head>
    <title>Edit Pupil</title>
</head>
<body>

<h1>Edit Pupil</h1>

<form method="post" action="">
    <label>First Name:</label>
    <input type="text" name="first_name" value="<?php echo $pupil['first_name']; ?>" required><br><br>

    <label>Last Name:</label>
    <input type="text" name="last_name" value="<?php echo $pupil['last_name']; ?>" required><br><br>
    
    <label>Date of Birth:</label>
    <input type="date" name="dob" value="<?php echo $pupil['dob']; ?>"><br><br>

    <label>Address:</label>
    <textarea name="address"><?php echo $pupil['address']; ?></textarea><br><br>

    <label>Medical Information:</label>
    <textarea name="medical_info"><?php echo $pupil['medical_info']; ?></textarea><br><br>

    <label>Class:</label>
    <select name="class_id">
        <option value="">-- No class assigned --</option>
        <?php
        if ($classResult->num_rows > 0) {
            while ($classRow = $classResult->fetch_assoc()) {
                $selected = ($pupil['class_id'] == $classRow['class_id']) ? "selected" : "";
                echo "<option value='" . $classRow['class_id'] . "' $selected>" . $classRow['class_name'] . "</option>";
            }
        }
        ?>
    </select><br><br>

    <button type="submit" name="update">Update Pupil</button>
</form>

<br>
<a href="list.php">Back to Pupils</a>

</body>
</html>
