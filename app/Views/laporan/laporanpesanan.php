<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pesanan Tiket</title>
    <link rel="shortcut icon" type="image/png" href="<?= base_url() ?>/assets/images/logos/seodashlogo.png" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.min.css">
    <link rel="stylesheet" href="<?= base_url() ?>/assets/css/styles.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<div class="col-sm-12">
    <div class="page-content-wrapper">
        <div class="row">
            <div class="col-12">
                <div class="card m-b-30">
                    <div class="card-body">
                        <br>

                        <!-- Form untuk Pilih Tanggal Awal dan Akhir -->
                        <form action="<?= site_url('laporan/cetaklappesanan') ?>" method="post">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label for="tanggalawal">Tanggal Awal</label>
                                    <input type="date" name="tanggalawal" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label for="tanggalakhir">Tanggal Akhir</label>
                                    <input type="date" name="tanggalakhir" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label>&nbsp;</label>
                                    <button type="submit" class="btn btn-primary form-control">Tampilkan Laporan</button>
                                </div>
                            </div>
                        </form>

                        <div id="datatable_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4 no-footer">
                            <div class="row">
                                <div class="col-sm-12" id="div1">
                                    <!-- Header Laporan -->
                                    <div class="text-center my-4">
                                        <img src="<?= base_url('assets/images/logo.png') ?>" width="80" class="mb-2">
                                        <h4 class="mb-0">Fifafel Perdana Trans</h4>
                                        <h4 class="mb-0">Laporan Pesanan Tiket</h4>
                                        <p class="text-muted">Jl. Sutomo Simpang Haru</p>
                                    </div>

                                    <div class="row">
                                        <div class="col-12 table-responsive">
                                            <br>
                                            <br>
                                            <p><strong>Tanggal Laporan: </strong><?= isset($tgla) && isset($tglb) ? $tgla . ' -sampai dengan- ' . $tglb : 'Tidak ada tanggal yang dipilih'; ?></p>
                                            <table class="table table-bordered table-striped">
                                                <thead>
                                                    <tr role="row">
                                                        <th>No</th>
                                                        <th>ID Tiket</th>
                                                        <th>Nama Pelanggan</th>
                                                        <th>NoHP</th>
                                                        <th>Tanggal Pesan</th>
                                                        <th>Keberangkatan</th>
                                                        <th>Tujuan</th>
                                                        <th>Tanggal Keberangkatan</th>
                                                        <th>Jam</th>
                                                        <th>Harga Tiket</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $no = 0;
                                                    $semua = 0;
                                                    foreach ($data as $val) {
                                                        $s = $val['hargatiket'];
                                                        $semua = $s + $semua;
                                                        $no++; ?>
                                                        <tr role="row" class="odd">
                                                            <td><?= $no; ?></td>
                                                            <td><?= $val['idtiket'] ?></td>
                                                            <td><?= $val['username'] ?></td>
                                                            <td><?= $val['nohp'] ?></td>
                                                            <td><?= $val['tanggaltiket'] ?></td>
                                                            <td><?= $val['keberangkatan'] ?></td>
                                                            <td><?= $val['tujuan'] ?></td>
                                                            <td><?= $val['tanggal'] ?></td>
                                                            <td><?= $val['jamberangkat'] ?></td>
                                                            <td><?= number_format($val['hargatiket'], 0, ',', '.') ?></td>
                                                        </tr>
                                                    <?php } ?>
                                                    <tr>
                                                        <td colspan="8">Total</td>
                                                        <td colspan="2" align="right">Rp. <?= number_format($semua, 0, ',', '.') ?></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <p>Padang, <?= date('d/M/y') ?></p>
                                        <br><br><br>
                                        <p>Kasir</p><br>
                                    </div>
                                </div>
                                <div class="row no-print">
                                    <div class="col-12">
                                        <button onclick="printContent('div1')" class="btn btn-primary">
                                            <i class="fa fa-print"></i> Print
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.min.js"></script>
<script src="<?= base_url() ?>/assets/js/app.min.js"></script>

<script>
    function printContent(el) {
        var restorepage = document.body.innerHTML;
        var printcontent = document.getElementById(el).innerHTML;
        document.body.innerHTML = printcontent;
        window.print();
        document.body.innerHTML = restorepage;
    }
</script>

<?= $this->endSection() ?>