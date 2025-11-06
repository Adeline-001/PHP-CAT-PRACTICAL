<?php
include('connection.php');
include('Header.php');

$result = $conn->query("SELECT * FROM contact_messages ORDER BY sent_at DESC");
?>

<div class="container mt-5">
  <h3>📨 Contact Messages</h3>
  <table class="table table-bordered mt-3">
    <thead class="table-primary">
      <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Message</th>
        <th>Sent At</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['name']); ?></td>
          <td><?= htmlspecialchars($row['email']); ?></td>
          <td><?= htmlspecialchars($row['message']); ?></td>
          <td><?= $row['sent_at']; ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>

<?php include('footer.php'); ?>
