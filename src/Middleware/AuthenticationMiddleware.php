<?php
namespace GoldRush\Middleware;

use Firebase\JWT\JWT;
use GoldRush\Utils\ErrorCodes;

/**
 * Checks for valid auth token
 * @author naveed
 */

class AuthenticationMiddleware extends BaseMiddleware {
    
    public function __invoke($request, $response, $next){

        $auth = $request->getHeader('Authorization');
        if(empty($auth) || count($auth) < 1 || substr($auth[0], 0, 7) !== 'Bearer '){
            return $response->withJson([
                'success' => false,
                'error' => "Missing or invalid Authorization header",
                'errorTitle' => "Login Failed",
                'errorCode' => ErrorCodes::ACL_INVALID_AUTH_HEADER
            ]);
        }
        
        try {
            list($bearer, $jwt) = explode(" ", $auth[0]);
            $auth = JWT::decode($jwt, $this->ci->get('settings')['jwt']['key'], ['HS256']);
            $request = $request->withAttribute('auth', $auth);
        }
        catch(\Exception $e){
            return $response->withStatus(401)->withJson([
                'success' => false,
                'error' => 'Invalid or expired Authorization token',
                'errorTitle' => "Login Failed",
                'errorCode' => ErrorCodes::ACL_INVALID_AUTH_HEADER
            ]);
        }
        
        return $next($request, $response);
    }
}
