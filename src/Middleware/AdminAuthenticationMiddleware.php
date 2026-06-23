<?php

namespace GoldRush\Middleware;

use GoldRush\Utils\ErrorCodes;
use Slim\Http\Request;
use Slim\Http\Response;

/**
 * Checks for valid auth token
 * @author naveed
 */

class AdminAuthenticationMiddleware extends BaseMiddleware {
    
    public function __invoke(Request $request, Response $response, $next){

        if($request->getUri()->getPath() !== "/status") {
            $auth = $request->getHeader('Authorization');
            if (empty($auth) || count($auth) < 1 || substr($auth[0], 0, 5) !== 'Basic') {
                return $response->withJson([
                    'success' => false,
                    'error' => "Missing or invalid Authorization header",
                    'errorCode' => ErrorCodes::ACL_INVALID_AUTH_HEADER
                ]);
            }
        }
        
        return $next($request, $response);
    }
}