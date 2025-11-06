<?php
session_start();
include('../config/db.php');
include('../includes/header.php');

if (!isset($_GET['id'])) { die("Book ID not provided."); }
$book_id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $title = $_POST['title'];
  $author = $_POST['author'];
  $category = $_POST['category'];
  $availability = $_POST['availability'];

  $stmt = $conn->prepare("UPDATE books SET title=?, author=?, category=?, availability=? WHERE book_id=?");
  $stmt->bind_param("ssssi", $title, $author, $category, $availability, $book_id);
  if ($stmt->execute()) {
    header("Location: manage_books.php?updated=1");
  } else {
    echo "<div class='alert alert-danger'>Update failed.</div>";
  }
}

$stmt = $conn->prepare("SELECT * FROM books WHERE book_id=?");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
?>

<div class="container mt-5">
  <h2>Edit Book</h2>
  <form method="POST" class="border p-4 bg-light rounded">
    <div class="mb-3">
      <label>Title</label>
      <input type="text" name="title" value="<?= htmlspecialchars($book['title']); ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Author</label>
      <input type="text" name="author" value="<?= htmlspecialchars($book['author']); ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Category</label>
      <input type="text" name="category" value="<?= htmlspecialchars($book['category']); ?>" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Availability</label>
      <select name="availability" class="form-select">
        <option value="available" <?= $book['availability'] == 'available' ? 'selected' : ''; ?>>Available</option>
        <option value="borrowed" <?= $book['availability'] == 'borrowed' ? 'selected' : ''; ?>>Borrowed</option>
      </select>
    </div>
    <button class="btn btn-success w-100">Update</button>
  </form>
</div>
<?php include('../includes/footer.php'); ?>
