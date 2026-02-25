<?php
session_start();
include 'connect.php';
$conn = connectdb();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $cart_id = $_POST['cart_id'];
    $quantity = max(1, intval($_POST['quantity']));
    $user_id = $_SESSION['user_id'] ?? 1;

    $stmt = $conn->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ? AND user_id = ?");
    $stmt->bind_param("iii", $quantity, $cart_id, $user_id);
    $stmt->execute();
    $stmt->close();

    echo "success";
}
?>
