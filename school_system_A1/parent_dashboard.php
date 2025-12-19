<?php
session_start();
include 'db.php';

// Only allow PARENTS to login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
    header("Location: login.php");
    exit();
}

$parent_id = (int)$_SESSION['linked_id'];

// Get parent information
$parentSql = "SELECT * FROM parents WHERE parent_id = $parent_id LIMIT 1";
$parentRes = $conn->query($parentSql);
$parent = $parentRes->fetch_assoc();

// link child to parent via class name/ID
$childrenSql = "SELECT p.pupil_id, p.first_name, p.last_name, p.dob, p.address, p.medical_info,
                       c.class_name,
                       pp.relationship
                FROM pupil_parents pp
                JOIN pupils p ON pp.pupil_id = p.pupil_id
                LEFT JOIN classes c ON p.class_id = c.class_id
                WHERE pp.parent_id = $parent_id
                ORDER BY p.last_name, p.first_name";
$childrenRes = $conn->query($childrenSql);
?>


<!DOCTYPE html>
<html>
<head>
    <title>Parent Dashboard</title>
    <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Parent Portal</div>
        <div class="brand-sub">Attendance • Trips • Payments • Library</div>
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
    <div class="h1">Parent Dashboard ✿</div>
    <p class="muted">
      Welcome, <strong><?php echo htmlspecialchars($parent['first_name'] . ' ' . $parent['last_name']); ?></strong>
    </p>

    <div class="btnrow">
      <a class="btn" href="attendance/parent_view.php">Attendance</a>
      <a class="btn btn-ghost" href="behaviour/parent_view.php">Behaviour & Merits</a>
      <a class="btn btn-ghost" href="detentions/parent_view.php">Detentions</a>
      <a class="btn btn-ghost" href="trips/parent_view.php">Trips</a>
    </div>
  </div>

  <div class="section">
    <div class="card">
      <h3>Parent Details <span class="kbd">Profile</span></h3>
      <p class="muted"><strong>Email:</strong> <?php echo htmlspecialchars($parent['email']); ?></p>
      <p class="muted"><strong>Phone:</strong> <?php echo htmlspecialchars($parent['phone']); ?></p>
      <p class="muted"><strong>Address:</strong><br><?php echo nl2br(htmlspecialchars($parent['address'])); ?></p>
    </div>

    <div class="card">
      <h3>Helpful Links <span class="kbd">Quick</span></h3>
      <div class="btnrow">
        <a class="btn btn-ghost" href="announcements.php">School Announcements</a>
        <a class="btn btn-ghost" href="dinner_payments/add.php">Add Dinner Payment</a>
      </div>
      <p class="muted" style="margin-top:10px;">
      </p>
    </div>

    <div class="card">
      <h3>My Children <span class="kbd">Linked</span></h3>
      <p class="muted">Below are your linked children and their school records.</p>
    </div>
  </div>

  <?php
  if ($childrenRes && $childrenRes->num_rows > 0) {
      while ($child = $childrenRes->fetch_assoc()) {

          $child_id = (int)$child['pupil_id'];
          $childName = $child['first_name'] . " " . $child['last_name'];

          // Library loans for this child
          $loanSql = "SELECT bl.loan_date, bl.due_date, bl.return_date, bl.notes, b.title
                      FROM book_loans bl
                      LEFT JOIN library_books b ON bl.book_id = b.book_id
                      WHERE bl.pupil_id = $child_id
                      ORDER BY bl.loan_date DESC";
          $loanRes = $conn->query($loanSql);

          // Dinner payments for this child
          $paySql = "SELECT amount, payment_date, method, notes
                     FROM dinner_payments
                     WHERE pupil_id = $child_id
                     ORDER BY payment_date DESC";
          $payRes = $conn->query($paySql);

          // Total dinner payments
          $totalSql = "SELECT COALESCE(SUM(amount),0) AS total
                       FROM dinner_payments
                       WHERE pupil_id = $child_id";
          $totalRes = $conn->query($totalSql);
          $totalRow = $totalRes->fetch_assoc();
          $totalDinner = $totalRow['total'];
          ?>

          <div class="card" style="margin-top:14px;">
            <h3 style="margin-top:0;"><?php echo htmlspecialchars($childName); ?> <span class="kbd"><?php echo htmlspecialchars($child['relationship']); ?></span></h3>

            <p class="muted">
              <strong>Class:</strong> <?php echo $child['class_name'] ? htmlspecialchars($child['class_name']) : "Unassigned"; ?><br>
              <strong>DOB:</strong> <?php echo htmlspecialchars($child['dob']); ?><br>
              <strong>Medical Info:</strong> <?php echo !empty($child['medical_info']) ? htmlspecialchars($child['medical_info']) : "None"; ?>
            </p>

            <div class="row2">
              <div class="smallstat">
                <div class="k">Dinner total paid</div>
                <div class="v">£<?php echo number_format((float)$totalDinner, 2); ?></div>
              </div>
              <div class="smallstat">
                <div class="k">Profile</div>
                <div class="v">Pupil ID: <?php echo (int)$child_id; ?></div>
              </div>
            </div>

            <h3 style="margin-top:14px;">Library Loans</h3>
            <table class="table">
              <tr>
                <th>Book</th>
                <th>Loan Date</th>
                <th>Due Date</th>
                <th>Return Date</th>
                <th>Notes</th>
              </tr>
              <?php
              if ($loanRes && $loanRes->num_rows > 0) {
                  while ($loan = $loanRes->fetch_assoc()) {
                      echo "<tr>";
                      echo "<td>" . htmlspecialchars($loan['title']) . "</td>";
                      echo "<td>" . htmlspecialchars($loan['loan_date']) . "</td>";
                      echo "<td>" . htmlspecialchars($loan['due_date']) . "</td>";
                      echo "<td>" . (!empty($loan['return_date']) ? htmlspecialchars($loan['return_date']) : "Not returned") . "</td>";
                      echo "<td>" . htmlspecialchars($loan['notes']) . "</td>";
                      echo "</tr>";
                  }
              } else {
                  echo "<tr><td colspan='5'>No loans found.</td></tr>";
              }
              ?>
            </table>

            <h3 style="margin-top:14px;">Dinner Payments</h3>
            <table class="table">
              <tr>
                <th>Amount (£)</th>
                <th>Date</th>
                <th>Method</th>
                <th>Notes</th>
              </tr>
              <?php
              if ($payRes && $payRes->num_rows > 0) {
                  while ($pay = $payRes->fetch_assoc()) {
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

          </div>

          <?php
      }
  } else {
      echo "<div class='card' style='margin-top:14px;'><p class='muted'>No children linked to this parent.</p></div>";
  }
  ?>

  <div class="footer">
    <div>Parent portal</div>
    <div>Support • Communication • Progress</div>
  </div>

</div>

</body>
</html>
