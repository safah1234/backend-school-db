<?php
session_start();

// only allow ADMIN to login
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>

    <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Admin Portal</div>
        <div class="brand-sub">Manage the full system</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="index.php">Home</a>
      <a class="pill" href="announcements.php">Announcements</a>
      <a class="pill" href="logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <div class="h1">Admin Dashboard ✿</div>
    <p class="muted">Welcome, admin.</p>

    <div class="btnrow">
      <a class="btn" href="admin_stats.php">Admin Stats</a>
      <a class="btn btn-ghost" href="announcements_admin.php">Post Announcement</a>
      <a class="btn btn-ghost" href="pupil_parents/link.php">Link Parents ↔ Pupils</a>
    </div>
  </div>

  <div class="section">
    <div class="card">
      <h3>Core Management</h3>
      <div class="btnrow">
        <a class="btn btn-ghost" href="classes/list.php">Classes</a>
        <a class="btn btn-ghost" href="pupils/list.php">Pupils</a>
        <a class="btn btn-ghost" href="parents/list.php">Parents</a>
        <a class="btn btn-ghost" href="teachers/list.php">Teachers</a>
      </div>
    </div>

    <div class="card">
      <h3>Finance & Library</h3>
      <div class="btnrow">
        <a class="btn btn-ghost" href="dinner_payments/list.php">Dinner Payments</a>
        <a class="btn btn-ghost" href="library/books_list.php">Library Books</a>
        <a class="btn btn-ghost" href="library/loans_list.php">Book Loans</a>
      </div>
    </div>

    <div class="card">
      <h3>Events & Discipline</h3>
      <div class="btnrow">
        <a class="btn btn-ghost" href="clubs/admin_list.php">Clubs</a>
        <a class="btn btn-ghost" href="trips/admin_list.php">Trips</a>
        <a class="btn btn-ghost" href="detentions/add.php">Detentions</a>
        <a class="btn btn-ghost" href="announcements_admin.php">Announcements</a>
      </div>
    </div>
  </div>

  <div class="footer">
    <div>Admin portal</div>
    <div>Manage • Monitor • Improve</div>
  </div>

</div>

</body>
</html>
