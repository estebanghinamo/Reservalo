<?= $this->extend('plantilla/template');?>
<?= $this->section('content');?>
<div class="card shadow-lg form-signin">
            <div class="card-body p-5">
                <h1 class="fs-4 card-title fw-bold mb-4">Modificar Servicio</h1>
                <form method="POST" action="<?=base_url('modificarServicio/'.$servicio['id_servicio'])?>" autocomplete="off">
                    <?= csrf_field();?>
                    <input type="hidden" name="_method" value="put">
                    <input type="hidden" name="id_servicio" value=" <?= $servicio['id_servicio'];?>">
                
                    <div class="mb-3">
                        <label class="mb-2" for="nombre_servicio">Nombre</label>
                        <input type="text" class="form-control" name="nombre_servicio" id="nombre_servicio" value="<?= $servicio['nombre_servicio'] ?>" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="mb-2" for="costo_servicio">Costo</label>
                        <input type="text" class="form-control" name="costo_servicio" id="costo_servicio" value="<?= $servicio['costo_servicio'] ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="mb-2" for="descripcion_servicio">Descripcion</label>
                        <input type="text" class="form-control" name="descripcion_servicio" id="descripcion_servicio" value="<?= $servicio['descripcion_servicio'] ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Modificar
                    </button>
                </form>
                <?php if(session()->getFlashdata('errors')!=null):?>
                    <div class="alert alert-danger my-3" role="alert" >
                    <?=  session()->getFlashdata('errors');?>
                    </div>
                    <?php endif; ?>
            </div>
</div>
<?= $this->endSection('');?>