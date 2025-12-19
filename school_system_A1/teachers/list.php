<?php
include '../db.php';

$sql = "SELECT * FROM teachers";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Teacher List</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Admin</div>
        <div class="brand-sub">Teachers • staff records</div>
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
    <h1 class="page-title">Teachers</h1>
    <p class="page-sub">View and manage teaching staff</p>

    <div class="btnrow" style="margin-bottom:12px;">
      <a class="btn" href="add.php">Add New Teacher</a>
    </div>

    <div class="table-wrap">
      <table class="table">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Email</th>
          <th>Phone</th>
          <th>Salary</th>
          <th>Background Check</th>
          <th>Actions</th>
        </tr>

        <?php
        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {

                $bg = $row['background_check'] ? "✔ Passed" : "✖ Pending";

                echo "<tr>";
                echo "<td>{$row['teacher_id']}</td>";
                echo "<td>" . htmlspecialchars($row['first_name']." ".$row['last_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                echo "<td>" . htmlspecialchars($row['phone']) . "</td>";
                echo "<td>£" . number_format((float)$row['annual_salary'], 2) . "</td>";
                echo "<td>{$bg}</td>";
                echo "<td>
                        <a class='pill' href='edit.php?teacher_id={$row['teacher_id']}'>Edit</a>
                        <a class='pill pill-danger'
                           href='delete.php?teacher_id={$row['teacher_id']}'
                           onclick=\"return confirm('Are you sure?');\">
                           Delete
                        </a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='7'>No teachers found.</td></tr>";
        }
        ?>
      </table>
    </div>
  </div>

  <div class="footer">
    <div>Teachers module</div>
    <div>Admin access</div>
  </div>

</div>

</body>
</html>
