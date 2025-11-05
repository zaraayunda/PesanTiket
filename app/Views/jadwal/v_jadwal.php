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
                        <h4 class="mb-0">Data Jadwal</h4>
                        <div class="d-flex">
                            <input type="text" id="search-input" class="form-control form-control-sm" placeholder="Cari Berdasarkan Tanggal" style="width: 200px;">
                            <button type="button" class="btn btn-sm btn-danger ms-2" data-bs-toggle="modal" data-bs-target="#addModal">
                                <i class="bi bi-plus-circle"></i> Tambah Data
                            </button>
                        </div>
                    </div>
                    <div class="card-body">
                        <!-- <form action="<?= site_url('jadwal/datatgl') ?>" method="post">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="tanggal">Pilih Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary form-control">Tampilkan Data</button>
                                </div>
                            </div>
                        </form> -->
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover table-sm" id="datajadwal">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>ID Jadwal</th>
                                        <th>Tanggal</th>
                                        <th>Keberangkatan</th>
                                        <th>Tujuan</th>
                                        <th>Jam Berangkat</th>
                                        <th>Kuota Kursi</th>
                                        <th>Sisa Kursi</th>
                                        <th>Harga Tiket</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $no = 1; ?>
                                    <?php foreach ($jadwal as $val) : ?>
                                        <tr>
                                            <td><?= $no++; ?></td>
                                            <td><?= $val['idjadwal']; ?></td>
                                            <td><?= $val['tanggal']; ?></td>
                                            <td><?= $val['keberangkatan']; ?></td>
                                            <td><?= $val['tujuan']; ?></td>
                                            <td><?= $val['jamberangkat']; ?></td>
                                            <td><?= $val['kuotakursi']; ?></td>
                                            <td><?= $val['sisakursi']; ?></td>
                                            <td><?= $val['hargatiket']; ?></td>
                                            <td><?= $val['statusjadwal']; ?></td>
                                            <td>
                                                <button type="button" class="btn btn-secondary btn-sm btn-edit"
                                                    data-bs-toggle="modal" data-bs-target="#editModal"
                                                    data-idjadwal="<?= $val['idjadwal']; ?>"
                                                    data-tanggal="<?= $val['tanggal']; ?>"
                                                    data-keberangkatan="<?= $val['keberangkatan']; ?>"
                                                    data-tujuan="<?= $val['tujuan']; ?>"
                                                    data-jamberangkat="<?= $val['jamberangkat']; ?>"
                                                    data-kuotakursi="<?= $val['kuotakursi']; ?>"
                                                    data-hargatiket="<?= $val['hargatiket']; ?>"
                                                    data-statusjadwal="<?= $val['statusjadwal']; ?>">
                                                    <i class="bi bi-pencil-square"></i> Edit
                                                </button>
                                                <button type="button" class="btn btn-danger btn-sm btn-delete"
                                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                    data-idjadwal="<?= $val['idjadwal']; ?>">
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
    <form action="/jadwal/save" method="post">
        <!-- Add User Modal -->
        <div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addJadwalModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addJadwalModalLabel">Tambah Jadwal</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>ID</label>
                            <input type="text" class="form-control" name="id" value="<?= $newId ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label>Tanggal</label>
                            <input type="date" class="form-control" name="tanggal">
                        </div>
                        <div class="mb-3">
                            <label>Keberangkatan</label>
                            <select class="form-control" name="keberangkatan">
                                <option value="">-Pilih-</option>
                                <option value="Solok">Solok</option>
                                <option value="Padang">Padang</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Tujuan</label>
                            <select class="form-control" name="tujuan">
                                <option value="">-Pilih-</option>
                                <option value="Solok">Solok</option>
                                <option value="Padang">Padang</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Jam</label>
                            <input type="time" class="form-control" name="jamberangkat">
                        </div>
                        <div class="mb-3">
                            <label>Kuota Kursi</label>
                            <input type="number" class="form-control" name="kuotakursi">
                        </div>
                        <div class="mb-3">
                            <label>Harga Tiket</label>
                            <input type="number" class="form-control" name="hargatiket">
                        </div>
                        <!-- <div class="mb-3">
                            <label>Status</label>
                            <select class="form-control" name="status">
                                <option value="">-Pilih-</option>
                                <option value="penuh">Penuh</option>
                                <option value="tidak penuh">Tidak Penuh</option>
                            </select>
                        </div> -->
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
    <form action="/jadwal/delete" method="post">
        <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteJadwalModalLabel" aria-hidden="true">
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
    <form action="/jadwal/update" method="post">
        <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editKendaraanModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editKendaraanModalLabel">Edit Data</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label>ID</label>
                            <input type="text" class="form-control id" name="id" value="<?= $newId ?>" readonly>
                        </div>
                        <div class="mb-3">
                            <label>Tanggal</label>
                            <input type="date" class="form-control tanggal" name="tanggal">
                        </div>
                        <div class="mb-3">
                            <label>Keberangkatan</label>
                            <select class="form-control keberangkatan" name="keberangkatan">
                                <option value="">-Pilih-</option>
                                <option value="Solok">Solok</option>
                                <option value="Padang">Padang</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Tujuan</label>
                            <select class="form-control tujuan" name="tujuan">
                                <option value="">-Pilih-</option>
                                <option value="Solok">Solok</option>
                                <option value="Padang">Padang</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label>Jam</label>
                            <input type="time" class="form-control jamberangkat" name="jamberangkat">
                        </div>
                        <div class="mb-3">
                            <label>Kuota Kursi</label>
                            <input type="number" class="form-control kuotakursi" name="kuotakursi">
                        </div>
                        <div class="mb-3">
                            <label>Harga Tiket</label>
                            <input type="number" class="form-control hargatiket" name="hargatiket">
                        </div>
                        <div class="mb-3">
                            <label>Status</label>
                            <select class="form-control statusjadwal" name="statusjadwal">
                                <option value="">-Pilih-</option>
                                <option value="penuh">Penuh</option>
                                <option value="tidak penuh">Tidak Penuh</option>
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
                var userId = $(this).data('idjadwal');
                $('.id').val(userId);
            });

            $('.btn-edit').click(function() {
                var id = $(this).data('idjadwal');
                var tanggal = $(this).data('tanggal');
                var keberangkatan = $(this).data('keberangkatan');
                var tujuan = $(this).data('tujuan');
                var jamberangkat = $(this).data('jamberangkat');
                var kuotakursi = $(this).data('kuotakursi');
                var hargatiket = $(this).data('hargatiket');
                var statusjadwal = $(this).data('statusjadwal');

                $('.id').val(id);
                $('.tanggal').val(tanggal);
                $('.keberangkatan').val(keberangkatan);
                $('.tujuan').val(tujuan);
                $('.jamberangkat').val(jamberangkat);
                $('.kuotakursi').val(kuotakursi);
                $('.hargatiket').val(hargatiket);
                $('.statusjadwal').val(statusjadwal);
            });

            // Filter for searching
            $('#search-input').on('keyup', function() {
                var value = $(this).val().toLowerCase();
                $('#datajadwal tbody tr').filter(function() {
                    $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
                });
            });
        });

        function generateId(type) {
            let noUrut = parseInt('<?= $row["nourut"] ?? 0 ?>') + 1;
            return 'JD' + noUrut.toString().padStart(4, '0');
        }
    </script>


</body>
<?= $this->endSection() ?>