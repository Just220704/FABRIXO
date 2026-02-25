<?php
session_start();

if (!isset($_SESSION['users'])) {
    // Optional: redirect to login page
    // header("Location: login.php");
    // exit();
}

$user = $_SESSION['users'];

// ✅ CONNECT TO DATABASE
include 'connect.php';
$conn = connectdb();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FABRIXO</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Roboto:wght@700&display=swap" rel="stylesheet">

    <!-- Icon Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries -->
    <link rel="stylesheet" href="lib/animate/animate.min.css">
    <link rel="stylesheet" href="lib/owlcarousel/assets/owl.carousel.min.css">

    <!-- Bootstrap & Custom CSS -->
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

        .card-icon {
            font-size: 2.5rem;
            color: #0d6efd;
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .dashboard-header {
            margin-top: 60px;
        }

        .card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-8px);
        }

        .card-img-top {
            height: 220px;
            object-fit: cover;
            border-bottom: 1px solid #ddd;
            transition: transform 0.3s ease-in-out;
        }

        .card:hover .card-img-top {
            transform: scale(1.05);
        }

        .card-body {
            background-color: #f8f9fa;
            padding: 20px;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: bold;
            color: #333;
        }

        .btn-outline-primary {
            border-radius: 30px;
            font-weight: 600;
            padding: 6px 14px;
        }

        .btn-outline-primary:hover {
            background-color: #0d6efd;
            color: white;
        }

        .btn-primary {
            background-color: #ffc107;
            border: none;
        }

        .btn-primary:hover {
            background-color: #e0a800;
        }

        /* Toast Notification - Centered & Animated */
.toast-notification {
    position: fixed;
    top: 20px;
    left: 50%;
    transform: translate(-50%, -40px);
    background: linear-gradient(135deg, #28a745, #218838);
    color: white;
    padding: 15px 25px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    font-size: 16px;
    font-weight: 500;
    z-index: 9999;
    opacity: 0;
    pointer-events: none;
    transition: all 0.5s ease-in-out;
}

.toast-notification.show {
    opacity: 1;
    transform: translate(-50%, 0);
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
                <button type="button" class="navbar-toggler me-0" data-bs-toggle="collapse"
                    data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav">
                        <a href="customer_dashboard.php" class="nav-item nav-link">Dashboard</a>
                        <a href="browse_designs.php" class="nav-item nav-link active">Browse designs</a>
                        <a href="upload_designs.php" class="nav-item nav-link">Upload designs</a>
                        <a href="view_cart.php" class="nav-item nav-link">Cart</a>
						<a href="view_orders.php" class="nav-item nav-link">View Orders</a>
                        <a href="cus_feedback.html" class="nav-item nav-link">Contact</a>
                        <a href="profile.php" class="nav-item nav-link">My Profile</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->

    <div class="container mt-5">
        <h2 class="text-center mb-4">Browse Metal Designs</h2>
        <div class="row">
            <?php
            $sql = "SELECT * FROM designs";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="card h-100">
                            <img src="' . $row["image_path"] . '" class="card-img-top" alt="Design Image">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">' . $row["title"] . '</h5>
                                <p class="card-text"><strong>Category:</strong> ' . $row["category"] . '</p>
                                <p class="card-text">' . $row["description"] . '</p>
                                <form action="add_to_cart.php" method="post" class="mt-auto">
                                    <input type="hidden" name="design_id" value="' . $row["design_id"] . '">
                                    <button type="submit" class="btn btn-outline-primary btn-sm me-2">Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    </div>';
                }
            } else {
                echo '<p class="text-center text-danger">No designs found.</p>';
            }
            ?>
        </div>
    </div>

    <!-- Footer -->
    <footer class="text-center mt-5 py-4 bg-dark text-light">
        &copy; <?php echo date("Y"); ?> FABRIXO. All rights reserved.
    </footer>

    <!-- JS Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>

    

    <!-- ✅ Toast HTML -->
    <div id="toast" class="toast-notification">
        ✅ Design added to cart!
    </div>

    <!-- ✅ Toast Script -->
    <script>
    window.addEventListener("DOMContentLoaded", () => {
        const params = new URLSearchParams(window.location.search);
        if (params.get("added") === "1") {
            const toast = document.getElementById("toast");
            toast.classList.add("show");

            setTimeout(() => {
                toast.classList.remove("show");
            }, 3000);
        }
    });
</script>


</body>
</html>
