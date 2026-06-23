<?php
return [
    'settings' => [
        'env' => $_ENV['DEPLOYMENT'],
        'displayErrorDetails' => $_ENV['DISPLAY_ERROR_DETAILS'], // set to false in production
        'addContentLengthHeader' => $_ENV['ADD_CONTENT_LENGTH_HEADER'], // Allow the web server to send the content-length header

        'crypt' => [
            'key' => $_ENV['CRYPT_KEY'],
        ],

        'jwt' => [
            'key' => $_ENV['JWT_KEY'],
            'iss' => 'http://api.goldrushbattles.com',
            'aud' => 'http://api.goldrushbattles.com',
            'exp' => 10800,
            'leeway' => 60
        ],

        'auth' => [
            'key' => $_ENV['AUTH_KEY'],
        ],

        'renderer' => [
            'template_path' => __DIR__ . '/../../templates/',
        ],

        'logger' => [
            'name' => 'gold-rush',
            'path' => __DIR__ . '/../../logs/app-' . date('Y-m-d') . '.log',
            'level' => \Monolog\Logger::DEBUG,
        ],

        // eloquent
        'eloquent' => [
            'driver' => 'mysql',
            'host' => $_ENV['DB_HOST'],
            'port' => 3306,
            'database' => $_ENV['DB_NAME'],
            'username' => $_ENV['DB_USER'],
            'password' => $_ENV['DB_PSWD'],
            'charset'   => 'utf8',
            'collation' => 'utf8_unicode_ci',
            'prefix'    => '',
        ],

        // redis
        'redis' => [
            'host' => $_ENV['REDIS_HOST'],
            'port' => 6379
        ],

        // bugsnag
        'bugsnag' => [
            'apiKey' => $_ENV['BUGSNAG_API_KEY'],
            'stage' => $_ENV['DEPLOYMENT']
        ]
    ],
];
