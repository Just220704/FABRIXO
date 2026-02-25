<?php
session_start();
include 'connect.php';
$conn = connectdb();

if (!isset($_SESSION['users'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['users']['user_id'] ?? ($_SESSION['user_id'] ?? 0);

if ($user_id == 0) {
    echo "<script>alert('Invalid session. Please log in again.'); window.location.href='login.php';</script>";
    exit();
}

// Fetch all orders for the user
$sql = "SELECT o.*, d.title, d.category, d.image_path 
        FROM orders o 
        JOIN designs d ON o.design_id = d.design_id 
        WHERE o.user_id = ? 
        ORDER BY o.order_id DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FABRIXO - My Orders</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link href="img/favicon.ico" rel="icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Roboto:wght@700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="lib/animate/animate.min.css">
    <link rel="stylesheet" href="lib/owlcarousel/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="css/style.css">

    <style>
        body {
            background-color: #f7f9fb;
            font-family: 'Poppins', sans-serif;
        }

        .order-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .order-img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 8px;
        }

        .order-info p {
            margin: 5px 0;
        }

        .order-header {
            background-color: #0d6efd;
            color: white;
            padding: 10px 20px;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            font-weight: 600;
        }

        .badge-status {
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .order-img {
                height: 150px;
            }
        }
    </style>
</head>
<body>

<!-- Topbar Start -->
<div class="container-fluid bg-primary text-white d-none d-lg-flex">
    <div class="container py-3">
        <div class="d-flex align-items-center">
            <h2 class="text-white fw-bold m-0">FABRIXO</h2>
            <div class="ms-auto d-flex align-items-center">
                <small class="ms-4"><i class="fa fa-map-marker-alt me-2"></i>384 Churchwada Kadra, Karwar, India</small>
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
                    <a href="browse_designs.php" class="nav-item nav-link">Browse Designs</a>
                    <a href="upload_designs.php" class="nav-item nav-link">Upload Designs</a>
                    <a href="view_cart.php" class="nav-item nav-link">Cart</a>
                    <a href="view_orders.php" class="nav-item nav-link active">View Orders</a>
                    <a href="cus_feedback.html" class="nav-item nav-link">Contact</a>
                    <a href="profile.php" class="nav-item nav-link">My Profile</a>
                </div>
            </div>
        </nav>
    </div>
</div>
<!-- Navbar End -->

<!-- Orders -->
<div class="container py-5">
    <h2 class="text-center mb-4">My Orders</h2>

    <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="card order-card">
                <div class="order-header bg-primary">Order #<?= $row['order_id']; ?></div>
                <div class="row g-0 p-3">
                    <div class="col-md-4">
                        <img src="<?= htmlspecialchars($row['image_path']); ?>" alt="Design" class="order-img">
                    </div>
                    <div class="col-md-8 order-info ps-md-4 pt-3 pt-md-0">
                        <h5><?= htmlspecialchars($row['title']); ?></h5>
                        <p><strong>Category:</strong> <?= htmlspecialchars($row['category']); ?></p>
                        <p><strong>Quantity:</strong> <?= $row['quantity']; ?></p>
                        <p><strong>Address:</strong> <?= htmlspecialchars($row['address']); ?></p>
                        <p><strong>Contact:</strong> <?= htmlspecialchars($row['contact_number']); ?></p>
                        <?php if (!empty($row['notes'])): ?>
                            <p><strong>Notes:</strong> <?= htmlspecialchars($row['notes']); ?></p>
                        <?php endif; ?>
                        <p><strong>Order Date:</strong> <?= date("d M Y, h:i A", strtotime($row['created_at'] ?? $row['order_date'] ?? 'now')); ?></p>
                        <p><strong>Status:</strong>
                            <?php
                            $status = $row['status'];
                            if ($status == "Completed") {
                                echo '<span class="badge bg-success badge-status">Completed</span>';
                            } elseif ($status == "In Progress") {
                                echo '<span class="badge bg-warning text-dark badge-status">In Progress</span>';
                            } elseif ($status == "Cancelled") {
                                echo '<span class="badge bg-danger badge-status">Cancelled</span>';
                            } else {
                                echo '<span class="badge bg-secondary badge-status">Pending</span>';
                            }
                            ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <div class="alert alert-info text-center">You have not placed any orders yet.</div>
    <?php endif; ?>

</div>

</body>
</html>
