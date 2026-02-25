<?php
session_start();

if (!isset($_SESSION['users'])) {
    header("Location: login.html");
    exit();
}

$user = $_SESSION['users'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>FABRIXO </title>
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

        .profile-thumb {
            width: 40px;
            height: 40px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #0d6efd;
            cursor: pointer;
        }

        .navbar .profile-container {
            margin-left: auto;
        }
		.profile-thumb {
    width: 45px;
    height: 45px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 0 5px rgba(0,0,0,0.2);
    transition: transform 0.2s ease;
}

.profile-thumb:hover {
    transform: scale(1.05);
}

    </style>
</head>

<body>

    <!-- Topbar Start -->
    <div class="container-fluid bg-primary text-white d-none d-lg-flex">
        <div class="container py-3">
            <div class="d-flex align-items-center">
                <h2 class="text-white fw-bold m-0">FABRIXO</h2>
                <div class="ms-auto 
				-flex align-items-center">
                    <small class="ms-4"><i class="fa fa-map-marker-alt me-2"></i>384 churchwada kadra, Karwar, India</small>
                    <small class="ms-4"><i class="fa fa-envelope me-2"></i>fabrixo@example.com</small>
                    <small class="ms-4"><i class="fa fa-phone-alt me-2"></i>+91 9449375272</small>
                </div>
				

            </div>
        </div>
    </div>
    <!-- Topbar End -->

    <!-- Navbar Start -->
    <div class="container-fluid bg-white sticky-top">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <a href="index.html" class="navbar-brand d-lg-none">
                    <h1 class="fw-bold m-0">FABRIXO</h1>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>

                
            </nav>
        </div>
    </div>
    <!-- Navbar End -->

    <!-- Dashboard Start -->
    <div class="container dashboard-header text-center">
        <h2 class="mb-4">Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h2>
        <p class="lead">You're logged in as <strong><?php echo htmlspecialchars($user['email']); ?></strong></p>
    </div>

    <div class="container my-5">
        <div class="row g-4">
            <!-- View Designs -->
            <div class="col-md-6 col-lg-4">
                <a href="browse_designs.php" class="text-decoration-none">
                    <div class="card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-images card-icon"></i>
                            <h5 class="card-title mt-3">Browse Metal Designs</h5>
                            <p class="card-text">View our collection of metal grills, doors, beds, and more.</p>
                        </div>
                    </div>
                </a>
            </div>

            <div class="col-md-6 col-lg-4">
                <a href="upload_designs.php" class="text-decoration-none">
                    <div class="card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-images card-icon"></i>
                            <h5 class="card-title mt-3">Upload Designs</h5>
                            <p class="card-text">Upload your custom designs.</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- My Requests -->
            <div class="col-md-6 col-lg-4">
                <a href="view_cart.php" class="text-decoration-none">
                    <div class="card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-list-check card-icon"></i>
                            <h5 class="card-title mt-3">Cart</h5>
                            <p class="card-text">View and buy items.</p>
                        </div>
                    </div>
                </a>
            </div>
			<div class="col-md-6 col-lg-4">
    <a href="view_orders.php" class="text-decoration-none">
        <div class="card text-center p-4 ">
            <div class="card-body">
                <i class="bi bi-bag-check card-icon "></i>
                <h5 class="card-title mt-3">View Orders</h5>
                <p class="card-text ">Check your placed orders and details.</p>
            </div>
        </div>
    </a>
</div>

            <!-- Feedback -->
            <div class="col-md-6 col-lg-4">
                <a href="cus_feedback.html" class="text-decoration-none">
                    <div class="card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-chat-left-text card-icon"></i>
                            <h5 class="card-title mt-3">Contact us</h5>
                            <p class="card-text">Share your feedback to help us improve.</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Profile -->
            <div class="col-md-6 col-lg-4">
                <a href="profile.php" class="text-decoration-none">
                    <div class="card text-center p-4">
                        <div class="card-body">
                            <i class="bi bi-person-circle card-icon"></i>
                            <h5 class="card-title mt-3">My Profile</h5>
                            <p class="card-text">Update your name, phone, and profile picture.</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Logout -->
            <div class="col-md-6 col-lg-4">
                <a href="customer_logout.php" class="text-decoration-none">
                    <div class="card text-center p-4 border-danger">
                        <div class="card-body">
                            <i class="bi bi-box-arrow-right card-icon text-danger"></i>
                            <h5 class="card-title mt-3 text-danger">Logout</h5>
                            <p class="card-text ">End your session and return to homepage.</p>
                        </div>
                    </div>
                </a>
            </div>
			
        </div>
    </div>
    <!-- Dashboard End -->

    <!-- Footer -->
    <footer class="text-center mt-5 py-4 bg-primary text-light">
        &copy; <?php echo date("Y"); ?> FABRIXO. All rights reserved.
    </footer>

    <!-- JS Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>

    <!-- Footer Start -->
    <div class="container-fluid bg-dark footer py-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-uppercase text-light mb-4">Our Site</h5>
                    <p class="mb-2"><i class="fa fa-map-marker-alt text-primary me-3"></i>384 churchwada kadra, Karwar, India</p>
                    <p class="mb-2"><i class="fa fa-phone-alt text-primary me-3"></i>+9449375272</p>
                    <p class="mb-2"><i class="fa fa-envelope text-primary me-3"></i>fabrixo@example.com</p>
                    <div class="d-flex pt-3">
                        <a class="btn btn-square btn-light me-2" href=""><i
                                class="fab fa-twitter"></i></a>
                        <a class="btn btn-square btn-light me-2" href=""><i
                                class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-square btn-light me-2" href=""><i
                                class="fab fa-youtube"></i></a>
                        <a class="btn btn-square btn-light me-2" href=""><i
                                class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-uppercase text-light mb-4">Quick Links</h5>
                    <a class="btn btn-link" href="">About Us</a>
                    <a class="btn btn-link" href="">Contact Us</a>
                    <a class="btn btn-link" href="">Our Services</a>
                    <a class="btn btn-link" href="">Terms & Condition</a>
                    <a class="btn btn-link" href="">Support</a>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-uppercase text-light mb-4">Business Hours</h5>
                    <p class="text-uppercase mb-0">Monday - Friday</p>
                    <p>09:00 am - 07:00 pm</p>
                    <p class="text-uppercase mb-0">Saturday</p>
                    <p>09:00 am - 12:00 pm</p>
                    <p class="text-uppercase mb-0">Sunday</p>
                    <p>Closed</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-uppercase text-light mb-4">Gallery</h5>
                    <div class="row g-1">
                        <div class="col-4">
                            <img class="img-fluid" src="img/service-1.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid" src="img/service-2.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid" src="img/service-3.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid" src="img/service-4.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid" src="img/service-5.jpg" alt="">
                        </div>
                        <div class="col-4">
                            <img class="img-fluid" src="img/service-6.jpg" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->
</body>
</html>
