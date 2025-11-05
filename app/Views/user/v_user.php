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
                        <h4 class="mb-0">Data Pengguna Sistem</h4>
                        <div class="d-flex">
                            <input type="text" id="search-input" class="form-control form-control-sm" placeholder="Cari" style="width: 200px;">
                            <button type="button" class="btn btn-sm btn-primary ms-2" data-bs-toggle="modal" data-bs-target="#addModal">
                                <i class="bi bi-plus-circle"></i> Tambah Data
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover table-sm" id="datauser">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>ID Pengguna</th>
                                        <th>Username</th>
                                        <th>Email</th>
                                        <th>NoHP</th>
                                        <th>Level</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($user as $val) : ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $val['idpengguna']; ?></td>
                                            <td><?= $val['username']; ?></td>
                                            <td><?= $val['email']; ?></td>
                                            <td><?= $val['nohp']; ?></td>
                                            <td><?= $val['level']; ?></td>
                                            <td><?= $val['status']; ?></td>
                                            <td>
                                                <button type="button" class="btn btn-secondary btn-sm btn-edit"
                                                    data-bs-toggle="modal" data-bs-target="#editModal"
                                                    data-idpengguna="<?= $val['idpengguna']; ?>"
                                                    data-username="<?= $val['username']; ?>"
                                                    data-password="<?= $val['password']; ?>"
                                                    data-email="<?= $val['email']; ?>"
                                                    data-nohp="<?= $val['nohp']; ?>"
                                                    data-level="<?= $val['level']; ?>"
                                                    data-status="<?= $val['status']; ?>">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm btn-delete"
                                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                    data-idpengguna="<?= $val['idpengguna']; ?>">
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
    <form action="/user/save" method="post">
        <!-- Add User Modal -->
        <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addUserModalLabel">Tambah User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>ID</label>
                            <input type="text" class="form-control" name="id" value="<?= $newId ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" class="form-control" name="username">
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" class="form-control" name="password">
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" class="form-control" name="email">
                        </div>
                        <div class="mb-3">
                            <label>NohP</label>
                            <input type="text" class="form-control" name="nohp">
                        </div>
                        <div class="mb-3">
                            <label>Level</label>
                            <select class="form-control level" name="level" id="level">
                                <option value="">Pilih</option>
                                <option value="admin">Admin</option>
                                <option value="pelanggan">Pelanggan</option>
                            </select>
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
    <form action="/user/delete" method="post">
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteUserModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteUserModalLabel">Hapus User</h5>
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
    <form action="/user/update" method="post">
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editUserModalLabel">Edit User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>ID</label>
                            <input type="text" class="form-control id" name="id" readonly>
                        </div>
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" class="form-control username" name="username" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" class="form-control password" name="password" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" class="form-control email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label>NoHP</label>
                            <input type="text" class="form-control nohp" name="nohp" required>
                        </div>
                        <div class="mb-3">
                            <label>Level</label>
                            <select class="form-control level" name="level" id="level" required>
                                <option value="">Pilih</option>
                                <option value="admin">Admin</option>
                                <option value="pelanggan">Pelanggan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Status</label>
                            <select class="form-control status" name="status" id="status" required>
                                <option value="">Pilih</option>
                                <option value="aktif">Aktif</option>
                                <option value="tidak aktif">Tidak Aktif</option>
                            </select>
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
                var userId = $(this).data('idpengguna');
                $('.id').val(userId);
            });

            $('.btn-edit').click(function() {
                var id = $(this).data('idpengguna');
                var username = $(this).data('username');
                var password = $(this).data('password');
                var email = $(this).data('email');
                var nohp = $(this).data('nohp');
                var level = $(this).data('level');
                var status = $(this).data('status');

                $('.id').val(id);
                $('.username').val(username);
                $('.password').val(password);
                $('.email').val(email);
                $('.nohp').val(nohp);
                $('.level').val(level);
                $('.status').val(status);
            });

            // Filter for searching
            $('#search-input').on('keyup', function() {
                var value = $(this).val().toLowerCase();
                $('#datauser tbody tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });

        function generateId(type) {
            let noUrut = parseInt('<?= $row["nourut"] ?? 0 ?>') + 1;
            return 'USR' + noUrut.toString().padStart(4, '0');
        }
    </script>


</body>
<?= $this->endSection() ?>