<?php
include '../db.php';

$teacher_id = $_GET['teacher_id'];

if (isset($_POST['update'])) {
    $first  = $_POST['first_name'];
    $last   = $_POST['last_name'];
    $email  = $_POST['email'];
    $phone  = $_POST['phone'];
    $salary = $_POST['annual_salary'];
    $bg     = $_POST['background_check_status'];

    $sql = "UPDATE teachers SET
            first_name='$first',
            last_name='$last',
            email='$email',
            phone='$phone',
            annual_salary='$salary',
            background_check_status='$bg'
            WHERE teacher_id=$teacher_id";

    if ($conn->query($sql) === TRUE) {
        header("Location: list.php");
        exit();
    } else {
        echo "ERROR: " . $conn->error;
    }
}

$sql = "SELECT * FROM teachers WHERE teacher_id=$teacher_id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Teacher</title>
</head>
<body>

<h1>Edit Teacher</h1>

<form method="post" action="">
    <label>First Name:</label>
    <input type="text" name="first_name" value="<?php echo $row['first_name']; ?>" required><br><br>

    <label>Last Name:</label>
    <input type="text" name="last_name" value="<?php echo $row['last_name']; ?>" required><br><br>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo $row['email']; ?>" required><br><br>

    <label>Phone:</label>
    <input type="text" name="phone" value="<?php echo $row['phone']; ?>"><br><br>

    <label>Annual Salary:</label>
    <input type="number" step="0.01" name="annual_salary" value="<?php echo $row['annual_salary']; ?>"><br><br>

    <label>Background Check Status:</label>
    <select name="background_check_status">
        <option value="">-- Select --</option>
        <option value="Clear"   <?php if ($row['background_check_status']=='Clear') echo 'selected'; ?>>Clear</option>
        <option value="Pending" <?php if ($row['background_check_status']=='Pending') echo 'selected'; ?>>Pending</option>
        <option value="Failed"  <?php if ($row['background_check_status']=='Failed') echo 'selected'; ?>>Failed</option>
    </select><br><br>

    <button type="submit" name="update">Update Teacher</button>
</form>

<br>
<a href="list.php">Back to Teachers</a>

</body>
</html>
