<?php
include '../authenticate_admin.php';
include '../db.php';

$trips = $conn->query("SELECT * FROM trips ORDER BY trip_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Trips</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Trips</div>
        <div class="brand-sub">Manage school trips & participants</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="../admin_dashboard.php">Dashboard</a>
      <a class="pill" href="add.php">Add Trip</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Manage Trips</h1>
    <p class="page-sub">Create trips, view costs, and manage students</p>

    <div class="btnrow">
      <a class="btn" href="add.php">Add Trip</a>
      <a class="btn btn-ghost" href="../admin_dashboard.php">Back to Dashboard</a>
    </div>
  </div>

  <div class="card">
    <table class="table">
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Date</th>
        <th>Cost</th>
        <th>Participants</th>
        <th>Manage</th>
      </tr>

      <?php
      if ($trips && $trips->num_rows > 0) {
        while ($t = $trips->fetch_assoc()) {
          $trip_id = (int)$t['trip_id'];
          $cnt = $conn->query("SELECT COUNT(*) AS c FROM trip_participants WHERE trip_id=$trip_id")->fetch_assoc()['c'];

          echo "<tr>";
          echo "<td>{$trip_id}</td>";
          echo "<td>" . htmlspecialchars($t['name']) . "</td>";
          echo "<td>" . htmlspecialchars($t['trip_date']) . "</td>";
          echo "<td>£" . number_format((float)$t['cost'], 2) . "</td>";
          echo "<td>" . (int)$cnt . "</td>";
          echo "<td><a class='pill' href='manage.php?trip_id={$trip_id}'>Open</a></td>";
          echo "</tr>";
        }
      } else {
        echo "<tr><td colspan='6'>No trips yet.</td></tr>";
      }
      ?>
    </table>
  </div>

  <div class="footer">
    <div>Trips module</div>
    <div>Planning • Consent • Payments</div>
  </div>

</div>

</body>
</html>
