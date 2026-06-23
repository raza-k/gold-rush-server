<?php

use GoldRush\Middleware\AuthenticationMiddleware;
use GoldRush\Controllers\ArenaController;
use GoldRush\Controllers\BattleController;
use GoldRush\Controllers\CharacterController;
use GoldRush\Controllers\GameDataController;
use GoldRush\Controllers\InboxController;
use GoldRush\Controllers\PlayerController;
use GoldRush\Controllers\ShopController;

/**
 * Pre-create any common objects
 */
$ci = $app->getContainer();
$authMiddleware = new AuthenticationMiddleware($ci);

/*
 * System wide routes
 */
$app->get('/', function ($request, $response, $args) {
    $this->logger->info("GoldRush '/' route");
    return $this->renderer->render($response, 'index.phtml', $args);
});

$app->get('/status', function ($request, $response, $args) {
    
    // Render the status view
    return $this->renderer->render($response, 'status.phtml', [
        'databaseVersion' => $this->database->query('select version()')->fetchColumn(),
        'hostname' => gethostname (),
        'environment' => $this->get('settings')['env']
    ]);
});

/**
 * Player API routes
 */
$app->group('/player', function () use ($authMiddleware) {

    $ci = $this->getContainer();
    $controller = new PlayerController($ci);

    /**
     * Login a player
     */
    $this->post('/login', function ($request, $response, $args) use ($controller) {
        return $controller->login($request, $response, $args);
    });

    /**
     * Get player details
     */
    $this->get('/details[/{complete}]', function ($request, $response, $args) use ($controller) {
        return $controller->details($request, $response, $args);
    })->add($authMiddleware);

    /**
     * Get player details
     */
    $this->post('/update-profile', function ($request, $response, $args) use ($controller) {
        return $controller->updateProfile($request, $response, $args);
    })->add($authMiddleware);

});

/**
 * GameData API routes
 */
$app->group('/game-data', function () use ($authMiddleware) {

    $ci = $this->getContainer();
    $controller = new GameDataController($ci);

    /**
     * get game data for a given type or all
     */
    $this->get('[/{type}]', function ($request, $response, $args) use ($controller) {
        return $controller->index($request, $response, $args);
    });

    /**
     * get game data resources (image file names) for a given type or all
     */
    $this->get('-resources[/{type}]', function ($request, $response, $args) use ($controller) {
        return $controller->resources($request, $response, $args);
    });

});

/**
 * Character API routes
 */
$app->group('/character', function () {

    $ci = $this->getContainer();
    $controller = new CharacterController($ci);

    /**
     * Get list of characters
     */
    $this->get('/list', function ($request, $response, $args) use ($controller) {
        return $controller->index($request, $response, $args);
    });

    /**
     * Get character detail
     */
    $this->get('/detail/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->detail($request, $response, $args);
    });

    /**
     * Add character
     */
    $this->post('/create', function ($request, $response, $args) use ($controller) {
        return $controller->create($request, $response, $args);
    });

    /**
     * Switch character
     */
    $this->post('/switch', function ($request, $response, $args) use ($controller) {
        return $controller->switchCharacter($request, $response, $args);
    });


})
->add($authMiddleware);


/**
 * Battle API routes
 */
$app->group('/battle', function () {

    $ci = $this->getContainer();
    $controller = new BattleController($ci);
    $authMiddleware = new AuthenticationMiddleware($ci);

    /**
     * Find a new battle or return an existing one
     */
    $this->get('/find/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->find($request, $response, $args);
    })->add($authMiddleware);

    /**
     * Perform a skill
     */
    $this->post('/commence/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->commence($request, $response, $args);
    })->add($authMiddleware);

    /**
     * Perform a skill
     */
    $this->post('/summary/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->summary($request, $response, $args);
    })->add($authMiddleware);
});

/**
 * Inbox API routes
 */
$app->group('/inbox', function () {

    $ci = $this->getContainer();
    $controller = new InboxController($ci);
    $authMiddleware = new AuthenticationMiddleware($ci);

    /**
     * Get list of messages
     */
    $this->get('/fetch/{id}[/{offset}/{length}]', function ($request, $response, $args) use ($controller) {
        return $controller->fetch($request, $response, $args);
    })->add($authMiddleware);

    /**
     * Delete a message
     */
    $this->get('/delete/{id}/{msgId}', function ($request, $response, $args) use ($controller) {
        return $controller->delete_v1($request, $response, $args);
    })->add($authMiddleware);

    /**
     * Delete a message
     */
    $this->post('/v2/delete/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->delete_v2($request, $response, $args);
    })->add($authMiddleware);

    /**
     * Mark a message as read
     */
    $this->get('/claim/{id}/{msgId}', function ($request, $response, $args) use ($controller) {
        return $controller->claim_v1($request, $response, $args);
    })->add($authMiddleware);

    /**
     * Mark a message as read
     */
    $this->post('/v2/claim/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->claim_v2($request, $response, $args);
    })->add($authMiddleware);


});

/**
 * Shop API routes
 */
$app->group('/shop', function () {

    $ci = $this->getContainer();
    $controller = new ShopController($ci);
    $authMiddleware = new AuthenticationMiddleware($ci);

    /**
     * Get list of shop packages
     */
    $this->get('/catalog/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->catalog($request, $response, $args);
    })->add($authMiddleware);

    /**
     * Buy a shop package
     */
    $this->post('/purchase/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->purchase($request, $response, $args);
    })->add($authMiddleware);

    /**
     * Get shop receipts for the character
     */
    $this->get('/receipt/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->claim($request, $response, $args);
    })->add($authMiddleware);

});

/**
 * Arena API routes
 */
$app->group('/arena', function () {

    $ci = $this->getContainer();
    $controller = new ArenaController($ci);
    $authMiddleware = new AuthenticationMiddleware($ci);

    /**
     * Get top leaderboard for a given season and arena id
     */
    $this->get('/top/{year}/{season}/{arena}', function ($request, $response, $args) use ($controller) {
        return $controller->top($request, $response, $args);
    })->add($authMiddleware);

    /**
     * Get self leaderboard for a given season and arena id
     */
    $this->get('/self/{year}/{season}/{arena}/{characterId}', function ($request, $response, $args) use ($controller) {
        return $controller->self($request, $response, $args);
    })->add($authMiddleware);

    /**
     * Get arena reward message
     */
    $this->get('/reward-info/{arena}/{characterId}', function ($request, $response, $args) use ($controller) {
        return $controller->rewardInfo($request, $response, $args);
    })->add($authMiddleware);

});

