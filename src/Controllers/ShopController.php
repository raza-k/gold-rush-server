<?php

namespace GoldRush\Controllers;

use Exception;
use GoldRush\Utils\ErrorCodes;
use GoldRush\Utils\RequestValidator;
use GoldRush\Models\PlayerCharacterModel;
use GoldRush\Models\PlayerModel;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Http\Response;

/**
 * Shop controller class
 */
class ShopController extends BaseController
{
    /**
     * Get the catalog
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return Response
     */
    public function catalog($request, $response, $args)
    {
        $auth = $request->getAttribute("auth");
        if (empty($auth) or empty($auth->playerId)) {
            return $response->withJson([
                "success" => false,
                "error" => "must_be_logged_in",
                "errorCode" => ErrorCodes::ACL_LOGIN_REQUIRED
            ]);
        }

        // load player and character
        $playerId = $auth->playerId;
        $characterId = intval($args['id']);
        try {
            $player = $this->ci->cache->getPlayer(intval($playerId));
            if (!$player) {
                return $response->withJson([
                    "success" => false,
                    "error" => "Could not get player with id:{$playerId}",
                    "errorCode" => ErrorCodes::ACL_PLAYER_NOT_FOUND
                ]);
            }

            $character = $this->ci->cache->getCharacter($characterId);
            if (!$character || $character->player_id != $player->id) {
                return $response->withJson([
                    "success" => false,
                    "error" => "Could not get character with id:{$characterId} and Player id:{$playerId}",
                    "errorCode" => ErrorCodes::ACL_INVALID_CHARACTER
                ]);
            }
        } catch (Exception $e) {
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("DATABASE EXCEPTION DURING SHOP CATALOG PROCESSING FOR FOR PLAYER/{$playerId} CHARACTER/{$characterId}:" . $e->getMessage());
            return $response->withJson([
                'success' => false,
                'error' => "Failed to get player or character data, error:" . $e->getMessage(),
                'errorTitle' => "Server Error",
                'errorCode' => ErrorCodes::EXCEPTION
            ]);
        }

        // fetch the catalog
        list($success, $result) = $this->ci->shop->catalog(
            $player,
            $character
        );

        if (!$success) {
            return $response->withJson([
                "success" => false,
                "error" => "failed to fetch shop catalog",
                "errorCode" => ErrorCodes::SHOP_CATALOG_FAIL,
                "details" => $result
            ]);
        }

        // return response
        return $response->withJson([
            "success" => true,
            "catalog" => $result
        ]);
    }

    /**
     * Make a purchase in shop
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return Response
     */
    public function purchase($request, $response, $args)
    {
        // parse the incoming request data
        $data = $request->getParsedBody() ?: [];
        list($success, $errors) = RequestValidator::validate($data, [
            'bundleId' => 'required|min:1',
            'marketplace' => 'required',
            'receipt' => 'optional'
        ]);

        if(!$success){
            $this->ci->logger->error($request->getUri()->getPath(), $errors);
            return $response->withJson([
                "success" => false,
                "error" => implode(' ', $errors),
                "errorCode" => ErrorCodes::INVALID_INPUT,
                "errorTitle" => "Shop purchase failed"
            ]);
        }

        $auth = $request->getAttribute("auth");
        if (empty($auth) or empty($auth->playerId)) {
            return $response->withJson([
                "success" => false,
                "error" => "must_be_logged_in",
                "errorCode" => ErrorCodes::ACL_LOGIN_REQUIRED,
                "errorTitle" => "Shop purchase failed"
            ]);
        }

        // load player and character
        $playerId = intval($auth->playerId);
        $characterId = intval($args['id']);
        try {
            $player = $this->ci->cache->getPlayer($playerId, true, true);
            if (!$player) {
                return $response->withJson([
                    "success" => false,
                    "error" => "Could not get player with id:{$playerId}",
                    "errorCode" => ErrorCodes::ACL_PLAYER_NOT_FOUND,
                    "errorTitle" => "Shop purchase failed"
                ]);
            }

            $character = $this->ci->cache->getCharacter($characterId, true, true);
            if (!$character || $character->player_id != $player->id) {
                return $response->withJson([
                    "success" => false,
                    "error" => "Could not get character with id:{$characterId} and Player id:{$playerId}",
                    "errorCode" => ErrorCodes::ACL_INVALID_CHARACTER,
                    "errorTitle" => "Shop purchase failed"
                ]);
            }
        } catch (Exception $e) {
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("DATABASE EXCEPTION DURING SHOP PURCHASE PROCESSING FOR FOR PLAYER/{$playerId} CHARACTER/{$characterId}:" . $e->getMessage());
            return $response->withJson([
                'success' => false,
                'error' => "Failed to get player or character data, error:" . $e->getMessage(),
                "errorCode" => ErrorCodes::EXCEPTION,
                "errorTitle" => "Shop purchase failed"
            ]);

        }

        // actual purchase happens in the shop service
        list($success, $result) = $this->ci->shop->purchase(
            $player,
            $character,
            trim($data['bundleId']),
            trim($data['marketplace']),
            trim($data['receipt'])
        );

        if (!$success) {

            $this->ci->mutex->release(PlayerModel::class, $playerId);
            $this->ci->mutex->release(PlayerCharacterModel::class, $characterId);

            return $response->withJson([
                "success" => false,
                "error" => "Sorry we were unable to process your purchase. Please contact support@goldrushbattles.com with the following error: {$result}.",
                "errorCode" => ErrorCodes::SHOP_PURCHASE_FAIL,
                "errorTitle" => "Shop purchase failed"
            ]);
        }

        // return response
        return $response->withJson([
            "success" => true,
            "rewardGems" => $result->reward_gems,
            "rewardGold" => $result->reward_gold,
            "player" => $player,
            "character" => $character
        ]);

    }

}
