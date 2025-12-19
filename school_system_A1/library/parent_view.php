<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'parent') {
  header("Location: ../login.php");
  exit();
}

$parent_id = (int)$_SESSION['linked_id'];

$kids = $conn->query("
  SELECT p.pupil_id, p.first_name, p.last_name
  FROM pupil_parents pp
  JOIN pupils p ON pp.pupil_id = p.pupil_id
  WHERE pp.parent_id = $parent_id
  ORDER BY p.last_name, p.first_name
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Library Overview</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Parent Portal</div>
        <div class="brand-sub">Library overview for your children</div>
      </div>
    </div>
    <div class="nav">
      <a class="pill" href="../parent_dashboard.php">Dashboard</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">
  <div class="card">
    <h1 class="page-title">Library Overview 📚</h1>
    <p class="muted">Only shows loans for your children.</p>
  </div>

  <?php
  if ($kids && $kids->num_rows > 0) {
    while ($k = $kids->fetch_assoc()) {
      $pid = (int)$k['pupil_id'];

      $loans = $conn->query("
        SELECT bl.loan_date, bl.due_date, bl.return_date, bl.notes, b.title
        FROM book_loans bl
        LEFT JOIN library_books b ON bl.book_id = b.book_id
        WHERE bl.pupil_id = $pid
        ORDER BY bl.loan_date DESC
      ");
      ?>
      <div class="card" style="margin-top:14px;">
        <h3 style="margin-top:0;">
          <?php echo htmlspecialchars($k['first_name']." ".$k['last_name']); ?>
          <span class="kbd">ID <?php echo $pid; ?></span>
        </h3>

        <div class="table-wrap">
          <table class="table">
            <tr>
              <th>Book</th><th>Loan Date</th><th>Due Date</th><th>Return Date</th><th>Notes</th>
            </tr>
            <?php
            if ($loans && $loans->num_rows > 0) {
              while ($r = $loans->fetch_assoc()) {
                echo "<tr>";
                echo "<td>".htmlspecialchars($r['title'] ?? '—')."</td>";
                echo "<td>".htmlspecialchars($r['loan_date'])."</td>";
                echo "<td>".htmlspecialchars($r['due_date'])."</td>";
                echo "<td>".(!empty($r['return_date']) ? htmlspecialchars($r['return_date']) : "Not returned")."</td>";
                echo "<td>".htmlspecialchars($r['notes'])."</td>";
                echo "</tr>";
              }
            } else {
              echo "<tr><td colspan='5'>No loans found.</td></tr>";
            }
            ?>
          </table>
        </div>
      </div>
      <?php
    }
  } else {
    echo "<div class='card' style='margin-top:14px;'><p>No children linked.</p></div>";
  }
  ?>

  <div class="footer"><div>Parent portal</div><div>Library</div></div>
</div>

</body>
</html>
