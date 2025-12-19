<?php
session_start();
include 'db.php';

$msg = "";

if (isset($_POST['submit'])) {
  $name  = $conn->real_escape_string($_POST['name']);
  $email = $conn->real_escape_string($_POST['email']);
  $phone = $conn->real_escape_string($_POST['phone']);
  $date  = $conn->real_escape_string($_POST['preferred_date']);
  $time  = $conn->real_escape_string($_POST['preferred_time']);
  $notes = $conn->real_escape_string($_POST['notes']);

  if ($conn->query($sql)) $msg = "Visit request sent 💗 We’ll confirm by email.";
  else $msg = "Error: " . $conn->error;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Book a Visit</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Admissions</div>
        <div class="brand-sub">Book a school visit</div>
      </div>
    </div>
    <div class="nav">
      <a class="pill" href="index.php">Home</a>
      <a class="pill" href="login.php">Login</a>
    </div>
  </div>
</div>

<div class="container">
  <div class="card">
    <h1 class="page-title">Book a Visit 🗓️</h1>
    <p class="muted">Pick a preferred date/time & we’ll confirm availability.</p>

    <?php if ($msg): ?>
      <div class="alert ok" style="margin-top:12px;"><?php echo htmlspecialchars($msg); ?></div>
    <?php endif; ?>

    <form method="post" class="form" style="margin-top:12px;">
      <div class="row">
        <div>
          <label>Your Name</label>
          <input class="input" type="text" name="name" required>
        </div>
        <div>
          <label>Email</label>
          <input class="input" type="email" name="email" required>
        </div>
      </div>

      <div class="row">
        <div>
          <label>Phone (optional)</label>
          <input class="input" type="text" name="phone">
        </div>
        <div>
          <label>Preferred date</label>
          <input class="input" type="date" name="preferred_date" required>
        </div>
      </div>

      <div class="row">
        <div>
          <label>Preferred time</label>
          <input class="input" type="time" name="preferred_time" required>
        </div>
        <div>
          <label>Notes (optional)</label>
          <input class="input" type="text" name="notes" placeholder="e.g. Meet Headteacher">
        </div>
      </div>

      <button class="btn" type="submit" name="submit">Send request</button>
    </form>
  </div>

  <div class="footer">
    <div>Admissions</div><div>Book Visit</div>
  </div>
</div>

</body>
</html>
