<?php

namespace App\Controllers;

use App\Models\Cliente_m;
use App\Models\Persona_m;
use App\Models\UsersModel;

class Cliente_c extends BaseController
{
    public function index()
    {   
        if (!$this->session->logged_in) {
            return redirect()->to('');
        }

        $clienteM = new Cliente_m();
        $personaM = new Persona_m();
        $userM= new UsersModel();

        $clientes = $clienteM->findAll();
        $personas = [];

        foreach ($clientes as $cliente) {
            $persona = $personaM->where('id_persona', $cliente['id_persona'])->first();
            if ($persona) {
                $usuario = $userM->where('id_persona', $persona['id_persona'])->first();
                if ($usuario) {
                    $persona['email'] = $usuario['email']; // Asignar el email al array de la persona
                }
                $personas[] = $persona; // Guardar los datos de la persona (incluyendo el email) en el array
            }
        }

        // Pasar el array de personas a la vista
        return view('Cliente_v', ['personas' => $personas]);
    }
    public function buscar(){
        $post = $this->request->getPost(['dni']);
        $personaM = new Persona_m();
        $userM= new UsersModel();
        $persona = $personaM->where('nro_doc', $post['dni'])->first();
        if ($persona) {
           
            $usuario = $userM->where('id_persona', $persona['id_persona'])->first();
            if ($usuario) {
                $persona['email'] = $usuario['email']; // Asignar el email al array de la persona
            }
            $personas[] = $persona;
        }
       return view('Cliente_v', ['personas' => $personas]);
    }
}