<?php
session_start();
include('connection.php');
include('Header.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $title = trim($_POST['title']);
  $author = trim($_POST['author']);
  $category = trim($_POST['category']);

  $stmt = $conn->prepare("INSERT INTO books (title, author, category, availability) VALUES (?, ?, ?, 'available')");
  $stmt->bind_param("sss", $title, $author, $category);
  if ($stmt->execute()) {
    header("Location: manage_books.php?added=1");
  } else {
    echo "<div class='alert alert-danger'>Failed to add book.</div>";
  }
}
?>

<div class="container mt-5">
  <h2>Add Book</h2>
  <form method="POST" class="border p-4 bg-light rounded">
    <div class="mb-3">
      <label>Book Title</label>
      <input type="text" name="title" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Author</label>
      <input type="text" name="author" class="form-control" required>
    </div>
    <div class="mb-3">
      <label>Category</label>
      <input type="text" name="category" class="form-control" required>
    </div>
    <button class="btn btn-primary w-100">Save</button>
  </form>
</div>
<?php include('footer.php'); ?>
