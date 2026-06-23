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
 * Class CharacterAdminController
 * @package GoldRush\Controllers
 */
class CharacterAdminController extends BaseAdminController
{
    /**
     * @param ServerRequestInterface $request
     * @param $response
     * @param $args
     * @return mixed
     */
    public function index($request, $response, $args)
    {
        $playerId = intval($args['id']);

        $characters = [];
        try {
            $characters = PlayerCharacterModel::where("player_id", $playerId)->get();
        }
        catch (Exception $ex) {
            return $this->ci->view->render(
                $response,
                'character/index.html',
                [
                    'msg' => $ex->getMessage(),
                    'playerId' => $playerId,
                    'characters' => $characters
                ]
            );
        }

        return $this->ci->view->render(
            $response,
            'character/index.html',
            [
                'msg' => null,
                'playerId' => $playerId,
                'characters' => $characters,
                'gamedataFactions' => $this->ci->gamedata->getGameDataForTypeWithKeys('factions')
            ]
        );
    }

    /**
     * @param ServerRequestInterface $request
     * @param $response
     * @param $args
     * @return mixed
     */
    public function purchases($request, $response, $args)
    {
        $character = null;
        $purchases = null;
        $message = null;
        try {

            $characterId = intval($args['id']);
            if(!$characterId) {
                throw new \Exception("Invalid character Id: {$characterId}");
            }

            $character = $this->ci->cache->getCharacter($characterId);
            $purchases = $this->ci->cache->getShopReceipts($characterId);
        }
        catch (Exception $ex) {
            return $this->ci->view->render(
                $response,
                'character/detail.html',
                [
                    'msg' => $ex->getMessage(),
                    'character' => $character,
                    'bundleInfo' => null
                ]
            );
        }

        $bundleInfo = $this->ci->gamedata->getShopBundles();
        return $this->ci->view->render(
            $response,
            'character/purchases.html',
            [
                'msg' => $message,
                'character' => $character,
                'purchases' => $purchases,
                'bundleInfo' => $bundleInfo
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
        $character = null;
        $message = null;
        try {

            $character = $this->ci->cache->getCharacter($args['id']);

            if($request->isPost()) {

                $data = $request->getParsedBody() ?: [];
                list($success, $errors) = RequestValidator::validate($data, [
                    'active' => 'required|numeric|min:0',
                    'gold' => 'optional|numeric|min:0',
                ]);

                if(!$success){
                    return $this->ci->view->render(
                        $response,
                        'character/detail.html',
                        [
                            'msg' => implode(' ', $errors),
                            'character' => $character
                        ]
                    );
                }

                $character->active = intval(boolval($data['active']));
                $character->gold = intval($data['gold']);
                $this->ci->cache->saveCharacter($character);

                $message = "Character #{$character->id} saved successfully.";
            }
        }
        catch (Exception $ex) {
            return $this->ci->view->render(
                $response,
                'character/detail.html',
                [
                    'msg' => $ex->getMessage(),
                    'character' => $character
                ]
            );
        }

        return $this->ci->view->render(
            $response,
            'character/detail.html',
            [
                'msg' => $message,
                'character' => $character,
                'gamedataFactions' => $this->ci->gamedata->getGameDataForTypeWithKeys('factions')
            ]
        );
    }

    /**
     * @param ServerRequestInterface $request
     * @param $response
     * @param $args
     * @return mixed
     */
    public function remove($request, $response, $args)
    {
        $character = null;
        $message = null;

        $characterId = intval($args['id']);

        try {

            $this->ci->database->beginTransaction();

            $character = $this->ci->cache->getCharacter($characterId);
            if($character->active) {
                throw new \Exception("Cannot delete an active character");
            }

            $character->delete();

            PlayerCardModel::where("character_id", $characterId)->delete();

            InboxMessageModel::where('character_id', $characterId)->delete();

            $playerId = $character->player_id;
            $player = $this->ci->cache->getPlayer($playerId, false);
            $player->cc--;
            $this->ci->cache->savePlayer($player);

            $this->ci->database->commit();
        }
        catch (Exception $ex) {

            $this->ci->database->rollback();

            return $this->ci->view->render(
                $response,
                'character/detail.html',
                [
                    'msg' => $ex->getMessage(),
                    'character' => $character
                ]
            );
        }

        return $response->withRedirect($this->ci->get('router')->pathFor("character.index", ['id' => $playerId]));
    }
}
