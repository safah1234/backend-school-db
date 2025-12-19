<?php
include 'authenticate_admin.php';
include 'db.php';

// counts
$pupilCount = $conn->query("SELECT COUNT(*) AS c FROM pupils")->fetch_assoc()['c'];
$parentCount = $conn->query("SELECT COUNT(*) AS c FROM parents")->fetch_assoc()['c'];
$teacherCount = $conn->query("SELECT COUNT(*) AS c FROM teachers")->fetch_assoc()['c'];
$classCount = $conn->query("SELECT COUNT(*) AS c FROM classes")->fetch_assoc()['c'];

// library stats
$totalLoans = $conn->query("SELECT COUNT(*) AS c FROM book_loans")->fetch_assoc()['c'];
$activeLoans = $conn->query("SELECT COUNT(*) AS c FROM book_loans WHERE return_date IS NULL")->fetch_assoc()['c'];
$overdueLoans = $conn->query("SELECT COUNT(*) AS c FROM book_loans WHERE return_date IS NULL AND due_date < CURDATE()")->fetch_assoc()['c'];

// dinner payments stats
$totalDinner = $conn->query("SELECT COALESCE(SUM(amount),0) AS t FROM dinner_payments")->fetch_assoc()['t'];
$monthDinner = $conn->query("SELECT COALESCE(SUM(amount),0) AS t FROM dinner_payments WHERE MONTH(payment_date)=MONTH(CURDATE()) AND YEAR(payment_date)=YEAR(CURDATE())")->fetch_assoc()['t'];

// attendance stats (today)
$todayAttendance = $conn->query("SELECT COUNT(*) AS c FROM attendance WHERE attendance_date = CURDATE()")->fetch_assoc()['c'];
$todayAbsent = $conn->query("SELECT COUNT(*) AS c FROM attendance WHERE attendance_date = CURDATE() AND status='Absent'")->fetch_assoc()['c'];
$todayLate = $conn->query("SELECT COUNT(*) AS c FROM attendance WHERE attendance_date = CURDATE() AND status='Late'")->fetch_assoc()['c'];

// clubs stats
$clubCount = $conn->query("SELECT COUNT(*) AS c FROM clubs")->fetch_assoc()['c'];
$clubMembers = $conn->query("SELECT COUNT(*) AS c FROM club_membership")->fetch_assoc()['c'];

// trips stats
$tripCount = $conn->query("SELECT COUNT(*) AS c FROM trips")->fetch_assoc()['c'];
$tripParticipants = $conn->query("SELECT COUNT(*) AS c FROM trip_participants")->fetch_assoc()['c'];

// behaviour / detentions
$behaviourCount = $conn->query("SELECT COUNT(*) AS c FROM behaviour")->fetch_assoc()['c'];
$detentionCount = $conn->query("SELECT COUNT(*) AS c FROM detentions")->fetch_assoc()['c'];

