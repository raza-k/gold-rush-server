<?php

namespace GoldRush\Controllers;

use Exception;
use GoldRush\Models\InboxMessageModel;
use GoldRush\Models\PlayerCardModel;
use GoldRush\Models\PlayerCharacterModel;
use GoldRush\Models\PlayerModel;
use Psr\Http\Message\ServerRequestInterface;
use GoldRush\Utils\RequestValidator;

/**
 * Class CardsAdminController
 * @package GoldRush\Controllers
 */
class CardsAdminController extends BaseAdminController
{
    /**
     * @param ServerRequestInterface $request
     * @param $response
     * @param $args
     * @return mixed
     */
    public function index($request, $response, $args)
    {
        $characterId = intval($args['id']);

        $cards = null;
        try {
            $cards = $this->ci->cache->getPlayerCards($characterId);
        }
        catch (Exception $ex) {
            return $this->ci->view->render(
                $response,
                'cards/index.html',
                [
                    'msg' => $ex->getMessage(),
                    'characterId' => $characterId,
                    'cards' => []
                ]
            );
        }

        return $this->ci->view->render(
            $response,
            'cards/index.html',
            [
                'msg' => null,
                'characterId' => $characterId,
                'cards' => $cards,
                'gamedataCards' => $this->ci->gamedata->getGameDataForTypeWithKeys('cards')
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
        $playerCardId = intval(($args['id']));

        $card = null;
        $playerCard = null;
        $message = null;
        try {
            $playerCard = PlayerCardModel::find($playerCardId);
            if(!$playerCard) {
                throw new \Exception("Could not find player card with id:{$playerCardId}");
            }

            $cards = $this->ci->gamedata->getCards();
            if(!$cards || !$cards[$playerCard->card_id]) {
                throw new \Exception("Could not find card with id:{$playerCard->card_id}");
            }
            $card = $cards[$playerCard->card_id];

            if($request->isPost()) {

                $data = $request->getParsedBody() ?: [];
                list($success, $errors) = RequestValidator::validate($data, [
                    'wins' => 'required|numeric|min:0',
                    'losses' => 'required|numeric|min:0',
                    'xp' => 'required|numeric|min:1',
                ]);

                if(!$success){
                    return $this->ci->view->render(
                        $response,
                        'cards/detail.html',
                        [
                            'msg' => implode(' ', $errors),
                            'playerCard' => $playerCard,
                            'card' => $card
                        ]
                    );
                }

                $playerCard->wins = intval($data['wins']);
                $playerCard->losses = intval($data['losses']);
                $xp = intval($data['xp']);
                if($playerCard->xp != $xp) {
                    $playerCard->xp = $xp;
                    list($playerCard->tier_id, $playerCard->level) = $this->ci->gamedata->calculateTierAndLevelFromXP($xp);
                }
                $playerCard->save();
                $this->ci->cache->delete($this->ci->cache->getPlayerCardsCacheKey($playerCard->character_id));

                $message = "Player Card #{$playerCard->id} saved successfully.";
            }
        }
        catch (Exception $ex) {
            return $this->ci->view->render(
                $response,
                'cards/detail.html',
                [
                    'msg' => $ex->getMessage(),
                    'playerCard' => $playerCard,
                    'card' => $card
                ]
            );
        }

        return $this->ci->view->render(
            $response,
            'cards/detail.html',
            [
                'msg' => $message,
                'playerCard' => $playerCard,
                'card' => $card
            ]
        );
    }
}
