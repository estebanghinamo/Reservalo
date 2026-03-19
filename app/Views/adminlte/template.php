<!DOCTYPE html>
<!--
This is a starter template page. Use this page to start your new project from
scratch. This page gets rid of all links and provides the needed markup only.
-->
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reservalo</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->
  <link rel="stylesheet" href="<?=base_url()?>/adminlte/plugins/fontawesome-free/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?=base_url()?>/adminlte/css/adminlte.min.css">
</head>
<body class="hold-transition layout-top-nav " >
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand-md navbar-red navbar-dark">
    <div class="container">
      <a href="" class="navbar-brand">
        <span class="brand-text font-weight-light">Reservalo</span>
      </a>
      <div class="collapse navbar-collapse order-3" id="navbarCollapse">
        <!-- Left navbar links -->
        <ul class="navbar-nav">
          <li class="nav-item">
            <a href="<?=base_url('inicio')?>" class="nav-link ">Inicio</a>
          </li>
          <li class="nav-item">
            <a href="<?=base_url('servicios')?>" class="nav-link ">Servicios</a>
          </li>
          <?php if(session()->get('logged_in')) : ?>
            <?php if(session()->get('admin')==1) : ?>
              <li class="nav-item">
                <a href="<?=base_url('clientes')?>" class="nav-link ">Clientes</a>
              </li>
              <li class="nav-item">
                <a href="<?=base_url('administradores')?>" class="nav-link  ">Administradores</a>
              </li>
              <li class="nav-item">
                <a href="<?=base_url('estadisticas')?>" class="nav-link  ">Estadisticas</a>
              </li>
            <?php else: ?>  
              <li class="nav-item">
                <a href="<?=base_url('reservas')?>" class="nav-link  ">Mis reservas</a>
              </li>
            <?php endif; ?>    
            <li class="nav-item">
                <a href="<?=base_url('perfil')?>" class="nav-link  ">MiPerfil</a>
            </li>
            <li class="nav-item">
                <a href="<?=base_url('logout')?>" class="nav-link  ">Cerrar Sesion</a>
            </li>
          <?php else: ?>
            <li class="nav-item">
                <a href="<?=base_url('register')?>" class="nav-link  ">Registrarse</a>
            </li>
            <li class="nav-item">
                <a href="<?=base_url('login')?>" class="nav-link  ">Iniciar Sesion</a>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>
  <!-- /.navbar -->

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper";>
    <br>
    <?= $this->renderSection('content');?>  
  </div>
  <!-- /.content-wrapper -->
  <!-- Main Footer -->
  <footer class="main-footer">
    <!-- To the right -->
    <div class="float-right d-none d-sm-inline">
     Reservalo
    </div>
    <!-- Default to the left -->
   
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->

<!-- jQuery -->
<script src="<?=base_url()?>/adminlte/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="<?=base_url()?>/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="<?=base_url()?>/adminlte/js/adminlte.min.js"></script>

</body>
</html>
