<?php

namespace GoldRush\Middleware;

use GoldRush\Utils\ErrorCodes;
use Slim\Http\Request;
use Slim\Http\Response;

/**
 * Checks for valid API key
 * @author naveed
 */
class AuthorizationMiddleware extends BaseMiddleware {

    /**
     * Paths to ignore for authorization check 
     * @var array
     */
    private static $ignorePaths = [
        '/status',
    ];
    
    /**
     * @param Request $request
     * @param Response $response
     * @param callable $next
     * @return Response
     */
    public function __invoke($request, $response, $next)
    {
        $path = strtolower($request->getUri()->getPath());
        $data = $request->getParsedBody() ?: [];
        $this->ci->logger->debug($path, ['data' => $data, 'headers' => $request->getHeaders()]);

        foreach(self::$ignorePaths as $ignorePath){
            $len = strlen($ignorePath);
            if(substr($path, 0, $len) === $ignorePath){
                return $next($request, $response);
            }
        }
        
        $key = $request->getHeader('X-Api-Key');
        if(empty($key) || count($key) < 1 || $key[0] !== $this->ci->settings['auth']['key']){
            return $response->withJson([
                'success' => false,
                'error' => "Missing or invalid API Key",
                'errorTitle' => "Server Error",
                'errorCode' => ErrorCodes::ACL_API_KEY
            ]);
        }
        
        $response = $next($request, $response);
        return $response;
    }
}
