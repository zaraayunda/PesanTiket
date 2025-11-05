<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Fifafel-Perdana Trans</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,400;0,700;0,900;1,400;1,700;1,900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="<?= base_url('assets') ?>/lib/animate/animate.min.css" rel="stylesheet">
    <link href="<?= base_url('assets') ?>/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">


    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?= base_url('assets') ?>/css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="<?= base_url('assets') ?>/css/style.css" rel="stylesheet">
</head>

<body>

    <!-- Spinner Start -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>
    <!-- Spinner End -->


    <!-- Navbar & Hero Start -->
    <div class="container-fluid nav-bar sticky-top px-0 px-lg-4 py-2 py-lg-0">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <a href="" class="navbar-brand p-0">
                    <!-- <h1 class="display-6 text-primary"><i class="fas fa-car-alt me-3"></i></i>Fifafel</h1> -->
                    <img src="<?= base_url('assets') ?>/assets/images/logo.png" height="130" alt="Logo">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="fa fa-bars"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav mx-auto py-0">
                        <a href="#" class="nav-item nav-link active">Home</a>
                        <a href="<?= site_url('home/about') ?>" class="nav-item nav-link">About</a>
                        <a href="<?= site_url('home/jurusan') ?>" class="nav-item nav-link">Jurusan</a>
                        <a href="<?= site_url('home/contact') ?>" class="nav-item nav-link">Contact</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar & Hero End -->

    <!-- Contact Start -->
    <div class="container-fluid contact py-5">
        <div class="container py-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                <h1 class="display-5 text-capitalize text-primary mb-3">Contact Us</h1>
                <p class="mb-0"></p>
            </div>
            <div class="row justify-content-center g-5 text-center">
                <div class="col-md-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="contact-add-item p-4">
                        <div class="contact-icon mb-4">
                            <i class="fas fa-map-marker-alt fa-2x"></i>
                        </div>
                        <h4>Address</h4>
                        <p class="mb-0">Jl. Sutomo, Simpang Haru</p>
                    </div>
                </div>
                <div class="col-md-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="contact-add-item p-4">
                        <div class="contact-icon mb-4">
                            <i class="fas fa-envelope fa-2x"></i>
                        </div>
                        <h4>Mail Us</h4>
                        <p class="mb-0">fifafel@gmail.com</p>
                    </div>
                </div>
                <div class="col-md-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="contact-add-item p-4">
                        <div class="contact-icon mb-4">
                            <i class="fa fa-phone-alt fa-2x"></i>
                        </div>
                        <h4>Telephone</h4>
                        <p class="mb-0">(+62) 82212-6789-11</p>
                    </div>
                </div>
            </div>
            <div class="row g-5 mt-4">
                <div class="col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="p-4 bg-light rounded">
                        <h4 class="mb-3">Pool Solok</h4>
                        <p><i class="fas fa-map-marker-alt text-primary me-2"></i> By Pass Koto Baru</p>
                        <p><i class="fa fa-phone-alt text-primary me-2"></i> +62822-3344-5566</p>
                    </div>
                </div>
                <div class="col-md-6 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="p-4 bg-light rounded">
                        <h4 class="mb-3">Pool Padang</h4>
                        <p><i class="fas fa-map-marker-alt text-primary me-2"></i> Jl. Sutomo, Simpang Haru</p>
                        <p><i class="fa fa-phone-alt text-primary me-2"></i> +62812-1314-1516</p>
                    </div>
                </div>
            </div>
            <div class="col-12 mt-4">
                <div class="rounded">
                    <iframe class="rounded w-100"
                        style="height: 400px;"
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d31820.54601766544!2d100.3611431!3d-0.9344586999999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2fd4b9261f5a4f3b%3A0x3039d80b220cb50!2sJl.%20Dr.%20Sutomo%2C%20Padang%2C%20Sumatera%20Barat!5e0!3m2!1sen!2sid!4v1707923456789!5m2!1sen!2sid"
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->

    <!-- Footer Start -->
    <div class="container-fluid justify-content-center footer py-5 wow fadeIn" data-wow-delay="0.2s">
        <div class="container py-5">
            <div class="row g-5 justify-content-center">
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <div class="footer-item">
                            <h4 class="text-white mb-4">About Us</h4>
                            <p class="mb-3">Fifafel Perdana Trans hadir dengan layanan premium, kendaraan nyaman, dan tim yang profesional. Kami mengutamakan kenyamanan, kemudahan, dan kepuasan pelanggan di setiap langkah perjalanan Anda.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <h4 class="text-white mb-4">Jam Operasional</h4>
                        <div class="mb-3">
                            <h6 class="text-muted mb-0">Setiap Hari:</h6>
                            <p class="text-white mb-0">06.00 to 17.00 WIB</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="footer-item d-flex flex-column">
                        <h4 class="text-white mb-4">Contact Info</h4>
                        <a href="mailto:info@example.com"><i class="fas fa-envelope me-2"></i> info@example.com</a>
                        <a href="tel:+012 345 67890"><i class="fas fa-phone me-2"></i> +012 345 67890</a>
                        <a href="tel:+012 345 67890" class="mb-3"><i class="fas fa-print me-2"></i> +012 345 67890</a>
                        <div class="d-flex">
                            <a class="btn btn-secondary btn-md-square rounded-circle me-3" href=""><i class="fab fa-facebook-f text-white"></i></a>
                            <a class="btn btn-secondary btn-md-square rounded-circle me-3" href=""><i class="fab fa-twitter text-white"></i></a>
                            <a class="btn btn-secondary btn-md-square rounded-circle me-3" href=""><i class="fab fa-instagram text-white"></i></a>
                            <a class="btn btn-secondary btn-md-square rounded-circle me-0" href=""><i class="fab fa-linkedin-in text-white"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

    <!-- Copyright Start -->
    <div class="container-fluid justify-content-center copyright py-4">
        <div class="container">
            <div class="row g-4 align-items-center justify-content-center">
                <div class="col-md-6 text-center mb-md-0">
                    <span class="text-body"><i class="fas fa-copyright text-light me-2"></i>Fifafel Perdana Trans.</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Copyright End -->


    <!-- Back to Top -->
    <a href="#" class="btn btn-secondary btn-lg-square rounded-circle back-to-top"><i class="fa fa-arrow-up"></i></a>


    <!-- JavaScript Libraries -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('assets') ?>/lib/wow/wow.min.js"></script>
    <script src="<?= base_url('assets') ?>/lib/easing/easing.min.js"></script>
    <script src="<?= base_url('assets') ?>/lib/waypoints/waypoints.min.js"></script>
    <script src="<?= base_url('assets') ?>/lib/counterup/counterup.min.js"></script>
    <script src="<?= base_url('assets') ?>/lib/owlcarousel/owl.carousel.min.js"></script>


    <!-- Template Javascript -->
    <script src="<?= base_url('assets') ?>/js/main.js"></script>
</body>

</html>