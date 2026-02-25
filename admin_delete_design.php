<?php
session_start();
include 'connect.php';

// Ensure admin is logged in
if (!isset($_SESSION['admin'])) {
    echo '<script>alert("Unauthorized access."); window.location = "admin_login.php";</script>';
    exit();
}

// Check if design_id is provided
if (!isset($_GET['design_id'])) {
    echo '<script>alert("Invalid request. No design selected."); window.location = "admin_manage_design.php";</script>';
    exit();
}

$design_id = intval($_GET['design_id']);

$conn = connectdb();

// First, fetch the image path to delete the file
$stmt = $conn->prepare("SELECT image_path FROM designs WHERE design_id = ?");
$stmt->bind_param("i", $design_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $design = $result->fetch_assoc();
    $imagePath = $design['image_path'];

    // Delete the record from the database
    $deleteStmt = $conn->prepare("DELETE FROM designs WHERE design_id = ?");
    $deleteStmt->bind_param("i", $design_id);
    if ($deleteStmt->execute()) {
        // Delete the file if it exists
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        echo '<script>alert("Design deleted successfully."); window.location = "admin_manage_design.php";</script>';
    } else {
        echo '<script>alert("Failed to delete design from database."); window.location = "admin_manage_design.php";</script>';
    }

    $deleteStmt->close();
} else {
    echo '<script>alert("Design not found."); window.location = "admin_manage_design.php";</script>';
}

$stmt->close();
$conn->close();
?>
