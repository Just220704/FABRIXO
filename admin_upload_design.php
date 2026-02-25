<?php
session_start();
include 'connect.php';

$conn = connectdb();

if (isset($_POST['btnupload'])) {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);
    $image = $_FILES['image'];
    $uploaded_by = 0; // 0 for admin

    if (empty($title) || empty($category) || empty($description) || empty($image['name'])) {
        echo '<script>alert("All fields are required."); window.location="admin_manage_designs.php";</script>';
        exit();
    }

    $imageName = basename($image['name']);
    $targetDir = "uploads/";
    $targetFile = $targetDir . time() . "_" . $imageName;

    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $ext = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));
    $validExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($ext, $validExtensions)) {
        echo '<script>alert("Only JPG, PNG, and GIF files allowed."); window.location="admin_manage_designs.php";</script>';
        exit();
    }

    if (!move_uploaded_file($image['tmp_name'], $targetFile)) {
        echo '<script>alert("Failed to upload image."); window.location="admin_manage_designs.php";</script>';
        exit();
    }

    $stmt = $conn->prepare("INSERT INTO designs (title, category, description, image_path, uploaded_by) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $title, $category, $description, $targetFile, $uploaded_by);

    if ($stmt->execute()) {
        echo '<script>alert("Design uploaded successfully!"); window.location="admin_manage_designs.php";</script>';
    } else {
        echo '<script>alert("Database error: ' . $stmt->error . '"); window.location="admin_manage_designs.php";</script>';
    }

    $stmt->close();
    $conn->close();
}
?>
