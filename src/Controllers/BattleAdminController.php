<?php

namespace GoldRush\Controllers;

use Exception;
use GoldRush\Models\BattleCardModel;
use GoldRush\Models\BattleModel;
use GoldRush\Utils\RequestValidator;
use Slim\Http\Response;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Class BattlesAdminController
 * @package GoldRush\Controllers
 */
class BattleAdminController extends BaseAdminController
{
    /**
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return Response
     */
    public function index(ServerRequestInterface $request, Response $response, $args)
    {
        $characterId = intval($args['id']);

        $battles = null;
        try {
            $battles = BattleModel::where('attacker_id', '=', $characterId)->orderBy('created_at', 'desc')->limit(1000)->get();
        }
        catch (Exception $ex) {
            return $this->ci->view->render(
                $response,
                'battle/index.html',
                [
                    'msg' => $ex->getMessage(),
                    'characterId' => $characterId,
                    'battles' => $battles
                ]
            );
        }

        return $this->ci->view->render(
            $response,
            'battle/index.html',
            [
                'msg' => null,
                'characterId' => $characterId,
                'battles' => $battles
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
        $characterId = intval(($args['id']));
        $battleId = intval($args['bid']);

        $battle = null;
        $message = null;
        try {
            $battle = $this->ci->cache->getBattle($battleId);
            if(!$battle) {
                throw new \Exception("Could not find battle with id:{$battleId} for attacker:{$characterId}");
            }

            if($request->isPost()) {

                $data = $request->getParsedBody() ?: [];
                list($success, $errors) = RequestValidator::validate($data, [
                    'status' => 'required|numeric|min:1|max:3',
                    'result' => 'required|numeric|min:0|max:3',
                    'ends-at' => 'required|trim',
                ]);

                if(!$success){
                    return $this->ci->view->render(
                        $response,
                        'battle/detail.html',
                        [
                            'msg' => implode(' ', $errors),
                            'battle' => $battle
                        ]
                    );
                }

                $battle->status = intval($data['status']);
                $battle->result = intval($data['result']);
                $battle->ends_at = strtotime($data['ends-at']);
                $this->ci->cache->saveBattle($battle);

                $message = "Battle #{$battle->id} saved successfully.";
            }
        }
        catch (Exception $ex) {
            return $this->ci->view->render(
                $response,
                'battle/detail.html',
                [
                    'msg' => $ex->getMessage(),
                    'battle' => $battle
                ]
            );
        }

        return $this->ci->view->render(
            $response,
            'battle/detail.html',
            [
                'msg' => $message,
                'battle' => $battle
            ]
        );
    }

    /**
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return Response
     */
    public function end(ServerRequestInterface $request, Response $response, $args)
    {
        $characterId = intval(($args['id']));
        $battleId = intval($args['bid']);

        $battle = null;
        try {
            $battle = $this->ci->cache->getBattle($battleId);
            if(!$battle) {
                throw new \Exception("Could not find battle with id:{$battleId} for attacker:{$characterId}");
            }

            if($battle->ends_at < time()) {
                throw new \Exception("This battle is already ended");
            }

            $battle->ends_at = time();
            $this->ci->cache->saveBattle($battle);
        }
        catch (Exception $ex) {
            return $this->ci->view->render(
                $response,
                'battle/detail.html',
                [
                    'msg' => $ex->getMessage(),
                    'characterId' => $characterId,
                    'battle' => $battle
                ]
            );
        }

        return $this->ci->view->render(
            $response,
            'battle/detail.html',
            [
                'msg' => null,
                'characterId' => $characterId,
                'battle' => $battle
            ]
        );
    }

    /**
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return Response
     */
    public function cards(ServerRequestInterface $request, Response $response, $args)
    {
        $characterId = intval(($args['id']));
        $battleId = intval($args['bid']);

        $battleCards = null;
        try {
            $battleCards = $this->ci->cache->getBattleCards($battleId);
            if(!$battleCards) {
                throw new \Exception("Could not find battle cards with battle id:{$battleId} for attacker:{$characterId}");
            }
        }
        catch (Exception $ex) {
            return $this->ci->view->render(
                $response,
                'battle/cards.html',
                [
                    'msg' => $ex->getMessage(),
                    'characterId' => $characterId,
                    'battleCards' => $battleCards
                ]
            );
        }

        return $this->ci->view->render(
            $response,
            'battle/cards.html',
            [
                'msg' => null,
                'characterId' => $characterId,
                'battleId' => $battleId,
                'battleCards' => $battleCards,
                'gamedataCards' => $this->ci->gamedata->getGameDataForTypeWithKeys('cards'),
                'gamedataFactions' => $this->ci->gamedata->getGameDataForTypeWithKeys('factions')
            ]
        );
    }

}
