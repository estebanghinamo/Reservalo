<?php

namespace App\Controllers;

use App\Models\UsersModel;
use Google_Client;
use Google_Service_Oauth2;

class Login_c extends BaseController
{
    public function index()
    {
        if($this->session->logged_in)
        {
            return redirect()->to('inicio');
        }
        return view('usuario/login');
    }
    public function auth()
    {
        $rules= [
            'email'=> 'required',
            'password'=> 'required',
        ];
        if(!$this->validate($rules)){
            return redirect()->back()->withInput()->with('errors',$this->validator->listErrors());
           }
        $userModel= new UsersModel();
       $post = $this->request->getPost(['email','password']);
       $user= $userModel->validateUser($post['email'],$post['password']);
       if($user !== null){
            $this->setSession($user);
            return redirect()->to('/login-google');
       }
       return redirect()->back()->withInput()->with('errors','El usuario y/o contraseña son incorrectos');
    }
    public function authconGoogle()
    {
        $session = session();
        $code = $this->request->getVar('code');
        if (isset($code)) {
            $client = new Google_Client();
            $client->setClientId('');
            $client->setClientSecret('');
            $client->setRedirectUri('http://localhost/reservaloCI4/public/oauth2callback');
            $accessToken = $client->fetchAccessTokenWithAuthCode($code);
            if (isset($accessToken['error'])) {
                return redirect()->to('/error');
            }
            $session->set('access_token', $accessToken);
            $client->setAccessToken($session->get('access_token'));
            $google_oauth = new Google_Service_Oauth2($client);
            $google_account_info = $google_oauth->userinfo->get();
            $email = $google_account_info->email;
            $userModel= new UsersModel();
            $user= $userModel->validateUserGoogle($email);
            if($user !== null){
                $this->setSession($user);
                return redirect()->to('/inicio');
            } else {
                return redirect()->to('/error');
            }
       }
       
    }
    public function loginWithGoogle()
    {
        // Crear una instancia del cliente de Google
        $client = new Google_Client();
        $client->setClientId('');
        $client->setClientSecret('');
        $client->setRedirectUri('http://localhost/reservaloCI4/public/oauth2callback');
        $client->addScope('https://www.googleapis.com/auth/calendar'); // Agrega los scopes que necesites
        $client->addScope("email");
         $client->addScope("profile");

        // Obtener la URL de autorización
        $authUrl = $client->createAuthUrl();

        // Redirigir al usuario a la URL de autorización de Google
        return redirect()->to($authUrl);
    }
    
    private function setSession($userData){
        $data=[
            'logged_in'=>true,
            'userid'=>$userData['id_usuario'],
            'username'=>$userData['name'],
            'useremail'=>$userData['email'],
            'admin'=>$userData['admin']
        ];
        $this->session->set($data);
    }
    public function logout(){
        if($this->session->get('logged_in')){
            if ($this->session->has('google_token')) {
                
                $this->session->remove('google_token');
            }
            $this->session->destroy();
        }
        return redirect()->to(base_url(''));
    }
}