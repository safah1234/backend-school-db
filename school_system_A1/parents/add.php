<?php
include '../db.php';

if (isset($_POST['submit'])) {
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "INSERT INTO parents (first_name, last_name, email, phone, address)
            VALUES ('$first', '$last', '$email', '$phone', '$address')";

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
  <title>Add Parent</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Admin</div>
        <div class="brand-sub">Add parent • Contact details</div>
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
    <h1 class="page-title">Add New Parent</h1>
    <p class="page-sub">Create a parent record to link with pupils</p>

    <form method="post" action="" class="form" style="margin-top:14px;">

      <div class="row">
        <div>
          <label>First Name</label>
          <input class="input" type="text" name="first_name" required>
        </div>

        <div>
          <label>Last Name</label>
          <input class="input" type="text" name="last_name" required>
        </div>
      </div>

      <div class="row">
        <div>
          <label>Email</label>
          <input class="input" type="email" name="email" placeholder="optional">
        </div>

        <div>
          <label>Phone</label>
          <input class="input" type="text" name="phone" placeholder="optional">
        </div>
      </div>

      <div>
        <label>Address</label>
        <textarea class="input" name="address" rows="3" placeholder="House number, street, postcode"></textarea>
      </div>

      <div class="btnrow" style="margin-top:14px;">
        <button class="btn" type="submit" name="submit">Save Parent</button>
        <a class="btn btn-ghost" href="list.php">Cancel</a>
      </div>

    </form>

    <div class="quote" style="margin-top:14px;">
      Parents can be linked to pupils afterwards via the <strong>Link Parent to Pupil</strong> page.
    </div>
  </div>

  <div class="footer">
    <div>Parents module</div>
    <div>Admin access</div>
  </div>

</div>

</body>
</html>
