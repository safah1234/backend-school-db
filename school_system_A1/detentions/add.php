<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['teacher','admin'])) {
  header("Location: ../login.php");
  exit();
}

$msg = "";

// teacher can  only see their class
if ($_SESSION['role'] === 'teacher') {
  $teacher_id = (int)$_SESSION['linked_id'];
  $cRes = $conn->query("SELECT class_id FROM teacher_classes WHERE teacher_id=$teacher_id LIMIT 1");
  if (!$cRes || $cRes->num_rows === 0) die("No class assigned.");
  $class_id = (int)$cRes->fetch_assoc()['class_id'];

  $pupils = $conn->query("SELECT pupil_id, first_name, last_name FROM pupils WHERE class_id=$class_id ORDER BY last_name");
} 
// If admin can see all pupils
else {
  $pupils = $conn->query("SELECT pupil_id, first_name, last_name FROM pupils ORDER BY last_name");
}

if (isset($_POST['submit'])) {
  $pupil_id = (int)$_POST['pupil_id'];
  $date = $_POST['detention_date'];
  $duration = (int)$_POST['duration'];
  $reason = $conn->real_escape_string($_POST['reason']);

  $sql = "INSERT INTO detentions (pupil_id, detention_date, duration_mins, reason, completed)
          VALUES ($pupil_id, '$date', $duration, '$reason', 0)";

  if ($conn->query($sql)) $msg = "Detention assigned.";
  else $msg = "Error: " . $conn->error;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Assign Detention</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Detentions</div>
        <div class="brand-sub">Assign and track detentions</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="<?php echo $_SESSION['role']==='admin' ? '../admin_dashboard.php' : '../teacher_dashboard.php'; ?>">Dashboard</a>
      <a class="pill" href="../announcements.php">Announcements</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Assign Detention</h1>
    <p class="page-sub">Record a detention for a pupil</p>

    <?php if ($msg): ?>
      <div class="alert ok" style="margin-top:12px;"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <form method="post" class="form" style="margin-top:10px;">

      <div class="row">
        <div>
          <label>Pupil</label>
          <select name="pupil_id" required>
            <?php while ($p = $pupils->fetch_assoc()) {
              echo "<option value='".(int)$p['pupil_id']."'>"
                   .htmlspecialchars($p['first_name']." ".$p['last_name'])
                   ."</option>";
            } ?>
          </select>
        </div>
      </div>

      <div class="row">
        <div>
          <label>Date</label>
          <input class="input" type="date" name="detention_date" required>
        </div>

        <div>
          <label>Duration (minutes)</label>
          <input class="input" type="number" name="duration" value="30" required>
        </div>
      </div>

      <div class="row">
        <div>
          <label>Reason</label>
          <input class="input" type="text" name="reason" required placeholder="e.g. Disruptive behaviour in class">
        </div>
      </div>

      <div class="flex" style="margin-top:14px;">
        <button class="btn" type="submit" name="submit">Assign Detention</button>
        <a class="btn btn-ghost" href="<?php echo $_SESSION['role']==='admin' ? '../admin_dashboard.php' : '../teacher_dashboard.php'; ?>">Back</a>
      </div>

    </form>
  </div>

  <div class="footer">
    <div>Detentions module</div>
    <div>Teacher/Admin access</div>
  </div>

</div>

</body>
</html>
