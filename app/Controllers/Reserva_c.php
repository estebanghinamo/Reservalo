<?php

namespace App\Controllers;

use App\Models\Cliente_m;
use App\Models\Reserva_m;
use App\Models\Servicio_m;
use App\Models\UsersModel;

use Google_Client;
use Google_Service_Calendar;
use Google_Service_Calendar_Event;

use DateTime; 
use DateTimeZone;

class Reserva_c extends BaseController
{
    public function index()
    {   
        if(!$this->session->logged_in)
        {
            return redirect()->to('');
        }
        $userID=session()->get('userid');
        $userM= new UsersModel();
        $user = $userM->find($userID);
        $clienteM = new Cliente_m();
        $cliente=$clienteM->where('id_persona',$user['id_persona'])->first();
        $reservaM = new Reserva_m();
        $data['reserva'] = $reservaM->where('id_cliente',$cliente['id_cliente'])->findAll();
        
        return view('Reserva_v',$data);
    }
    public function crear()
    {
        $userID=session()->get('userid');
        $post =  $this->request->getPost(['selected_time','date','id_servicio']);
        if($userID!=null){
            $userM= new UsersModel();
            $user = $userM->find($userID);
            if($user!=null)
            {   
                $clienteM = new Cliente_m();
                $cliente=$clienteM->where('id_persona',$user['id_persona'])->first();
                if($cliente!=null)
                {
                    $reservaM = new Reserva_m();
                    $reservaM->insert([
                        'id_cliente' => $cliente['id_cliente'],
                        'id_servicio' => $post['id_servicio'],
                        'fecha' => $post['date'], 
                        'hora_inicio' => $post['selected_time'],
                        'estado' => 0
                    ]);
                //generar evento en el calendario.
                    $this->crearEvento($post['date'], $post['selected_time']);
                    return redirect()->to('/reservas');
                }
                else{
                    echo "no es un cliente, es un administrador";
                }
                
            }
            
        }else{
        
             return redirect()->route('mostrar_calendario', [$post['id_servicio']])->with('errors','Por favor inicie sesion antes de realizar una reserva');
        }
    }
    public function crearEvento($fecha,$horaIni){
        $session = session();

        // Recuperar el token de acceso desde la sesión
        $accessToken = $session->get('access_token');

        if ($accessToken) {
            $datetime_str = $fecha . ' ' . $horaIni;
            $datetime = new DateTime($datetime_str, new DateTimeZone('America/Argentina/Cordoba'));
            $google_calendar_format = $datetime->format('Y-m-d\TH:i:sP');
            // Crear una instancia del cliente de Google
            $client = new Google_Client();
            $client->setAccessToken($accessToken);

            // Verificar si el token ha expirado y refrescarlo si es necesario
           /* if ($client->isAccessTokeExpired()) {
                $client->fetchAccessTokenWithRefreshToken($client->getRefreshToken());
                $session->set('access_token', $client->getAccessToken());
            }*/

            // Crear una instancia del servicio de Google Calendar
            $service = new Google_Service_Calendar($client);

            // Crear los detalles del evento
            $event = new \Google_Service_Calendar_Event([
                'summary' => 'Turno Peluqueria',
                'start' => [
                    'dateTime' => $google_calendar_format, // Fecha y hora de inicio en formato ISO 8601
                    'timeZone' => 'America/Argentina/Cordoba', // Zona horaria
                ],
                'end' => [
                    'dateTime' => $google_calendar_format, // Fecha y hora de finalización en formato ISO 8601
                    'timeZone' => 'America/Argentina/Cordoba', // Zona horaria
                ],
                'reminders' => [
                    'useDefault' => false,
                    'overrides' => [
                        ['method' => 'email', 'minutes' => 24 * 60], // Recordatorio por correo electrónico 24 horas antes
                        ['method' => 'popup', 'minutes' => 10], // Recordatorio popup 10 minutos antes
                    ],
                ],
            ]);

            // Insertar el evento en el calendario principal del usuario
            $calendarId = 'primary';
            $event = $service->events->insert($calendarId, $event);
            echo "hola";
           return redirect()->to('/reservas');
        } else {
            // Si no hay token, redirigir al usuario a la página de inicio de sesión
            return redirect()->to('/login-google');
        }
    }
}
