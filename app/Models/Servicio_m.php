<?php

namespace App\Models;

use CodeIgniter\Model;

class Servicio_m extends Model
{
    protected $table      = 'servicio';
    protected $primaryKey = 'id_servicio';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['nombre_servicio', 'costo_servicio', 'descripcion_servicio','duracion_servicio'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;
}