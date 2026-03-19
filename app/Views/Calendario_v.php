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
  <!-- Tempusdominus Bootstrap 4 -->
  <link rel="stylesheet" href="<?=base_url()?>/adminlte/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="<?=base_url()?>/adminlte/css/adminlte.min.css">
</head>
<body class="hold-transition layout-top-nav">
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
  <div class="content-wrapper">
  <br>
    <!-- Main content -->
    <section class="content">
          <div class="col-md-10 mx-auto">
          <div class="card  bg-danger">
              <div class="card-header">
                <h3 class="card-title">Seleccione una fecha</h3>
              </div>
              <div class="card-body">
                <form id="reservationForm" method="POST" action="<?=base_url('horarios')?>" autocomplete="off">
                    <div class="form-group">
                      
                      <div class="input-group date" id="reservationdate" data-target-input="nearest">
                          <input type="text" id="dp1" class="form-control datetimepicker-input" name="date" placeholder="Pick Date" readonly data-target="#reservationdate"/>
                          <div class="input-group-append" data-target="#reservationdate" data-toggle="datetimepicker">
                              <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                          </div>
                      </div>
                    </div>
                    <input type="hidden" name="id_servicio" id="id_servicio" value="<?=$servicio['id_servicio'];?>">
                    <button type="submit" class="btn btn-light" id="reserveButton" disabled>Ver horarios</button>
                </form>
              </div>
            </div>
          </div>
                <?php if(session()->getFlashdata('errors') != null): ?>
                  <div class="alert alert-danger my-3" role="alert">
                    <?= session()->getFlashdata('errors'); ?>
                  </div>
                <?php endif; ?>                 
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
      <!-- Default box -->
        
    </section>
    <!-- /.content -->
  </div>
  <!-- Main Footer -->
  <footer class="main-footer">
    <!-- To the right -->
    <div class="float-right d-none d-sm-inline">
     Reservalo
    </div>
    <!-- Default to the left -->
   
  </footer>
</div>

<!-- jQuery -->
<script src="<?=base_url()?>/adminlte/plugins/jquery/jquery.min.js"></script>
<!-- Bootstrap 4 -->
<script src="<?=base_url()?>/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- Moment.js -->
<script src="<?=base_url()?>/adminlte/plugins/moment/moment.min.js"></script>
<!-- Tempusdominus Bootstrap 4 -->
<script src="<?=base_url()?>/adminlte/plugins/tempusdominus-bootstrap-4/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- AdminLTE App -->
<script src="<?=base_url()?>/adminlte/js/adminlte.min.js"></script>

<script>
  $(function () {
    // Date picker
    $('#reservationdate').datetimepicker({
       format: 'YYYY-MM-DD'
    });

    // Enable the submit button when a date is selected
    $('#reservationdate').on("change.datetimepicker", function(e) {
        $('#reserveButton').prop('disabled', false);
    });
  });
</script>

</body>
</html>