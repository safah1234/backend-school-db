<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$role = $_SESSION['role']; // admin/teacher/parent/pupil

$sql = "SELECT * FROM announcements
        WHERE audience_role='all' OR audience_role='$role'
        ORDER BY created_at DESC";
$res = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Announcements</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus Primary School</div>
        <div class="brand-sub">School announcements & updates</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="
        <?php
        if ($role === 'admin') echo "admin_dashboard.php";
        elseif ($role === 'teacher') echo "teacher_dashboard.php";
        elseif ($role === 'parent') echo "parent_dashboard.php";
        else echo "pupil_dashboard.php";
        ?>
      ">Dashboard</a>

      <a class="pill" href="logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Announcements ✿</h1>
    <p class="page-sub">Important notices shared with the school!</p>
  </div>

  <div class="stack">
    <?php
    if ($res && $res->num_rows > 0) {
      while ($a = $res->fetch_assoc()) {
        echo "<div class='card'>";
        echo "<h3 style='margin-top:0;'>" . htmlspecialchars($a['title']) . "</h3>";
        echo "<p class='muted'>" . nl2br(htmlspecialchars($a['body'])) . "</p>";
        echo "<div class='kbd' style='margin-top:8px;'>";
        echo "Audience: " . htmlspecialchars($a['audience_role']) . " • Posted: " . htmlspecialchars($a['created_at']);
        echo "</div>";
        echo "</div>";
      }
    } else {
      echo "<div class='card alert'>No announcements found.</div>";
    }
    ?>
  </div>

  <div class="footer">
    <div>Announcements</div>
    <div>Stay informed ✿</div>
  </div>

</div>

</body>
</html>
