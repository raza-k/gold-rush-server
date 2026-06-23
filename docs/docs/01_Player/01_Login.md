# POST /player/login

Login identifies a user in the system using a device id or email token. It also creates the player
if one doesn't already exist. The token returned by login is what is used in subsequent calls to identify
the user.

A token retrieved by the login response must be included in all subsequent calls with `Authorization` header with the format of
`Bearer <token>`.

A token may expire at any time, in such cases the server will return a `401` HTTP response. Use the login again to retrieve 
a new token. 


## Request

```bash
curl --request POST \
  --url https://api.goldrushbattles.com/player/login \
  --header 'content-type: application/json' \
  --header 'user-agent: version=1.0.1&platform=ios' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL' \
  --data '{
	"device_id": "A9869BB6-8D68-5A1B-99CD-EC074B7A0D39-6",
	"email_token": "D659F2B5F82F3FDAA65CBEBF9A388"
}'
```

## Response

```
{
  "success": true,
  "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
  "exp": 1573468956,
  "nuf": false,
  "id": 21,
  "cc": 2
}
```


## Errors and Non-Success Responses

Server tries its best to return a 200 response code when making API calls. However in some cases this is not possible.
For example if the serer is or crashed you may receive a 50x response code. In most cases server will attempt to handle the errors
and return a 200 response code to the client.

In such cases the success or failure is indicated by the `success` field of the response. If a non-true success is received
the client should examine the `error` field of the response and take appropriate action. Some examples follow:

```json
{
  "success": false,
  "error": "server_maintenance"
}
```

```json
{
  "success": false,
  "error": "account_disabled"
}
```

### Maintenance

```
curl --request POST \
  --url https://api.goldrushbattles.com/player/login \
  --header 'content-type: application/json' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL' \
  --data '{
	"device_id": "189e4508fa6b2ddf217a31154a717280adbe08d1",
	"test": "maintenance"
}'
```

This will respond with
```json
{
  "success": false,
  "error": "Sorry the server is currently down for maintenance. Please try later.",
  "errorTitle": "Server Maintenance",
  "errorCode": 10008
}
```

### Error
```
curl --request POST \
  --url https://api.goldrushbattles.com/player/login \
  --header 'content-type: application/json' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL' \
  --data '{
	"device_id": "189e4508fa6b2ddf217a31154a717280adbe08d1",
}'
```

This will return in a 500 server error with a debug dump such as:

```
<html><head><meta http-equiv='Content-Type' content='text/html; charset=utf-8'><title>Slim Application Error</title><style>body{margin:0;padding:30px;font:12px/1.5 Helvetica,Arial,Verdana,sans-serif;}h1{margin:0;font-size:48px;font-weight:normal;line-height:48px;}strong{display:inline-block;width:65px;}</style></head><body><h1>Slim Application Error</h1><p>The application could not run because of the following error:</p><h2>Details</h2><div><strong>Type:</strong> Exception</div><div><strong>Message:</strong> This is a error test</div><div><strong>File:</strong> /sites/gold-rush/api/src/controllers/player-controller.php</div><div><strong>Line:</strong> 100</div><h2>Trace</h2><pre>#0 /sites/gold-rush/api/src/controllers/player-controller.php(43): GoldRush\Controllers\PlayerController-&gt;handleTest('error', Object(Slim\Http\Request), Object(Slim\Http\Response))
#1 /sites/gold-rush/api/src/routes.php(46): GoldRush\Controllers\PlayerController-&gt;login(Object(Slim\Http\Request), Object(Slim\Http\Response), Array)
#2 [internal function]: Closure-&gt;{closure}(Object(Slim\Http\Request), Object(Slim\Http\Response), Array)
#3 /sites/gold-rush/api/vendor/slim/slim/Slim/Handlers/Strategies/RequestResponse.php(41): call_user_func(Object(Closure), Object(Slim\Http\Request), Object(Slim\Http\Response), Array)
#4 /sites/gold-rush/api/vendor/slim/slim/Slim/Route.php(356): Slim\Handlers\Strategies\RequestResponse-&gt;__invoke(Object(Closure), Object(Slim\Http\Request), Object(Slim\Http\Response), Array)
#5 /sites/gold-rush/api/vendor/slim/slim/Slim/MiddlewareAwareTrait.php(117): Slim\Route-&gt;__invoke(Object(Slim\Http\Request), Object(Slim\Http\Response))
#6 /sites/gold-rush/api/vendor/slim/slim/Slim/Route.php(334): Slim\Route-&gt;callMiddlewareStack(Object(Slim\Http\Request), Object(Slim\Http\Response))
#7 /sites/gold-rush/api/vendor/slim/slim/Slim/App.php(515): Slim\Route-&gt;run(Object(Slim\Http\Request), Object(Slim\Http\Response))
#8 /sites/gold-rush/api/src/middleware/authorization-middleware.php(66): Slim\App-&gt;__invoke(Object(Slim\Http\Request), Object(Slim\Http\Response))
#9 [internal function]: GoldRush\Middleware\AuthorizationMiddleware-&gt;__invoke(Object(Slim\Http\Request), Object(Slim\Http\Response), Object(Slim\App))
#10 /sites/gold-rush/api/vendor/slim/slim/Slim/DeferredCallable.php(43): call_user_func_array(Object(GoldRush\Middleware\AuthorizationMiddleware), Array)
#11 [internal function]: Slim\DeferredCallable-&gt;__invoke(Object(Slim\Http\Request), Object(Slim\Http\Response), Object(Slim\App))
#12 /sites/gold-rush/api/vendor/slim/slim/Slim/MiddlewareAwareTrait.php(70): call_user_func(Object(Slim\DeferredCallable), Object(Slim\Http\Request), Object(Slim\Http\Response), Object(Slim\App))
#13 /sites/gold-rush/api/vendor/slim/slim/Slim/MiddlewareAwareTrait.php(117): Slim\App-&gt;Slim\{closure}(Object(Slim\Http\Request), Object(Slim\Http\Response))
#14 /sites/gold-rush/api/vendor/slim/slim/Slim/App.php(406): Slim\App-&gt;callMiddlewareStack(Object(Slim\Http\Request), Object(Slim\Http\Response))
#15 /sites/gold-rush/api/vendor/slim/slim/Slim/App.php(314): Slim\App-&gt;process(Object(Slim\Http\Request), Object(Slim\Http\Response))
#16 /sites/gold-rush/api/public/index.php(31): Slim\App-&gt;run()

```

### Upgrade required
```
curl --request POST \
  --url https://api.goldrushbattles.com/player/login \
  --header 'content-type: application/json' \
  --header 'x-api-key: NNFkm341ktSXAoV89eYw6bl4mpU3oMvL' \
  --data '{
	"device_id": "new player"
}'
```

This will respond with:
```json
{
  "success": false,
  "error": "Please upgrade to the latest app version to continue playing.",
  "errorTitle": "Upgrade Required",
  "errorCode": 10007
}
```

### New User Flow

Server will optionally return a `nuf` boolean flag as part of the response to indicate a __New User Flow__ was activated. Client may choose to 
display some helpful information and start the tutorial in this case. 

```json
{
    "success": true,
    "token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
    "nuf": true
}
```
