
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
<body class="hold-transition login-page">
<div class="login-box">
  <!-- /.login-logo -->
  <div class="card card-outline card-red">
    <div class="card-header text-center">
      <a href="" class="h1">Iniciar sesión</a>
    </div>
    <div class="card-body">
      <form method="POST" action="<?= base_url('auth');?>" autocomplete="off">
      <?= csrf_field();?>
        <div class="input-group mb-3">
          <input type="email" class="form-control" placeholder="Email" id="email" name="email">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-envelope"></span>
            </div>
          </div>
        </div>
        <div class="input-group mb-3">
          <input type="password" class="form-control" placeholder="Password" id="password" name="password">
          <div class="input-group-append">
            <div class="input-group-text">
              <span class="fas fa-lock"></span>
            </div>
          </div>
        </div>
        <div class="row">
          <!-- /.col -->
          <div class="col-4">
            <button type="submit" class="btn btn-danger btn-sm">Iniciar sesion</button>
          </div>
          <!-- /.col -->
        </div>
      </form>
      <?php if(session()->getFlashdata('errors')!=null):?>
                    <div class="alert alert-danger my-3" role="alert" >
                    <?=  session()->getFlashdata('errors');?>
                    </div>
                    <?php endif; ?>           
      <div class="social-auth-links text-center mt-2 mb-3">
        
        <a href="<?= base_url('login-google');?>" class="btn btn-block btn-danger">
          <i class="fab fa-google-plus mr-2"></i> Login con Google 
        </a>
      </div>
      <!-- /.social-auth-links -->
      
                <div class="card-link">
                    ¿No tienes una cuenta? <a href="<?= base_url('register');?>" class="text-dark">Registrate aquí</a>
                </div>
            
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->
</div>
<!-- /.login-box -->

<!-- jQuery -->
<script src="<?=base_url()?>/adminlte/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="<?=base_url()?>/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="<?=base_url()?>/adminlte/js/adminlte.min.js"></script>
</body>
</html>

