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

    <!-- About Start -->
    <div class="container-fluid overflow-hidden about py-5">
        <div class="container py-5">
            <div class="row g-5">
                <!-- About Text -->
                <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                    <div class="about-item">
                        <div class="pb-5">
                            <h1 class="display-5 text-capitalize">Fifafel <span class="text-primary">About</span></h1>
                            <p class="mb-0">Fifafel Perdana Trans menghadirkan pengalaman perjalanan eksklusif dengan standar layanan kelas utama. Kami mengutamakan kenyamanan, keselamatan, dan kemewahan dalam setiap perjalanan, memastikan pelanggan menikmati layanan premium dengan fasilitas terbaik.</p>
                        </div>
                        <div class="row g-4">
                            <!-- Vision -->
                            <div class="col-lg-6">
                                <div class="about-item-inner border p-4">
                                    <div class="about-icon mb-4">
                                        <img src="<?= base_url('assets/images/about-icon-1.png') ?>" class="img-fluid w-50 h-50" alt="Vision Icon">
                                    </div>
                                    <h5 class="mb-3">Our Vision</h5>
                                    <p class="mb-0">Menjadi pelopor transportasi kelas utama yang menghubungkan perjalanan dengan kemewahan, kenyamanan, dan keamanan terbaik.</p>
                                </div>
                            </div>
                            <!-- Mission -->
                            <div class="col-lg-6">
                                <div class="about-item-inner border p-4">
                                    <div class="about-icon mb-4">
                                        <img src="<?= base_url('assets/images/about-icon-2.png') ?>" class="img-fluid w-50 h-50" alt="Mission Icon">
                                    </div>
                                    <h5 class="mb-3">Our Mission</h5>
                                    <p class="mb-0">Menyediakan layanan transportasi kelas utama dengan kenyamanan, keamanan, dan fasilitas eksklusif untuk perjalanan terbaik.</p>
                                </div>
                            </div>
                        </div>
                        <p class="text-item my-4">Kepuasan Pelanggan adalah Prioritas Kami!</p>
                        <div class="row g-4">
                            <!-- Experience -->
                            <div class="col-lg-6">
                                <div class="text-center rounded bg-secondary p-4">
                                    <h1 class="display-6 text-white">4</h1>
                                    <h5 class="text-light mb-0">Years Of Experience</h5>
                                </div>
                            </div>
                            <!-- Features List -->
                            <div class="col-lg-6">
                                <div class="rounded">
                                    <p class="mb-2"><i class="fa fa-check-circle text-primary me-1"></i> Layanan Eksklusif</p>
                                    <p class="mb-2"><i class="fa fa-check-circle text-primary me-1"></i> Keselamatan Terjamin</p>
                                    <p class="mb-2"><i class="fa fa-check-circle text-primary me-1"></i> Nyaman</p>
                                    <p class="mb-0"><i class="fa fa-check-circle text-primary me-1"></i> Harga Terjangkau</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- About Image -->
                <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.2s">
                    <div class="about-img">
                        <div class="img-1">
                            <img src="<?= base_url('assets/images/about-img.jpg') ?>" class="img-fluid rounded h-100 w-100" alt="About Image">
                        </div>
                        <div class="img-2 mt-3">
                            <img src="<?= base_url('assets/images/mobil1.jpg') ?>" class="img-fluid rounded w-100" alt="Additional About Image">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- About End -->

    <!-- Car Steps Start -->
    <div class="container-fluid steps py-5">
        <div class="container py-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                <h1 class="display-5 text-capitalize text-white mb-3"><span class="text-primary">Pesan Tiket</span></h1>
                <p class="mb-0">Langkah pertama menuju perjalanan tak terlupakan dimulai di sini. Pesan tiket Anda dengan mudah dan nikmati pengalaman perjalanan yang luar biasa.
                </p>
            </div>
            <div class="row g-4">
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="steps-item p-4 mb-4">
                        <h4>Masuk Aplikasi</h4>
                        <p class="mb-0">Silahkan masuk aplikasi dengan mengklik tombol "Masuk" diatas</p>
                        <div class="setps-number">01.</div>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="steps-item p-4 mb-4">
                        <h4>Pilih Jadwal</h4>
                        <p class="mb-0">Selanjutnya pilih jadwal perjalanan Anda! <br> <br></p>
                        <div class="setps-number">02.</div>
                    </div>
                </div>
                <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="steps-item p-4 mb-4">
                        <h4>Pembayaran</h4>
                        <p class="mb-0">Lakukan pembayaran di pool keberangkatan Anda dengan menunjukkan tiket</p>
                        <div class="setps-number">03.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Car Steps End -->


    <!-- Team Start -->
    <div class="container-fluid team pb-5">
        <div class="container pb-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                <h1 class="display-5 text-capitalize mb-3">Customer<span class="text-primary"> Suport</span> Center</h1>
                <p class="mb-0">Kami di sini untuk memastikan pengalaman Anda bersama kami selalu lancar dan memuaskan. Jika ada pertanyaan atau bantuan yang Anda butuhkan, tim dukungan kami siap membantu.
                </p>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="team-item p-4 pt-0">
                        <div class="team-img">
                            <img src="<?= base_url('assets') ?>/images/team-1.jpg" class="img-fluid rounded w-100" alt="Image">
                        </div>
                        <div class="team-content pt-4">
                            <h4>Bapak Doni</h4>
                            <p>Administrasi</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.3s">
                    <div class="team-item p-4 pt-0">
                        <div class="team-img">
                            <img src="<?= base_url('assets') ?>/images/team-2.jpg" class="img-fluid rounded w-100" alt="Image">
                        </div>
                        <div class="team-content pt-4">
                            <h4>Budi</h4>
                            <p>Sopir</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.5s">
                    <div class="team-item p-4 pt-0">
                        <div class="team-img">
                            <img src="<?= base_url('assets') ?>/images/team-3.jpg" class="img-fluid rounded w-100" alt="Image">
                        </div>
                        <div class="team-content pt-4">
                            <h4>Andy</h4>
                            <p>Sopir</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.7s">
                    <div class="team-item p-4 pt-0">
                        <div class="team-img">
                            <img src="<?= base_url('assets') ?>/images/team-4.jpg" class="img-fluid rounded w-100" alt="Image">
                        </div>
                        <div class="team-content pt-4">
                            <h4>Bagus</h4>
                            <p>Sopir</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Team End -->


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