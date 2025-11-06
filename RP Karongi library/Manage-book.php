<?php
session_start();
include('../config/db.php');
include('../includes/header.php');


if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin') {
  echo "<div class='alert alert-danger'>Access denied. Admins only.</div>";
  include('../includes/footer.php');
  exit;
}

$result = $conn->query("SELECT * FROM books ORDER BY book_id DESC");
?>
<div class="container mt-5">
  <h2>Manage Books</h2>
  <a href="add_book.php" class="btn btn-success mb-3">+ Add Book</a>
  <table class="table table-striped table-bordered">
    <thead class="table-primary">
      <tr>
        <th>ID</th><th>Title</th><th>Author</th><th>Category</th><th>Status</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($book = $result->fetch_assoc()) { ?>
        <tr>
          <td><?= $book['book_id']; ?></td>
          <td><?= htmlspecialchars($book['title']); ?></td>
          <td><?= htmlspecialchars($book['author']); ?></td>
          <td><?= htmlspecialchars($book['category']); ?></td>
          <td><?= $book['availability']; ?></td>
          <td>
            <a href="edit_book.php?id=<?= $book['book_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="delete_book.php?id=<?= $book['book_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this book?');">Delete</a>
          </td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
<?php include('../includes/footer.php'); ?>
