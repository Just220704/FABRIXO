<?php
session_start();
include 'connect.php';

$conn = connectdb();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $admin = $result->fetch_assoc();

        if (password_verify($password, $admin['password'])) {
            // ✅ Set session AFTER verifying password
            $_SESSION['admin'] = [
                'admin_id' => $admin['admin_id'],
                'name' => $admin['name'],
                'email' => $admin['email']
            ];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            echo "<script>alert('Incorrect password!'); window.location='admin_login.php';</script>";
        }
    } else {
        echo "<script>alert('No admin found with that email!'); window.location='admin_login.php';</script>";
    }
}
?>
