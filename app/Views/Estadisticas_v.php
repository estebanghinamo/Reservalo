<!DOCTYPE html>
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
                <a href="<?=base_url('estadisticas')?>" class="nav-link  ">Estadísticas</a>
              </li>
            <?php else: ?>  
              <li class="nav-item">
                <a href="<?=base_url('reservas')?>" class="nav-link  ">Mis reservas</a>
              </li>
            <?php endif; ?>    
            <li class="nav-item">
                <a href="<?=base_url('perfil')?>" class="nav-link  ">Mi Perfil</a>
            </li>
            <li class="nav-item">
                <a href="<?=base_url('logout')?>" class="nav-link  ">Cerrar Sesión</a>
            </li>
          <?php else: ?>
            <li class="nav-item">
                <a href="<?=base_url('register')?>" class="nav-link  ">Registrarse</a>
            </li>
            <li class="nav-item">
                <a href="<?=base_url('login')?>" class="nav-link  ">Iniciar Sesión</a>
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
    <section class="content">
      <div class="col-md-6 mx-auto">
        <div class="card bg-danger">
          <div class="card-header">
            <h3 class="card-title">Estadísticas</h3>
          </div>
           
          
          <div class="card-body">
          <form method="POST" action="<?= base_url('estadisticas'); ?>">
            <?= csrf_field(); ?>
              <div class="form-group">
                  <label for="mes">Seleccionar Mes:</label>
                  <input type="month" class="form-control" id="fecha" name="fecha">
              </div>
            <button type="submit" class="btn btn-light">Consultar</button>
          </form>
            <!-- PIE CHART -->
             <br>
            <div class="card">
              <div class="card-header">
                <h3 class="card-title" style="color: black;">Cantidad de Reservas por Servicio en un mes </h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                 
                </div>
              </div>
              <div class="card-body">
                <canvas id="pieChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
              </div>
            </div>
            <!-- BAR CHART -->
            <div class="card">
              <div class="card-header">
                <h3 class="card-title" style="color: black;">Cantidad de reservas por mes</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                  
                </div>
              </div>
              <div class="card-body">
                <div class="chart">
                  <canvas id="barChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                </div>
              </div>
            </div>
            <!-- BAR CHART -->
            <div class="card">
              <div class="card-header" >
                <h3 class="card-title" style="color: black;">Cantidad de reservas por dia de la semana</h3>
                <div class="card-tools">
                  <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                  </button>
                  
                </div>
              </div>
              <div class="card-body">
                <div class="chart">
                <canvas id="anotherBarChart" style="min-height: 250px; height: 250px; max-height: 250px; max-width: 100%;"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->
  <!-- Main Footer -->
  <footer class="main-footer">
    <div class="float-right d-none d-sm-inline">Reservalo</div>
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
<!-- Chart.js -->
<script src="<?= base_url() ?>/adminlte/plugins/chart.js/Chart.min.js"></script>

<script>
  $(function () {
    //-------------
    //- PIE CHART -
    //-------------
    var servicios = <?= $resultado ?>;

    var nombresServicios = servicios.map(function(servicio) {
      return servicio.nombre_servicio;
    });

    var reservasServicios = servicios.map(function(servicio) {
      return servicio.cantidad_reservas;
    });

    var pieChartCanvas = $('#pieChart').get(0).getContext('2d');
    var pieData = {
      labels: nombresServicios,
      datasets: [{
        data: reservasServicios,
        backgroundColor: ['#CC2519', '#D14A41', '#D17973', '#A60B00','#7A0800','#D10E00'],
      }]
    };
    var pieOptions = {
      maintainAspectRatio: false,
      responsive: true,
    };

    new Chart(pieChartCanvas, {
      type: 'pie',
      data: pieData,
      options: pieOptions
    });

    //-------------
    //- BAR CHART -
    //-------------

    // Asegúrate de definir la variable `barChartCanvas` antes de usarla
    var barChartCanvas = $('#barChart').get(0).getContext('2d');
    var meses = <?= $meses ?>;
    var reservasPorMes = <?= $reservasPorMes ?>;

    var barChartData = {
      labels: meses,
      datasets: [
        {
          label: 'Reservas por Mes',
          backgroundColor: 'rgba(255,0,0,1)',  // Color de fondo rojo
          borderColor: 'rgba(255,0,0,1)', 
          data: reservasPorMes
        }
      ]
    };

    var barChartOptions = {
      responsive: true,
      maintainAspectRatio: false,
      datasetFill: false
    };

    // Aquí es donde usas `barChartCanvas`, que ya está definida
    new Chart(barChartCanvas, {
      type: 'bar',
      data: barChartData,
      options: barChartOptions
    });

    //-------------
    //- ANOTHER BAR CHART (for reservas por día de la semana) -
    //-------------
    var reservasPorDia = <?= $resultado3 ?>;

    var diasSemanaCompletos = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];

    var cantidadReservasDia = new Array(7).fill(0); // Inicializa un array con 7 ceros (uno por cada día de la semana)

    reservasPorDia.forEach(function(item) {
      var index = diasSemanaCompletos.indexOf(item.dia_semana);
      if (index !== -1) {
        cantidadReservasDia[index] = item.cantidad_reservas; // Asigna la cantidad de reservas al día correspondiente
      }
    });

    var anotherBarChartCanvas = $('#anotherBarChart').get(0).getContext('2d');
    var anotherBarChartData = {
      labels: diasSemanaCompletos,
      datasets: [{
        label: 'Reservas por Día',
        backgroundColor: 'rgba(255,0,0,1)',  // Color de fondo rojo
        borderColor: 'rgba(255,0,0,1)',      // Color del borde rojo
        data: cantidadReservasDia
      }]
    };

    new Chart(anotherBarChartCanvas, {
      type: 'bar',
      data: anotherBarChartData,
      options: {
        responsive: true,
        maintainAspectRatio: false,
        datasetFill: false
      }
    });
  });
</script>
</body>
</html>