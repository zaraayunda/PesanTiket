<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pengguna Sistem</title>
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
                        <h4 class="mb-0">Data Kendaraan</h4>
                        <div class="d-flex">
                            <input type="text" id="search-input" class="form-control form-control-sm" placeholder="Cari" style="width: 200px;">
                            <button type="button" class="btn btn-sm btn-danger ms-2" data-bs-toggle="modal" data-bs-target="#addModal">
                                <i class="bi bi-plus-circle"></i> Tambah Data
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover table-sm" id="datakendaraan">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>ID Kendaraan</th>
                                        <th>Nama Kendaraan</th>
                                        <th>Plat</th>
                                        <th>Kapasitas</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($kendaraan as $val) : ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $val['idkendaraan']; ?></td>
                                            <td><?= $val['namakendaraan']; ?></td>
                                            <td><?= $val['platkendaraan']; ?></td>
                                            <td><?= $val['kapasitas']; ?></td>
                                            <td>
                                                <button type="button" class="btn btn-secondary btn-sm btn-edit"
                                                    data-bs-toggle="modal" data-bs-target="#editModal"
                                                    data-idkendaraan="<?= $val['idkendaraan']; ?>"
                                                    data-namakendaraan="<?= $val['namakendaraan']; ?>"
                                                    data-platkendaraan="<?= $val['platkendaraan']; ?>"
                                                    data-kapasitas="<?= $val['kapasitas']; ?>">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm btn-delete"
                                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                    data-idkendaraan="<?= $val['idkendaraan']; ?>">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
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
    <form action="/kendaraan/save" method="post">
        <!-- Add User Modal -->
        <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addKendaraanModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addKendaraanModalLabel">Tambah Kendaraan</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>ID</label>
                            <input type="text" class="form-control" name="id" value="<?= $newId ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label>Nama Kendaraan</label>
                            <input type="text" class="form-control" name="namakendaraan">
                        </div>
                        <div class="mb-3">
                            <label>Plat Kendaraan</label>
                            <input type="text" class="form-control" name="platkendaraan">
                        </div>
                        <div class="mb-3">
                            <label>Kapasitas</label>
                            <input type="text" class="form-control" name="kapasitas">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Delete User Modal -->
    <form action="/kendaraan/delete" method="post">
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteKendaraanModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteKendaraanModalLabel">Hapus Data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <h3>Apakah Anda Yakin Menghapus Data Ini?</h3>
                    </div>
                    <div class="modal-footer">
                        <input type="hidden" name="id" class="id" value="">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-danger">Ya</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <!-- Edit User Modal -->
    <form action="/kendaraan/update" method="post">
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editKendaraanModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editKendaraanModalLabel">Edit User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>ID</label>
                            <input type="text" class="form-control id" name="id" readonly>
                        </div>
                        <div class="mb-3">
                            <label>Nama Kendaraan</label>
                            <input type="text" class="form-control namakendaraan" name="namakendaraan" required>
                        </div>
                        <div class="mb-3">
                            <label>Plat Kendaraan</label>
                            <input type="text" class="form-control platkendaraan" name="platkendaraan" required>
                        </div>
                        <div class="mb-3">
                            <label>Kapasitas</label>
                            <input type="text" class="form-control kapasitas" name="kapasitas" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.min.js"></script>
    <script src="<?= base_url() ?>/assets/js/app.min.js"></script>

    <script>
        $(document).ready(function() {
            $('.btn-delete').click(function() {
                var userId = $(this).data('idkendaraan');
                $('.id').val(userId);
            });

            $('.btn-edit').click(function() {
                var id = $(this).data('idkendaraan');
                var namakendaraan = $(this).data('namakendaraan');
                var platkendaraan = $(this).data('platkendaraan');
                var kapasitas = $(this).data('kapasitas');

                $('.id').val(id);
                $('.namakendaraan').val(namakendaraan);
                $('.platkendaraan').val(platkendaraan);
                $('.kapasitas').val(kapasitas);
            });

            // Filter for searching
            $('#search-input').on('keyup', function() {
                var value = $(this).val().toLowerCase();
                $('#datakendaraan tbody tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });

        function generateId(type) {
            let noUrut = parseInt('<?= $row["nourut"] ?? 0 ?>') + 1;
            return 'KDR' + noUrut.toString().padStart(4, '0');
        }
    </script>


</body>
<?= $this->endSection() ?>