<?php
return [
    'settings' => [
        'env' => $_ENV['DEPLOYMENT'],
        'displayErrorDetails' => $_ENV['DISPLAY_ERROR_DETAILS'], // set to false in production
        'addContentLengthHeader' => $_ENV['ADD_CONTENT_LENGTH_HEADER'], // Allow the web server to send the content-length header

        'crypt' => [
            'key' => $_ENV['CRYPT_KEY'],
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
    "commands" => [
        'SampleTask' => GoldRush\Tasks\SampleTask::class,
        'PlayerCCUpdateTask' => GoldRush\Tasks\PlayerCcUpdateTask::class,
        'InboxExpungeTask' => GoldRush\Tasks\InboxExpungeTask::class,
        'ArenaLeaderboardRebuildTask' => GoldRush\Tasks\ArenaLeaderboardRebuildTask::class,
    ]
];
