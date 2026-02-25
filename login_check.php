<?php
session_start();
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $mysqli = connectdb();

    $stmt = $mysqli->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            // Set session
            // Corrected session set after successful login
$_SESSION['users'] = [
    'name' => $user['name'],
    'email' => $user['email']
];
$_SESSION['user_id'] = $user['user_id']; // <-- add this line




			echo '<script>alert("Logged in successfully!");window.location="customer_dashboard.php";</script>';
            
            exit();
        } else {
            echo '<script>alert("Invalid password."); window.location="login.html";</script>';
        }
    } else {
        echo '<script>alert("No account found with that email."); window.location="login.html";</script>';
    }

    $stmt->close();
    $mysqli->close();
}
?>
