<?php
include('connection.php');


function addUser($conn, $username, $email, $password, $student_id, $role) {
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username, email, password, student_id, role) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $username, $email, $hashed, $student_id, $role);

    if ($stmt->execute()) {
        echo "<p style='color:green'>User $username added successfully!</p>";
    } else {
        echo "<p style='color:red'>Error adding $username: " . $stmt->error . "</p>";
    }
}


addUser($conn, 'admin', 'admin@rpkarongi.ac.rw', 'admin123', 'RP001', 'admin');
addUser($conn, 'student1', 'student1@rpkarongi.ac.rw', 'student123', 'ST001', 'student');
?>
