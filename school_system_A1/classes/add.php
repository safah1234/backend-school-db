<?php 
include '../db.php';
include '../authenticate_admin.php';

$teacherSql = "SELECT teacher_id, first_name, last_name FROM teachers";
$teacherResult = $conn->query($teacherSql);

if (isset($_POST['submit'])) {
    $class_name = $_POST['class_name'];
    $capacity = $_POST['capacity'];

    $teacher_id = $_POST['teacher_id'];
    $sql = "INSERT INTO classes (class_name, capacity, teacher_id)
    VALUES ('$class_name', '$capacity', " . ($teacher_id !== '' ? $teacher_id : "NULL") . ")";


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
  <title>Add Class</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Admin</div>
        <div class="brand-sub">Add a new class • assign a teacher</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="list.php">Classes</a>
      <a class="pill" href="../admin_dashboard.php">Dashboard</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Add New Class</h1>
    <p class="page-sub">Create a class, set capacity, or assign a teacher</p>

    <form method="post" action="" class="form" style="margin-top:12px;">
      <div class="row">
        <div>
          <label>Class Name</label>
          <input class="input" type="text" name="class_name" required placeholder="e.g. Reception, Year 1, Year 2">
        </div>

        <div>
          <label>Capacity</label>
          <input class="input" type="number" name="capacity" required placeholder="e.g. 30">
        </div>
      </div>

      <div style="margin-top:12px;">
        <label>Teacher (optional)</label>
        <select name="teacher_id">
          <option value="">-- No teacher assigned --</option>
          <?php
          if ($teacherResult && $teacherResult->num_rows > 0) {
            while ($t = $teacherResult->fetch_assoc()) {
              echo "<option value='".(int)$t['teacher_id']."'>"
                   .htmlspecialchars($t['first_name']." ".$t['last_name'])
                   ."</option>";
            }
          }
          ?>
        </select>
      </div>

      <div class="btnrow" style="margin-top:14px;">
        <button class="btn" type="submit" name="submit">Add Class</button>
        <a class="btn btn-ghost" href="list.php">Back to Classes</a>
      </div>
    </form>

    <div class="quote" style="margin-top:12px;">
      Tip: If you leave teacher blank, the class shows as <strong>Unassigned</strong> in the class list.
    </div>
  </div>

  <div class="footer">
    <div>Classes module</div>
    <div>Add • Assign • Manage</div>
  </div>

</div>

</body>
</html>