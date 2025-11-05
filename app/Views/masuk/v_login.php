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
  <?php if (session()->getFlashdata('success')): ?>
    <script>
      alert("<?= session()->getFlashdata('success'); ?>");
    </script>
  <?php endif; ?>

  <?php if (session()->getFlashdata('msg')): ?>
    <script>
      alert("<?= session()->getFlashdata('msg'); ?>");
    </script>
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
                <form action="<?= base_url('login/ceklogin') ?>" method="post">
                  <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" name="username" id="username" required>
                  </div>
                  <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" name="password" id="password" required>
                  </div>
                 
                  <button type="submit" class="btn btn-danger w-100 py-8 fs-4 mb-4">Sign In</button>
                </form>
                <div class="d-flex align-items-center justify-content-center">
                  <p class="fs-4 mb-0 fw-bold">Belum Punya Akun?</p>
                  <a class="text-danger fw-bold ms-2" href="<?= site_url('login/registrasi') ?>">Create an account</a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
</body>

</html>