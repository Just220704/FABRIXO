<?php
session_start();
include 'connect.php';
$conn = connectdb();

if (!isset($_SESSION['users'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$design_id = $_GET['design_id'] ?? 0;

// Fetch design details
$design_stmt = $conn->prepare("SELECT * FROM designs WHERE design_id = ?");
$design_stmt->bind_param("i", $design_id);
$design_stmt->execute();
$design_result = $design_stmt->get_result();
$design = $design_result->fetch_assoc();

// Fetch quantity from cart
$cart_stmt = $conn->prepare("SELECT quantity FROM cart WHERE user_id = ? AND design_id = ? AND status = 'active'");
$cart_stmt->bind_param("ii", $user_id, $design_id);
$cart_stmt->execute();
$cart_result = $cart_stmt->get_result();
$cart = $cart_result->fetch_assoc();
$quantity = $cart['quantity'] ?? 1;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address']);
    $contact = trim($_POST['contact']);
    $notes = trim($_POST['notes']);

    $stmt = $conn->prepare("INSERT INTO orders (user_id, design_id, quantity, address, contact_number, notes) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("iiisss", $user_id, $design_id, $quantity, $address, $contact, $notes);

    if ($stmt->execute()) {
        // Update cart status
        $conn->query("UPDATE cart SET status='ordered' WHERE user_id=$user_id AND design_id=$design_id");

        echo "<script>alert('Order placed successfully!'); window.location.href='customer_dashboard.php';</script>";
        exit();
    } else {
        echo "<script>alert('Order failed. Try again.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FABRIXO</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
	<link href="img/favicon.ico" rel="icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Roboto:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="lib/animate/animate.min.css">
    <link rel="stylesheet" href="lib/owlcarousel/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
	<style>
    textarea.form-control, input.form-control {
        background-color: #fffef7;
        border-color: #ffe08a;
    }
    .form-label {
        font-weight: 500;
        color: #444;
    }
    .btn-primary {
        background: linear-gradient(to right, #f4b100, #ffd000);
        border: none;
        font-weight: 600;
    }
    .btn-primary:hover {
        background: linear-gradient(to right, #e6a500, #fcd200);
    }
</style>
	
</head>
<body class="bg-light">

<!-- Topbar Start -->
<div class="container-fluid bg-primary text-white d-none d-lg-flex">
    <div class="container py-3">
        <div class="d-flex align-items-center">
            <h2 class="text-white fw-bold m-0">FABRIXO</h2>
            <div class="ms-auto d-flex align-items-center">
                <small class="ms-4"><i class="fa fa-map-marker-alt me-2"></i>384 churchwada kadra, Karwar, India</small>
                <small class="ms-4"><i class="fa fa-envelope me-2"></i>fabrixo@example.com</small>
                <small class="ms-4"><i class="fa fa-phone-alt me-2"></i>+91 9449375272</small>
            </div>
        </div>
    </div>
</div>
<!-- Topbar End -->

<!-- Navbar Start -->
<div class="container-fluid bg-white sticky-top wow fadeIn" data-wow-delay="0.1s">
    <div class="container">
        <nav class="navbar navbar-expand-lg bg-white navbar-light p-lg-0">
            <a href="index.html" class="navbar-brand d-lg-none">
                <h1 class="fw-bold m-0">FABRIXO</h1>
            </a>
            <button type="button" class="navbar-toggler me-0" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav">
                    <a href="customer_dashboard.php" class="nav-item nav-link">Dashboard</a>
                    <a href="browse_designs.php" class="nav-item nav-link">Browse designs</a>
                    <a href="upload_designs.php" class="nav-item nav-link">Upload designs</a>
                    <a href="view_cart.php" class="nav-item nav-link active">Cart</a>
					<a href="view_orders.php" class="nav-item nav-link ">View Orders</a>
                    <a href="cus_feedback.html" class="nav-item nav-link">Contact</a>
					<a href="profile.php" class="nav-item nav-link">My Profile</a>
                </div>
            </div>
        </nav>
    </div>
</div>
<!-- Navbar End -->


<div class="container py-5">
    <h2 class="text-center mb-4 fw-bold text-primary">Place Your Order</h2>

    <div class="card shadow-sm mb-4 border-0">
        <div class="row g-0 align-items-center">
            <div class="col-md-4 text-center p-3">
                <img src="<?= $design['image_path']; ?>" class="img-fluid rounded shadow-sm" style="max-height: 200px; object-fit: cover;" alt="Design Image">
            </div>
            <div class="col-md-8">
                <div class="card-body">
                    <h5 class="card-title text-dark"><?= htmlspecialchars($design['title']); ?></h5>
                    <p class="card-text"><strong>Category:</strong> <?= htmlspecialchars($design['category']); ?></p>
                    <p class="card-text"><strong>Quantity:</strong> <?= htmlspecialchars($quantity); ?></p>
                </div>
            </div>
        </div>
    </div>

    <form method="POST" class="card p-4 shadow border-0">
        <h4 class="mb-3 text-dark fw-semibold">Delivery Details</h4>
        <div class="mb-3">
            <label for="address" class="form-label">Delivery Address</label>
            <textarea class="form-control" id="address" name="address" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label for="contact" class="form-label">Contact Number</label>
            <input type="tel" class="form-control" id="contact" name="contact" required>
        </div>
        <div class="mb-3">
            <label for="notes" class="form-label">Additional Notes (optional)</label>
            <textarea class="form-control" id="notes" name="notes" rows="2"></textarea>
        </div>
        <div class="d-flex justify-content-end gap-2">
            <a href="view_cart.php" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Confirm Order</button>
        </div>
    </form>
</div>

</body>

</html>
