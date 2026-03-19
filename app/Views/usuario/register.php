
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reservalo</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?=base_url()?>/adminlte/plugins/fontawesome-free/css/all.min.css">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="<?=base_url()?>/adminlte/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?=base_url()?>/adminlte/css/adminlte.min.css">
</head>
<body class="hold-transition register-page">
<div class="register-box">
  <div class="card card-outline card-danger">
    <div class="card-header text-center">
      <a href="" class="h1">Registro</a>
    </div>
    <div class="card-body">
    <form method="POST" action="<?=base_url('register')?>" autocomplete="off">
    <?= csrf_field();?>
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="Nombre" name="name" id="name" value="<?= set_value('name') ?>" required autofocus>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="Apellido" name="apellido" id="apellido" value="<?= set_value('apellido') ?>" required autofocus>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="Nro documento"  name="dni" id="dni" value="<?= set_value('dni') ?>" required autofocus>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-user"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="Telefono" name="telefono" id="telefono" value="<?= set_value('telefono') ?>" required autofocus>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-phone"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="text" class="form-control" placeholder="User" name="user" id="user" value="<?= set_value('user') ?>" required>
          <div class="input-group-append">
            
            <span class="input-group-text">@</span>
            
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="email" class="form-control" placeholder="Email" name="email" id="email" value="<?= set_value('email')  ?>" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="Password" name="password" id="password" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="repassword" name="repassword" id="repassword" required>
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <!-- /.col -->
          <div class="col-4">
                <button type="submit" class="btn btn-danger ">
                        Registrar
                </button>
          </div>
          <!-- /.col -->
        </div>
      </form>
      <?php if(session()->getFlashdata('errors')!=null):?>
                    <div class="alert alert-danger my-3" role="alert" >
                    <?=  session()->getFlashdata('errors');?>
                    </div>
                    <?php endif; ?>
      <div class="social-auth-links text-center">
       
      <a href="<?= base_url('login-google');?>" class="btn btn-block btn-danger">
          <i class="fab fa-google-plus mr-2"></i> Login con Google 
        </a>
      </div>

      <div class="card-link">
                <div class="text-center" >
                    <a href="<?=base_url('login');?>"  class="text-dark">Iniciar sesión</a>
                </div>
            </div>
    </div>
    <!-- /.form-box -->
  </div><!-- /.card -->
</div>
<!-- /.register-box -->

<!-- jQuery -->
<script src="<?=base_url()?>/adminlte/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="<?=base_url()?>/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="<?=base_url()?>/adminlte/js/adminlte.min.js"></script>
</body>
</html>
