<?php

namespace App\Models;

use CodeIgniter\Model;

class Reserva_m extends Model
{
    protected $table      = 'reserva';
    protected $primaryKey = 'id_reserva';

    protected $useAutoIncrement = true;

    protected $returnType     = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = ['id_cliente', 'id_servicio', 'fecha','hora_inicio','estado'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;
    
    public function contarReservasPorMesPorServicio($año,$mes)
    {
        return $this->select('id_servicio, COUNT(*) as cantidad_reservas')
                    ->where('MONTH(fecha)', $mes)
                    ->where('YEAR(fecha)', $año)
                    ->groupBy('id_servicio')
                    ->findAll();
    }
    public function contarReservasPorMes()
    {
        return $this->select('MONTH(fecha) as mes , COUNT(*) as cantidad_reservas')
                    ->where('YEAR(fecha)', '2024')
                    ->groupBy('MONTH(fecha)')
                    ->findAll();
    }
    public function contarReservasPorDiaPorMes($mes)
    {
        return $this->select('DAYNAME(fecha) AS dia_semana, COUNT(*) as cantidad_reservas')
                    ->where('MONTH(fecha)', $mes)
                    ->groupBy('DAYOFWEEK(fecha)')
                    ->orderBy('cantidad_reservas DESC')
                    ->findAll();
    }
}