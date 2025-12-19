<?php
session_start();
include '../db.php';

// allow admin or teachers to view
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin','teacher'])) {
  header("Location: ../login.php");
  exit();
}

$club_id = (int)$_GET['club_id'];

$clubRes = $conn->query("SELECT * FROM clubs WHERE club_id=$club_id LIMIT 1");
$club = $clubRes->fetch_assoc();

$members = $conn->query("
  SELECT p.pupil_id, p.first_name, p.last_name, c.class_name, cm.joined_date
  FROM club_membership cm
  JOIN pupils p ON cm.pupil_id = p.pupil_id
  LEFT JOIN classes c ON p.class_id = c.class_id
  WHERE cm.club_id = $club_id
  ORDER BY p.last_name, p.first_name
");
?>

<!DOCTYPE html>
<html>
<head><title>Club Roster</title></head>
<body>

<h1>Club Roster</h1>
<h2><?php echo htmlspecialchars($club['name']); ?> (<?php echo htmlspecialchars($club['day']); ?>)</h2>

<table border="1" cellpadding="8" cellspacing="0">
  <tr>
    <th>Pupil</th>
    <th>Class</th>
    <th>Joined</th>
  </tr>
  <?php
  if ($members && $members->num_rows > 0) {
    while ($m = $members->fetch_assoc()) {
      echo "<tr>";
      echo "<td>" . htmlspecialchars($m['first_name']." ".$m['last_name']) . " (ID ".$m['pupil_id'].")</td>";
      echo "<td>" . htmlspecialchars($m['class_name']) . "</td>";
      echo "<td>" . htmlspecialchars($m['joined_date']) . "</td>";
      echo "</tr>";
    }
  } else {
    echo "<tr><td colspan='3'>No members yet.</td></tr>";
  }
  ?>
</table>

<p><a href="admin_list.php">Back to clubs</a></p>

</body>
</html>
