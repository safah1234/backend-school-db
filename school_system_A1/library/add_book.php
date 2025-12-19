<?php
include '../db.php';

if (isset($_POST['submit'])) {
    $title   = $_POST['title'];
    $author  = $_POST['author'];
    $isbn    = $_POST['isbn'];
    $category = $_POST['category'];
    $copies_total = $_POST['copies_total'];

    $sql = "INSERT INTO library_books (title, author, isbn, category, copies_total)
            VALUES ('$title', '$author', '$isbn', '$category', '$copies_total')";

    if ($conn->query($sql) === TRUE) {
        header("Location: books_list.php");
        exit();
    } else {
        echo "ERROR: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Book</title>
  <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Library</div>
        <div class="brand-sub">Add a new book</div>
      </div>
    </div>
    <div class="nav">
      <a class="pill" href="../admin_dashboard.php">Dashboard</a>
      <a class="pill" href="books_list.php">Books</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">
  <div class="card">
    <h1 class="page-title">Add Book 📚</h1>

    <form method="post" class="form" style="margin-top:12px;">
      <div class="row">
        <div>
          <label>Title</label>
          <input class="input" name="title" required>
        </div>
        <div>
          <label>Author</label>
          <input class="input" name="author" required>
        </div>
      </div>

      <div class="row">
        <div>
          <label>ISBN</label>
          <input class="input" name="isbn">
        </div>
        <div>
          <label>Category</label>
          <input class="input" name="category">
        </div>
      </div>

      <div>
        <label>Copies total</label>
        <input class="input" type="number" min="1" name="copies_total" value="1" required>
      </div>

      <div class="btnrow" style="margin-top:12px;">
        <button class="btn" type="submit" name="submit">Save</button>
        <a class="btn btn-ghost" href="books_list.php">Back</a>
      </div>
    </form>
  </div>
</div>

</body>
</html>
