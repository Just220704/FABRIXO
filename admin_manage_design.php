<?php
session_start();
include 'connect.php';

$conn = connectdb();

// Handle search
$searchTerm = $_GET['search'] ?? '';
$searchQuery = "%$searchTerm%";

// Fetch designs and join user data if available
$stmt = $conn->prepare("SELECT d.*, COALESCE(u.name, 'Admin') AS uploader_name 
                        FROM designs d 
                        LEFT JOIN users u ON d.uploaded_by = u.user_id 
                        WHERE d.title LIKE ? OR d.category LIKE ? 
                        ORDER BY d.design_id DESC");
$stmt->bind_param("ss", $searchQuery, $searchQuery);
$stmt->execute();
$results = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Designs - FABRIXO</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f3f4f6;
            font-family: 'Poppins', sans-serif;
        }
        .card {
            transition: transform 0.3s ease-in-out;
        }
        .card:hover {
            transform: scale(1.03);
        }
        .navbar {
            background-color: #0d6efd;
        }
        .navbar-brand, .nav-link, .form-control::placeholder {
            color: white !important;
        }
        .search-bar {
            max-width: 250px;
        }
        .card-img-top {
            max-height: 200px;
            object-fit: cover;
        }
        textarea {
            resize: none;
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg px-4 py-3">
    <a class="navbar-brand fw-bold" href="admin_dashboard.php">FABRIXO Admin</a>
    <div class="collapse navbar-collapse justify-content-end">
        <form class="d-flex" method="get" action="">
            <input class="form-control me-2 search-bar" type="search" name="search" value="<?= htmlspecialchars($searchTerm) ?>" placeholder="Search..." aria-label="Search">
            <button class="btn btn-light" type="submit"><i class="bi bi-search"></i></button>
        </form>
    </div>
</nav>





<!-- Designs Section -->
<div class="container mt-5">
    <h3 class="mb-4 text-center text-uppercase fw-bold">Manage Uploaded Designs</h3>

    <div class="row g-4">
        <?php if ($results && $results->num_rows > 0): ?>
            <?php while ($row = $results->fetch_assoc()): ?>
                <div class="col-md-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="card shadow-sm border-0 h-100">
                        <img src="<?= htmlspecialchars($row['image_path']) ?>" class="card-img-top" alt="<?= $row['title'] ?>">
                        <div class="card-body">
                            <h5 class="card-title text-uppercase"><?= htmlspecialchars($row['title']) ?></h5>
                            <p class="card-text"><b>Category:</b> <?= htmlspecialchars($row['category']) ?></p>
                            <p class="card-text"><b>Uploader:</b> <?= htmlspecialchars($row['uploader_name']) ?></p>
                            <p class="card-text"><?= htmlspecialchars($row['description']) ?></p>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <a href="admin_delete_design.php?design_id=<?= $row['design_id'] ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Are you sure you want to delete this design?');">
                                <i class="bi bi-trash"></i> Delete
                            </a>
                            <a href="<?= htmlspecialchars($row['image_path']) ?>" target="_blank" class="btn btn-sm btn-secondary">
                                <i class="bi bi-eye"></i> View
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="alert alert-warning text-center">No designs found.</div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Scripts -->
<script src="lib/wow/wow.min.js"></script>
<script> new WOW().init(); </script>
<script src="js/bootstrap.bundle.min.js"></script>

</body>
</html>
