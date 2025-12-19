<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
  header("Location: ../login.php");
  exit();
}

$parent_id = (int)$_SESSION['linked_id'];

// get students
$kids = $conn->query("
  SELECT p.pupil_id, p.first_name, p.last_name
  FROM pupil_parents pp
  JOIN pupils p ON pp.pupil_id = p.pupil_id
  WHERE pp.parent_id = $parent_id
  ORDER BY p.last_name, p.first_name
");

?>

<!DOCTYPE html>
<html>
<head>
  <title>Attendance</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Parent Portal</div>
        <div class="brand-sub">Attendance overview</div>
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
    <h1 class="page-title">Attendance</h1>
    <p class="page-sub">Most recent 30 records per child</p>
  </div>

  <?php
  if ($kids && $kids->num_rows > 0) {
    while ($k = $kids->fetch_assoc()) {
      $pid = (int)$k['pupil_id'];

      $aRes = $conn->query("
        SELECT attendance_date, status, notes
        FROM attendance
        WHERE pupil_id=$pid
        ORDER BY attendance_date DESC
        LIMIT 30
      ");
      ?>

      <div class="card" style="margin-top:14px;">
        <h3 style="margin-top:0;">
          <?php echo htmlspecialchars($k['first_name']." ".$k['last_name']); ?>
          <span class="kbd">Pupil ID <?php echo $pid; ?></span>
        </h3>

        <table class="table">
          <tr>
            <th>Date</th>
            <th>Status</th>
            <th>Notes</th>
          </tr>

          <?php
          if ($aRes && $aRes->num_rows > 0) {
            while ($a = $aRes->fetch_assoc()) {
              echo "<tr>";
              echo "<td>" . htmlspecialchars($a['attendance_date']) . "</td>";

              $statusText = htmlspecialchars($a['status']);
              echo "<td><span class='kbd'>{$statusText}</span></td>";

              echo "<td class='notes'>" . htmlspecialchars($a['notes']) . "</td>";
              echo "</tr>";
            }
          } else {
            echo "<tr><td colspan='3'>No attendance records found.</td></tr>";
          }
          ?>
        </table>
      </div>

      <?php
    }
  } else {
    echo "<div class='card alert'>No children linked.</div>";
  }
  ?>

  <div class="flex" style="margin-top:14px;">
    <a class="btn btn-ghost" href="../parent_dashboard.php">Back to Parent Dashboard</a>
  </div>

  <div class="footer">
    <div>Attendance module</div>
    <div>Records • Notes • Status</div>
  </div>

</div>

</body>
</html>
