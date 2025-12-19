<?php
include '../db.php';

// Get books
$bookSql = "SELECT book_id, title FROM library_books ORDER BY title";
$bookResult = $conn->query($bookSql);

// Get the studentss
$pupilSql = "SELECT pupil_id, first_name, last_name FROM pupils ORDER BY last_name";
$pupilResult = $conn->query($pupilSql);

if (isset($_POST['submit'])) {
    $book_id   = $_POST['book_id'];
    $pupil_id  = $_POST['pupil_id'];
    $loan_date = $_POST['loan_date'];
    $due_date  = $_POST['due_date'];
    $notes     = $_POST['notes'];

    $sql = "INSERT INTO book_loans (book_id, pupil_id, loan_date, due_date, notes)
            VALUES ('$book_id', '$pupil_id', '$loan_date', '$due_date', '$notes')";

    if ($conn->query($sql) === TRUE) {
        header("Location: loans_list.php");
        exit();
    } else {
        echo "ERROR: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Loan a Book</title>
    <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Library</div>
        <div class="brand-sub">Create a new book loan</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="../admin_dashboard.php">Dashboard</a>
      <a class="pill" href="books_list.php">Books</a>
      <a class="pill" href="loans_list.php">Loans</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Loan a Book</h1>
    <p class="page-sub">Select a book, select a pupil, set loan and/or due date</p>
  </div>

  <div class="card">
    <form method="post" action="" class="form">

      <div class="row">
        <div>
          <label>Book</label>
          <select name="book_id" required>
            <option value="">— Select Book —</option>
            <?php
            if ($bookResult->num_rows > 0) {
                while ($b = $bookResult->fetch_assoc()) {
                    echo "<option value='".(int)$b['book_id']."'>".htmlspecialchars($b['title'])."</option>";
                }
            }
            ?>
          </select>
        </div>

        <div>
          <label>Pupil</label>
          <select name="pupil_id" required>
            <option value="">— Select Pupil —</option>
            <?php
            if ($pupilResult->num_rows > 0) {
                while ($p = $pupilResult->fetch_assoc()) {
                    echo "<option value='".(int)$p['pupil_id']."'>".htmlspecialchars($p['first_name']." ".$p['last_name'])."</option>";
                }
            }
            ?>
          </select>
        </div>
      </div>

      <div class="row">
        <div>
          <label>Loan Date</label>
          <input class="input" type="date" name="loan_date" required>
        </div>

        <div>
          <label>Due Date</label>
          <input class="input" type="date" name="due_date" required>
        </div>
      </div>

      <div>
        <label>Notes</label>
        <textarea name="notes" placeholder="Optional notes (e.g. condition, special instructions)"></textarea>
      </div>

      <div class="flex">
        <button class="btn" type="submit" name="submit">Create Loan</button>
        <a class="btn btn-ghost" href="loans_list.php">Back to Loans</a>
      </div>

    </form>
  </div>

  <div class="footer">
    <div>Library system</div>
    <div>Create • Track • Return</div>
  </div>

</div>

</body>
</html>
