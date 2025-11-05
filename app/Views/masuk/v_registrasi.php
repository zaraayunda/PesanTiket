<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>SeoDash Free Bootstrap Admin Template by Adminmart</title>
  <link rel="shortcut icon" type="image/png" href="<?= base_url('assets') ?>/assets/images/logos/seodashlogo.png" />
  <link rel="stylesheet" href="<?= base_url('assets') ?>/assets/css/styles.min.css" />
</head>

<body>
  <?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger">
      <?= session()->getFlashdata('error') ?>
    </div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success">
      <?= session()->getFlashdata('success') ?>
    </div>
  <?php endif; ?>

  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <div
      class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
      <div class="d-flex align-items-center justify-content-center w-100">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-3">
            <div class="card mb-0">
              <div class="card-body">
                <a href="<?= base_url('assets') ?>/index.html" class="text-nowrap logo-img text-center d-block py-3 w-100">
                  <img src="<?= base_url('assets') ?>/assets/images/logo.png" height="100">
                </a>
                <form action="/login/save" method="post">
                  <div class="mb-3">
                    <label for="idpengguna" class="form-label">ID Pengguna</label>
                    <input type="text" class="form-control" id="idpengguna" name="idpengguna" value="<?= $newId ?>" aria-describedby="textHelp">
                  </div>
                  <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" onchange="cekuser()" aria-describedby="textHelp">
                  </div>
                  <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password">
                  </div>
                  <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" class="form-control" id="email" name="email" aria-describedby="emailHelp">
                  </div>
                  <div class="mb-3">
                    <label for="nohp" class="form-label">NoHP</label>
                    <input type="text" class="form-control" id="nohp" name="nohp" aria-describedby="textHelp">
                  </div>
                  <button type="submit" class="btn btn-danger w-100 py-8 fs-4 mb-4">Sign Up</button>
                </form>
                <div class="d-flex align-items-center justify-content-center">
                  <p class="fs-4 mb-0 fw-bold">Already have an Account?</p>
                  <a class="text-danger fw-bold ms-2" href="<?= site_url('login/login') ?>">Sign In</a>
                </div>

              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <script src="<?= base_url('assets') ?>/assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="<?= base_url('assets') ?>/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>

  <script>
    function generateId(type) {
      let noUrut = parseInt('<?= $row["nourut"] ?? 0 ?>') + 1;
      return 'USR' + noUrut.toString().padStart(4, '0');
    }
  </script>
</body>

</html>