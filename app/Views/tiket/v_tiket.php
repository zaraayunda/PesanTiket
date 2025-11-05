<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tiket</title>
    <link rel="shortcut icon" type="image/png" href="<?= base_url() ?>/assets/images/logos/seodashlogo.png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/assets/css/styles.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

    <div class="container-fluid mt-4">
        <div class="row">
            <div class="col-12">
                <div class="card shadow-sm mb-4">
                    <div class="card-header text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Data Tiket</h4>
                        <div class="d-flex">
                            <input type="text" id="search-input" class="form-control form-control-sm" placeholder="Cari " style="width: 200px;">
                            <button type="button" class="btn btn-sm btn-danger ms-2" data-bs-toggle="modal" data-bs-target="#addModal">
                                <i class="bi bi-plus-circle"></i> Tambah Data
                            </button>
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
                                        <th>Nama Pelanggan</th>
                                        <th>NoHP</th>
                                        <th>Tanggal</th>
                                        <th>Keberangkatan</th>
                                        <th>Tujuan</th>
                                        <th>Jam Berangkat</th>
                                        <th>Status Tiket</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($tiket as $val) : ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $val['idtiket']; ?></td>
                                            <td><?= $val['tanggaltiket']; ?></td>
                                            <td><?= $val['username']; ?></td>
                                            <td><?= $val['nohp']; ?></td>
                                            <td><?= $val['tanggal']; ?></td>
                                            <td><?= $val['keberangkatan']; ?></td>
                                            <td><?= $val['tujuan']; ?></td>
                                            <td><?= $val['jamberangkat']; ?></td>
                                            <td>
                                                <form action="/tiket/updateStatus" method="post">
                                                    <?= csrf_field(); ?>
                                                    <input type="hidden" name="id" value="<?= esc($val['idtiket']); ?>">
                                                    <select name="status" class="form-select" onchange="this.form.submit()">
                                                        <option value="selesai" <?= $val['statustiket'] === 'selesai' ? 'selected' : ''; ?>>Selesai</option>
                                                        <option value="belum selesai" <?= $val['statustiket'] === 'belum selesai' ? 'selected' : ''; ?>>Belum Selesai</option>
                                                    </select>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals for Add, Edit, and Delete User -->

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.min.js"></script>
    <script src="<?= base_url() ?>/assets/js/app.min.js"></script>

    <script>
        $(document).ready(function() {
            // Event handler for updating ticket status


            // Filter table rows based on search input
            $('#search-input').on('keyup', function() {
                const value = $(this).val().toLowerCase();
                $('#datajadwal tbody tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
                });
            });
        });
    </script>

</body>
<?= $this->endSection() ?>