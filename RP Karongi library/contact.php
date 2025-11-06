<?php
include('connection.php');
include('Header.php');

$success = "";
$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $name = trim($_POST['name']);
  $email = trim($_POST['email']);
  $message = trim($_POST['message']);

  if (empty($name) || empty($email) || empty($message)) {
    $error = "Please fill in all fields.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Please enter a valid email address.";
  } else {
    $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $message);

    if ($stmt->execute()) {
      $success = "Your message has been sent successfully! ✅";
    } else {
      $error = "Failed to send message. Try again.";
    }
  }
}
?>

<div class="container mt-5 mb-5">
  <h2 class="text-center mb-4">📩 Contact Us</h2>
  <p class="text-center text-muted">Got a question or feedback? Send us a message below.</p>

  <div class="row justify-content-center mt-4">
    <div class="col-md-8">
      <?php if (!empty($error)) { ?>
        <div class="alert alert-danger"><?= $error ?></div>
      <?php } elseif (!empty($success)) { ?>
        <div class="alert alert-success"><?= $success ?></div>
      <?php } ?>

      <form method="POST" class="bg-white p-4 rounded shadow-sm">
        <div class="mb-3">
          <label for="name" class="form-label">Full Name</label>
          <input type="text" name="name" class="form-control" id="name" placeholder="Enter your name" required>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email" required>
        </div>

        <div class="mb-3">
          <label for="message" class="form-label">Message</label>
          <textarea name="message" class="form-control" id="message" rows="5" placeholder="Write your message here..." required></textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100">Send Message</button>
      </form>
    </div>
  </div>
</div>

<?php include('footer.php'); ?>
