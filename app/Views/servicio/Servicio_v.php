  
   <?= $this->extend('adminlte/template'); ?>
   <?= $this->section('content'); ?>
   <section class="content">
   <div class="col-md-10 mx-auto">
            <div class="card  bg-danger">
              <div class="card-header">
                <h3 class="card-title">Nuestros servicios</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body">
                <!-- we are adding the accordion ID so Bootstrap's collapse plugin detects it -->
                <div id="accordion">
                <?php foreach ($servicios as $index => $servicio) : ?>
                  <div class="card ">
                    <div class="card-header">
                      <h4 class="card-title w-100">
                        <a class="d-block w-100" data-toggle="collapse" href="#collapse<?php echo $index; ?>" style="color: black;">
                        <?php echo $servicio['nombre_servicio']; ?>
                        </a>
                      </h4>
                    </div>
                    <div id="collapse<?php echo $index; ?>" class="collapse show" data-parent="#accordion">
                      <div class="card-body">
                        <h6 style="color: black;">
                            Descripcion: <?php echo $servicio['descripcion_servicio']; ?> <br>
                            Costo: <?php echo $servicio['costo_servicio']; ?> <br>
                            <a href="<?=base_url('horarios/fecha/')?><?php echo $servicio['id_servicio'];?>" class="card-link" style="color: red;">Ver Horarios</a>
                            <?php if(session()->get('admin')==1) : ?>
                                <a class="card-link" href="modificarServicio/<?php echo $servicio['id_servicio'];?>" style="color: red;" >Modificar Servicio</a> 
                                <a class="card-link" href="eliminarServicio/<?php echo $servicio['id_servicio'];?>" style="color: red;" >Eliminar Servicio</a>
                            <?php endif; ?>  
                        </h6>
                      </div>
                    </div>
                  </div>
                <?php endforeach ; ?>
                </div>
                <?php if(session()->get('admin')==1) : ?>
                    <a class="card-link"   href="crearServicio/" style="color: white;">Crear Servicio</a> 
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
<?= $this->endSection(); ?>