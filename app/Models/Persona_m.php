<?php

namespace App\Models;

use CodeIgniter\Model;

class Persona_m extends Model
{
    protected $table            = 'persona';
    protected $primaryKey       = 'id_persona';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nombre_persona','apellido_persona','telefono_persona','nro_doc'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

}
