<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>FABRIXO</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
	
	<style>
	.form-control {
    font-size: 15px;
    border: 1px solid #cbd5e1;
    transition: 0.3s ease;
    background-color: #f8f9fc;
}

.form-control:focus {
    border-color: #6610f2;
    box-shadow: 0 0 0 0.2rem rgba(102, 16, 242, 0.25);
}

.btn:hover {
    box-shadow: 0 6px 20px rgba(102, 16, 242, 0.4);
    transform: translateY(-2px);
}

	/* Rounded and Elegant Form Fields */
.form-control {
    font-family: 'Poppins', sans-serif;
    font-size: 15px;
    border: 1px solid #ced4da;
    transition: 0.3s;
}

.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 0.15rem rgba(13, 110, 253, 0.25);
    background-color: #f9fcff;
}

/* Match Button with Theme */
.btn-primary {
    background-color: #0d6efd;
    border-color: #0d6efd;
    font-size: 16px;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background-color: #084cdf;
    border-color: #084cdf;
    box-shadow: 0 8px 20px rgba(13, 110, 253, 0.3);
}
.form-control {
    font-size: 15px;
    border: 1px solid #f9d953;
    transition: 0.3s ease;
    background-color: #fffef7;
}

.form-control:focus {
    border-color: #e9a100;
    box-shadow: 0 0 0 0.2rem rgba(249, 209, 0, 0.25);
}

.btn:hover {
    background: linear-gradient(to right, #f4b100, #ffd000);
    color: #222;
    box-shadow: 0 8px 24px rgba(255, 200, 0, 0.4);
    transform: translateY(-2px);
}


		.card {
    border-radius: 15px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    background-color: #fff;
}

.card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
}

.card-img-top {
    transition: transform 0.3s ease-in-out;
    border-bottom: 1px solid #ddd;
}

.card:hover .card-img-top {
    transform: scale(1.05);
}

.card-body {
    padding: 20px;
    background-color: #f8f9fa;
}

.card-title {
    font-size: 1.1rem;
    font-weight: bold;
    color: #333;
}

.card-text {
    font-size: 0.9rem;
    color: #555;
}

.btn-outline-primary {
    border-radius: 30px;
    font-weight: 600;
    padding: 8px 16px;
    transition: all 0.3s ease;
}

.btn-outline-primary:hover {
    background-color: #0d6efd;
    color: white;
    border-color: #0d6efd;
}

	</style>

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&family=Roboto:wght@700;800&display=swap"
        rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.4/font/bootstrap-icons.css">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Spinner Start -->
    <div id="spinner"
        class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;"></div>
    </div>
    <!-- Spinner End -->


    <!-- Topbar Start -->
    <div class="container-fluid bg-primary text-white d-none d-lg-flex wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-3">
            <div class="d-flex align-items-center">
                <a href="index.html">
                    <h2 class="text-white fw-bold m-0">FABRIXO</h2>
                </a>
                <div class="ms-auto d-flex align-items-center">
                    <small class="ms-4"><i class="fa fa-map-marker-alt me-3"></i>384 churchwada kadra, Karwar, India</small>
                    <small class="ms-4"><i class="fa fa-envelope me-3"></i>fabrixo@example.com</small>
                    <small class="ms-4"><i class="fa fa-phone-alt me-3"></i>+91 9449375272</small>
                    <div class="ms-3 d-flex">
                        <a class="btn btn-sm-square btn-light text-primary ms-2" href=""><i
                                class="fab fa-facebook-f"></i></a>
                        <a class="btn btn-sm-square btn-light text-primary ms-2" href=""><i
                                class="fab fa-twitter"></i></a>
                        <a class="btn btn-sm-square btn-light text-primary ms-2" href=""><i
                                class="fab fa-linkedin-in"></i></a>
                    </div>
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
					<a href="customer_dashboard.php" class="nav-item nav-link " >Dashboard</a>
                        <a href="browse_designs.php" class="nav-item nav-link " >Browse designs</a>
                        <a href="upload_designs.php" class="nav-item nav-link active">Upload designs</a>
                        <a href="view_cart.php" class="nav-item nav-link">Cart</a>
						<a href="view_orders.php" class="nav-item nav-link">View Orders</a>
                        <a href="cus_feedback.html" class="nav-item nav-link">Contact</a>
						<a href="profile.php" class="nav-item nav-link ">My Profile</a>
                    </div>
                    
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->


    


<!-- Upload Your Metal Design Section -->
<div class="container py-5 wow fadeInUp" data-wow-delay="0.2s">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-7">
            <div class="card border-0 shadow-lg rounded-5" style="background: linear-gradient(to bottom right, #fff9e6, #fbe9a3);">
                <div class="card-header text-center rounded-top-5 py-4" style="background: linear-gradient(135deg, #f9c200, #e9a100);">
                    <h3 class="mb-0 fw-bold text-uppercase text-dark">Upload Your Metal Design</h3>
                </div>
                <div class="card-body px-5 py-4">
                    <form action="upload_designs_save.php" method="post" enctype="multipart/form-data">
                        <div class="mb-4">
                            <label for="title" class="form-label fw-semibold text-dark">Design Title</label>
                            <input type="text" id="title" name="title" class="form-control rounded-pill shadow-sm px-4 py-2" placeholder="e.g., Decorative Gate Design" required>
                        </div>
                        <div class="mb-4">
                            <label for="category" class="form-label fw-semibold text-dark">Category</label>
                            <input type="text" id="category" name="category" class="form-control rounded-pill shadow-sm px-4 py-2" placeholder="e.g., Grill, Table" required>
                        </div>
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold text-dark">Description</label>
                            <textarea id="description" name="description" class="form-control rounded-4 shadow-sm px-4 py-2" rows="4" placeholder="Describe the design" required></textarea>
                        </div>
                        <div class="mb-4">
                            <label for="image" class="form-label fw-semibold text-dark">Upload Image</label>
                            <input type="file" id="image" name="image" class="form-control rounded-pill shadow-sm px-4 py-2" accept=".jpg,.jpeg,.png,.gif" required>
                        </div>
                        <button type="submit" name="btnupload" class="btn w-100 rounded-pill py-2 fw-semibold text-dark" style="background: linear-gradient(to right, #ffd000, #f4b100);">
                            <i class="bi bi-upload me-2"></i> Upload Design
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>






    

    <!-- Footer Start -->
    <div class="container-fluid bg-dark footer py-5 wow fadeIn" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-3 col-md-6">
                    <h5 class="text-uppercase text-light mb-4">Our Office</h5>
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


    <!-- Copyright Start -->
    <div class="container-fluid text-body copyright py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-3 mb-md-0">
                    &copy; <a class="fw-semi-bold" href="#">Your Site Name</a>, All Right Reserved.
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <!--/*** This template is free as long as you keep the below author’s credit link/attribution link/backlink. ***/-->
                    <!--/*** If you'd like to use the template without the below author’s credit link/attribution link/backlink, ***/-->
                    <!--/*** you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". ***/-->
                    Designed By <a class="fw-semi-bold" href="https://htmlcodex.com">HTML Codex</a> Distributed by <a href="https://themewagon.com" target="_blank">ThemeWagon</a></a>
                </div>
            </div>
        </div>
    </div>
    <!-- Copyright End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i
            class="bi bi-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/counterup/counterup.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>