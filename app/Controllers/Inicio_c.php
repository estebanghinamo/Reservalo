<?php

namespace App\Controllers;

class Inicio_c extends BaseController
{
    public function index()
    {   if(!$this->session->logged_in)
        {
            return redirect()->to('');
        }
        return view('Inicio_v');
    }
}
