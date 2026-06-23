<?php

use GoldRush\Middleware\AdminAuthenticationMiddleware;
use adrianfalleiro\SlimCLIRunner;

// Auth mw checks for valid Auth token
if($app->getContainer()->settings['env'] !== 'local'){
  $app->add(new AdminAuthenticationMiddleware($app->getContainer()));
}

$app->add(SlimCLIRunner::class);
