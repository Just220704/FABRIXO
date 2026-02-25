<?php
session_start();
include 'connect.php';
$conn = connectdb();

// Handle search
$searchTerm = $_GET['search'] ?? '';
$searchQuery = "%$searchTerm%";

$stmt = $conn->prepare("SELECT * FROM feedback 
                        WHERE name LIKE ? OR email LIKE ? OR comment LIKE ? 
                        ORDER BY feedback_date DESC");
$stmt->bind_param("sss", $searchQuery, $searchQuery, $searchQuery);
$stmt->execute();
$results = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Feedback - FABRIXO</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f4f7fb;
            font-family: 'Poppins', sans-serif;
        }
        .navbar {
            background-color: #0d6efd;
        }
        .navbar-brand, .nav-link, .form-control::placeholder {
            color: white !important;
        }
        .nav-link:hover {
            color: #ffc107 !important;
        }
        .search-bar {
            max-width: 230px;
        }
        .table thead {
            background-color: #0d6efd;
            color: white;
        }
        .table-hover tbody tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg px-4 py-3">
    <a class="navbar-brand fw-bold" href="admin_dashboard.php">FABRIXO Admin</a>
    <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent">
        <span class="navbar-toggler-icon bg-light rounded"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarContent">
        <ul class="navbar-nav me-auto ms-4">
            <li class="nav-item">
                <a class="nav-link" href="admin_manage_users.php"><i class="bi bi-people"></i> Users</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="admin_manage_designs.php"><i class="bi bi-images"></i> Designs</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="admin_view_feedback.php"><i class="bi bi-chat-left-text"></i> Feedback</a>
            </li>
        </ul>
        <form class="d-flex" method="get" action="">
            <input class="form-control me-2 search-bar" type="search" name="search" value="<?= htmlspecialchars($searchTerm) ?>" placeholder="Search...">
            <button class="btn btn-light" type="submit"><i class="bi bi-search"></i></button>
        </form>
    </div>
</nav>

<!-- Page Content -->
<div class="container mt-5">
    <h3 class="mb-4 text-center text-uppercase fw-bold">Customer Feedback</h3>

    <div class="table-responsive wow fadeInUp" data-wow-delay="0.2s">
        <table class="table table-bordered table-hover shadow-sm bg-white">
            <thead>
                <tr>
                    <th>Sr No.</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Comment</th>
                    <th>Rating</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($results && $results->num_rows > 0): 
                    $i = 1;
                    while ($row = $results->fetch_assoc()): ?>
                    <tr>
                        <td><?= $i++ ?></td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td><?= htmlspecialchars($row['comment']) ?></td>
                        <td><?= htmlspecialchars($row['rating']) ?>/5</td>
                        <td><?= htmlspecialchars($row['feedback_date']) ?></td>
                        <td>
                            <a href="admin_delete_feedback.php?feedback_id=<?= $row['feedback_id'] ?>" 
                               class="btn btn-sm btn-danger" 
                               onclick="return confirm('Are you sure to delete this feedback?');">
                                <i class="bi bi-trash"></i>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; else: ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">No feedback found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- JS -->
<script src="js/bootstrap.bundle.min.js"></script>
<script src="lib/wow/wow.min.js"></script>
<script> new WOW().init(); </script>

</body>
</html>
