<?php
session_start();
include 'db.php';

$error = "";

if (isset($_POST['submit'])) {
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);

  $u = $conn->real_escape_string($username);

  $res = $conn->query("SELECT user_id, username, password_hash, role, linked_id FROM users WHERE username='$u' LIMIT 1");

  if ($res && $res->num_rows === 1) {
    $row = $res->fetch_assoc();

    if (password_verify($password, $row['password_hash'])) {
      $_SESSION['user_id'] = (int)$row['user_id'];
      $_SESSION['username'] = $row['username'];
      $_SESSION['role'] = $row['role'];
      $_SESSION['linked_id'] = (int)$row['linked_id'];

     // based on persons role redirect login accordingly
      if ($row['role'] === 'admin') header("Location: admin_dashboard.php");
      elseif ($row['role'] === 'teacher') header("Location: teacher_dashboard.php");
      elseif ($row['role'] === 'parent') header("Location: parent_dashboard.php");
      else header("Location: pupil_dashboard.php");
      exit();
    } else {
      $error = "Incorrect password. Try again ♡";
    }
  } else {
    $error = "Username not found. Try again ♡";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login • St Alphonsus Primary School</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus Primary School</div>
        <div class="brand-sub">School Portal • Secure Access</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="/school_system_A1/index.php">Home</a>
      <a class="pill" href="/school_system_A1/index.php#contact">Contact</a>
    </div>
  </div>
</div>

<div class="center">
  <div class="login-wrap">

    <div class="login-visual">
      <img src="/school_system_A1/assets/img/hero/slide2.jpg" alt="School aesthetic">
      <div class="text">
        Welcome back ✿
        <small>enter the portal to continue to dashboard</small>
      </div>
    </div>

    <div class="card">
      <div class="h1">Portal Login</div>
      <p class="muted">Use the username and password issued on your first day.</p>

      <?php if ($error): ?>
        <div class="alert bad"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="post" class="form-grid">
        <div>
          <label class="muted" style="font-weight:900;">Username</label>
          <input class="input" type="text" name="username" required placeholder="e.g. arsalanzeno1">
        </div>

        <div>
          <label class="muted" style="font-weight:900;">Password</label>
          <input class="input" type="password" name="password" required placeholder="••••••••">
        </div>

        <button class="btn" type="submit" name="submit">Login</button>
      </form>

      <p class="muted" style="margin-top:12px;">
        If you can’t access your account, contact the IT department.
      </p>
    </div>

  </div>
</div>

</body>
</html>
