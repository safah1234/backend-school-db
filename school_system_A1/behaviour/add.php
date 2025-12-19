<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
  header("Location: ../login.php");
  exit();
}

$teacher_id = (int)$_SESSION['linked_id'];
$msg = "";

// get teacher class
$cRes = $conn->query("SELECT class_id FROM teacher_classes WHERE teacher_id=$teacher_id LIMIT 1");
if (!$cRes || $cRes->num_rows === 0) die("No class assigned.");
$class_id = (int)$cRes->fetch_assoc()['class_id'];

// students in class
$pupils = $conn->query("SELECT pupil_id, first_name, last_name FROM pupils WHERE class_id=$class_id ORDER BY last_name");

if (isset($_POST['submit'])) {
  $pupil_id = (int)$_POST['pupil_id'];
  $type = $_POST['type']; 
  $points = (int)$_POST['points'];
  $notes = $conn->real_escape_string($_POST['notes']);
  $date = date('Y-m-d');

  $sql = "INSERT INTO behaviour (pupil_id, behaviour_date, type, points, notes)
          VALUES ($pupil_id, '$date', '$type', $points, '$notes')";

  if ($conn->query($sql)) $msg = "Behaviour record added.";
  else $msg = "Error: " . $conn->error;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Behaviour</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Behaviour</div>
        <div class="brand-sub">Teacher entry (merits & incidents)</div>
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
    <h1 class="page-title">Add Behaviour / Merit</h1>
    <p class="page-sub">Record a merit or incident for a pupil in your class</p>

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
          <label>Type</label>
          <select name="type">
            <option value="Merit">Merit</option>
            <option value="Incident">Incident</option>
          </select>
        </div>

        <div>
          <label>Points</label>
          <input class="input" type="number" name="points" value="2" required>
        </div>
      </div>

      <div class="row">
        <div>
          <label>Notes</label>
          <input class="input" type="text" name="notes" placeholder="Optional (e.g. excellent teamwork / disruption)">
        </div>
      </div>

      <div class="flex" style="margin-top:14px;">
        <button class="btn" type="submit" name="submit">Save Record</button>
        <a class="btn btn-ghost" href="../teacher_dashboard.php">Back</a>
      </div>

    </form>
  </div>

  <div class="footer">
    <div>Behaviour module</div>
    <div>Teacher access</div>
  </div>

</div>

</body>
</html>
