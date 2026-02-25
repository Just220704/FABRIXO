<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['admin']['admin_id'])) {
    echo "<script>alert('Unauthorized access'); window.location.href='admin_login.php';</script>";
    exit();
}

$conn = connectdb();

// Use reserved user_id = 9999 for admin uploads
$adminUploaderId = 9999;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['btnupload'])) {
    $title = trim($_POST['title']);
    $category = trim($_POST['category']);
    $description = trim($_POST['description']);

    // Handle image upload
    $image = $_FILES['image'];
    $image_name = time() . '_' . basename($image['name']);
    $target_dir = "uploads/";
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($image['tmp_name'], $target_file)) {
        $stmt = $conn->prepare("INSERT INTO designs (title, category, description, image_path, uploaded_by) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $title, $category, $description, $target_file, $adminUploaderId);

        if ($stmt->execute()) {
            echo "<script>alert('Design uploaded successfully by admin'); window.location.href='admin_manage_designs.php';</script>";
        } else {
            echo "<script>alert('Database error: Unable to upload'); window.location.href='admin_manage_designs.php';</script>";
        }

        $stmt->close();
    } else {
        echo "<script>alert('Image upload failed'); window.location.href='admin_manage_designs.php';</script>";
    }

    $conn->close();
} else {
    echo "<script>alert('Invalid request'); window.location.href='admin_manage_designs.php';</script>";
}
?>
