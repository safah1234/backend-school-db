<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
  header("Location: ../login.php");
  exit();
}

$teacher_id = (int)$_SESSION['linked_id'];

// get teacher's class
$cRes = $conn->query("SELECT class_id FROM teacher_classes WHERE teacher_id=$teacher_id LIMIT 1");
if (!$cRes || $cRes->num_rows === 0) {
  die("No class assigned to this teacher.");
}
$class_id = (int)$cRes->fetch_assoc()['class_id'];

$date = date('Y-m-d');
$msg = "";

// get students in class
$pRes = $conn->query("SELECT pupil_id, first_name, last_name FROM pupils WHERE class_id=$class_id ORDER BY last_name, first_name");

// update attendance rows
if (isset($_POST['save'])) {
  foreach ($_POST['status'] as $pupil_id => $status) {
    $pupil_id = (int)$pupil_id;
    $status = $conn->real_escape_string($status);

    $note = "";
    if (isset($_POST['notes'][$pupil_id])) {
      $note = $conn->real_escape_string($_POST['notes'][$pupil_id]);
    }

    // if already exists for the date update or insert
    $exists = $conn->query("SELECT attendance_id FROM attendance WHERE pupil_id=$pupil_id AND attendance_date='$date' LIMIT 1");

    if ($exists && $exists->num_rows > 0) {
      $conn->query("UPDATE attendance
                    SET status='$status', notes='$note'
                    WHERE pupil_id=$pupil_id AND attendance_date='$date'");
    } else {
      $conn->query("INSERT INTO attendance (pupil_id, attendance_date, status, notes)
                    VALUES ($pupil_id, '$date', '$status', '$note')");
    }
  }
  $msg = "Attendance saved for $date.";
}

// load existing values for today
$todayRows = [];
$tRes = $conn->query("SELECT pupil_id, status, notes FROM attendance WHERE attendance_date='$date'");
if ($tRes) {
  while ($r = $tRes->fetch_assoc()) {
    $todayRows[(int)$r['pupil_id']] = $r;
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Mark Attendance</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Attendance</div>
        <div class="brand-sub">Mark today's register</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="../teacher_dashboard.php">Teacher Dashboard</a>
      <a class="pill" href="../announcements.php">Announcements</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Mark Attendance</h1>
    <p class="page-sub">Record today’s attendance for your class</p>

    <div class="row2" style="margin-top:12px;">
      <div class="smallstat">
        <div class="k">Date</div>
        <div class="v"><?php echo htmlspecialchars($date); ?></div>
      </div>
      <div class="smallstat">
        <div class="k">Class</div>
        <div class="v">ID <?php echo (int)$class_id; ?></div>
      </div>
    </div>

    <?php if ($msg): ?>
      <div class="alert ok" style="margin-top:12px;"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>
  </div>

  <div class="card">
    <form method="post" action="" class="form">

      <table class="table">
        <tr>
          <th>Pupil</th>
          <th>Status</th>
          <th>Notes</th>
        </tr>

        <?php
        if ($pRes && $pRes->num_rows > 0) {
          while ($p = $pRes->fetch_assoc()) {
            $pid = (int)$p['pupil_id'];
            $existingStatus = $todayRows[$pid]['status'] ?? 'Present';
            $existingNotes = $todayRows[$pid]['notes'] ?? '';

            echo "<tr>";
            echo "<td>" . htmlspecialchars($p['first_name']." ".$p['last_name']) . " <span class='kbd'>ID $pid</span></td>";

            echo "<td>
              <select name='status[$pid]'>
                <option value='Present' ".($existingStatus==='Present'?'selected':'').">Present</option>
                <option value='Late' ".($existingStatus==='Late'?'selected':'').">Late</option>
                <option value='Absent' ".($existingStatus==='Absent'?'selected':'').">Absent</option>
              </select>
            </td>";

            echo "<td>
              <input class='input' type='text'
                     name='notes[$pid]'
                     value='".htmlspecialchars($existingNotes, ENT_QUOTES)."'
                     placeholder='Optional (e.g. appointment, transport delay)'>
            </td>";

            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='3'>No pupils found in this class.</td></tr>";
        }
        ?>
      </table>

      <div class="flex" style="margin-top:12px;">
        <button class="btn" type="submit" name="save">Save Attendance</button>
        <a class="btn btn-ghost" href="../teacher_dashboard.php">Back to Dashboard</a>
      </div>

    </form>
  </div>

  <div class="footer">
    <div>Attendance module</div>
    <div>Present • Late • Absent</div>
  </div>

</div>

</body>
</html>
