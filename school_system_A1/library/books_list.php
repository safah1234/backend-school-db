<?php
include '../db.php';

$sql = "SELECT * FROM library_books ORDER BY title";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Books</title>
    <link rel="stylesheet" href="/school_system_A1/assets/css/theme.css">
</head>
<body>

<div class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <div class="brand-mark"></div>
      <div>
        <div class="brand-title">St Alphonsus • Library</div>
        <div class="brand-sub">Books catalogue</div>
      </div>
    </div>

    <div class="nav">
      <a class="pill" href="../admin_dashboard.php">Dashboard</a>
      <a class="pill" href="loans_list.php">Loans</a>
      <a class="pill" href="../logout.php">Logout</a>
    </div>
  </div>
</div>

<div class="container">

  <div class="card">
    <h1 class="page-title">Library Books</h1>
    <p class="page-sub">Manage titles, copies and catalogue details</p>

    <div class="btnrow">
      <a class="btn" href="add_book.php">Add New Book</a>
      <a class="btn btn-ghost" href="loans_list.php">View Loans</a>
    </div>
  </div>

  <div class="card">
    <table class="table">
      <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>ISBN</th>
        <th>Category</th>
        <th>Copies Total</th>
        <th>Edit</th>
        <th>Delete</th>
      </tr>

      <?php
      if ($result->num_rows > 0) {
          while($row = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>".(int)$row['book_id']."</td>";
              echo "<td>".htmlspecialchars($row['title'])."</td>";
              echo "<td>".htmlspecialchars($row['author'])."</td>";
              echo "<td>".htmlspecialchars($row['isbn'])."</td>";
              echo "<td>".htmlspecialchars($row['category'])."</td>";
              echo "<td>".htmlspecialchars($row['copies_total'])."</td>";

              echo "<td><a class='pill' href='edit_book.php?book_id=".(int)$row['book_id']."'>Edit</a></td>";

              echo "<td>
                      <a class='pill' href='delete_book.php?book_id=".(int)$row['book_id']."'
                         onclick=\"return confirm('Are you sure?');\">
                         Delete
                      </a>
                    </td>";
              echo "</tr>";
          }
      } else {
          echo "<tr><td colspan='8'>No books found</td></tr>";
      }
      ?>
    </table>
  </div>

  <div class="footer">
    <div>Library system</div>
    <div>Catalogue • Inventory</div>
  </div>

</div>

</body>
</html>
