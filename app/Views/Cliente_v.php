     
     
  
   <?= $this->extend('adminlte/template'); ?>
   <?= $this->section('content'); ?>
   <!-- Main content -->
   <section class="content">
   <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Clientes</h3>

                <div class="card-tools">
                <form method="POST" action="<?= base_url('clientes'); ?>">
                <?= csrf_field(); ?>
                   <div class="input-group input-group-sm" style="width: 300;">
                   
                        <input type="text"  class="form-control float-right" placeholder="Ingrese un dni" id="dni" name="dni">
                            <div class="input-group-append">
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-search"></i>
                            </button>
                            </div>
                   
                  </div>
                  </form>
                </div>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Nombre</th>
                      <th>Apellido</th>
                      <th>Dni</th>
                      <th>Telefono</th>
                      <th>Email</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php foreach ($personas as $persona): ?>
                    <tr>
                      <td><?=$persona['id_persona']?></td>
                      <td><?=$persona['nombre_persona']?></td>
                      <td><?=$persona['apellido_persona']?></td>
                      <td><?=$persona['nro_doc']?></td>
                      <td><?=$persona['telefono_persona']?></td>
                      <td><?=$persona['email']?></td>
                    </tr>
                    <?php endforeach; ?>
                    <tr>
                      
                    </tr>
                    <tr>
                      
                    </tr>
                    <tr>
                      
                    </tr>
                    <tr>
                      
                    </tr>
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
    </section>
    <!-- /.content -->
    <?= $this->endSection(); ?>
   