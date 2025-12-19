<?php
session_start();
include 'db.php';

// Only allow PUPILS to login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'pupil') {
    header("Location: login.php");
    exit();
}

$pupil_id = $_SESSION['linked_id'];

// Get pupil information via class name
$sql = "SELECT p.*, c.class_name
        FROM pupils p
        LEFT JOIN classes c ON p.class_id = c.class_id
        WHERE p.pupil_id = $pupil_id
        LIMIT 1";
$result = $conn->query($sql);
$pupil = $result->fetch_assoc();

// Get library loans for this pupil
$loanSql = "SELECT bl.*, b.title
            FROM book_loans bl
            LEFT JOIN library_books b ON bl.book_id = b.book_id
            WHERE bl.pupil_id = $pupil_id
            ORDER BY bl.loan_date DESC";
$loanResult = $conn->query($loanSql);

// Get dinner payments for this pupil
$dinnerSql = "SELECT * FROM dinner_payments
              WHERE pupil_id = $pupil_id
              ORDER BY payment_date DESC";
$dinnerResult = $conn->query($dinnerSql);
?>


<!DOCTYPE html>
<html>
<head>
    <title>Pupil Dashboard</title>
    <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Pupil Portal</div>
        <div class="brand-sub">Clubs • Library • Dinner • Announcements</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="announcements.php">Announcements</a>
      <a class="pill" href="clubs/pupil_clubs.php">Clubs</a>
      <a class="pill" href="logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <div class="h1">Hi ✿</div>
    <p class="muted">
      Welcome, <strong><?php echo htmlspecialchars($pupil['first_name'] . ' ' . $pupil['last_name']); ?></strong>!
    </p>

    <div class="btnrow">
      <a class="btn" href="clubs/pupil_clubs.php">Clubs & Activities</a>
      <a class="btn btn-ghost" href="announcements.php">View Announcements</a>
    </div>
  </div>

  <div class="section">
    <div class="card">
      <h3>My Details <span class="kbd">Profile</span></h3>
      <p class="muted"><strong>Class:</strong> <?php echo $pupil['class_name'] ? htmlspecialchars($pupil['class_name']) : 'Unassigned'; ?></p>
      <p class="muted"><strong>Date of Birth:</strong> <?php echo htmlspecialchars($pupil['DOB']); ?></p>
      <p class="muted"><strong>Address:</strong><br><?php echo nl2br(htmlspecialchars($pupil['Address'])); ?></p>
    </div>

    <div class="card">
      <h3>Library <span class="kbd">Books</span></h3>
      <p class="muted">These are your current and previous loans.</p>
      <div class="quote">Tip: returning books on time keeps the library happy ♡</div>
    </div>

    <div class="card">
      <h3>Dinner Money <span class="kbd">Payments</span></h3>
      <p class="muted">A record of your dinner payments.</p>
      <div class="quote">Your total is calculated automatically ✿</div>
    </div>
  </div>

  <div class="card" style="margin-top:14px;">
    <h3 style="margin-top:0;">Library Loans</h3>

    <table class="table">
      <tr>
          <th>Book</th>
          <th>Loan Date</th>
          <th>Due Date</th>
          <th>Return Date</th>
          <th>Notes</th>
      </tr>
      <?php
      if ($loanResult->num_rows > 0) {
          while ($loan = $loanResult->fetch_assoc()) {
              echo "<tr>";
              echo "<td>" . htmlspecialchars($loan['title']) . "</td>";
              echo "<td>" . htmlspecialchars($loan['loan_date']) . "</td>";
              echo "<td>" . htmlspecialchars($loan['due_date']) . "</td>";
              echo "<td>" . (!empty($loan['return_date']) ? htmlspecialchars($loan['return_date']) : 'Not returned') . "</td>";
              echo "<td>" . htmlspecialchars($loan['notes']) . "</td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='5'>No loans found.</td></tr>";
      }
      ?>
    </table>
  </div>

  <div class="card" style="margin-top:14px;">
    <h3 style="margin-top:0;">Dinner Payments</h3>

    <table class="table">
      <tr>
          <th>Amount (£)</th>
          <th>Date</th>
          <th>Method</th>
          <th>Notes</th>
      </tr>
      <?php
      $total = 0;
      if ($dinnerResult->num_rows > 0) {
          while ($pay = $dinnerResult->fetch_assoc()) {
              $total += (float)$pay['amount'];
              echo "<tr>";
              echo "<td>" . htmlspecialchars($pay['amount']) . "</td>";
              echo "<td>" . htmlspecialchars($pay['payment_date']) . "</td>";
              echo "<td>" . htmlspecialchars($pay['method']) . "</td>";
              echo "<td>" . htmlspecialchars($pay['notes']) . "</td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='4'>No dinner payments found.</td></tr>";
      }
      ?>
    </table>

    <div class="row2" style="margin-top:12px;">
      <div class="smallstat">
        <div class="k">Total Dinner Payments</div>
        <div class="v">£<?php echo number_format($total, 2); ?></div>
      </div>
      <div class="smallstat">
        <div class="k">Quick reminder</div>
        <div class="v">Check announcements daily ✿</div>
      </div>
    </div>
  </div>

  <div class="footer">
    <div>Student portal</div>
    <div>Learn • Join • Grow</div>
  </div>

</div>

</body>
</html>
