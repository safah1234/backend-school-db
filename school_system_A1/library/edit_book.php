<?php
include '../db.php';

$book_id = $_GET['book_id'];

if (isset($_POST['update'])) {
    $title   = $_POST['title'];
    $author  = $_POST['author'];
    $isbn    = $_POST['isbn'];
    $category = $_POST['category'];
    $copies_total = $_POST['copies_total'];

    $sql = "UPDATE library_books SET
                title='$title',
                author='$author',
                isbn='$isbn',
                category='$category',
                copies_total='$copies_total'
            WHERE book_id=$book_id";

    if ($conn->query($sql) === TRUE) {
        header("Location: books_list.php");
        exit();
    } else {
        echo "ERROR: " . $conn->error;
    }
}

$sql = "SELECT * FROM library_books WHERE book_id=$book_id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>


<!DOCTYPE html>
<html>
<head>
    <title>Edit Book</title>
</head>
<body>

<h1>Edit Book</h1>

<form method="post" action="">
    <label>Title:</label>
    <input type="text" name="title" value="<?php echo $row['title']; ?>" required><br><br>

    <label>Author:</label>
    <input type="text" name="author" value="<?php echo $row['author']; ?>" required><br><br>

    <label>ISBN:</label>
    <input type="text" name="isbn" value="<?php echo $row['isbn']; ?>"><br><br>

    <label>Category:</label>
    <input type="text" name="category" value="<?php echo $row['category']; ?>"><br><br>

    <label>Copies Total:</label>
    <input type="number" name="copies_total" min="0" value="<?php echo $row['copies_total']; ?>"><br><br>

    <button type="submit" name="update">Update Book</button>
</form>

<br>
<a href="books_list.php">Back to Books</a>

</body>
</html>
