<?php
session_start();
include 'connect.php';
$conn = connectdb();

if (!isset($_SESSION['users'])) {
    // Optional redirect
    // header("Location: login.php");
    // exit();
}

$user = $_SESSION['users'];
$user_id = $_SESSION['user_id'] ?? 1;

// Get cart items
$sql = "SELECT c.cart_id, c.design_id, c.quantity, d.title, d.image_path, d.category
        FROM cart c
        JOIN designs d ON c.design_id = d.design_id
        WHERE c.user_id = ? AND c.status = 'active'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FABRIXO</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="img/favicon.ico" rel="icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Roboto:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="lib/animate/animate.min.css">
    <link rel="stylesheet" href="lib/owlcarousel/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">

    <style>
        .card {
            border: none;
            border-radius: 10px;
            transition: transform 0.2s ease-in-out;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .dashboard-header { margin-top: 60px; }
        body { font-family: 'Poppins', sans-serif; background: #f8f9fa; }
        .cart-container { max-width: 1140px; margin: 40px auto; padding: 0 15px; }
        .cart-card {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            transition: transform 0.3s ease;
        }
        .cart-card:hover { transform: translateY(-5px); }
        .cart-image {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }
        .cart-body {
            flex-grow: 1;
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .quantity-group {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        .quantity-group input[type=number] {
            width: 60px;
            text-align: center;
            -moz-appearance: textfield;
        }
        .quantity-group input::-webkit-outer-spin-button,
        .quantity-group input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
        .quantity-btn {
            padding: 4px 10px;
            background-color: #e0e0e0;
            border: none;
            font-weight: bold;
            font-size: 16px;
            cursor: pointer;
            margin: 0 5px;
            border-radius: 4px;
        }
        .btn-warning {
            background-color: #ffc107;
            border: none;
            padding: 5px 12px;
            color: white;
            border-radius: 4px;
        }
        .btn-warning:hover { background-color: #e0a800; }
        .btn-danger { padding: 5px 12px; border-radius: 4px; }

        @media (max-width: 768px) {
            .quantity-group { flex-wrap: wrap; }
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
					<a href="view_orders.php" class="nav-item nav-link">View Orders</a>
                    <a href="cus_feedback.html" class="nav-item nav-link">Contact</a>
					<a href="profile.php" class="nav-item nav-link">My Profile</a>
                </div>
            </div>
        </nav>
    </div>
</div>
<!-- Navbar End -->

<div class="container cart-container">
    <h2 class="text-center mb-4">Your Cart</h2>
    <div class="row">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-4 mb-4 d-flex">
                    <div class="cart-card w-100">
                        <img src="<?= $row['image_path']; ?>" alt="Design Image" class="cart-image">
                        <div class="cart-body">
                            <h5><?= $row['title']; ?></h5>
                            <p><strong>Category:</strong> <?= $row['category']; ?></p>

                            <form method="POST" class="d-flex align-items-center justify-content-between flex-wrap">
                                <div class="quantity-group">
                                    <button type="button" class="quantity-btn minus" data-id="<?= $row['cart_id']; ?>">-</button>
                                    <input type="number" class="form-control text-center quantity-input" 
                                           data-id="<?= $row['cart_id']; ?>" 
                                           value="<?= $row['quantity']; ?>" 
                                           readonly>
                                    <button type="button" class="quantity-btn plus" data-id="<?= $row['cart_id']; ?>">+</button>
                                </div>
                                <div class="mt-2 mt-md-0">
                                    <a href="order.php?design_id=<?= $row['design_id']; ?>" class="btn btn-warning me-2">Order Now</a>
                                    <a href="remove_cart_item.php?id=<?= $row['cart_id']; ?>" class="btn btn-danger">Remove</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12 text-center">
                <p>Your cart is empty.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $('.quantity-btn').click(function () {
        let cartId = $(this).data('id');
        let input = $('.quantity-input[data-id="' + cartId + '"]');
        let quantity = parseInt(input.val());

        if ($(this).hasClass('plus')) {
            quantity++;
        } else if ($(this).hasClass('minus') && quantity > 1) {
            quantity--;
        }

        input.val(quantity);

        $.ajax({
            url: 'update_quantity.php',
            type: 'POST',
            data: {
                cart_id: cartId,
                quantity: quantity
            },
            success: function (res) {
                console.log("Quantity updated.");
            }
        });
    });
</script>

</body>
</html>
