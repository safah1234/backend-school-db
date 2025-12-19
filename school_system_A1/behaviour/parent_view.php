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
  <title>Behaviour Records</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Behaviour</div>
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
    <h1 class="page-title">Behaviour & Merits</h1>
    <p class="page-sub">View behaviour records and merit points for your children</p>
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
        SELECT behaviour_date, type, points, notes
        FROM behaviour
        WHERE pupil_id=$pid
        ORDER BY behaviour_date DESC
      ");
      ?>

      <div class="table-wrap">
        <table class="table">
          <tr>
            <th>Date</th>
            <th>Type</th>
            <th>Points</th>
            <th>Notes</th>
          </tr>

          <?php
          if ($res && $res->num_rows > 0) {
            while ($b = $res->fetch_assoc()) {
              $type = htmlspecialchars($b['type']);
              $badge = ($type === 'Merit')
                ? "<span class='badge ok'>Merit</span>"
                : "<span class='badge warn'>Incident</span>";

              echo "<tr>";
              echo "<td>" . htmlspecialchars($b['behaviour_date']) . "</td>";
              echo "<td>$badge</td>";
              echo "<td>" . (int)$b['points'] . "</td>";
              echo "<td>" . htmlspecialchars($b['notes']) . "</td>";
              echo "</tr>";
            }
          } else {
            echo "<tr><td colspan='4'>No records found.</td></tr>";
          }
          ?>
        </table>
      </div>
    </div>

  <?php
    }
  } else {
    echo "<div class='card'><p>No children linked.</p></div>";
  }
  ?>

  <div class="btnrow" style="margin-top:14px;">
    <a class="btn btn-ghost" href="../parent_dashboard.php">Back to Dashboard</a>
  </div>

  <div class="footer">
    <div>Behaviour module</div>
    <div>Parent access</div>
  </div>

</div>

</body>
</html>
