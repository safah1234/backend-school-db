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

// students in class & class name/id
$infoRes = $conn->query("SELECT class_name FROM classes WHERE class_id=$class_id LIMIT 1");
$class_name = ($infoRes && $infoRes->num_rows) ? $infoRes->fetch_assoc()['class_name'] : "My Class";

$pupils = $conn->query("
  SELECT pupil_id, first_name, last_name, dob, medical_info
  FROM pupils
  WHERE class_id=$class_id
  ORDER BY last_name, first_name
");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Teacher • My Pupils</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Pupils</div>
        <div class="brand-sub">Teacher view • <?php echo htmlspecialchars($class_name); ?></div>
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
    <h1 class="page-title">My Class Pupils</h1>
    <p class="page-sub">Quick view of pupils in <?php echo htmlspecialchars($class_name); ?></p>
  </div>

  <div class="card" style="margin-top:14px;">
    <div class="table-wrap">
      <table class="table">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>DOB</th>
          <th>Medical Info</th>
        </tr>

        <?php
        if ($pupils && $pupils->num_rows > 0) {
          while ($p = $pupils->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . (int)$p['pupil_id'] . "</td>";
            echo "<td>" . htmlspecialchars($p['first_name']." ".$p['last_name']) . "</td>";
            echo "<td>" . htmlspecialchars($p['dob']) . "</td>";
            echo "<td>" . (!empty($p['medical_info']) ? htmlspecialchars($p['medical_info']) : "None") . "</td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='4'>No pupils found.</td></tr>";
        }
        ?>
      </table>
    </div>

    <div class="btnrow" style="margin-top:12px;">
      <a class="btn btn-ghost" href="../teacher_dashboard.php">Back</a>
    </div>
  </div>

  <div class="footer">
    <div>Pupils module</div>
    <div>Teacher access</div>
  </div>

</div>

</body>
</html>
