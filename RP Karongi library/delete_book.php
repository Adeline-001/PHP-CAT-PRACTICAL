<?php
session_start();
include('../config/db.php');

if (!isset($_GET['id'])) { die("No book ID provided."); }

$book_id = $_GET['id'];

$stmt = $conn->prepare("DELETE FROM books WHERE book_id=?");
$stmt->bind_param("i", $book_id);
$stmt->execute();

header("Location: manage_books.php?deleted=1");
exit;
?>
