<?php
include '../authenticate_admin.php';
include '../db.php';

$msg = "";

if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $day = $_POST['day'];
  $capacity = (int)$_POST['capacity'];

  $sql = "INSERT INTO clubs (name, day, capacity) VALUES ('$name','$day',$capacity)";
  if ($conn->query($sql) === TRUE) {
    header("Location: admin_list.php");
    exit();
  } else {
    $msg = "ERROR: " . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Club</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Clubs</div>
        <div class="brand-sub">Add a new extra-curricular club</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="../admin_dashboard.php">Dashboard</a>
      <a class="pill" href="admin_list.php">Clubs</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Add Club</h1>
    <p class="page-sub">Create a new after school club and set its capacity</p>

    <?php if ($msg): ?>
      <div class="alert bad" style="margin-top:12px;">
        <?php echo htmlspecialchars($msg); ?>
      </div>
    <?php endif; ?>

    <form method="post" action="" class="form" style="margin-top:12px;">

      <div class="row">
        <div>
          <label>Club Name</label>
          <input class="input" type="text" name="name" placeholder="e.g. Art Club, Chess Club" required>
        </div>
      </div>

      <div class="row">
        <div>
          <label>Day</label>
          <select name="day" required>
            <option>Monday</option>
            <option>Tuesday</option>
            <option>Wednesday</option>
            <option>Thursday</option>
            <option>Friday</option>
          </select>
        </div>

        <div>
          <label>Capacity</label>
          <input class="input" type="number" name="capacity" min="1" placeholder="Max pupils" required>
        </div>
      </div>

      <div class="flex" style="margin-top:14px;">
        <button class="btn" type="submit" name="submit">Add Club</button>
        <a class="btn btn-ghost" href="admin_list.php">Back</a>
      </div>

    </form>
  </div>

  <div class="footer">
    <div>Clubs module</div>
    <div>Admin access</div>
  </div>

</div>

</body>
</html>
