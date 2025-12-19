<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
  header("Location: ../login.php");
  exit();
}

$teacher_id = (int)$_SESSION['linked_id'];
$cRes = $conn->query("SELECT class_id FROM teacher_classes WHERE teacher_id=$teacher_id LIMIT 1");
if (!$cRes || $cRes->num_rows === 0) die("No class assigned.");
$class_id = (int)$cRes->fetch_assoc()['class_id'];

$trips = $conn->query("SELECT * FROM trips ORDER BY trip_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Teacher • Trips</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Trips</div>
        <div class="brand-sub">Teacher view • your class participation</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="../teacher_dashboard.php">Dashboard</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Trips</h1>
    <p class="page-sub">See upcoming trips and manage consent/payment for students</p>
    <div class="quote" style="margin-top:10px;">
      Tip: Use <strong>Open Button</strong> to update consent/payment for your class.
    </div>
  </div>

  <div class="card" style="margin-top:14px;">
    <div class="table-wrap">
      <table class="table">
        <tr>
          <th>Trip</th>
          <th>Date</th>
          <th>Cost</th>
          <th>My Class on Trip</th>
          <th>Open</th>
        </tr>

        <?php
        if ($trips && $trips->num_rows > 0) {
          while ($t = $trips->fetch_assoc()) {
            $trip_id = (int)$t['trip_id'];

            $myCnt = $conn->query("
              SELECT COUNT(*) AS c
              FROM trip_participants tp
              JOIN pupils p ON tp.pupil_id = p.pupil_id
              WHERE tp.trip_id = $trip_id AND p.class_id = $class_id
            ")->fetch_assoc()['c'];

            echo "<tr>";
            echo "<td>" . htmlspecialchars($t['name']) . "</td>";
            echo "<td>" . htmlspecialchars($t['trip_date']) . "</td>";
            echo "<td>£" . number_format((float)$t['cost'], 2) . "</td>";
            echo "<td><span class='kbd'>" . (int)$myCnt . "</span></td>";
            echo "<td><a class='pill' href='manage.php?trip_id={$trip_id}'>Open</a></td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='5'>No trips found.</td></tr>";
        }
        ?>
      </table>
    </div>

    <div class="btnrow" style="margin-top:12px;">
      <a class="btn btn-ghost" href="../teacher_dashboard.php">Back</a>
    </div>
  </div>

  <div class="footer">
    <div>Trips module</div>
    <div>Teacher access</div>
  </div>

</div>

</body>
</html>
