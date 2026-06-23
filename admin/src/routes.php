<?php

use GoldRush\Controllers\GameDataAdminController;
use GoldRush\Controllers\PlayerAdminController;
use GoldRush\Controllers\CharacterAdminController;
use GoldRush\Controllers\InboxAdminController;
use GoldRush\Controllers\LeaderboardsAdminController;
use GoldRush\Controllers\SupportAdminController;
use GoldRush\Controllers\CardsAdminController;
use GoldRush\Controllers\BattleAdminController;
use GoldRush\Controllers\ArenaAdminController;

/**
 * Admin panel root route
 */
$app->get('/', function ($request, $response, $args) {
    // Sample log message
    $this->logger->info("ADMIN '/' called");

    // Render index view
    return $this->view->render($response, 'index.html', $args);
})->setName('index');

/**
 * Admin panel status route
 */
$app->get('/status', function ($request, $response, $args) {
    $this->logger->info("ADMIN '/status' called");
    
    // Render the status view
    return $this->view->render($response, 'system/status.html', [
        'databaseVersion' => $this->database->query('select version()')->fetchColumn(),
        'hostname' => gethostname (),
        'environment' => $this->get('settings')['env']
    ]);
});

/**
 * game data routes
 */
$app->group('/game-data', function () {

    $ci = $this->getContainer();
    $controller = new GameDataAdminController($ci);

    /**
     * game data index
     */
    $this->get('/', function ($request, $response, $args) use ($controller) {
        return $controller->index($request, $response, $args);
    })
    ->setName('game-data.index');

    /**
     * game data detail
     */
    $this->get('/{type}[/{action}]', function ($request, $response, $args) use ($controller) {
        return $controller->detail($request, $response, $args);
    })
    ->setName('game-data.detail');
});

/**
 * Player routes
 */
$app->group('/player', function () {

    $ci = $this->getContainer();
    $controller = new PlayerAdminController($ci);

    /**
     * player index
     */
    $this->get('[/{offset}]', function ($request, $response, $args) use ($controller) {
        return $controller->index($request, $response, $args);
    })
    ->setName('player.index');

    /**
     * player detail
     */
    $this->map(['GET', 'POST'], '/detail/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->detail($request, $response, $args);
    })
    ->setName('player.detail');

    /**
     * player reset
     */
    $this->get('/reset/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->reset($request, $response, $args);
    })
    ->setName('player.reset');

    /**
     * player search
     */
    $this->post('/search', function ($request, $response, $args) use ($controller) {
        return $controller->search($request, $response, $args);
    })
    ->setName('player.search');

});

/**
 * Character routes
 */
$app->group('/character', function () {

    $ci = $this->getContainer();
    $controller = new CharacterAdminController($ci);

    /**
     * character index
     */
    $this->get('/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->index($request, $response, $args);
    })
    ->setName('character.index');

    /**
     * character detail
     */
    $this->map(['GET', 'POST'], '/detail/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->detail($request, $response, $args);
    })
    ->setName('character.detail');

    /**
     * character purchase history
     */
    $this->map(['GET', 'POST'], '/purchases/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->purchases($request, $response, $args);
    })
    ->setName('character.purchases');

    /**
     * character remove
     */
    $this->get('/remove/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->remove($request, $response, $args);
    })
    ->setName('character.remove');

});

/**
 * Inbox routes
 */
$app->group('/inbox', function () {

    $ci = $this->getContainer();
    $controller = new InboxAdminController($ci);

    /**
     * inbox index
     */
    $this->get('/{id}[/{offset}/{limit}]', function ($request, $response, $args) use ($controller) {
        return $controller->index($request, $response, $args);
    })
    ->setName('inbox.index');

    /**
     * inbox detail
     */
    $this->map(['GET', 'POST'], '/detail/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->detail($request, $response, $args);
    })
    ->setName('inbox.detail');

    /**
     * inbox new message
     */
    $this->map(['GET', 'POST'], '/create/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->create($request, $response, $args);
    })
    ->setName('inbox.create');

    /**
     * inbox remove
     */
    $this->get('/remove/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->remove($request, $response, $args);
    })
    ->setName('inbox.remove');

    /**
     * reset daily
     */
    $this->get('/reset-daily/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->resetDaily($request, $response, $args);
    })
    ->setName('inbox.reset-daily');

});

/**
 * Cards routes
 */
$app->group('/cards', function () {

    $ci = $this->getContainer();
    $controller = new CardsAdminController($ci);

    /**
     * cards index
     */
    $this->get('/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->index($request, $response, $args);
    })
    ->setName('cards.index');

    /**
     * cards details
     */
    $this->map(['GET', 'POST'], '/detail/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->detail($request, $response, $args);
    })
    ->setName('cards.detail');

});

/**
 * Battle routes
 */
$app->group('/battle', function () {

    $ci = $this->getContainer();
    $controller = new BattleAdminController($ci);

    /**
     * battles index - shows the list of battles
     */
    $this->get('/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->index($request, $response, $args);
    })
    ->setName('battle.index');

    /**
     * battles detail - shows battle detail
     */
    $this->map(['GET', 'POST'], '/detail/{id}/{bid}', function ($request, $response, $args) use ($controller) {
        return $controller->detail($request, $response, $args);
    })
    ->setName('battle.detail');

    /**
     * battles end - end a battle immediately
     */
    $this->get('/end/{id}/{bid}', function ($request, $response, $args) use ($controller) {
        return $controller->end($request, $response, $args);
    })
    ->setName('battle.end');

    /**
     * battles cards
     */
    $this->get('/cards/{id}/{bid}', function ($request, $response, $args) use ($controller) {
        return $controller->cards($request, $response, $args);
    })
    ->setName('battle.cards');

});

/**
 * Arena routes
 */
$app->group('/arena', function () {

    $ci = $this->getContainer();
    $controller = new ArenaAdminController($ci);

    /**
     * arena index - shows the arena record object
     */
    $this->map(['GET', 'POST'], '/{id}', function ($request, $response, $args) use ($controller) {
        return $controller->index($request, $response, $args);
    })
    ->setName('arena.index');
});

/**
 * Support routes
 */
$app->group('/support', function () {

    $ci = $this->getContainer();
    $controller = new SupportAdminController($ci);

    /**
     * support index
     */
    $this->get('/', function ($request, $response, $args) use ($controller) {
        return $controller->index($request, $response, $args);
    })
    ->setName('support.index');
});

/**
 * leaderboard routes
 */
$app->group('/leaderboard', function () {

    $ci = $this->getContainer();
    $controller = new LeaderboardsAdminController($ci);

    /**
     * leaderboard index
     */
    $this->get('/', function ($request, $response, $args) use ($controller) {
        return $controller->index($request, $response, $args);
    })
    ->setName('leaderboards.index');

    /**
     * leaderboard index
     */
    $this->get('/{year}/{seasonId}/{arenaId}', function ($request, $response, $args) use ($controller) {
        return $controller->detail($request, $response, $args);
    })
        ->setName('leaderboards.detail');
});

