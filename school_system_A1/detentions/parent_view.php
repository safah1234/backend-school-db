<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
  header("Location: ../login.php");
  exit();
}

$parent_id = (int)$_SESSION['linked_id'];

$kids = $conn->query("
  SELECT p.pupil_id, p.first_name, p.last_name
  FROM pupil_parents pp
  JOIN pupils p ON pp.pupil_id = p.pupil_id
  WHERE pp.parent_id = $parent_id
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Detentions</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Detentions</div>
        <div class="brand-sub">Parent view</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="../parent_dashboard.php">Dashboard</a>
      <a class="pill" href="../announcements.php">Announcements</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Detentions</h1>
    <p class="page-sub">View detention records for your children</p>
  </div>

  <?php
  if ($kids && $kids->num_rows > 0) {
    while ($k = $kids->fetch_assoc()) {
      $pid = (int)$k['pupil_id'];
  ?>

    <div class="card" style="margin-top:14px;">
      <h3>
        <?php echo htmlspecialchars($k['first_name']." ".$k['last_name']); ?>
      </h3>

      <div class="table-wrap">
        <table class="table">
          <tr>
            <th>Date</th>
            <th>Duration</th>
            <th>Reason</th>
            <th>Status</th>
          </tr>

          <?php
          $res = $conn->query("
            SELECT detention_date, duration_mins, reason, completed
            FROM detentions
            WHERE pupil_id=$pid
            ORDER BY detention_date DESC
          ");

          if ($res && $res->num_rows > 0) {
            while ($d = $res->fetch_assoc()) {
              echo "<tr>";
              echo "<td>" . htmlspecialchars($d['detention_date']) . "</td>";
              echo "<td>" . (int)$d['duration_mins'] . " mins</td>";
              echo "<td>" . htmlspecialchars($d['reason']) . "</td>";
              echo "<td>" . ($d['completed'] ? "<span class='badge ok'>Completed</span>" : "<span class='badge warn'>Pending</span>") . "</td>";
              echo "</tr>";
            }
          } else {
            echo "<tr><td colspan='4'>No detentions recorded.</td></tr>";
          }
          ?>
        </table>
      </div>
    </div>

  <?php
    }
  } else {
    echo "<div class='card'><p>No children linked to this account.</p></div>";
  }
  ?>

  <div class="footer">
    <div>Detentions module</div>
    <div>Parent access</div>
  </div>

</div>

</body>
</html>
