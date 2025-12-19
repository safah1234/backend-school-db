<?php
include 'authenticate_admin.php';
include 'db.php';

$msg = "";

// delete
if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  $conn->query("DELETE FROM announcements WHERE announcement_id=$id");
  header("Location: announcements_admin.php");
  exit();
}

// add
if (isset($_POST['submit'])) {
  $title = $conn->real_escape_string($_POST['title']);
  $body = $conn->real_escape_string($_POST['body']);
  $audience = $conn->real_escape_string($_POST['audience_role']);

  $sql = "INSERT INTO announcements (title, body, audience_role) VALUES ('$title','$body','$audience')";
  if ($conn->query($sql)) $msg = "Announcement posted.";
  else $msg = "Error: " . $conn->error;
}

$res = $conn->query("SELECT * FROM announcements ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Announcements</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Admin</div>
        <div class="brand-sub">Manage announcements</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="admin_dashboard.php">Dashboard</a>
      <a class="pill" href="logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Manage Announcements</h1>
    <p class="page-sub">Create and manage announcements for Teacher, students or parents.</p>

    <?php if ($msg): ?>
      <div class="alert ok"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>
  </div>

  <div class="section">
    <!-- POST NEW ANNOUNCEMENT -->
    <div class="card">
      <h3>Post New Announcement <span class="kbd">Create</span></h3>

      <form method="post" class="form">
        <div>
          <label>Title</label>
          <input class="input" type="text" name="title" required>
        </div>

        <div>
          <label>Body</label>
          <textarea name="body" required></textarea>
        </div>

        <div>
          <label>Audience</label>
          <select name="audience_role" required>
            <option value="all">All</option>
            <option value="pupil">Pupils</option>
            <option value="parent">Parents</option>
            <option value="teacher">Teachers</option>
            <option value="admin">Admins</option>
          </select>
        </div>

        <div class="flex">
          <button class="btn" type="submit" name="submit">Post Announcement</button>
        </div>
      </form>
    </div>

    <div class="card">
      <h3>Existing Announcements <span class="kbd">List</span></h3>

      <table class="table">
        <tr>
          <th>Title</th>
          <th>Audience</th>
          <th>Created</th>
          <th>Action</th>
        </tr>

        <?php
        if ($res && $res->num_rows > 0) {
          while ($a = $res->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($a['title']) . "</td>";
            echo "<td>" . htmlspecialchars($a['audience_role']) . "</td>";
            echo "<td>" . htmlspecialchars($a['created_at']) . "</td>";
            echo "<td>
                    <a class='pill' href='announcements_admin.php?delete={$a['announcement_id']}'
                       onclick=\"return confirm('Delete this announcement?');\">
                       Delete
                    </a>
                  </td>";
            echo "</tr>";
          }
        } else {
          echo "<tr><td colspan='4'>No announcements yet.</td></tr>";
        }
        ?>
      </table>
    </div>
  </div>

  <div class="footer">
    <div>Admin panel</div>
    <div>Announcements management</div>
  </div>

</div>

</body>
</html>
