<?php
session_start();
include 'connect.php';
$conn = connectdb();

// Fetch all orders with user and design info
$sql = "SELECT o.*, d.title AS design_title, d.image_path,
        u.name AS customer_name, u.email AS customer_email
        FROM orders o
        JOIN designs d ON o.design_id = d.design_id
        JOIN users u ON o.user_id = u.user_id
        ORDER BY o.order_date DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders - FABRIXO Admin</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
        }
        .navbar {
            background-color: #0d6efd;
        }
        .navbar-brand, .nav-link {
            color: white !important;
        }
        .order-card {
            background: white;
            border-radius: 6px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 20px;
        }
        .order-img {
            height: 100px;
            width: auto;
            border-radius: 4px;
            object-fit: cover;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg px-4 py-3">
    <a class="navbar-brand fw-bold" href="admin_dashboard.php">FABRIXO Admin</a>
</nav>

<!-- Orders Section -->
<div class="container mt-5">
    <h3 class="mb-4 fw-bold text-center text-uppercase">Manage Customer Orders</h3>

    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="order-card">
            <div class="row">
                <div class="col-md-3 text-center">
                    <img src="<?= htmlspecialchars($row['image_path']) ?>" alt="Design Image" class="order-img img-fluid">
                </div>
                <div class="col-md-6">
                    <h5 class="fw-bold"><?= htmlspecialchars($row['design_title']) ?></h5>
                    <p><strong>Customer:</strong> <?= htmlspecialchars($row['customer_name']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($row['customer_email']) ?></p>
                    <p><strong>Quantity:</strong> <?= htmlspecialchars($row['quantity']) ?></p>
                    <p><strong>Order Date:</strong> <?= htmlspecialchars($row['order_date']) ?></p>
                    <p><strong>Status:</strong>
                        <?php if ($row['status'] === 'Completed'): ?>
                            <span class="badge bg-success">Completed</span>
						<?php elseif($row['status'] === 'Rejected'): ?>
							<span class="badge bg-success">Rejected</span>
                        <?php else: ?>
                            <span class="badge bg-warning text-dark"><?= htmlspecialchars($row['status']) ?></span>
                        <?php endif; ?>
                    </p>
                </div>
                <div class="col-md-3 d-flex align-items-center justify-content-end">
                    <?php if ($row['status'] === 'Completed'): ?>
    <span class="badge bg-success">Completed</span>
<?php elseif ($row['status'] === 'Cancelled'): ?>
    <span class="badge bg-danger">Cancelled</span>
<?php else: ?>
    <form method="POST" action="update_order_status.php" class="d-flex align-items-center">
        <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
        <select name="status" class="form-select form-select-sm me-2" required>
            <option value="Pending" <?= $row['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="In Progress" <?= $row['status'] === 'In Progress' ? 'selected' : '' ?>>In Progress</option>
            <option value="Completed">Completed</option>
            <option value="Cancelled" <?= $row['status'] === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
        </select>
        <button type="submit" class="btn btn-sm btn-primary">Update</button>
    </form>
<?php endif; ?>

                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

</body>
</html>
