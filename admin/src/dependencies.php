<?php

use Slim\Views\Twig;
use Slim\Views\TwigExtension;
use GoldRush\Models\BaseModel;
use GoldRush\Services\GameDataService;
use Bugsnag\Handler as BugsnagHandler;
use Bugsnag\Client as BugsnagClient;
use Cache\Adapter\Apcu\ApcuCachePool;
use GoldRush\Services\CacheService;
use GoldRush\Services\InboxService;
use GoldRush\Services\ArenaService;
use GoldRush\Services\EmailService;
use GoldRush\Services\CryptService;
use GoldRush\Services\MutexService;

// DIC configuration
$container = $app->getContainer();

// uses twig
$container['view'] = function ($c)
{
    $view = new Twig($c->get('settings')['renderer']['template_path'], []);
    $basePath = rtrim(str_ireplace('index.php', '', $c['request']->getUri()->getBasePath()), '/');
    $view->addExtension(new TwigExtension($c['router'], $basePath));
    $view->getEnvironment()->addGlobal("settings", $c->get('settings'));

    return $view;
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
$container['eloquent'] = function ($c)
{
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

// apcu
$container['apcu'] = function ($c) {
    return new ApcuCachePool();
};

// inbox
$container['inbox'] = function ($c) {
    return new InboxService($c);
};

// bugsnag setup
if(isset($container->get('settings')['bugsnag'])){
    $container['bugsnag'] = function ($c) {
        $settings = $c->get('settings')['bugsnag'];
        $bugsnag = BugsnagClient::make($settings['apiKey']);
        $bugsnag->setReleaseStage($settings['stage']);
        return $bugsnag;
    };
}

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

// cache
$container['cache'] = function ($c) {
    return new CacheService($c);
};

// arena
$container['arena'] = function ($c) {
    return new ArenaService($c);
};

// encryption service
$container['crypt'] = function ($c) {
    return new CryptService($c);
};

// email service
$container['email'] = function ($c) {
    return new EmailService($c);
};

// mutex service
$container['mutex'] = function ($c) {
    return new MutexService($c);
};
