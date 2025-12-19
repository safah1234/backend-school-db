<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','teacher'])) {
  header("Location: ../login.php");
  exit();
}

$trip_id = (int)$_GET['trip_id'];
$msg = "";

// trip information
$tripRes = $conn->query("SELECT * FROM trips WHERE trip_id=$trip_id LIMIT 1");
$trip = $tripRes->fetch_assoc();

// add student
if (isset($_POST['add_participant'])) {
  $pupil_id = (int)$_POST['pupil_id'];

  $exists = $conn->query("SELECT 1 FROM trip_participants WHERE trip_id=$trip_id AND pupil_id=$pupil_id");
  if ($exists && $exists->num_rows > 0) {
    $msg = "Pupil already added.";
  } else {
    $conn->query("INSERT INTO trip_participants (trip_id, pupil_id, consent, paid, notes)
                  VALUES ($trip_id, $pupil_id, 0, 0, '')");
    $msg = "Pupil added.";
  }
}

// update status
if (isset($_POST['save'])) {
  foreach ($_POST['consent'] as $tp_id => $val) {
    $tp_id = (int)$tp_id;
    $consent = (int)$val;
    $paid = isset($_POST['paid'][$tp_id]) ? 1 : 0;
    $notes = $conn->real_escape_string($_POST['notes'][$tp_id] ?? '');

    $conn->query("UPDATE trip_participants
                  SET consent=$consent, paid=$paid, notes='$notes'
                  WHERE trip_participant_id=$tp_id AND trip_id=$trip_id");
  }
  $msg = "Updated.";
}

// pupil list for adding
$pupilList = $conn->query("SELECT pupil_id, first_name, last_name FROM pupils ORDER BY last_name");

// participants list
$participants = $conn->query("
  SELECT tp.trip_participant_id, tp.consent, tp.paid, tp.notes,
         p.pupil_id, p.first_name, p.last_name, c.class_name
  FROM trip_participants tp
  JOIN pupils p ON tp.pupil_id = p.pupil_id
  LEFT JOIN classes c ON p.class_id = c.class_id
  WHERE tp.trip_id = $trip_id
  ORDER BY c.class_name, p.last_name
");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Trip</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Trips</div>
        <div class="brand-sub">Manage participants • consent • payments</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="../admin_dashboard.php">Dashboard</a>
      <a class="pill" href="admin_list.php">Trips</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Manage Trip</h1>
    <p class="page-sub">
      <?php echo htmlspecialchars($trip['name']); ?>
      • <?php echo htmlspecialchars($trip['trip_date']); ?>
      • £<?php echo number_format((float)$trip['cost'],2); ?>
    </p>

    <?php if ($msg): ?>
      <div class="alert ok" style="margin-top:12px;"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <div class="btnrow" style="margin-top:12px;">
      <a class="btn btn-ghost" href="admin_list.php">Back to Trips</a>
    </div>
  </div>

  <div class="section">

    <div class="card">
      <h3>Add Pupil to Trip <span class="kbd">Add</span></h3>

      <form method="post" class="form">
        <div class="row">
          <div>
            <label>Select pupil</label>
            <select name="pupil_id">
              <?php while ($p = $pupilList->fetch_assoc()) {
                echo "<option value='".(int)$p['pupil_id']."'>"
                     .htmlspecialchars($p['first_name']." ".$p['last_name'])
                     ." (ID ".(int)$p['pupil_id'].")</option>";
              } ?>
            </select>
          </div>

          <div style="display:flex; align-items:end;">
            <button class="btn" type="submit" name="add_participant">Add</button>
          </div>
        </div>
      </form>

      <div class="quote" style="margin-top:10px;">
        Tip: After adding, update <strong>consent</strong> and <strong>paid</strong> status.
      </div>
    </div>

    <!-- PARTICIPANTS TABLE -->
    <div class="card">
      <h3>Participants <span class="kbd">Manage</span></h3>

      <form method="post" class="form">
        <div class="table-wrap trip-table">
            <table class="table">


          <tr>
            <th>Pupil</th>
            <th>Class</th>
            <th>Consent</th>
            <th>Paid</th>
            <th class="notes">Notes</th>
          </tr>

          <?php
          if ($participants && $participants->num_rows > 0) {
            while ($r = $participants->fetch_assoc()) {
              $tp_id = (int)$r['trip_participant_id'];

              echo "<tr>";
              echo "<td>" . htmlspecialchars($r['first_name']." ".$r['last_name']) . " <span class='kbd'>ID ".(int)$r['pupil_id']."</span></td>";
              echo "<td>" . htmlspecialchars($r['class_name'] ?? '—') . "</td>";

              echo "<td>
                <select name='consent[$tp_id]'>
                  <option value='0' ".($r['consent']==0?'selected':'').">No</option>
                  <option value='1' ".($r['consent']==1?'selected':'').">Yes</option>
                </select>
              </td>";

              echo "<td><input type='checkbox' name='paid[$tp_id]' ".($r['paid']==1?'checked':'')."></td>";

              echo "<td class='notes'>
              <input class='input' type='text'
              name='notes[$tp_id]'
              value='".htmlspecialchars($r['notes'], ENT_QUOTES)."'
              placeholder='Optional'>
              </td>";

              echo "</tr>";
            }
          } else {
            echo "<tr><td colspan='5'>No participants yet.</td></tr>";
          }
          ?>
        </table>
        </div>


        <div class="flex" style="margin-top:12px;">
          <button class="btn" type="submit" name="save">Save Changes</button>
          <a class="btn btn-ghost" href="admin_list.php">Back</a>
        </div>
      </form>

    </div>

  </div>

  <div class="footer">
    <div>Trips module</div>
    <div>Consent • Payment • Notes</div>
  </div>

</div>

</body>
</html>
