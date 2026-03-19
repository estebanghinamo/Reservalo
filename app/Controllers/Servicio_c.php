<?php

namespace App\Controllers;

use App\Models\Servicio_m;


class Servicio_c extends BaseController
{   
    public function index()
    {   
        if(!$this->session->logged_in)
        {
            return redirect()->to('');
        }
        $servicioM = new Servicio_m();
        $resultado = $servicioM->findAll();
        $data = ['servicios'=>$resultado];
        return view('servicio/Servicio_v',$data);
    }
    public function mostrarForm($id) {
        $servicioM = new Servicio_m();
        $data['servicio'] = $servicioM->find($id);
        return view('servicio/modificarServicio',$data);
    }
    public function modificar($id){
        $rules= [
            'nombre_servicio'=> 'required|max_length[20]',
            'costo_servicio'=> 'required|max_length[6]',
            'descripcion_servicio'=> 'required|max_length[100]',
        ];
       if(!$this->validate($rules)){
        return redirect()->back()->withInput()->with('errors',$this->validator->listErrors());
       }
       $servicioM = new Servicio_m();
       $post = $this->request->getPost(['nombre_servicio','costo_servicio','descripcion_servicio']);
       $servicioM->update($id,[
            'nombre_servicio' => $post['nombre_servicio'],
            'costo_servicio' => $post['costo_servicio'],
            'descripcion_servicio' => $post['descripcion_servicio']
       ]);
      return redirect()->route('servicios');
    }
    public function eliminar($id) {
        $servicioM = new Servicio_m();
        $servicioM->delete($id);
        return redirect()->back();
    }
    public function mostrarFormRegistro(){
        return view('servicio/registrarServicio');
    }
    public function crear(){
        $rules= [
            'nombre_servicio'=> 'required|max_length[20]',
            'costo_servicio'=> 'required|max_length[6]',
            'descripcion_servicio'=> 'required|max_length[100]',
        ];
       if(!$this->validate($rules)){
        return redirect()->back()->withInput()->with('errors',$this->validator->listErrors());
       }
       $servicioM = new Servicio_m();
       $post = $this->request->getPost(['nombre_servicio','costo_servicio','descripcion_servicio']);
       $servicioM->insert([
            'nombre_servicio' => $post['nombre_servicio'],
            'costo_servicio' => $post['costo_servicio'],
            'descripcion_servicio' => $post['descripcion_servicio']
       ]);
       return $this->index();
    }

}
