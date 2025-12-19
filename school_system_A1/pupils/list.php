<?php 
include '../db.php';
include '../authenticate_admin.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$classFilter = isset($_GET['class_id']) ? trim($_GET['class_id']) : '';

$sql = "SELECT p.pupil_id, p.first_name, p.last_name, c.class_name
        FROM pupils p
        LEFT JOIN classes c ON p.class_id = c.class_id
        WHERE 1=1";

if ($q !== '') {
  $safeQ = $conn->real_escape_string($q);
  $sql .= " AND (p.first_name LIKE '%$safeQ%' OR p.last_name LIKE '%$safeQ%')";
}

if ($classFilter !== '') {
  $class_id = (int)$classFilter;
  $sql .= " AND p.class_id = $class_id";
}

$sql .= " ORDER BY p.last_name, p.first_name";

$result = $conn->query($sql);


?>

<!DOCTYPE html>
<html>
<head>
    <head>
  <title>Pupil List</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Admin</div>
        <div class="brand-sub">Pupils • Search • Filter</div>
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
    <h1 class="page-title">Pupil List</h1>
    <p class="page-sub">Search by name, filter by class, then edit or delete records</p>

    <form method="get" action="" class="form" style="margin-top:12px;">
      <div class="row">
        <div>
          <label>Search pupil name</label>
          <input class="input" type="text" name="q" placeholder="e.g. Aisha, Zeno..."
                 value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
        </div>

        <div>
          <label>Class</label>
          <select name="class_id">
            <option value="">All classes</option>
            <?php
            $classes = $conn->query("SELECT class_id, class_name FROM classes ORDER BY class_id");
            while ($c = $classes->fetch_assoc()) {
              $selected = (isset($_GET['class_id']) && $_GET['class_id'] == $c['class_id']) ? "selected" : "";
              echo "<option value='".(int)$c['class_id']."' $selected>" . htmlspecialchars($c['class_name']) . "</option>";
            }
            ?>
          </select>
        </div>
      </div>

      <div class="flex" style="margin-top:12px;">
        <button class="btn" type="submit">Search</button>
        <a class="btn btn-ghost" href="list.php">Reset</a>
        <a class="btn btn-ghost" href="../admin_dashboard.php">Back</a>
      </div>
    </form>
  </div>

  <div class="card" style="margin-top:14px;">
    <div class="table-wrap">
      <table class="table">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Class</th>
          <th>Medical Info</th>
          <th>Edit</th>
          <th>Delete</th>
        </tr>

        <?php
        if ($result && $result->num_rows > 0) {
          while ($row = $result->fetch_assoc()) {
            $name = $row['first_name'] . " " . $row['last_name'];

            $hasMedical = !empty($row['medical_info']) ? "Yes" : "No";
            $classNameHere = !empty($row['class_name']) ? $row['class_name'] : "Unassigned";

            echo "<tr>";
            echo "<td>" . (int)$row['pupil_id'] . "</td>";
            echo "<td>" . htmlspecialchars($name) . "</td>";
            echo "<td><span class='kbd'>" . htmlspecialchars($classNameHere) . "</span></td>";
            echo "<td>" . ($hasMedical === "Yes" ? "<span class='badge ok'>Yes</span>" : "<span class='badge warn'>No</span>") . "</td>";
            echo "<td><a class='pill' href='edit.php?pupil_id=".(int)$row['pupil_id']."'>Edit</a></td>";
            echo "<td><a class='pill' href='delete.php?pupil_id=".(int)$row['pupil_id']."' onclick=\"return confirm('Are you sure?');\">Delete</a></td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='6'>No pupils found.</td></tr>";
        }
        ?>
      </table>
    </div>
  </div>

  <div class="footer">
    <div>Pupils module</div>
    <div>Admin access</div>
  </div>

</div>

</body>
</html>
