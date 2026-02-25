<?php
// One-time script to add admin
include 'connect.php';
$conn = connectdb();

$name = 'Justin';
$email = 'fernandesjustin940@gmail.com';
$password = password_hash('Justin@04', PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO admin (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $password);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    echo "✅ Admin created successfully!";
} else {
    echo "⚠️ Admin creation failed. Email might already exist.";
}

$stmt->close();
$conn->close();
?>
