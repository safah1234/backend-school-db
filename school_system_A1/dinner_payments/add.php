<?php
include '../db.php';

// Get pupils for dropdown menu
$pupilSql = "SELECT pupil_id, first_name, last_name FROM pupils ORDER BY last_name";
$pupilResult = $conn->query($pupilSql);

if (isset($_POST['submit'])) {
    $pupil_id = $_POST['pupil_id'];
    $amount = $_POST['amount'];
    $payment_date = $_POST['payment_date'];
    $method = $_POST['method'];
    $notes = $_POST['notes'];

    $sql = "INSERT INTO dinner_payments (pupil_id, amount, payment_date, method, notes)
            VALUES ('$pupil_id', '$amount', '$payment_date', '$method', '$notes')";

    if ($conn->query($sql) === TRUE) {
        header("Location: list.php");
        exit();
    } else {
        echo "ERROR: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Dinner Payment</title>
    <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Finance</div>
        <div class="brand-sub">Add dinner payment</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="../admin_dashboard.php">Dashboard</a>
      <a class="pill" href="list.php">Payments</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Add Dinner Payment</h1>
    <p class="page-sub">Record a payment made by a pupil/parent</p>
  </div>

  <div class="card">
    <form method="post" action="" class="form">

      <div>
        <label>Pupil</label>
        <select name="pupil_id" required>
          <option value="">— Select Pupil —</option>
          <?php
          if ($pupilResult->num_rows > 0) {
              while ($p = $pupilResult->fetch_assoc()) {
                  echo "<option value='".(int)$p['pupil_id']."'>"
                       .htmlspecialchars($p['first_name']." ".$p['last_name']).
                       "</option>";
              }
          }
          ?>
        </select>
      </div>

      <div class="row">
        <div>
          <label>Amount (£)</label>
          <input class="input" type="number" step="0.01" name="amount" required>
        </div>

        <div>
          <label>Date</label>
          <input class="input" type="date" name="payment_date" required>
        </div>
      </div>

      <div class="row">
        <div>
          <label>Method</label>
          <select name="method">
            <option value="Cash">Cash</option>
            <option value="Card">Card</option>
            <option value="Bank Transfer">Bank Transfer</option>
          </select>
        </div>

        <div>
          <label>Notes</label>
          <textarea name="notes" placeholder="Optional notes"></textarea>
        </div>
      </div>

      <div class="flex">
        <button class="btn" type="submit" name="submit">Add Payment</button>
        <a class="btn btn-ghost" href="list.php">Back to Payments</a>
      </div>

    </form>
  </div>

  <div class="footer">
    <div>Finance module</div>
    <div>Dinner payments</div>
  </div>

</div>

</body>
</html>
