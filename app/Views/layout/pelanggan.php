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
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav mx-auto py-0">
                        <a href="#" class="nav-item nav-link active">Home</a>
                        <a href="<?= site_url('home/about') ?>" class="nav-item nav-link">About</a>
                        <a href="<?= site_url('home/jurusan') ?>" class="nav-item nav-link">Jurusan</a>
                        <a href="<?= site_url('home/contact') ?>" class="nav-item nav-link">Contact</a>
                    </div>
                </div>
                </div>
                <div class="col-4 col-lg-1 d-flex justify-content-end align-items-center gap-3">
                    <!-- Tombol Pesan Layanan -->
                    <button type="button" class="btn btn-primary rounded-pill py-2 px-4" data-bs-toggle="modal" data-bs-target="#modalJadwal">
                        Pesan Tiket
                    </button>

                    <!-- Dropdown Profil -->
                    <div class="dropdown">
                        <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle" style="font-size: 35px;"></i>
                        </a>

                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                            <div class="message-body">
                                <a href="<?= site_url('tiket/riwayatpesanan') ?>" class="d-flex align-items-center gap-2 dropdown-item py-1">
                                    <i class="ti ti-user fs-6"></i>
                                    <p class="mb-0 fs-6">Riwayat Pesanan</p>
                                </a>
                                <a href="<?= site_url('login/logout') ?>" class="btn btn-outline-primary mx-3 mt-2 d-block py-1">Logout</a>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar & Hero End -->

    <!-- Carousel Start -->
    <div class="header-carousel">
        <div id="carouselId" class="carousel slide" data-bs-ride="carousel" data-bs-interval="false">

            <div class="carousel-inner" role="listbox">
                <div class="carousel-item active">
                    <img src="<?= base_url('assets') ?>/images/carousel-2.jpg" class="img-fluid w-100" alt="First slide" />
                    <div class="carousel-caption">
                        <div class="container py-4">
                            <div class="row g-5">
                                <div class="col-lg-6 d-none d-lg-flex fadeInRight animated" data-animation="fadeInRight">
                                    <div class="text-start">
                                        <h1 class="display-5 text-capitalize mb-3"><span class="display-5 text-capitalize mb-3 text-primary">Fifafel Perdana Trans</span></h1>
                                        <p class="display-6 text-white">Nikmati pengalaman tak terlupakan bersama kami!</p>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->

    <!-- Features Start -->
    <div class="container-fluid feature py-5">
        <div class="container py-5">
            <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.1s" style="max-width: 800px;">
                <h1 class="display-5 text-capitalize mb-3"><span class="text-primary">Fifafel</span></h1>
                <p class="mb-0">Kami hadir untuk memberikan pengalaman perjalanan terbaik dengan layanan yang penuh kenyamanan dan fasilitas eksklusif.
                </p>
            </div>
            <div class="row g-4 align-items-center">
                <div class="col-xl-4">
                    <div class="row gy-4 gx-0">
                        <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <span class="fa fa-trophy fa-2x"></span>
                                </div>
                                <div class="ms-4">
                                    <h5 class="mb-3">Layanan First Class</h5>
                                    <p class="mb-0">Nikmati tempat duduk premium dengan fasilitas layaknya first class. Rasakan perbedaan bersama Fifafel!</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 wow fadeInUp" data-wow-delay="0.3s">
                            <div class="feature-item">
                                <div class="feature-icon">
                                    <span class="fa fa-road fa-2x"></span>
                                </div>
                                <div class="ms-4">
                                    <h5 class="mb-3">Perjalanan Nyaman</h5>
                                    <p class="mb-0">Selalu merasa santai dan nyaman sepanjang perjalanan. Fifafel siap menemani Anda dengan layanan terbaik.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12 col-xl-4 wow fadeInUp" data-wow-delay="0.2s">
                    <img src="<?= base_url('assets') ?>/images/minibus.png" class="img-fluid w-100" style="object-fit: cover;" alt="Img">
                </div>
                <div class="col-xl-4">
                    <div class="row gy-4 gx-0">
                        <div class="col-12 wow fadeInUp" data-wow-delay="0.1s">
                            <div class="feature-item justify-content-end">
                                <div class="text-end me-4">
                                    <h5 class="mb-3">Harga Terjangkau</h5>
                                    <p class="mb-0">Tak perlu khawatir soal harga.<br>Kami mengutamakan kepuasan pelanggan tanpa membuat kantong bolong.</p>
                                </div>
                                <div class="feature-icon">
                                    <span class="fa fa-tag fa-2x"></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 wow fadeInUp" data-wow-delay="0.3s">
                            <div class="feature-item justify-content-end">
                                <div class="text-end me-4">
                                    <h5 class="mb-3">Akses Mudah, Layanan Cepat</h5>
                                    <p class="mb-0">Pesan perjalanan Anda kapan saja dan di mana saja lewat aplikasi kami. Nikmati kemudahan mengakses layanan dengan hanya beberapa klik.</p>
                                </div>
                                <div class="feature-icon">
                                    <span class="fa fa-phone fa-2x"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Features End -->


    <!-- Banner Start -->
    <div class="container-fluid banner wow zoomInDown" data-wow-delay="0.1s">
        <div class="container pb-5">
            <div class="banner-item rounded">
                <img src="<?= base_url('assets') ?>/images/banner-1.jpg" class="img-fluid rounded w-100" alt="">
                <div class="banner-content">
                    <h2 class="text-primary">Pesan Tiket Sekarang</h2>
                    <p class="text-white">Rasakan perjalanan yang menyenangkan bersama kami.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Banner End -->



    <div class="modal fade" id="modalJadwal" tabindex="-1" aria-labelledby="modalJadwalLabel" aria-hidden="true" style="z-index: 1055;">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalJadwalLabel">Jadwal Keberangkatan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="text" class="form-control mb-3" id="idpengguna" name="idpengguna" value="<?= session()->get('idpengguna'); ?>" hidden readonly>
                    <label for="">Cari Tanggal Keberangkatan Anda</label>
                    <input type="date" id="search_idperiksa" oninput="cari()" class="form-control mb-3" placeholder="Cari Tanggal Keberangkatan Anda">
                    <table id="example1" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Id Jadwal</th>
                                <th>Tanggal</th>
                                <th>Keberangkatan</th>
                                <th>Tujuan</th>
                                <th>Jam Keberangkatan</th>
                                <th>Sisa Kuota</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 0;
                            $today = date('Y-m-d'); // Mendapatkan tanggal hari ini dalam format YYYY-MM-DD
                            foreach ($jadwal as $d) :
                                if (strtotime($d['tanggal']) >= strtotime($today)): // Hanya tampilkan jika tanggal >= hari ini
                                    $no++;
                            ?>
                                    <tr>
                                        <td><?= $no; ?></td>
                                        <td><?= $d['idjadwal']; ?></td>
                                        <td><?= $d['tanggal']; ?></td>
                                        <td><?= $d['keberangkatan']; ?></td>
                                        <td><?= $d['tujuan']; ?></td>
                                        <td><?= $d['jamberangkat']; ?></td>
                                        <td><?= $d['sisakursi']; ?></td>
                                        <td>
                                            <button type="button" class="btn btn-primary btn-pesan" data-idjadwal="<?= $d['idjadwal']; ?>">Pesan</button>
                                        </td>
                                    </tr>
                            <?php
                                endif;
                            endforeach;
                            ?>
                        </tbody>
                    </table>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function cari() {
            const input = document.getElementById("search_idperiksa").value.toLowerCase();
            const table = document.getElementById("example1");
            const rows = table.getElementsByTagName("tr");

            for (let i = 1; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName("td");
                if (cells.length > 0) {
                    const idPeriksa = cells[2].textContent.toLowerCase();
                    rows[i].style.display = idPeriksa.includes(input) ? "" : "none";
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const buttons = document.querySelectorAll('.btn-pesan');
            buttons.forEach(button => {
                button.addEventListener('click', function() {
                    const idjadwal = this.getAttribute('data-idjadwal');
                    const idpengguna = document.getElementById('idpengguna').value;

                    fetch('<?= base_url("tiket/save"); ?>', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: JSON.stringify({
                                idpengguna: idpengguna,
                                idjadwal: idjadwal
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                alert('Tiket berhasil dipesan!');
                                window.location.href = '<?= base_url("tiket/riwayatpesanan"); ?>';
                            } else {
                                alert('Gagal memesan tiket: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('Terjadi kesalahan saat memesan tiket.');
                        });
                });
            });
        });
    </script>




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