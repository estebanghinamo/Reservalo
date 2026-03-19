
     
                    
  <?= $this->extend('adminlte/template'); ?>
   <?= $this->section('content'); ?>
   <section class="content">
   <div class="col-md-10 mx-auto">
            <div class="card  bg-danger">
              <div class="card-header">
                <h3 class="card-title">Tus reservas</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <!-- we are adding the accordion ID so Bootstrap's collapse plugin detects it -->
                <div id="accordion">
                <?php foreach ($reserva as $index => $reserva) : ?>
                  <div class="card ">
                    <div class="card-header">
                      <h4 class="card-title w-100">
                        <a class="d-block w-100" data-toggle="collapse" href="#collapse<?php echo $index; ?>" style="color: black;">
                        <?php echo "Reserva º".$index+1; ?>
                        </a>
                      </h4>
                    </div>
                    <div id="collapse<?php echo $index; ?>" class="collapse show" data-parent="#accordion">
                      <div class="card-body">
                        <h6 style="color: black;">
                            Fecha: <?php echo $reserva['fecha']; ?></p> <br>
                            Hora de inicio: <?php echo $reserva['hora_inicio']; ?></p> <br>
                        </h6>
                      </div>
                    </div>
                  </div>
                <?php endforeach ; ?>
                </div>                 
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <!-- /.col -->
      <!-- Default box -->
        
    </section>
    <!-- /.content -->
<?= $this->endSection(); ?>