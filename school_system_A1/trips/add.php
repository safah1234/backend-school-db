<?php
include '../authenticate_admin.php';
include '../db.php';

$msg = "";

// ADD (CRUD)
if (isset($_POST['submit'])) {
  $name = $conn->real_escape_string($_POST['name']);
  $trip_date = $_POST['trip_date'];
  $cost = (float)$_POST['cost'];

  $sql = "INSERT INTO trips (name, trip_date, cost) VALUES ('$name','$trip_date',$cost)";
  if ($conn->query($sql)) {
    header("Location: admin_list.php");
    exit();
  } else {
    $msg = "Error: " . $conn->error;
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Trip</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Trips</div>
        <div class="brand-sub">Create a new school trip</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="../admin_dashboard.php">Dashboard</a>
      <a class="pill" href="admin_list.php">Trips</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Add Trip</h1>
    <p class="page-sub">Create a new school trip for Students</p>

    <?php if ($msg): ?>
      <div class="alert bad"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <form method="post" class="form">

      <div class="row">
        <div>
          <label>Trip name</label>
          <input class="input" type="text" name="name" required placeholder="e.g. Museum Visit">
        </div>
      </div>

      <div class="row">
        <div>
          <label>Date</label>
          <input class="input" type="date" name="trip_date" required>
        </div>

        <div>
          <label>Cost (£)</label>
          <input class="input" type="number" step="0.01" name="cost" required>
        </div>
      </div>

      <div class="flex" style="margin-top:16px;">
        <button class="btn" type="submit" name="submit">Save Trip</button>
        <a class="btn btn-ghost" href="admin_list.php">Cancel</a>
      </div>

    </form>
  </div>

  <div class="footer">
    <div>Trips module</div>
    <div>Admin access</div>
  </div>

</div>

</body>
</html>
