<?php
include '../db.php';

if (isset($_POST['submit'])) {
    $first  = $_POST['first_name'];
    $last   = $_POST['last_name'];
    $email  = $_POST['email'];
    $phone  = $_POST['phone'];
    $salary = $_POST['annual_salary'];
    $bg     = $_POST['background_check_status'];

    $sql = "INSERT INTO teachers (first_name, last_name, email, phone, annual_salary, background_check_status)
            VALUES ('$first', '$last', '$email', '$phone', '$salary', '$bg')";

    if ($conn->query($sql) === TRUE) {
        header("Location: list.php");
        exit();
    } else {
        echo "ERROR: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Teacher</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Admin Portal</div>
        <div class="brand-sub">Add a new teacher</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="../admin_dashboard.php">Dashboard</a>
      <a class="pill" href="list.php">Teachers</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Add Teacher ✿</h1>
    <p class="muted">New Teachers submission.</p>

    <form method="post" class="form" style="margin-top:12px;">

      <div class="row">
        <div>
          <label>First name</label>
          <input class="input" type="text" name="first_name" required>
        </div>
        <div>
          <label>Last name</label>
          <input class="input" type="text" name="last_name" required>
        </div>
      </div>

      <div class="row">
        <div>
          <label>Email</label>
          <input class="input" type="email" name="email" required>
        </div>
        <div>
          <label>Phone</label>
          <input class="input" type="text" name="phone" required>
        </div>
      </div>

      <div class="row">
        <div>
          <label>Annual salary (£)</label>
          <input class="input" type="number" step="0.01" name="annual_salary" required>
        </div>
        <div>
          <label>Background check</label>
          <select name="background_check" required>
            <option value="Clear">Clear</option>
            <option value="Pending">Pending</option>
            <option value="Expired">Expired</option>
          </select>
        </div>
      </div>

      <div>
        <label>Address</label>
        <textarea class="input" name="address" rows="3" placeholder="House no, street, city, postcode" required></textarea>
      </div>

      <div class="btnrow" style="margin-top:12px;">
        <button class="btn" type="submit" name="submit">Save Teacher</button>
        <a class="btn btn-ghost" href="list.php">Back</a>
      </div>

    </form>
  </div>

  <div class="footer">
    <div>Teachers module</div>
    <div>Admin • Staffing</div>
  </div>

</div>

</body>
</html>
