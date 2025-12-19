<?php 
include '../db.php';
include '../authenticate_admin.php';

$sql = "SELECT 
            c.class_id, 
            c.class_name, 
            c.capacity, 
            t.first_name AS teacher_first_name, 
            t.last_name AS teacher_last_name
        FROM classes c
        LEFT JOIN teachers t ON c.teacher_id = t.teacher_id";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
  <title>Class List</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Admin</div>
        <div class="brand-sub">Classes • Capacity • Teacher Assignment</div>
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
    <h1 class="page-title">Class List</h1>
    <p class="page-sub">View classes, capacity, and the teacher assigned</p>

    <div class="btnrow" style="margin-top:12px;">
      <a class="btn" href="add.php">Add Class</a>
      <a class="btn btn-ghost" href="../admin_dashboard.php">Back</a>
    </div>
  </div>

  <div class="card" style="margin-top:14px;">
    <div class="table-wrap">
      <table class="table">
        <tr>
          <th>ID</th>
          <th>Class Name</th>
          <th>Capacity</th>
          <th>Teacher</th>
          <th>Edit</th>
          <th>Delete</th>
        </tr>

        <?php
        if ($result && $result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {

            $teacherName = $row['teacher_first_name']
              ? $row['teacher_first_name'] . " " . $row['teacher_last_name']
              : "Unassigned";

            echo "<tr>";
            echo "<td>" . (int)$row['class_id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['class_name']) . "</td>";
            echo "<td><span class='kbd'>" . (int)$row['capacity'] . "</span></td>";

            echo "<td>";
            if ($teacherName === "Unassigned") {
              echo "<span class='badge warn'>Unassigned</span>";
            } else {
              echo htmlspecialchars($teacherName);
            }
            echo "</td>";

            echo "<td><a class='pill' href='edit.php?class_id=".(int)$row['class_id']."'>Edit</a></td>";
            echo "<td><a class='pill' href='delete.php?class_id=".(int)$row['class_id']."' onclick=\"return confirm('Are you sure?');\">Delete</a></td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='6'>No classes found.</td></tr>";
        }
        ?>
      </table>
    </div>
  </div>

  <div class="footer">
    <div>Classes module</div>
    <div>Admin access</div>
  </div>

</div>

</body>
</html>
