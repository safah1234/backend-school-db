<?php
include '../authenticate_admin.php';
include '../db.php';

$res = $conn->query("SELECT * FROM clubs ORDER BY day, name");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Clubs</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Clubs</div>
        <div class="brand-sub">Create and manage extra curricular clubs</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="../admin_dashboard.php">Dashboard</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Manage Clubs</h1>
    <p class="page-sub">View capacity and more!</p>

    <div class="btnrow" style="margin-top:12px;">
      <a class="btn" href="add.php">Add New Club</a>
      <a class="btn btn-ghost" href="../admin_dashboard.php">Back</a>
    </div>
  </div>

  <div class="card" style="margin-top:14px;">
    <div class="table-wrap">
      <table class="table">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Day</th>
          <th>Capacity</th>
          <th>Members</th>
          <th>Roster</th>
        </tr>

        <?php
        if ($res && $res->num_rows > 0) {
          while ($c = $res->fetch_assoc()) {

            $club_id = (int)$c['club_id'];
            $countRes = $conn->query("SELECT COUNT(*) AS cnt FROM club_membership WHERE club_id=$club_id");
            $cnt = $countRes->fetch_assoc()['cnt'];

            echo "<tr>";
            echo "<td>{$club_id}</td>";
            echo "<td>" . htmlspecialchars($c['name']) . "</td>";
            echo "<td><span class='kbd'>" . htmlspecialchars($c['day']) . "</span></td>";
            echo "<td>" . (int)$c['capacity'] . "</td>";
            echo "<td>" . (int)$cnt . "</td>";
            echo "<td><a class='pill' href='roster.php?club_id={$club_id}'>View</a></td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='6'>No clubs found.</td></tr>";
        }
        ?>
      </table>
    </div>
  </div>

  <div class="footer">
    <div>Clubs module</div>
    <div>Admin access</div>
  </div>

</div>

</body>
</html>
