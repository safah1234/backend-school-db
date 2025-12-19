<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
  header("Location: ../login.php");
  exit();
}

$teacher_id = (int)$_SESSION['linked_id'];
$club_id = isset($_GET['club_id']) ? (int)$_GET['club_id'] : 0;

// teacher class
$cRes = $conn->query("SELECT class_id FROM teacher_classes WHERE teacher_id=$teacher_id LIMIT 1");
if (!$cRes || $cRes->num_rows === 0) die("No class assigned.");
$class_id = (int)$cRes->fetch_assoc()['class_id'];

// club information
$clubRes = $conn->query("SELECT * FROM clubs WHERE club_id=$club_id LIMIT 1");
if (!$clubRes || $clubRes->num_rows === 0) die("Club not found.");
$club = $clubRes->fetch_assoc();

// roster
$roster = $conn->query("
  SELECT p.pupil_id, p.first_name, p.last_name, p.class_id, c.class_name, cm.joined_date
  FROM club_membership cm
  JOIN pupils p ON cm.pupil_id = p.pupil_id
  LEFT JOIN classes c ON p.class_id = c.class_id
  WHERE cm.club_id = $club_id
  ORDER BY c.class_name, p.last_name, p.first_name
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Teacher • Club Roster</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Club Roster</div>
        <div class="brand-sub"><?php echo htmlspecialchars($club['name']); ?> • <?php echo htmlspecialchars($club['day']); ?></div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="../teacher_dashboard.php">Dashboard</a>
      <a class="pill" href="teacher_list.php">Clubs</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title"><?php echo htmlspecialchars($club['name']); ?> Roster</h1>
    <p class="page-sub">Pupils enrolled in this club • your class is highlighted</p>
  </div>

  <div class="card" style="margin-top:14px;">
    <div class="table-wrap">
      <table class="table">
        <tr>
          <th>Pupil</th>
          <th>Class</th>
          <th>Joined</th>
          <th>My Class?</th>
        </tr>

        <?php
        if ($roster && $roster->num_rows > 0) {
          while ($r = $roster->fetch_assoc()) {
            $isMine = ((int)$r['class_id'] === $class_id);

            echo "<tr>";
            echo "<td>" . htmlspecialchars($r['first_name']." ".$r['last_name']) . " <span class='kbd'>ID ".(int)$r['pupil_id']."</span></td>";
            echo "<td>" . htmlspecialchars($r['class_name'] ?? '—') . "</td>";
            echo "<td>" . htmlspecialchars($r['joined_date']) . "</td>";
            echo "<td>" . ($isMine ? "<span class='badge ok'>Yes</span>" : "—") . "</td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='4'>No members yet.</td></tr>";
        }
        ?>
      </table>
    </div>

    <div class="btnrow" style="margin-top:12px;">
      <a class="btn btn-ghost" href="teacher_list.php">Back to Clubs</a>
    </div>
  </div>

  <div class="footer">
    <div>Clubs module</div>
    <div>Teacher access</div>
  </div>

</div>

</body>
</html>
