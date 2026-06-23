<?php

namespace GoldRush\Controllers;

use Exception;
use GoldRush\Utils\ErrorCodes;
use GoldRush\Utils\RequestValidator;

class LeaderboardsAdminController extends BaseAdminController
{
    /**
     * @param ServerRequestInterface $request
     * @param $response
     * @param $args
     * @return mixed
     */
    public function index($request, $response, $args)
    {
        return $this->ci->view->render(
            $response,
            'leaderboards/index.html',
            [
                'msg' => null,
                'arenas' => $this->ci->gamedata->getArenas(),
                'year' => date('y'),
                'seasonId' => $this->ci->arena->getCurrentSeasonId()
            ]
        );
    }

    /**
     * @param ServerRequestInterface $request
     * @param $response
     * @param $args
     * @return mixed
     */
    public function detail($request, $response, $args)
    {
        $year = intval($args['year']);
        $seasonId = intval($args['seasonId']);
        $arenaId = intval($args['arenaId']);

        list($success, $result) = $this->ci->arena->getTopLeaderboard($year, $seasonId, $arenaId);
        if(!$success) {
            return $this->ci->view->render(
                $response,
                'leaderboards/index.html',
                [
                    'msg' => "Could not get leaderboard for year {$year} season {$seasonId} arena {$arenaId}: {$result}",
                    'arenas' => $this->ci->gamedata->getArenas(),
                    'year' => date('y'),
                    'seasonId' => $this->ci->arena->getCurrentSeasonId()
                ]
            );
        }

        return $this->ci->view->render(
            $response,
            'leaderboards/detail.html',
            [
                'msg' => null,
                'arena'  => $this->ci->gamedata->getArena($arenaId),
                'leaderboard' => $result
            ]
        );
    }
}
