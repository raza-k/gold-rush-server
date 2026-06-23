<?php

use GoldRush\Middleware\AuthorizationMiddleware;

// Authorization mw checks for valid api key
$app->add(new AuthorizationMiddleware($app->getContainer()));
