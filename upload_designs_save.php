<?php
session_start();
include 'connect.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo '<script>alert("You must be logged in."); window.location = "login.html";</script>';
    exit();
}

$uploaded_by = $_SESSION['user_id']; // Now it correctly uses the user ID

if (isset($_POST['btnupload'])) {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validate all required fields
    if (empty($title) || empty($category) || empty($description) || empty($_FILES['image']['name'])) {
        echo '<script>alert("All fields including image are required."); window.location = "upload_designs.php";</script>';
        exit();
    }

    // Validate image
    $image = $_FILES['image'];
    $imageName = basename($image['name']);
    $targetDir = "uploads/";
    $targetFile = $targetDir . time() . "_" . $imageName;

    if ($image['error'] !== 0) {
        echo '<script>alert("Upload error code: ' . $image['error'] . '"); window.location = "upload_designs.php";</script>';
        exit();
    }

    $validExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    $ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    if (!in_array($ext, $validExtensions)) {
        echo '<script>alert("Only JPG, JPEG, PNG, and GIF formats allowed."); window.location = "upload_designs.php";</script>';
        exit();
    }

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    if (!move_uploaded_file($image['tmp_name'], $targetFile)) {
        echo '<script>alert("Failed to move uploaded file."); window.location = "upload_designs.php";</script>';
        exit();
    }

    $conn = connectdb();
    $stmt = $conn->prepare("INSERT INTO designs (title, category, description, image_path, uploaded_by) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $title, $category, $description, $targetFile, $uploaded_by);

    if ($stmt->execute()) {
        echo '<script>alert("Design uploaded successfully!"); window.location = "upload_designs.php";</script>';
    } else {
        echo '<script>alert("Database error: ' . $stmt->error . '"); window.location = "upload_designs.php";</script>';
    }

    $stmt->close();
    $conn->close();
} else {
    echo '<script>alert("Invalid request."); window.location = "upload_designs.php";</script>';
}
?>
