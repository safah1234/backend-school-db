<?php
include '../db.php';

$parent_id = $_GET['parent_id'];

if (isset($_POST['update'])) {
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "UPDATE parents SET 
            first_name='$first',
            last_name='$last',
            email='$email',
            phone='$phone',
            address='$address'
            WHERE parent_id=$parent_id";

    if ($conn->query($sql) === TRUE) {
        header("Location: list.php");
        exit();
    } else {
        echo "ERROR: " . $conn->error;
    }
}

// Load existing info
$sql = "SELECT * FROM parents WHERE parent_id=$parent_id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Parent</title>
</head>
<body>

<h1>Edit Parent</h1>

<form method="post" action="">
    <label>First Name:</label>
    <input type="text" name="first_name" value="<?php echo $row['first_name']; ?>" required><br><br>

    <label>Last Name:</label>
    <input type="text" name="last_name" value="<?php echo $row['last_name']; ?>" required><br><br>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>

    <label>Phone:</label>
    <input type="text" name="phone" value="<?php echo $row['phone']; ?>"><br><br>

    <label>Address:</label>
    <textarea name="address"><?php echo $row['address']; ?></textarea><br><br>

    <button type="submit" name="update">Update Parent</button>
</form>

<br>
<a href="list.php">Back to Parents</a>

</body>
</html>
