<?php
include('connection.php');
include('Header.php');
session_start();
$result = $conn->query("SELECT * FROM books WHERE availability='available'");
?>
<div class="container mt-5">
  <h2>Available Books</h2>
  <table class="table table-striped table-bordered">
    <thead class="table-primary">
      <tr><th>Title</th><th>Author</th><th>Category</th><th>Action</th></tr>
    </thead>
    <tbody>
      <?php while ($book = $result->fetch_assoc()) { ?>
      <tr>
        <td><?= htmlspecialchars($book['title']); ?></td>
        <td><?= htmlspecialchars($book['author']); ?></td>
        <td><?= htmlspecialchars($book['category']); ?></td>
        <td>
          <?php if (isset($_SESSION['user'])) { ?>
            <a href="borrow.php?book_id=<?= $book['book_id']; ?>" class="btn btn-success btn-sm">Borrow</a>
          <?php } else { ?>
            <a href="Login.php" class="btn btn-secondary btn-sm">Login to Borrow</a>
          <?php } ?>
        </td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
<?php include('footer.php'); ?>
