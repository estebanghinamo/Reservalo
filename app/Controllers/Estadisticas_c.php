<?php

namespace App\Controllers;

use App\Models\Reserva_m;
use App\Models\Servicio_m;

class Estadisticas_c extends BaseController
{
    public function index()
    {
        if(!$this->session->logged_in)
        {
            return redirect()->to('');
        }
        $año='2024'; //valor por defecto
        $mes='01'; //valor por defecto
        $post = $this->request->getPost(['fecha']);
        
        if (!empty($post['fecha'])) {
            // Separar año y mes usando explode
            list($año, $mes) = explode('-', $post['fecha']);
        }
        $reservaModel = new Reserva_m();
        $servicioModel = new Servicio_m();
        $resultado = [];
        $reservasPorServicio = $reservaModel->contarReservasPorMesPorServicio($año,$mes);
        if ($reservasPorServicio != null) { 
            foreach ($reservasPorServicio as $row) {
                $servicio = $servicioModel->where('id_servicio', $row['id_servicio'])->first();
                $resultado[] = [
                    'nombre_servicio' => $servicio['nombre_servicio'],
                    'cantidad_reservas' => $row['cantidad_reservas']
                ];
            }
        } 
         // Para el gráfico de Barras por Mes
         $resultado2 = $reservaModel->contarReservasPorMes();
         // Array de nombres de meses
         $meses = [
             1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
             5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
             9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
         ];
         // Inicializar array para almacenar datos de reservas por mes
         $reservasPorMes = array_fill(1, 12, 0);
         // Llenar los datos de reservas según los meses obtenidos
         if ($resultado2 != null) { 
             foreach ($resultado2 as $row) {
                 $reservasPorMes[(int)$row['mes']] = $row['cantidad_reservas'];
             }
         }
        $resultado3 = $reservaModel->contarReservasPorDiaPorMes($mes);
      
           $data = [
            'resultado' => json_encode($resultado),
            'meses' => json_encode(array_values($meses)),
            'reservasPorMes' => json_encode(array_values($reservasPorMes)),
            'resultado3' => json_encode($resultado3)
        ];
        
        return view('Estadisticas_v', $data);
    }
   
}
