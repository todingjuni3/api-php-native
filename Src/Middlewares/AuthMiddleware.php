<?php
namespace Src\Middlewares;
use Src\Helpers\Response;
use Src\Helpers\Jwt;

class AuthMiddleware {
    public static function handle($cfg){
        $hdr = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
        if(!preg_match('/Bearer\s+(.+)/', $hdr, $m))
            return Response::jsonError(401, 'Missing token');
        $token = $m[1];
        $p = explode('.', $token);
        if(count($p) !== 3) return Response::jsonError(401, 'Invalid token');

        $pl = json_decode(base64_decode(strtr($p[1], '-_', '+/')), true);
        if(!$pl || !isset($pl['exp'])) return Response::jsonError(401, 'Invalid token');
        if(time() > $pl['exp']) return Response::jsonError(401, 'Token expired');
        $verified = Jwt::verify($token, $cfg['app']['jwt_secret']);
        if(!$verified) return Response::jsonError(401, 'Invalid token');
        return $verified;
    }
    public static function admin($cfg){
        $pl = self::handle($cfg);
        if($pl['role']!=='admin')
            return Response::jsonError(403, 'Forbidden');

        return $pl;
    }
}
