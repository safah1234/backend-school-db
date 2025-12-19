<?php
include '../authenticate_admin.php';
include '../db.php';

// Load students on dropdown
$pupilSql = "SELECT pupil_id, first_name, last_name FROM pupils ORDER BY last_name, first_name";
$pupilResult = $conn->query($pupilSql);

// Load parents dropdown
$parentSql = "SELECT parent_id, first_name, last_name FROM parents ORDER BY last_name, first_name";
$parentResult = $conn->query($parentSql);

$message = "";

// form submit
if (isset($_POST['submit'])) {
    $pupil_id = $_POST['pupil_id'];
    $parent_id = $_POST['parent_id'];
    $relationship = $_POST['relationship'];

    // Max 2 parents per pupil
    $countSql = "SELECT COUNT(*) AS cnt FROM pupil_parents WHERE pupil_id = $pupil_id";
    $countResult = $conn->query($countSql);
    $countRow = $countResult->fetch_assoc();

    if ($countRow['cnt'] >= 2) {
        $message = "This pupil already has 2 parents linked.";
    } else {
        $sql = "INSERT INTO pupil_parents (pupil_id, parent_id, relationship)
                VALUES ('$pupil_id', '$parent_id', '$relationship')";

        if ($conn->query($sql) === TRUE) {
            $message = "Parent linked to pupil successfully!";
        } else {
            $message = "ERROR: " . $conn->error;
        }
    }
}

// Show any existing links
$linkSql = "SELECT pp.pupil_parent_id, pp.relationship,
                   p.first_name AS pupil_first, p.last_name AS pupil_last,
                   pr.first_name AS parent_first, pr.last_name AS parent_last
            FROM pupil_parents pp
            LEFT JOIN pupils p ON pp.pupil_id = p.pupil_id
            LEFT JOIN parents pr ON pp.parent_id = pr.parent_id
            ORDER BY p.last_name, p.first_name";
$linkResult = $conn->query($linkSql);
?>
<!DOCTYPE html>
<html>
<head>
    <head>
  <title>Link Parent to Pupil</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Admin</div>
        <div class="brand-sub">Link parents to pupils</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="../admin_dashboard.php">Dashboard</a>
      <a class="pill" href="../announcements_admin.php">Announcements</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Link Parent to Pupil</h1>
    <p class="page-sub">Create and manage parent–pupil relationships (max 2 parents per pupil)</p>

    <?php if (!empty($message)): ?>
      <div class="alert <?php echo (stripos($message, 'error') !== false || stripos($message, 'already') !== false) ? 'bad' : 'ok'; ?>" style="margin-top:12px;">
        <?php echo htmlspecialchars($message); ?>
      </div>
    <?php endif; ?>

    <form method="post" action="" class="form" style="margin-top:12px;">

      <div class="row">
        <div>
          <label>Pupil</label>
          <select name="pupil_id" required>
            <option value="">-- Select Pupil --</option>
            <?php
            if ($pupilResult->num_rows > 0) {
              while ($p = $pupilResult->fetch_assoc()) {
                echo "<option value='".(int)$p['pupil_id']."'>".htmlspecialchars($p['first_name']." ".$p['last_name'])."</option>";
              }
            }
            ?>
          </select>
        </div>

        <div>
          <label>Parent</label>
          <select name="parent_id" required>
            <option value="">-- Select Parent --</option>
            <?php
            if ($parentResult->num_rows > 0) {
              while ($pr = $parentResult->fetch_assoc()) {
                echo "<option value='".(int)$pr['parent_id']."'>".htmlspecialchars($pr['first_name']." ".$pr['last_name'])."</option>";
              }
            }
            ?>
          </select>
        </div>
      </div>

      <div class="row">
        <div>
          <label>Relationship</label>
          <input class="input" type="text" name="relationship" placeholder="Mother / Father / Guardian" required>
        </div>
      </div>

      <div class="flex" style="margin-top:14px;">
        <button class="btn" type="submit" name="submit">Link Parent</button>
        <a class="btn btn-ghost" href="../admin_dashboard.php">Back</a>
      </div>
    </form>
  </div>

  <div class="card" style="margin-top:14px;">
    <h2 style="margin-top:0;">Existing Links</h2>

    <div class="table-wrap">
      <table class="table">
        <tr>
          <th>ID</th>
          <th>Pupil</th>
          <th>Parent</th>
          <th>Relationship</th>
          <th>Remove</th>
        </tr>

        <?php
        if ($linkResult->num_rows > 0) {
          while ($row = $linkResult->fetch_assoc()) {
            echo "<tr>";
            echo "<td>".(int)$row['pupil_parent_id']."</td>";
            echo "<td>".htmlspecialchars($row['pupil_first']." ".$row['pupil_last'])."</td>";
            echo "<td>".htmlspecialchars($row['parent_first']." ".$row['parent_last'])."</td>";
            echo "<td><span class='kbd'>".htmlspecialchars($row['relationship'])."</span></td>";
            echo "<td><a class='pill' href='unlink.php?pupil_parent_id=".(int)$row['pupil_parent_id']."' onclick=\"return confirm('Remove this link?');\">Remove</a></td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='5'>No links found.</td></tr>";
        }
        ?>
      </table>
    </div>
  </div>

  <div class="footer">
    <div>Relationships module</div>
    <div>Pupil ↔ Parent</div>
  </div>

</div>

</body>
</html>
