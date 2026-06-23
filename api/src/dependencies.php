<?php

use GoldRush\Models\BaseModel;
use GoldRush\Services\GameDataService;
use GoldRush\Services\MatchmakingService;
use GoldRush\Services\BattleService;
use GoldRush\Services\InboxService;
use GoldRush\Services\CacheService;
use GoldRush\Services\ArenaService;
use GoldRush\Services\ShopService;
use GoldRush\Services\ClientInfoService;
use GoldRush\Services\ReceiptValidationService;
use GoldRush\Services\EmailService;
use GoldRush\Services\CryptService;
use GoldRush\Services\MutexService;
use Cache\Adapter\Apcu\ApcuCachePool;
use Bugsnag\Client as BugsnagClient;

// DIC configuration
$container = $app->getContainer();

// view renderer
$container['renderer'] = function ($c) {
    $settings = $c->get('settings')['renderer'];
    return new Slim\Views\PhpRenderer($settings['template_path']);
};

// monolog
$container['logger'] = function ($c) {
    $settings = $c->get('settings')['logger'];
    $logger = new Monolog\Logger($settings['name']);
    $logger->pushProcessor(new Monolog\Processor\UidProcessor());
    $logger->pushHandler(new Monolog\Handler\StreamHandler($settings['path'], $settings['level']));
    return $logger;
};

// Service factory for the ORM
$container['eloquent'] = function ($c) {
    $capsule = new \Illuminate\Database\Capsule\Manager();
    $capsule->addConnection($c['settings']['eloquent']);
    $capsule->setAsGlobal();
    $capsule->bootEloquent();

    //$capsule->getContainer()->singleton(
    //    Illuminate\Contracts\Debug\ExceptionHandler::class,
    //    App\Exceptions\Handler::class
    //);

    return $capsule;
};

// setup base model
$container['eloquent'];
BaseModel::setContainer($container);

// database
$container['database'] = function($c) {
    try {
        return $c->eloquent->getConnection()->getPdo();
    }
    catch(\Exception $e){
        die("FAILED TO CONNECT TO DATABASE: " . $e->getCode() . "//" . $e->getMessage() . PHP_EOL);
    }
};

// redis
$container['redis'] = function($c)
{
    $config = $c['settings']['redis'];

    $redis = null;
    try {
        $redis = new Redis();
        $redis->connect($config['host'], $config['port']);
    }
    catch (\Exception $ex) {
        die("FAILED to connect to redis:" . $ex->getMessage() . PHP_EOL);
    }

    return $redis;
};

// game data
$container['gamedata'] = function ($c) {
    return new GameDataService($c);
};

// matchmaking
$container['matchmaking'] = function ($c) {
    return new MatchmakingService($c);
};

// matchmaking
$container['battle'] = function ($c) {
    return new BattleService($c);
};

// inbox
$container['inbox'] = function ($c) {
    return new InboxService($c);
};

// cache
$container['cache'] = function ($c) {
    return new CacheService($c);
};

// apcu
$container['apcu'] = function ($c) {
    return new ApcuCachePool();
};

// arena
$container['arena'] = function ($c) {
    return new ArenaService($c);
};

// shop
$container['shop'] = function ($c) {
    return new ShopService($c);
};

// client info
$container['client'] = function ($c) {
    return new ClientInfoService($c);
};

// receipt validation service
$container['rvs'] = function ($c) {
    return new ReceiptValidationService($c);
};

// email service
$container['email'] = function ($c) {
    return new EmailService($c);
};

// encryption service
$container['crypt'] = function ($c) {
    return new CryptService($c);
};

// mutex service
$container['mutex'] = function ($c) {
    return new MutexService($c);
};

// bugsnag setup
$container['bugsnag'] = function ($c) {
    $settings = $c->get('settings')['bugsnag'];
    $bugsnag = BugsnagClient::make($settings['apiKey']);
    $bugsnag->setReleaseStage($settings['stage']);
    return $bugsnag;
};

$container['errorHandler'] = function ($c) {
    return function ($request, $response, $exception) use ($c) {

        // notify to bugsnag
        $c['bugsnag']->notifyException($exception);

        // return error to caller
        $response = $response->withStatus(500)
            ->withHeader('Content-Type', 'text/html')
            ->write("Exception: code:" . $exception->getCode() . " message:" . $exception->getMessage() . "<br/>\n");

        if($c->get('settings')['displayErrorDetails']) {
            $response = $response->write($exception->getTraceAsString());
        }

        return $response;
    };
};
