<?php

namespace App\Controllers;

use App\Models\Cliente_m;
use App\Models\Persona_m;
use App\Models\UsersModel;

class Users_c extends BaseController
{
    public function index()
    {   
        
        return view('usuario/register');
    }

    public function create()
    {
        $rules= [
            'user'=> 'required|max_length[30]|is_unique[users.user]',
            'password'=> 'required|max_length[50]|min_length[5]',
            'repassword'=> 'matches[password]',
            'name'=> 'required|max_length[30]',
            'apellido'=> 'required|max_length[30]',
            'telefono'=> 'required|max_length[15]',
            'dni'=> 'required|max_length[12]',
            'email'=> 'required|max_length[80]|valid_email|is_unique[users.email]'
        ];
       if(!$this->validate($rules)){
        return redirect()->back()->withInput()->with('errors',$this->validator->listErrors());
       }
       $personaM = new Persona_m();
       $postPersona = $this->request->getPost(['name','apellido','telefono','dni']);
       $id=$personaM->insert([
        'nombre_persona' => $postPersona['name'],
        'apellido_persona' => $postPersona['apellido'],
        'telefono_persona' => $postPersona['telefono'],
        'nro_doc' => $postPersona['dni'],
       ]);
      $userModel= new UsersModel();
       $post = $this->request->getPost(['user','password','name','email']);
       $token= bin2hex(random_bytes(20));
       $userModel->insert([
        'id_persona' => $id,
        'user' => $post['user'],
        'password' => password_hash( $post['password'],PASSWORD_DEFAULT),
        'name' => $post['name'],
        'email' => $post['email'],
        'active' => '0',
        'activation_token' => $token,
        'admin' => '0'
       ]);
       $clienteM = new Cliente_m();
       $clienteM->insert([
        'id_persona' => $id,
        'deuda' => 0,
       ]);
       $email = \Config\Services::email();
       $email->setTo($post['email']);
       $url = base_url('activate-user/'.$token);
       $body = '<p>Hola'.$post['name'].'</p>';
       $body .= "<P> Para continuar con el proceso de registro, has clic en el siguiente link <a href='$url'>Activar 
       Cuente</a></p>";
       $body .= 'Gracias';
       $email->setMessage($body);
       $email->send();
       $title = "Registro exitoso";
       $message= "Revisa tu correo electronico para activar tu cuenta";
       
       return $this->showMessage($title,$message);
    }
    public function activateUser($token){
        $userModel= new UsersModel();
        $user = $userModel->where(['activation_token'=> $token, 'active'=> 0])->first();
        if($user){
            $userModel->update($user['id_usuario'],
                [
                    'active'=>1,
                    'activation_token'=>''
                ]
            );
            return $this->showMessage('Cuenta Activada', 'Tu cuenta ha sido activada');
        }
        return $this->showMessage('Ocurrio un error', 'Por favor, intenta nuevamente más tarde');
    }
    private function showMessage($title,$message){
        $data=[
            'title' => $title,
            'message' => $message
        ];
        return view('usuario/message',$data);
    }
}
