<?php
session_start();
include 'connect.php';
$conn = connectdb();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['design_id'])) {
    $user_id = $_SESSION['user_id'] ?? 1; // Replace with actual session logic
    $design_id = intval($_POST['design_id']);

    // Check if item is already in cart
    $check = $conn->prepare("SELECT cart_id FROM cart WHERE user_id = ? AND design_id = ? AND status = 'active'");
    $check->bind_param("ii", $user_id, $design_id);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        // Item already in cart, increment quantity
        $update = $conn->prepare("UPDATE cart SET quantity = quantity + 1 WHERE user_id = ? AND design_id = ?");
        $update->bind_param("ii", $user_id, $design_id);
        $update->execute();
    } else {
        // Add new item to cart
        $insert = $conn->prepare("INSERT INTO cart (user_id, design_id, quantity, status) VALUES (?, ?, 1, 'active')");
        $insert->bind_param("ii", $user_id, $design_id);
        $insert->execute();
    }

    header("Location: browse_designs.php?added=1");
    exit;
} else {
    echo "Invalid request.";
}
?>
