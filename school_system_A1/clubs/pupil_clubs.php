<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pupil') {
  header("Location: ../login.php");
  exit();
}

$pupil_id = (int)$_SESSION['linked_id'];
$msg = "";

// JOIN
if (isset($_GET['join'])) {
  $club_id = (int)$_GET['join'];

  // if already joined
  $exists = $conn->query("SELECT 1 FROM club_membership WHERE club_id=$club_id AND pupil_id=$pupil_id");
  if ($exists && $exists->num_rows > 0) {
    $msg = "You are already in this club.";
  } else {
    // capacity check
    $capRes = $conn->query("SELECT capacity FROM clubs WHERE club_id=$club_id");
    $capRow = $capRes->fetch_assoc();
    $capacity = (int)$capRow['capacity'];

    $cntRes = $conn->query("SELECT COUNT(*) AS cnt FROM club_membership WHERE club_id=$club_id");
    $cnt = (int)$cntRes->fetch_assoc()['cnt'];

    if ($cnt >= $capacity) {
      $msg = "Sorry, this club is full.";
    } else {
      $sql = "INSERT INTO club_membership (club_id, pupil_id, joined_date)
              VALUES ($club_id, $pupil_id, CURDATE())";
      if ($conn->query($sql) === TRUE) $msg = "Joined club successfully!";
      else $msg = "ERROR: " . $conn->error;
    }
  }
}

// LEAVE
if (isset($_GET['leave'])) {
  $club_id = (int)$_GET['leave'];
  $conn->query("DELETE FROM club_membership WHERE club_id=$club_id AND pupil_id=$pupil_id");
  $msg = "Left club.";
}

// All clubs & capacity
$clubs = $conn->query("
  SELECT c.*,
         (SELECT COUNT(*) FROM club_membership cm WHERE cm.club_id=c.club_id) AS member_count,
         (SELECT COUNT(*) FROM club_membership cm WHERE cm.club_id=c.club_id AND cm.pupil_id=$pupil_id) AS is_member
  FROM clubs c
  ORDER BY c.day, c.name
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Clubs</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Clubs</div>
        <div class="brand-sub">Student portal • join activities</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="../pupil_dashboard.php">Dashboard</a>
      <a class="pill" href="../announcements.php">Announcements</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Clubs & Activities</h1>
    <p class="page-sub">Join a club, check spaces, or leave a club</p>

    <?php if ($msg): ?>
      <div class="alert <?php echo (stripos($msg,'sorry')!==false || stripos($msg,'error')!==false || stripos($msg,'full')!==false) ? 'bad' : 'ok'; ?>" style="margin-top:12px;">
        <?php echo htmlspecialchars($msg); ?>
      </div>
    <?php endif; ?>
  </div>

  <div class="card" style="margin-top:14px;">
    <div class="table-wrap">
      <table class="table">
        <tr>
          <th>Name</th>
          <th>Day</th>
          <th>Spaces</th>
          <th>Action</th>
        </tr>

        <?php
        if ($clubs && $clubs->num_rows > 0) {
          while ($c = $clubs->fetch_assoc()) {
            $club_id = (int)$c['club_id'];
            $members = (int)$c['member_count'];
            $capacity = (int)$c['capacity'];
            $is_member = (int)$c['is_member'];

            echo "<tr>";
            echo "<td>" . htmlspecialchars($c['name']) . "</td>";
            echo "<td><span class='kbd'>" . htmlspecialchars($c['day']) . "</span></td>";
            echo "<td>{$members} / {$capacity}</td>";

            if ($is_member > 0) {
              echo "<td><a class='pill' href='pupil_clubs.php?leave={$club_id}' onclick=\"return confirm('Leave this club?');\">Leave</a></td>";
            } else {
              if ($members >= $capacity) {
                echo "<td><span class='badge warn'>Full</span></td>";
              } else {
                echo "<td><a class='btn' href='pupil_clubs.php?join={$club_id}'>Join</a></td>";
              }
            }

            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='4'>No clubs available.</td></tr>";
        }
        ?>
      </table>
    </div>

    <div class="btnrow" style="margin-top:12px;">
      <a class="btn btn-ghost" href="../pupil_dashboard.php">Back to Dashboard</a>
    </div>
  </div>

  <div class="footer">
    <div>Clubs module</div>
    <div>Pupil access</div>
  </div>

</div>

</body>
</html>
