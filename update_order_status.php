<?php
session_start();
include 'connect.php';
$conn = connectdb();

// Check if order_id and status are provided
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['order_id']) && isset($_POST['status'])) {
    $order_id = intval($_POST['order_id']);
    $status = trim($_POST['status']);

    // Validate status values to prevent unexpected inputs
    $valid_statuses = ['Pending', 'In Progress', 'Completed', 'Cancelled'];
    if (!in_array($status, $valid_statuses)) {
        echo "<script>alert('Invalid status selected.'); window.history.back();</script>";
        exit();
    }

    // Update the order status
    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
    $stmt->bind_param("si", $status, $order_id);

    if ($stmt->execute()) {
        echo "<script>alert('Order status updated successfully.'); window.location.href='admin_manage_orders.php';</script>";
    } else {
        echo "<script>alert('Failed to update status.'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>alert('Invalid request.'); window.location.href='admin_manage_orders.php';</script>";
}
?>
