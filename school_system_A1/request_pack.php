<?php
session_start();
include 'db.php';

$msg = "";

if (isset($_POST['submit'])) {
  $name  = $conn->real_escape_string($_POST['Name']);
  $email = $conn->real_escape_string($_POST['Email']);
  $phone = $conn->real_escape_string($_POST['Phone']);
  $notes = $conn->real_escape_string($_POST['Notes']);


  if ($conn->query($sql)) $msg = "Request submitted 💗 We’ll email your pack soon.";
  else $msg = "Error: " . $conn->error;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Request a Pack</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Admissions</div>
        <div class="brand-sub">Request an information pack</div>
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
    <h1 class="page-title">Request a Pack ✉️</h1>
    <p class="muted">Leave your details and we’ll send an admissions pack.</p>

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
          <label>Notes (optional)</label>
          <input class="input" type="text" name="notes" placeholder="Anything specific you want included?">
        </div>
      </div>

      <button class="btn" type="submit" name="submit">Submit request</button>
    </form>
  </div>

  <div class="footer">
    <div>Admissions</div><div>Request Pack</div>
  </div>
</div>

</body>
</html>
