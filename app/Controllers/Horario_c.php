<?php

namespace App\Controllers;

use App\Models\Servicio_m;
use App\Models\Reserva_m;

class Horario_c extends BaseController
{
    public function index($id)
    {   if(!$this->session->logged_in)
        {
            return redirect()->to('');
        }
        $servicioM = new Servicio_m();
        $data['servicio']=$servicioM->find($id);
        return view('Calendario_v',$data);
    }
    public function mostrarHorarios()
    {
        $post =  $this->request->getPost(['id_servicio','date']);
       
        $data['fechaSeleccionada']=$post['date'];
        
        $servicioM = new Servicio_m();
        $data['servicio']=$servicioM->find($post['id_servicio']);
        $reservaM = new Reserva_m();
       $data['reservas'] = $reservaM->where('id_servicio',$post['id_servicio'])->findAll();
        return view('Horario_v',$data);
    
    }
}
