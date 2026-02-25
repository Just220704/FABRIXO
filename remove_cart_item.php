<?php
session_start();
include 'connect.php';
$conn = connectdb();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

// Check if cart ID is passed
if (isset($_GET['id'])) {
    $cartId = (int)$_GET['id'];

    // Delete or mark the item as removed
    $sql = "DELETE FROM cart WHERE cart_id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $cartId, $_SESSION['user_id']);

    if ($stmt->execute()) {
        echo '<script>alert("Item removed from cart."); window.location.href = "view_cart.php";</script>';
    } else {
        echo '<script>alert("Failed to remove item."); window.location.href = "view_cart.php";</script>';
    }

    $stmt->close();
} else {
    echo '<script>alert("Invalid request."); window.location.href = "view_cart.php";</script>';
}

$conn->close();
?>
