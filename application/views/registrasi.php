<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login Kopi Kita</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
  <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <style>
    .bg-gradient-danger {
      background-image: url('<?php echo base_url('assets/img/backgroundregister.jpg'); ?>');
      background-size: cover;
      background-position: center;
    }

    /* Style for the input focus and hover */
    .form-control-user:focus, .form-control-user:hover {
      border-color: #D2B48C;
      box-shadow: 0 0 5px #D2B48C;
    }

    /* For the eye icon in the password field */
    .input-group-text {
      cursor: pointer;
    }
  </style>
  <script>
    function togglePassword(id, iconId) {
      var passwordField = document.getElementById(id);
      var eyeIcon = document.getElementById(iconId);

      if (passwordField.type === "password") {
        passwordField.type = "text";
        eyeIcon.classList.remove('fa-eye-slash');
        eyeIcon.classList.add('fa-eye');
      } else {
        passwordField.type = "password";
        eyeIcon.classList.remove('fa-eye');
        eyeIcon.classList.add('fa-eye-slash');
      }
    }
  </script>
</head>
<body class="bg-gradient-danger">
  <div class="container">
    <div class="card o-hidden border-0 shadow-lg col-lg-6 my-5 mx-auto">
      <div class="card-body p-0">
        <div class="row">
          <div class="col-lg">
            <div class="p-5">
              <div class="text-center">
                <h1 class="h4 text-gray-900 mb-4">Daftar Member Kopi Kita</h1>
              </div>
              <form method="post" action="<?php echo base_url('registrasi/index') ?>" class="user">
                <div class="form-group">
                  <input type="text" class="form-control form-control-user" id="exampleInputEmail" placeholder="Nama Lengkap Anda" name="nama">
                  <?php echo form_error('nama', '<div class="text-danger small ml-3">', '</div>') ?>
                </div>

                <div class="form-group">
                  <input type="text" class="form-control form-control-user" id="exampleInputEmail" placeholder="Username Anda" name="username">
                  <?php echo form_error('username', '<div class="text-danger small ml-3">', '</div>') ?>
                </div>
                <div class="form-group row">
                  <div class="col-sm-6 mb-3 mb-sm-0">
                    <div class="input-group">
                      <input type="password" class="form-control form-control-user" id="exampleInputPassword" placeholder="Password" name="password_1">
                      <div class="input-group-append">
                        <span class="input-group-text" onclick="togglePassword('exampleInputPassword', 'eyeIcon1')">
                          <i class="fa fa-eye-slash" id="eyeIcon1"></i>
                        </span>
                      </div>
                    </div>
                    <?php echo form_error('password_1', '<div class="text-danger small ml-3">', '</div>') ?>
                  </div>
                  <div class="col-sm-6">
                    <div class="input-group">
                      <input type="password" class="form-control form-control-user" id="exampleRepeatPassword" placeholder="Ulangi Password" name="password_2">
                      <div class="input-group-append">
                        <span class="input-group-text" onclick="togglePassword('exampleRepeatPassword', 'eyeIcon2')">
                          <i class="fa fa-eye-slash" id="eyeIcon2"></i>
                        </span>
                      </div>
                    </div>
                    <?php echo form_error('password_2', '<div class="text-danger small ml-3">', '</div>') ?>
                  </div>
                </div>
                <button type="submit" class="btn btn-danger btn-user btn-block">Daftar Member</button>
              </form>
              <hr>
              <div class="text-center">
                <a class="small" href="<?php echo base_url('auth/login') ?>" style="color: red;">Sudah Punya Akun? Silahkan Login!</a>
              </div>
              
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- Informasi Tentang Perusahaan -->
    <div class="card o-hidden border-0 shadow-lg my-5">
          <div class="card-body p-0">
            <div class="row">
              <div class="col-lg-12">
                <div class="p-5">
                  <div class="text-center">
                    <h5 class="h5 text-gray-900 mb-4">Keuntungan Menjadi Member Kopi Kita!!</h5>
                    <p>Dengan menjadi member kopi kita, anda akan mendapat keuntungan seperti mendapat potongan 50%, mendapatkan merchandise
                        dan akan dapat melakukan pemesanan melalui website ini, tunggu apa lagi!
                    </p>
                    <div class="row">
                      <div class="col-4">
                        <img src="<?php echo base_url('assets/img/produk1.jpg'); ?>" class="img-fluid" alt="Product 1">
                      </div>
                      <div class="col-4">
                        <img src="<?php echo base_url('assets/img/produk2.jpg'); ?>" class="img-fluid" alt="Product 2">
                      </div>
                      <div class="col-4">
                        <img src="<?php echo base_url('assets/img/produk3.jpg'); ?>" class="img-fluid" alt="Product 3">
                      </div>
  </div>
</body>
</html>
