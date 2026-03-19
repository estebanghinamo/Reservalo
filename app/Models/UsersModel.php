<?php

namespace App\Models;

use CodeIgniter\Model;

class UsersModel extends Model
{
    protected $table            = 'users';
    protected $primaryKey       = 'id_usuario';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id_persona','user','password','name','email','active','activation_token',
                                    'reset_token','reset_token_expires_at','admin'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
   
    public function validateUser($email,$password){
            $user = $this->where(['email'=>$email,'active'=>1])->first();
            if($user && password_verify($password, $user['password'])){
                return $user;
            }
            return null;
    }
    public function validateUserGoogle($email){
        $user = $this->where(['email'=>$email,'active'=>1])->first();
        if($user!==null){
            return $user;
        }
        return null;
}

}
