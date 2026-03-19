<?= $this->extend('plantilla/template');?>
<?= $this->section('content');?>
<div class="card shadow-lg form-signin">
            <div class="card-body p-5">
                <h1 class="fs-4 card-title fw-bold mb-4">Registrar Servicio</h1>
                <form method="POST" action="<?=base_url('crearServicio')?>" autocomplete="off">
                    <?= csrf_field();?>
                    <div class="mb-3">
                        <label class="mb-2" for="nombre_servicio">Nombre</label>
                        <input type="text" class="form-control" name="nombre_servicio" id="nombre_servicio" value="<?= set_value('nombre_servicio') ?>" required autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="mb-2" for="costo_servicio">Costo</label>
                        <input type="text" class="form-control" name="costo_servicio" id="costo_servicio" value="<?= set_value('costo_servicio') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="mb-2" for="descripcion_servicio">Descripcion</label>
                        <input type="text" class="form-control" name="descripcion_servicio" id="descripcion_servicio" value="<?= set_value('descripcion_servicio') ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Registrar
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