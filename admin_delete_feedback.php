<?php
include 'connect.php';
$conn = connectdb();

if (isset($_GET['feedback_id']) && is_numeric($_GET['feedback_id'])) {
    $id = $_GET['feedback_id'];

    $stmt = $conn->prepare("DELETE FROM feedback WHERE feedback_id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        echo "<script>alert('Feedback deleted successfully.'); window.location='admin_view_feedback.php';</script>";
    } else {
        echo "<script>alert('Failed to delete.'); window.location='admin_view_feedback.php';</script>";
    }
    $stmt->close();
} else {
    echo "<script>alert('Invalid request.'); window.location='admin_view_feedback.php';</script>";
}
$conn->close();
?>
