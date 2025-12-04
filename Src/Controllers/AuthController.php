<?php
namespace Src\Controllers;

use Src\Config\Database;
use Src\Helpers\Response;
use Src\Helpers\Jwt;
use PDO;
 
class AuthController extends BaseController {
  
    public function login(){
        // For testing: return token without authentication
        $payload = [
            'sub' => 1,
            'name'=> 'Test User',
            'role'=> 'admin',
            'iat' => time(),
            'exp' => time()+3600
        ];

        $token = Jwt::sign($payload, $this->cfg['app']['jwt_secret']);
        Response::json(['token'=>$token]);
    }
}
