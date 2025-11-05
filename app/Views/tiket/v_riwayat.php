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
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,400;0,700;0,900&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">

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

    <style>
        /* Header and footer styling */
        .custom-header,
        .custom-footer {
            background-color: #f8f9fa;
            padding: 10px 20px;
            border-bottom: 1px solid #ddd;
        }

        .custom-header h1,
        .custom-footer p {
            margin: 0;
            color: #343a40;
        }

        .btn-back {
            background-color: rgb(255, 0, 0);
            color: #fff;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-back:hover {
            background-color: rgb(179, 0, 0);
        }
    </style>
</head>

<body>
    <!-- Header -->
    <div class="custom-header d-flex justify-content-center align-items-center position-relative bg-light border-bottom p-3">
        <h1 class="text-center w-100 m-0">Fifafel-Perdana Trans</h1>

    </div>


    <!-- Main Content -->
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Data Tiket</h4>
                        <div class="d-flex">
                            <input type="text" id="search-input" class="form-control form-control-sm" placeholder="Cari Tiket..." style="width: 220px;">
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover table-sm" id="datajadwal">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>ID</th>
                                        <th>Tanggal Pesan</th>
                                        <th>Tanggal Keberangkatan</th>
                                        <th>Keberangkatan</th>
                                        <th>Tujuan</th>
                                        <th>Inti</th>
                                        <th>Jam Berangkat</th>
                                        <th>Cetak Tiket</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;

                                    // Mengurutkan array $tiket berdasarkan key 'tanggal' secara ascending
                                    usort($tiket, function ($a, $b) {
                                        return strtotime($a['tanggaltiket']) - strtotime($b['tanggaltiket']);
                                    });

                                    foreach ($tiket as $val) :
                                    ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $val['idtiket']; ?></td>
                                            <td><?= date('d-m-Y', strtotime($val['tanggaltiket'])); ?></td>
                                            <td><?= date('d-m-Y', strtotime($val['tanggal'])); ?></td>
                                            <td><?= $val['keberangkatan']; ?></td>
                                            <td><?= $val['tujuan']; ?></td>
                                            <td>INTI INTERNASIONAL</td>
                                            <td><?= date('H:i', strtotime($val['jamberangkat'])); ?></td>
                                            <td>
                                                <button type="button" class="btn btn-primary btn-sm btn-print"
                                                    data-idtiket="<?= $val['idtiket']; ?>"
                                                    data-tanggal="<?= $val['tanggal']; ?>"
                                                    data-jamberangkat="<?= $val['jamberangkat']; ?>"
                                                    data-keberangkatan="<?= $val['keberangkatan']; ?>"
                                                    data-tujuan="<?= $val['tujuan']; ?>"
                                                    data-hargatiket="<?= $val['hargatiket']; ?>">
                                                    <i class="fa fa-print"></i> Cetak Tiket
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <button class="btn btn-danger btn-sm position-right start-0 ms-3" onclick="window.history.back()">
                    <i class="fas fa-arrow-left"></i> Kembali
                </button>
            </div>

        </div>


    </div>

    <!-- Footer -->
    <div class="custom-footer text-center">
        <p>&copy; 2025 Fifafel-Perdana Trans. Semua Hak Dilindungi.</p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            // Filter table rows based on search input
            $('#search-input').on('keyup', function() {
                const value = $(this).val().toLowerCase();
                $('#datajadwal tbody tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
        });

        $(document).on('click', '.btn-print', function() {
            var idTiket = $(this).data('idtiket');
            var tanggal = $(this).data('tanggal');
            var jamBerangkat = $(this).data('jamberangkat');
            var keberangkatan = $(this).data('keberangkatan');
            var tujuan = $(this).data('tujuan');
            var hargaTiket = $(this).data('hargatiket');

            var printContent = `
        <div class="print-container">
            <div class="print-header">
                <img src="<?= base_url('assets') ?>/assets/images/logo.png" height="50" alt="Logo" style="margin-bottom: 20px;">
                <h3>Nomor Tiket: ${idTiket}</h3>
                <p>Tanggal: ${tanggal} || Jam Berangkat: ${jamBerangkat} WIB</p>
                <p>Rute Perjalanan: ${keberangkatan} - ${tujuan}</p>
            </div>
            <div class="content">
                <p><strong>Harga Tiket:</strong> ${hargaTiket}</p>
                <canvas id="qrcode" style="margin: 20px auto;"></canvas>
            </div>
            <div class="print-footer">
                <p>Silakan serahkan atau catat nomor tiket ini, lalu serahkan ke bagian administrasi di Pool Keberangkatan.</p>
            </div>
        </div>
    `;

            var printWindow = window.open('', '', 'height=600,width=400');
            printWindow.document.write('<html><head><title>Cetak Nomor Tiket</title>');

            // Tambahkan CSS untuk tampilan cetak
            printWindow.document.write(`
        <style>
            body {
                font-family: 'Arial', sans-serif;
                background-color: #f0f8ff;
                margin: 0;
                padding: 0;
            }
            .print-container {
                width: 100%;
                height: 100%;
                display: flex;
                flex-direction: column;
                justify-content: center;
                align-items: center;
                text-align: center;
                padding: 40px;
                box-sizing: border-box;
            }
            .print-header {
                background-color: #ffffff;
                color: #000000;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                margin-bottom: 20px;
                max-width: 90%;
            }
            .print-header h3 {
                font-size: 24px;
                margin: 0;
                color: #000000;
            }
            .print-header p {
                margin: 5px 0;
                color: #000000;
            }
            .content p {
                font-size: 18px;
                color: #000000;
            }
            .print-footer {
                margin-top: 10px;
                font-size: 14px;
                color: #000000;
                text-align: center;
            }
            .print-footer p {
                margin: 0;
                font-style: italic;
                color: #000000;
            }
        </style>
    `);

            printWindow.document.write('</head><body>');
            printWindow.document.write(printContent);
            printWindow.document.write('</body></html>');
            printWindow.document.close();

            // Tunggu sampai dokumen selesai, lalu generate QR Code
            printWindow.onload = function() {
                var canvas = printWindow.document.getElementById("qrcode");
                QRCode.toCanvas(canvas, `Nomor Tiket: ${idTiket}\nRute: ${keberangkatan} - ${tujuan}\nHarga: ${hargaTiket}`, function(error) {
                    if (error) console.error(error);
                });

                // Cetak setelah QR Code selesai
                setTimeout(() => printWindow.print(), 500);
            };
        });
    </script>

</body>

</html>