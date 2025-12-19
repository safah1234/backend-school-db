<?php
session_start();
include 'db.php';

// Only allow TEACHERS to login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit();
}

$teacher_id = (int)$_SESSION['linked_id'];

// Teacher info
$tSql = "SELECT * FROM teachers WHERE teacher_id = $teacher_id LIMIT 1";
$tRes = $conn->query($tSql);
$teacher = $tRes->fetch_assoc();

// Find teacher's class via teacher_classes
$cSql = "SELECT tc.class_id, c.class_name
         FROM teacher_classes tc
         JOIN classes c ON tc.class_id = c.class_id
         WHERE tc.teacher_id = $teacher_id
         LIMIT 1";
$cRes = $conn->query($cSql);

$class = null;
if ($cRes && $cRes->num_rows === 1) {
    $class = $cRes->fetch_assoc();
}

$pupilsRes = null;
if ($class) {
    $class_id = (int)$class['class_id'];
    $pSql = "SELECT pupil_id, first_name, last_name, DOB, medical_info
             FROM pupils
             WHERE class_id = $class_id
             ORDER BY last_name, first_name";
    $pupilsRes = $conn->query($pSql);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Teacher Dashboard</title>
    <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Teacher Portal</div>
        <div class="brand-sub">Class overview • Attendance • Support</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="announcements.php">Announcements</a>
      <a class="pill" href="logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <div class="h1">Teacher Dashboard ✿</div>
    <p class="muted">
      Welcome, <strong><?php echo htmlspecialchars($teacher['first_name'] . ' ' . $teacher['last_name']); ?></strong>
    </p>

    <div class="btnrow">
      <a class="btn" href="attendance/mark_today.php">Mark Attendance</a>
      <a class="btn btn-ghost" href="behaviour/add.php">Add Behaviour / Merit</a>
      <a class="btn btn-ghost" href="detentions/add.php">Assign Detention</a>
    </div>
  </div>

  <div class="section">
    <div class="card">
      <h3>Teacher Details <span class="kbd">Profile</span></h3>
      <p class="muted"><strong>Email:</strong> <?php echo htmlspecialchars($teacher['email']); ?></p>
      <p class="muted"><strong>Phone:</strong> <?php echo htmlspecialchars($teacher['phone']); ?></p>

      <?php if (!$class) { ?>
        <div class="quote" style="margin-top:10px;">
          You are not assigned to a class yet. Please ask the admin to assign you.
        </div>
      <?php } else { ?>
        <p class="muted" style="margin-top:10px;">
          <strong>Class:</strong> <?php echo htmlspecialchars($class['class_name']); ?> (ID <?php echo (int)$class['class_id']; ?>)
        </p>
      <?php } ?>
    </div>

    <div class="card">
      <h3>Quick Links <span class="kbd">Tools</span></h3>
      <p class="muted">Everything you need for a smooth day.</p>
      <div class="btnrow">
        <p><a href="trips/teacher_list.php">Trips</a></p>
       <a class="btn btn-ghost" href="trips/teacher_list.php">Trips</a>
       <p><a href="clubs/teacher_list.php">Clubs</a></p>
       <a class="btn btn-ghost" href="clubs/teacher_list.php">Clubs</a>
       <p><a href="pupils/teacher_list.php">My Class</a></p>
       <a class="btn btn-ghost" href="pupils/teacher_list.php">My Class</a>
      </div>
    </div>

    <div class="card">
      <h3>Teacher Notes <span class="kbd">Tip</span></h3>
      <div class="kbd">Everything updates from the database</div>
    </div>
  </div>

  <?php if ($class) { ?>

    <div class="card" style="margin-top:14px;">
      <h3 style="margin-top:0;">My Class <span class="kbd">Live Overview</span></h3>
      <p class="muted">Attendance, library loans and dinner totals.</p>

      <table class="table">
        <tr>
          <th>Pupil ID</th>
          <th>Name</th>
          <th>DOB</th>
          <th>Medical Info</th>
          <th>Library Loans</th>
          <th>Dinner Payments</th>
        </tr>

        <?php
        if ($pupilsRes && $pupilsRes->num_rows > 0) {
            while ($p = $pupilsRes->fetch_assoc()) {
                $pid = (int)$p['pupil_id'];

                // count current loans (not returned)
                $loanCountSql = "SELECT COUNT(*) AS cnt
                                 FROM book_loans
                                 WHERE pupil_id = $pid AND return_date IS NULL";
                $loanCntRes = $conn->query($loanCountSql);
                $loanCntRow = $loanCntRes->fetch_assoc();
                $loanCnt = (int)$loanCntRow['cnt'];

                // total dinner payments
                $payTotalSql = "SELECT COALESCE(SUM(amount),0) AS total
                                FROM dinner_payments
                                WHERE pupil_id = $pid";
                $payTotRes = $conn->query($payTotalSql);
                $payTotRow = $payTotRes->fetch_assoc();
                $payTotal = (float)$payTotRow['total'];

                echo "<tr>";
                echo "<td>{$pid}</td>";
                echo "<td>" . htmlspecialchars($p['first_name'] . " " . $p['last_name']) . "</td>";
                echo "<td>" . htmlspecialchars($p['DOB']) . "</td>";
                echo "<td>" . (!empty($p['medical_info']) ? htmlspecialchars($p['medical_info']) : "None") . "</td>";
                echo "<td>{$loanCnt} active</td>";
                echo "<td>£" . number_format($payTotal, 2) . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No pupils found for this class.</td></tr>";
        }
        ?>
      </table>
    </div>

  <?php } ?>

  <div class="footer">
    <div>Teacher portal</div>
    <div>Attendance • Behaviour • Wellbeing</div>
  </div>

</div>

</body>
</html>
