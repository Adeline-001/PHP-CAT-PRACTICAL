<?php
session_start();
include('connection.php');
include('Header.php');

if (!isset($_SESSION['user'])) {
  header("Location: Login.php");
  exit;
}

$student_id = $_SESSION['user']['student_id'];
$query = $conn->prepare("SELECT b.title, bb.borrow_date, bb.return_date 
                         FROM borrowed_books bb
                         JOIN books b ON bb.book_id = b.book_id
                         WHERE bb.student_id=?");
$query->bind_param("s", $student_id);
$query->execute();
$result = $query->get_result();
?>
<div class="container mt-5">
  <h2>Welcome, <?= $_SESSION['user']['username']; ?></h2>
  <a href="books.php" class="btn btn-primary mb-3">View Books</a>
  <a href="logout.php" class="btn btn-danger mb-3">Logout</a>
  <h4>Your Borrowed Books</h4>
  <table class="table table-bordered">
    <thead><tr><th>Title</th><th>Borrow Date</th><th>Return Date</th></tr></thead>
    <tbody>
      <?php while($row = $result->fetch_assoc()){ ?>
      <tr>
        <td><?= $row['title']; ?></td>
        <td><?= $row['borrow_date']; ?></td>
        <td><?= $row['return_date'] ?? 'Not Returned'; ?></td>
      </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
<?php include('footer.php'); ?>
