<?php
include('connection.php');

$username = 'Student2';
$email = 'student2@rpkarongi.ac.rw';
$password = password_hash('Student@2025', PASSWORD_DEFAULT); 
$student_id = '24RP06874';
$role = 'student';

$stmt = $conn->prepare("INSERT INTO users (username, email, password, student_id, role) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $username, $email, $password, $student_id, $role);

if ($stmt->execute()) {
    echo "✅ Student2 added successfully!";
} else {
    echo "❌ Error: " . $stmt->error;
}
?>
