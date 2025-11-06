<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

if (!isset($_GET['book_id'])) {
  die("Book ID missing.");
}

$book_id = $_GET['book_id'];
$student_id = $_SESSION['user']['student_id'];


$check = $conn->prepare("SELECT availability FROM books WHERE book_id=?");
$check->bind_param("i", $book_id);
$check->execute();
$result = $check->get_result()->fetch_assoc();

if ($result['availability'] == 'borrowed') {
  echo "<div class='alert alert-danger text-center mt-5'>Book is not available!</div>";
  exit;
}


$stmt = $conn->prepare("INSERT INTO borrowed_books (student_id, book_id, borrow_date) VALUES (?, ?, NOW())");
$stmt->bind_param("si", $student_id, $book_id);
$stmt->execute();


$update = $conn->prepare("UPDATE books SET availability='borrowed' WHERE book_id=?");
$update->bind_param("i", $book_id);
$update->execute();

header("Location: dashboard.php?borrowed=1");
exit;
?>
