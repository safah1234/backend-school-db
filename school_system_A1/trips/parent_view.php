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
  <title>Trips</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Parent Portal</div>
        <div class="brand-sub">Trips • consent • payments</div>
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
    <h1 class="page-title">School Trips</h1>
    <p class="page-sub">View trip participation for your children</p>
  </div>

  <?php
  if ($kids && $kids->num_rows > 0) {
    while ($k = $kids->fetch_assoc()) {
      $pid = (int)$k['pupil_id'];
  ?>
      <div class="card" style="margin-top:14px;">
        <h3 style="margin:0 0 10px;">
          <?php echo htmlspecialchars($k['first_name']." ".$k['last_name']); ?>
          <span class="kbd">Pupil ID <?php echo $pid; ?></span>
        </h3>

        <?php
        $res = $conn->query("
          SELECT t.name, t.trip_date, t.cost, tp.consent, tp.paid, tp.notes
          FROM trip_participants tp
          JOIN trips t ON tp.trip_id = t.trip_id
          WHERE tp.pupil_id = $pid
          ORDER BY t.trip_date DESC
        ");
        ?>

        <div class="table-wrap">
          <table class="table">
            <tr>
              <th>Trip</th>
              <th>Date</th>
              <th>Cost</th>
              <th>Consent</th>
              <th>Paid</th>
              <th>Notes</th>
            </tr>

            <?php
            if ($res && $res->num_rows > 0) {
              while ($r = $res->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($r['name']) . "</td>";
                echo "<td>" . htmlspecialchars($r['trip_date']) . "</td>";
                echo "<td>£" . number_format((float)$r['cost'],2) . "</td>";
                echo "<td>" . ($r['consent'] ? 'Yes' : 'No') . "</td>";
                echo "<td>" . ($r['paid'] ? 'Yes' : 'No') . "</td>";
                echo "<td>" . htmlspecialchars($r['notes']) . "</td>";
                echo "</tr>";
              }
            } else {
              echo "<tr><td colspan='6'>No trips found.</td></tr>";
            }
            ?>
          </table>
        </div>
      </div>

  <?php
    }
  } else {
    echo "<div class='card' style='margin-top:14px;'><p>No children linked.</p></div>";
  }
  ?>

  <div class="btnrow" style="margin-top:14px;">
    <a class="btn btn-ghost" href="../parent_dashboard.php">Back to Dashboard</a>
  </div>

  <div class="footer">
    <div>Parent portal</div>
    <div>Trips</div>
  </div>

</div>

</body>
</html>
