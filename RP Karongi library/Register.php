<?php
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = trim($_POST['username']);
  $email = trim($_POST['email']);
  $student_id = trim($_POST['student_id']);
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

  $stmt = $conn->prepare("INSERT INTO users(username, email, password, student_id, role) VALUES (?,?,?,?, 'student')");
  $stmt->bind_param("ssss", $username, $email, $password, $student_id);

  if ($stmt->execute()) {
    header("Location: Login.php?registered=1");
  } else {
    echo "<div class='alert alert-danger'>Registration failed.</div>";
  }
}
?>
<?php include('Header.php'); ?>
<div class="container mt-5">
  <h2>Student Registration</h2>
  <form method="POST" class="mt-3 border p-4 rounded bg-light">
    <div class="mb-3"><input type="text" name="username" class="form-control" placeholder="Username" required></div>
    <div class="mb-3"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
    <div class="mb-3"><input type="text" name="student_id" class="form-control" placeholder="Student ID" required></div>
    <div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
    <button class="btn btn-primary w-100">Register</button>
  </form>
</div>
<?php include('footer.php'); ?>
