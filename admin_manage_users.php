<?php
session_start();
include 'connect.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}

$conn = connectdb();

// Handle search
$search = $_GET['search'] ?? '';
$searchSql = $search ? "WHERE name LIKE '%$search%' OR email LIKE '%$search%'" : '';

$users = $conn->query("SELECT * FROM users $searchSql ORDER BY user_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - FABRIXO Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f2f4f8;
            font-family: 'Segoe UI', sans-serif;
        }
        .navbar {
            background-color: #2e86de;
        }
        .navbar .nav-link,
        .navbar .navbar-brand {
            color: white !important;
            font-weight: 500;
        }
        .navbar .nav-link:hover {
            color: #ffeaa7 !important;
        }
        .container {
            margin-top: 30px;
        }
        .admin-header {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 25px;
            color: #2e86de;
        }
        .table thead {
            background: #2e86de;
            color: white;
        }
        .table tbody tr:hover {
            background-color: #eaf2ff;
        }
        .search-bar {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 15px;
        }
        .search-bar input {
            max-width: 250px;
        }
    </style>
</head>
<body>

<!-- Navbar with Icons -->
<nav class="navbar navbar-expand-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="admin_dashboard.php"><i class="bi bi-speedometer2"></i> FABRIXO Admin</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="adminNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="admin_manage_users.php"><i class="bi bi-people-fill"></i> Users</a></li>
                <li class="nav-item"><a class="nav-link" href="admin_manage_design.php"><i class="bi bi-images"></i> Designs</a></li>
                <li class="nav-item"><a class="nav-link" href="admin_manage_orders.php"><i class="bi bi-card-checklist"></i> Orders</a></li>
                <li class="nav-item"><a class="nav-link" href="admin_view_feedback.php"><i class="bi bi-chat-dots"></i> Feedback</a></li>
                <li class="nav-item"><a class="nav-link" href="admin_logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Section -->
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="admin-header">👥 Manage Registered Users</div>

        <!-- Search Bar -->
        <form method="GET" class="search-bar">
            <input type="text" name="search" class="form-control" placeholder="Search name or email" value="<?= htmlspecialchars($search); ?>">
        </form>
    </div>

    <!-- Users Table -->
    <?php if ($users->num_rows > 0): ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover shadow-sm">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Profile</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $i = 1; while ($user = $users->fetch_assoc()): ?>
                <tr>
                    <td><?= $i++; ?></td>
                    <td>
                        <img src="<?= $user['profile_pic'] ? $user['profile_pic'] : 'img/default-avatar.png'; ?>" 
                             width="40" height="40" style="border-radius: 50%; object-fit: cover;">
                    </td>
                    <td><?= htmlspecialchars($user['name']); ?></td>
                    <td><?= htmlspecialchars($user['email']); ?></td>
                    <td><?= htmlspecialchars($user['mobile']); ?></td>
                    <td>
                        <a href="admin_delete_user.php?id=<?= $user['user_id']; ?>" 
                           class="btn btn-danger btn-sm" 
                           onclick="return confirm('Are you sure you want to delete this user?');">
                           <i class="bi bi-trash"></i> Delete
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php else: ?>
        <div class="alert alert-warning">No users found.</div>
    <?php endif; ?>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																																														