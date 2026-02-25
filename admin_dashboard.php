<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
$admin = $_SESSION['admin'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - FABRIXO</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: #ddeaf6;
            font-family: 'Segoe UI', sans-serif;
        }
        .admin-header {
            background-color: #007BFF;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        .admin-header h4 {
            margin: 0;
            font-weight: bold;
        }
        .admin-profile {
            display: flex;
            align-items: center;
        }
        .admin-profile img {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            margin-right: 10px;
            object-fit: cover;
        }
        .admin-profile span {
            font-weight: 500;
            font-size: 16px;
        }

        .dashboard-box {
            background: #ffffff;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
        }

        .card {
            background-color: #e7f0fa;
            border: none;
            border-radius: 18px;
            transition: all 0.3s ease;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.06);
            height: 230px;
        }
        .card:hover {
            transform: translateY(-7px);
            background-color: #d3e5f8;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .card h4 {
            font-weight: 600;
            color: #2c3e50;
        }
        .card p {
            font-size: 15px;
            color: #444;
        }
        .logout-card {
            background-color: #ffe3e3;
        }
        .logout-card:hover {
            background-color: #ffcfcf;
        }
        .logout-card h4 {
            color: #c82333;
        }

        .animate__animated {
            animation-duration: 0.5s;
        }
    </style>
</head>
<body>

<!-- Header -->
<div class="admin-header">
    <h4><i class="bi bi-speedometer2 me-2"></i>FABRIXO Admin</h4>
    <div class="admin-profile">
        <img src="img/team-1.jpg" alt="Admin">
        <span><?= htmlspecialchars($admin['name']) ?></span>
    </div>
</div>



<!-- Dashboard Content -->
<div class="container py-5">
    <div class="dashboard-box text-center animate__animated animate__fadeInDown">
        <h2 class="mb-2">Welcome, <span style="color:#007BFF"><?= htmlspecialchars($admin['name']) ?>!</span></h2>
        <p class="text-muted mb-5">FABRIXO Admin Control Panel</p>

        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-4">
                <a href="admin_manage_users.php" class="text-decoration-none">
                    <div class="card p-5 text-center animate__animated animate__fadeInUp">
                        <h4>👤 Manage Users</h4>
                        <p>View, update or delete user accounts.</p>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-lg-4">
                <a href="admin_manage_design.php" class="text-decoration-none">
                    <div class="card p-5 text-center animate__animated animate__fadeInUp">
                        <h4>🎨 Manage Designs</h4>
                        <p>View and manage uploaded metal designs.</p>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-lg-4">
                <a href="admin_manage_orders.php" class="text-decoration-none">
                    <div class="card p-5 text-center animate__animated animate__fadeInUp">
                        <h4>📦 Manage Orders</h4>
                        <p>View and update order status.</p>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-lg-4">
                <a href="admin_view_feedback.php" class="text-decoration-none">
                    <div class="card p-5 text-center animate__animated animate__fadeInUp">
                        <h4>💬 Customer Feedback</h4>
                        <p>Read and respond to customer feedback.</p>
                    </div>
                </a>
            </div>
            <div class="col-md-6 col-lg-4">
                <a href="admin_logout.php" class="text-decoration-none">
                    <div class="card p-5 text-center logout-card animate__animated animate__fadeInUp">
                        <h4>🚪 Logout</h4>
                        <p class="text-danger">Sign out of the admin panel.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
