<?php 
include '../db.php';

$sql = "select * from parents";
$q = isset($_GET['q']) ? trim($_GET['q']) : '';

$sql = "SELECT parent_id, first_name, last_name, email, phone, address
        FROM parents
        WHERE 1=1";

if ($q !== '') {
  $safeQ = $conn->real_escape_string($q);
  $sql .= " AND (first_name LIKE '%$safeQ%' OR last_name LIKE '%$safeQ%' OR email LIKE '%$safeQ%')";
}

$sql .= " ORDER BY last_name, first_name";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
  <title>Parent List</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Admin</div>
        <div class="brand-sub">Parents • Contact details • Search</div>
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
    <h1 class="page-title">Parent List</h1>
    <p class="page-sub">Search parent details, add new parents, and manage records</p>

    <div class="btnrow" style="margin-top:12px;">
      <a class="btn" href="add.php">Add New Parent</a>
      <a class="btn btn-ghost" href="../admin_dashboard.php">Back</a>
    </div>

    <form method="get" action="" class="form" style="margin-top:14px;">
      <div class="row">
        <div>
          <label>Search (name or email)</label>
          <input class="input" type="text" name="q"
                 placeholder="e.g. Nova Vale..."
                 value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
        </div>

        <div style="display:flex; align-items:end; gap:10px;">
          <button class="btn" type="submit">Search</button>
          <a class="btn btn-ghost" href="list.php">Reset</a>
        </div>
      </div>
    </form>
  </div>

  <div class="card" style="margin-top:14px;">
    <div class="table-wrap">
      <table class="table">
        <tr>
          <th>ID</th>
          <th>Parent</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Address</th>
          <th>Edit</th>
          <th>Delete</th>
        </tr>

        <?php
        if ($result && $result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {

            $fullName = $row['first_name'] . " " . $row['last_name'];

            echo "<tr>";
            echo "<td>" . (int)$row['parent_id'] . "</td>";
            echo "<td>" . htmlspecialchars($fullName) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "<td><span class='kbd'>" . htmlspecialchars($row['phone']) . "</span></td>";
            echo "<td>" . nl2br(htmlspecialchars($row['address'])) . "</td>";
            echo "<td><a class='pill' href='edit.php?parent_id=".(int)$row['parent_id']."'>Edit</a></td>";
            echo "<td><a class='pill' href='delete.php?parent_id=".(int)$row['parent_id']."' onclick=\"return confirm('Are you sure?');\">Delete</a></td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='7'>No parents found.</td></tr>";
        }
        ?>
      </table>

  <div class="footer">
    <div>Parents module</div>
    <div>Admin access</div>
  </div>


</body>
</html>

