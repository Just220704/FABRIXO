<?php
session_start();
include 'connect.php';
$conn = connectdb();

// Check if user is logged in and session has user_id
if (!isset($_SESSION['users']) || !isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$userId = (int)$_SESSION['user_id'];
$msg = "";

// Fetch user info from DB
$query = "SELECT * FROM users WHERE user_id = $userId";
$result = mysqli_query($conn, $query);
$dbUser = mysqli_fetch_assoc($result);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $mobile = mysqli_real_escape_string($conn, $_POST['mobile']);

    // Handle profile picture upload
    if (!empty($_FILES['profile_pic']['name'])) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $filename = time() . '_' . basename($_FILES["profile_pic"]["name"]);
        $target_file = $target_dir . $filename;

        move_uploaded_file($_FILES["profile_pic"]["tmp_name"], $target_file);
    } else {
        $target_file = $dbUser['profile_pic'] ?? '';
    }

    $update = "UPDATE users SET name='$name', mobile='$mobile', profile_pic='$target_file' WHERE user_id=$userId";
    if (mysqli_query($conn, $update)) {
        $msg = "Profile updated successfully!";
        $_SESSION['users']['name'] = $name;
        $_SESSION['users']['mobile'] = $mobile;
        $_SESSION['users']['profile_pic'] = $target_file;
        $dbUser = array_merge($dbUser, ['name' => $name, 'mobile' => $mobile, 'profile_pic' => $target_file]);
    } else {
        $msg = "Failed to update profile.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FABRIXO - My Profile</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="img/favicon.ico" rel="icon">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Roboto:wght@700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .profile-img {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #ccc;
            margin-bottom: 20px;
        }
        .container-form {
            max-width: 600px;
            margin: 60px auto;
            background: #fff;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-radius: 10px;
        }
    </style>
</head>

<body>

<!-- Topbar -->
<div class="container-fluid bg-primary text-white d-none d-lg-flex">
    <div class="container py-3">
        <div class="d-flex align-items-center">
            <h2 class="text-white fw-bold m-0">FABRIXO</h2>
            <div class="ms-auto d-flex align-items-center">
                <small class="ms-4"><i class="fa fa-map-marker-alt me-2"></i>384, Karwar, India</small>
                <small class="ms-4"><i class="fa fa-envelope me-2"></i>fabrixo@example.com</small>
                <small class="ms-4"><i class="fa fa-phone-alt me-2"></i>+91 9449375272</small>
            </div>
        </div>
    </div>
</div>

<!-- Navbar -->
<div class="container-fluid bg-white sticky-top">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light">
            <a href="index.html" class="navbar-brand d-lg-none">
                <h1 class="fw-bold m-0">FABRIXO</h1>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav">
                    <a href="customer_dashboard.php" class="nav-item nav-link">Dashboard</a>
                    <a href="browse_designs.php" class="nav-item nav-link">Browse designs</a>
                    <a href="upload_designs.php" class="nav-item nav-link">Upload designs</a>
                    <a href="view_cart.php" class="nav-item nav-link">Cart</a>
					<a href="view_orders.php" class="nav-item nav-link">View Orders</a>
                    <a href="cus_feedback.html" class="nav-item nav-link">Contact</a>
                    <a href="profile.php" class="nav-item nav-link active">My Profile</a>
                </div>
            </div>
        </nav>
    </div>
</div>

<!-- Header -->
<div class="container dashboard-header text-center">
    <h2 class="mb-4">My Profile</h2>
    <p class="lead">Update Your Profile</p>
</div>

<!-- Profile Form -->
<div class="container container-form">
    <?php if ($msg): ?>
        <div class="alert alert-info text-center"><?php echo $msg; ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="text-center">
            <img src="<?php echo !empty($dbUser['profile_pic']) ? htmlspecialchars($dbUser['profile_pic']) : 'img/default-avatar.png'; ?>" class="profile-img" alt="Profile Picture">
        </div>

        <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" required value="<?php echo isset($dbUser['name']) ? htmlspecialchars($dbUser['name']) : ''; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Mobile Number</label>
            <input type="text" name="mobile" class="form-control" required value="<?php echo isset($dbUser['mobile']) ? htmlspecialchars($dbUser['mobile']) : ''; ?>">
        </div>

        <div class="mb-3">
            <label class="form-label">Change Profile Picture</label>
            <input type="file" name="profile_pic" class="form-control" accept="image/*">
            <small class="text-muted">Upload JPG, PNG, etc.</small>
        </div>

        <div class="text-center">
            <button type="submit" class="btn btn-primary px-4">Update Profile</button>
            <a href="customer_dashboard.php" class="btn btn-secondary px-4">Back</a>
        </div>
    </form>
</div>

<!-- Footer -->
<footer class="text-center mt-5 py-4 bg-primary text-light">
    &copy; <?php echo date("Y"); ?> FABRIXO. All rights reserved.
</footer>

<!-- Scripts -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="lib/wow/wow.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
<script src="js/main.js"></script>

</body>
</html>
