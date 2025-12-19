<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
  header("Location: ../login.php");
  exit();
}

$teacher_id = (int)$_SESSION['linked_id'];

// find teacher class
$cRes = $conn->query("SELECT class_id FROM teacher_classes WHERE teacher_id=$teacher_id LIMIT 1");
if (!$cRes || $cRes->num_rows === 0) die("No class assigned.");
$class_id = (int)$cRes->fetch_assoc()['class_id'];

// clubs, total members an members from teacher's class
$clubs = $conn->query("
  SELECT c.club_id, c.name, c.day, c.capacity,
    (SELECT COUNT(*) FROM club_membership cm WHERE cm.club_id=c.club_id) AS total_members,
    (SELECT COUNT(*)
      FROM club_membership cm
      JOIN pupils p ON cm.pupil_id = p.pupil_id
      WHERE cm.club_id=c.club_id AND p.class_id=$class_id
    ) AS my_class_members
  FROM clubs c
  ORDER BY c.day, c.name
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Teacher • Clubs</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Clubs</div>
        <div class="brand-sub">Teacher view • memberships</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="../teacher_dashboard.php">Dashboard</a>
      <a class="pill" href="../announcements.php">Announcements</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Clubs Overview</h1>
    <p class="page-sub">See clubs, capacity, and how many pupils from your class have joined</p>
  </div>

  <div class="card" style="margin-top:14px;">
    <div class="table-wrap">
      <table class="table">
        <tr>
          <th>Club</th>
          <th>Day</th>
          <th>Spaces</th>
          <th>My Class</th>
          <th>Roster</th>
        </tr>

        <?php
        if ($clubs && $clubs->num_rows > 0) {
          while ($c = $clubs->fetch_assoc()) {
            $club_id = (int)$c['club_id'];
            $total = (int)$c['total_members'];
            $cap = (int)$c['capacity'];
            $my = (int)$c['my_class_members'];

            $spaceText = "{$total} / {$cap}";
            $spaceBadge = ($total >= $cap) ? "<span class='badge warn'>Full</span>" : "<span class='badge ok'>Open</span>";

            echo "<tr>";
            echo "<td>" . htmlspecialchars($c['name']) . "</td>";
            echo "<td><span class='kbd'>" . htmlspecialchars($c['day']) . "</span></td>";
            echo "<td>{$spaceText} {$spaceBadge}</td>";
            echo "<td><span class='kbd'>{$my}</span></td>";
            echo "<td><a class='pill' href='teacher_roster.php?club_id={$club_id}'>View</a></td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='5'>No clubs found.</td></tr>";
        }
        ?>
      </table>
    </div>

    <div class="btnrow" style="margin-top:12px;">
      <a class="btn btn-ghost" href="../teacher_dashboard.php">Back</a>
    </div>
  </div>

  <div class="footer">
    <div>Clubs module</div>
    <div>Teacher access</div>
  </div>

</div>

</body>
</html>
