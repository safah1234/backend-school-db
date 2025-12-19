<?php
include '../db.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$status = isset($_GET['status']) ? trim($_GET['status']) : '';

$sql = "SELECT bl.loan_id, bl.loan_date, bl.due_date, bl.return_date, bl.notes,
               p.first_name, p.last_name,
               b.title
        FROM book_loans bl
        JOIN pupils p ON bl.pupil_id = p.pupil_id
        JOIN library_books b ON bl.book_id = b.book_id
        WHERE 1=1";

if ($status === 'active') {
  $sql .= " AND bl.return_date IS NULL";
} elseif ($status === 'returned') {
  $sql .= " AND bl.return_date IS NOT NULL";
} elseif ($status === 'overdue') {
  $sql .= " AND bl.return_date IS NULL AND bl.due_date < CURDATE()";
}

if ($q !== '') {
  $safeQ = $conn->real_escape_string($q);
  $sql .= " AND (p.first_name LIKE '%$safeQ%' OR p.last_name LIKE '%$safeQ%' OR b.title LIKE '%$safeQ%')";
}

$sql .= " ORDER BY bl.loan_date DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Loans</title>
    <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Library</div>
        <div class="brand-sub">Book loans & returns</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="../admin_dashboard.php">Dashboard</a>
      <a class="pill" href="loan_book.php">Loan Book</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Book Loans</h1>
    <p class="page-sub">Track borrowed books, returns, and overdue items</p>
  </div>

  <!-- FILTERS -->
  <div class="card">
    <form method="get" class="form">
      <div class="row">
        <div>
          <label>Status</label>
          <select name="status">
            <option value="">All loans</option>
            <option value="active" <?php echo ($status=='active')?'selected':''; ?>>Active (not returned)</option>
            <option value="returned" <?php echo ($status=='returned')?'selected':''; ?>>Returned</option>
            <option value="overdue" <?php echo ($status=='overdue')?'selected':''; ?>>Overdue</option>
          </select>
        </div>

        <div>
          <label>Search</label>
          <input class="input" type="text" name="q"
                 placeholder="Pupil or book title"
                 value="<?php echo htmlspecialchars($q); ?>">
        </div>
      </div>

      <div class="flex">
        <button class="btn" type="submit">Apply Filters</button>
        <a class="btn btn-ghost" href="<?php echo basename($_SERVER['PHP_SELF']); ?>">Reset</a>
      </div>
    </form>
  </div>

  <!-- TABLE -->
  <div class="card">
    <table class="table">
      <tr>
        <th>ID</th>
        <th>Book</th>
        <th>Pupil</th>
        <th>Loan Date</th>
        <th>Due Date</th>
        <th>Return Date</th>
        <th>Notes</th>
        <th>Status</th>
      </tr>

      <?php
      if ($result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
              $pupil = $row['first_name'] . " " . $row['last_name'];

              echo "<tr>";
              echo "<td>".$row['loan_id']."</td>";
              echo "<td>".htmlspecialchars($row['title'])."</td>";
              echo "<td>".htmlspecialchars($pupil)."</td>";
              echo "<td>".$row['loan_date']."</td>";
              echo "<td>".$row['due_date']."</td>";
              echo "<td>".($row['return_date'] ?: '—')."</td>";
              echo "<td class='notes'>".htmlspecialchars($row['notes'])."</td>";

              if (empty($row['return_date'])) {
                  echo "<td>
                          <a class='pill' href='return_book.php?loan_id=".$row['loan_id']."'>
                            Mark Returned
                          </a>
                        </td>";
              } else {
                  echo "<td><span class='kbd'>Returned</span></td>";
              }

              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='8'>No loans found</td></tr>";
      }
      ?>
    </table>
  </div>

  <div class="footer">
    <div>Library system</div>
    <div>Loans • Returns • Tracking</div>
  </div>

</div>

</body>
</html>
