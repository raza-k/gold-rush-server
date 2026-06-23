<?php

namespace GoldRush\Controllers;

use GoldRush\Utils\ErrorCodes;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Http\Response;

/**
 * Arena controller class
 */
class ArenaController extends BaseController
{
    /**
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return
     */
    public function top($request, $response, $args)
    {
        $auth = $request->getAttribute("auth");
        if (empty($auth) or empty($auth->playerId)) {
            return $response->withJson([
                "success" => false,
                "error" => "must_be_logged_in",
                'errorTitle' => "Invalid User",
                'errorCode' => ErrorCodes::ACL_LOGIN_REQUIRED,
            ]);
        }

        $year = intval($args['year']);
        $seasonId = intval($args['season']);
        $arenaId = intval($args['arena']);

        if(!$seasonId || !$arenaId) {
            return $response->withJson([
                "success" => false,
                "error" => "Invalid arguments",
                'errorTitle' => "Server Error",
                'errorCode' => ErrorCodes::INVALID_INPUT,
                "playerId" => $auth->playerId
            ]);
        }

        $arena = $this->ci->gamedata->getArena($arenaId);
        list($success, $result) = $this->ci->arena->getTopLeaderboard($year, $seasonId, $arenaId);
        if(!$success) {
            return $response->withJson([
                "success" => false,
                "error" => "This arena is currently empty and waiting for players to join. A player must have {$arena->trophies} trophies to enter this arena",
                'errorTitle' => "Leaderboard Error",
                'errorCode' => ErrorCodes::ARENA_ERROR,
                "playerId" => $auth->playerId
            ]);
        }

        return $response->withJson([
            "success" => true,
            "leaderboard" => $result
        ]);
    }

    /**
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return
     */
    public function self($request, $response, $args)
    {
        $auth = $request->getAttribute("auth");
        if (empty($auth) or empty($auth->playerId)) {
            return $response->withJson([
                "success" => false,
                "error" => "must_be_logged_in",
                'errorTitle' => "Invalid User",
                'errorCode' => ErrorCodes::ACL_LOGIN_REQUIRED,
            ]);
        }

        $year = intval($args['year']);
        $seasonId = intval($args['season']);
        $arenaId = intval($args['arena']);
        $characterId = intval($args['characterId']);

        if(!$seasonId || !$arenaId || !$characterId) {
            return $response->withJson([
                "success" => false,
                "error" => "Invalid arguments",
                'errorTitle' => "Server Error",
                'errorCode' => ErrorCodes::INVALID_INPUT,
                "playerId" => $auth->playerId
            ]);
        }

        list($success, $result) =  $this->ci->arena->getSelfLeaderboard($year, $seasonId, $arenaId, $characterId);
        if(!$success) {
            return $response->withJson([
                "success" => false,
                "error" => "Could not load leaderboard {$result}",
                'errorTitle' => "Leaderboard Error",
                'errorCode' => ErrorCodes::ARENA_ERROR,
                "playerId" => $auth->playerId
            ]);
        }

        return $response->withJson([
            "success" => true,
            "leaderboard" => $result
        ]);

    }

    /**
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return
     */
    public function rewardInfo($request, $response, $args)
    {
        $auth = $request->getAttribute("auth");
        if (empty($auth) or empty($auth->playerId)) {
            return $response->withJson([
                "success" => false,
                "error" => "must_be_logged_in",
                'errorTitle' => "Invalid User",
                'errorCode' => ErrorCodes::ACL_LOGIN_REQUIRED,
            ]);
        }

        $arenaId = intval($args['arena']);
        $characterId = intval($args['characterId']);

        $arenaRecord = $this->ci->cache->getArenaRecord($characterId);
        if(!$arenaRecord) {
            return $response->withJson([
                "success" => false,
                "error" => "Could not load arena information.",
                'errorTitle' => "Server Error",
                'errorCode' => ErrorCodes::ARENA_ERROR,
            ]);
        }

        if(!$arenaId) {
            return $response->withJson([
                "success" => false,
                "error" => "Invalid arguments",
                'errorTitle' => "Server Error",
                'errorCode' => ErrorCodes::INVALID_INPUT,
                "playerId" => $auth->playerId
            ]);
        }

        $arena = $this->ci->gamedata->getArena($arenaId);
        return $response->withJson([
            "success" => true,
            'title' => "Arena Rewards",
            "message" => "Receive {$arena->reward} gold when you reach {$arena->name} in the current season.",
        ]);
    }
}