// top overdue books list
$overdueList = $conn->query("
  SELECT bl.loan_id, bl.due_date, p.first_name, p.last_name, b.title
  FROM book_loans bl
  JOIN pupils p ON bl.pupil_id = p.pupil_id
  JOIN library_books b ON bl.book_id = b.book_id
  WHERE bl.return_date IS NULL AND bl.due_date < CURDATE()
  ORDER BY bl.due_date ASC
  LIMIT 10
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Stats</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Admin</div>
        <div class="brand-sub">Stats dashboard</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="admin_dashboard.php">Dashboard</a>
      <a class="pill" href="announcements_admin.php">Announcements</a>
      <a class="pill" href="logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Admin Stats Dashboard</h1>
    <p class="page-sub">System overview</p>
  </div>

  <!-- QUICK KPI CARDS -->
  <div class="section">
    <div class="card">
      <h3>System Overview <span class="kbd">Core</span></h3>
      <div class="row2">
        <div class="smallstat"><div class="k">Pupils</div><div class="v"><?php echo (int)$pupilCount; ?></div></div>
        <div class="smallstat"><div class="k">Parents</div><div class="v"><?php echo (int)$parentCount; ?></div></div>
        <div class="smallstat"><div class="k">Teachers</div><div class="v"><?php echo (int)$teacherCount; ?></div></div>
        <div class="smallstat"><div class="k">Classes</div><div class="v"><?php echo (int)$classCount; ?></div></div>
      </div>
    </div>

    <div class="card">
      <h3>Library <span class="kbd">Loans</span></h3>
      <div class="row2">
        <div class="smallstat"><div class="k">Total loans</div><div class="v"><?php echo (int)$totalLoans; ?></div></div>
        <div class="smallstat"><div class="k">Active</div><div class="v"><?php echo (int)$activeLoans; ?></div></div>
        <div class="smallstat"><div class="k">Overdue</div><div class="v"><?php echo (int)$overdueLoans; ?></div></div>
        <div class="smallstat"><div class="k">Status</div><div class="v"><?php echo ($overdueLoans > 0) ? "Action needed" : "All good ✿"; ?></div></div>
      </div>
    </div>

    <div class="card">
      <h3>Dinner Payments <span class="kbd">Finance</span></h3>
      <div class="row2">
        <div class="smallstat">
          <div class="k">Total (all time)</div>
          <div class="v">£<?php echo number_format((float)$totalDinner, 2); ?></div>
        </div>
        <div class="smallstat">
          <div class="k">This month</div>
          <div class="v">£<?php echo number_format((float)$monthDinner, 2); ?></div>
        </div>
        <div class="smallstat">
          <div class="k">Quick link</div>
          <div class="v"><a class="pill" href="dinner_payments/list.php">View payments</a></div>
        </div>
        <div class="smallstat">
          <div class="k">Quick link</div>
          <div class="v"><a class="pill" href="dinner_payments/add.php">Add payment</a></div>
        </div>
      </div>
    </div>

    <div class="card">
      <h3>Attendance (Today) <span class="kbd">Daily</span></h3>
      <div class="row2">
        <div class="smallstat"><div class="k">Records marked</div><div class="v"><?php echo (int)$todayAttendance; ?></div></div>
        <div class="smallstat"><div class="k">Absent</div><div class="v"><?php echo (int)$todayAbsent; ?></div></div>
        <div class="smallstat"><div class="k">Late</div><div class="v"><?php echo (int)$todayLate; ?></div></div>
        <div class="smallstat"><div class="k">Quick link</div><div class="v"><a class="pill" href="attendance/mark_today.php">Mark today</a></div></div>
      </div>
    </div>

    <div class="card">
      <h3>Clubs & Trips <span class="kbd">Extras</span></h3>
      <div class="row2">
        <div class="smallstat"><div class="k">Clubs</div><div class="v"><?php echo (int)$clubCount; ?></div></div>
        <div class="smallstat"><div class="k">Membership</div><div class="v"><?php echo (int)$clubMembers; ?></div></div>
        <div class="smallstat"><div class="k">Trips</div><div class="v"><?php echo (int)$tripCount; ?></div></div>
        <div class="smallstat"><div class="k">Participants</div><div class="v"><?php echo (int)$tripParticipants; ?></div></div>
      </div>
    </div>

    <div class="card">
      <h3>Behaviour & Detentions <span class="kbd">Pastoral</span></h3>
      <div class="row2">
        <div class="smallstat"><div class="k">Behaviour records</div><div class="v"><?php echo (int)$behaviourCount; ?></div></div>
        <div class="smallstat"><div class="k">Detentions</div><div class="v"><?php echo (int)$detentionCount; ?></div></div>
        <div class="smallstat"><div class="k">Quick link</div><div class="v"><a class="pill" href="behaviour/add.php">Add behaviour</a></div></div>
        <div class="smallstat"><div class="k">Quick link</div><div class="v"><a class="pill" href="detentions/add.php">Assign detention</a></div></div>
      </div>
    </div>
  </div>

  <div class="card" style="margin-top:14px;">
    <h3 style="margin-top:0;">Overdue Loans (Top 10)</h3>

    <table class="table">
      <tr>
        <th>Loan ID</th>
        <th>Pupil</th>
        <th>Book</th>
        <th>Due Date</th>
      </tr>

      <?php
      if ($overdueList && $overdueList->num_rows > 0) {
        while ($r = $overdueList->fetch_assoc()) {
          echo "<tr>";
          echo "<td>".(int)$r['loan_id']."</td>";
          echo "<td>" . htmlspecialchars($r['first_name']." ".$r['last_name']) . "</td>";
          echo "<td class='notes'>" . htmlspecialchars($r['title']) . "</td>";
          echo "<td>" . htmlspecialchars($r['due_date']) . "</td>";
          echo "</tr>";
        }
      } else {
        echo "<tr><td colspan='4'>No overdue loans 🎉</td></tr>";
      }
      ?>
    </table>
  </div>

  <div class="footer">
    <div>Admin stats</div>
    <div>Monitor • Improve • Manage</div>
  </div>

</div>

</body>
</html>
