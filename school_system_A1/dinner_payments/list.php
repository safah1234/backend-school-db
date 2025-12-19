<?php
include '../db.php';

$pupil_id = isset($_GET['pupil_id']) && $_GET['pupil_id'] !== '' ? (int)$_GET['pupil_id'] : null;
$from = isset($_GET['from']) ? trim($_GET['from']) : '';
$to = isset($_GET['to']) ? trim($_GET['to']) : '';

$sql = "SELECT dp.payment_id, dp.pupil_id, dp.amount, dp.payment_date, dp.method, dp.notes,
               p.first_name, p.last_name
        FROM dinner_payments dp
        JOIN pupils p ON dp.pupil_id = p.pupil_id
        WHERE 1=1";

if ($pupil_id !== null) {
  $sql .= " AND dp.pupil_id = $pupil_id";
}

if ($from !== '') {
  $safeFrom = $conn->real_escape_string($from);
  $sql .= " AND dp.payment_date >= '$safeFrom'";
}

if ($to !== '') {
  $safeTo = $conn->real_escape_string($to);
  $sql .= " AND dp.payment_date <= '$safeTo'";
}

$sql .= " ORDER BY dp.payment_date DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Dinner Payments</title>
    <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Finance</div>
        <div class="brand-sub">Dinner payments & records</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="../admin_dashboard.php">Dashboard</a>
      <a class="pill" href="add.php">Add Payment</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Dinner Payments</h1>
    <p class="page-sub">Filter payments by pupil ID and date range</p>
  </div>

  <!-- FILTERS -->
  <div class="card">
    <form method="get" class="form">
      <div class="row">
        <div>
          <label>Pupil ID</label>
          <input class="input" type="number" name="pupil_id" placeholder="e.g. 12"
                 value="<?php echo isset($_GET['pupil_id']) ? htmlspecialchars($_GET['pupil_id']) : ''; ?>">
        </div>

        <div>
          <label>From</label>
          <input class="input" type="date" name="from"
                 value="<?php echo isset($_GET['from']) ? htmlspecialchars($_GET['from']) : ''; ?>">
        </div>
      </div>

      <div class="row">
        <div>
          <label>To</label>
          <input class="input" type="date" name="to"
                 value="<?php echo isset($_GET['to']) ? htmlspecialchars($_GET['to']) : ''; ?>">
        </div>

        <div style="display:flex; align-items:end; gap:10px;">
          <button class="btn" type="submit">Apply Filters</button>
          <a class="btn btn-ghost" href="<?php echo basename($_SERVER['PHP_SELF']); ?>">Reset</a>
        </div>
      </div>
    </form>
  </div>

  <!-- TABLE -->
  <div class="card">
    <table class="table">
      <tr>
        <th>ID</th>
        <th>Pupil</th>
        <th>Amount (£)</th>
        <th>Date</th>
        <th>Method</th>
        <th>Notes</th>
        <th>Edit</th>
        <th>Delete</th>
      </tr>

      <?php
      if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
              $pupil = $row['first_name'] . " " . $row['last_name'];

              echo "<tr>";
              echo "<td>" . (int)$row['payment_id'] . "</td>";
              echo "<td>" . htmlspecialchars($pupil) . "</td>";
              echo "<td>" . htmlspecialchars($row['amount']) . "</td>";
              echo "<td>" . htmlspecialchars($row['payment_date']) . "</td>";
              echo "<td>" . htmlspecialchars($row['method']) . "</td>";
              echo "<td class='notes'>" . htmlspecialchars($row['notes']) . "</td>";

              echo "<td><a class='pill' href='edit.php?payment_id=".(int)$row['payment_id']."'>Edit</a></td>";

              echo "<td>
                      <a class='pill' href='delete.php?payment_id=".(int)$row['payment_id']."'
                         onclick=\"return confirm('Are you sure?');\">
                        Delete
                      </a>
                    </td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='8'>No payments found</td></tr>";
      }
      ?>
    </table>
  </div>

  <div class="footer">
    <div>Finance module</div>
    <div>Dinner payments • Filtering</div>
  </div>

</div>

</body>
</html>
