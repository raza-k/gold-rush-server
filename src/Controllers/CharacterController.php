<?php

namespace GoldRush\Controllers;

use GoldRush\Models\GameData\FactionGameDataModel;
use GoldRush\Utils\ErrorCodes;
use GoldRush\Models\ArenaRecordModel;
use GoldRush\Models\PlayerCardModel;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Http\Response;
use GoldRush\Models\PlayerModel;
use GoldRush\Models\PlayerCharacterModel;
use GoldRush\Utils\RequestValidator;

/**
 * Player controller class
 */
class CharacterController extends BaseController {

    /**
     * Get list of characters
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return Response
     */
    public function index($request, $response, $args){

        $auth = $request->getAttribute("auth");
        if(empty($auth) or empty($auth->playerId)){
            return $response->withJson([
                "success" => false,
                "error" => "must_be_logged_in",
                "errorCode" => ErrorCodes::ACL_LOGIN_REQUIRED
            ]);
        }

        $characters = null;
        $player = null;
        try {

            $player = $this->ci->cache->getPlayer(intval($auth->playerId));
            if(empty($player)){
                return $response->withJson([
                    "success" => false,
                    "error" => "could_not_find_player",
                    "playerId" => $auth->playerId,
                    "errorCode" => ErrorCodes::ACL_PLAYER_NOT_FOUND
                ]);
            }

            $characters = PlayerCharacterModel::where('player_id', $player->id)->get();
            if(!$characters->count()) {
                return $response->withJson([
                    "success" => false,
                    "error" => "no_characters_found",
                    "errorCode" => ErrorCodes::ACL_INVALID_CHARACTER
                ]);
            }
        }
        catch(\Exception $e){
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("Error getting player {$player->id} characters:" . $e->getMessage());
            return $response->withJson([
                "success" => false,
                "error" => $e->getMessage(),
                "errorCode" => ErrorCodes::EXCEPTION
            ]);
        }

        // return response
        return $response->withJson([
            "success" => true,
            "characters" => $characters->map(function($character) {
                return $character->jsonable();
            })
        ]);
    }

    /**
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return Response
     */
    public function detail($request, $response, $args){

        $auth = $request->getAttribute("auth");
        if(empty($auth) or empty($auth->playerId)){
            return $response->withJson([
                "success" => false,
                "error" => "must_be_logged_in",
                "errorCode" => ErrorCodes::ACL_LOGIN_REQUIRED
            ]);
        }

        $characterId = intval($args['id']);
        if(empty($characterId)) {
            return $response->withJson([
                "success" => false,
                "error" => "invalid_character_id",
                "errorCode" => ErrorCodes::ACL_INVALID_CHARACTER
            ]);
        }

        $cards = null;
        $character = null;
        $playerCards = null;
        try {

            $player = $this->ci->cache->getPlayer(intval($auth->playerId));
            if(empty($player)){
                return $response->withJson([
                    "success" => false,
                    "error" => "could_not_find_player",
                    "playerId" => $auth->playerId,
                    "errorCode" => ErrorCodes::ACL_PLAYER_NOT_FOUND
                ]);
            }

            $character = $this->ci->cache->getCharacter($characterId);
            if(empty($character) || $character->player_id != $player->id){
                return $response->withJson([
                    "success" => false,
                    "error" => "could_not_find_character",
                    "errorCode" => ErrorCodes::ACL_INVALID_CHARACTER,
                    "playerId" => $auth->playerId,
                    "characterId" => $characterId
                ]);
            }

            $playerCards = $this->ci->cache->getPlayerCards($characterId);

            $arenaRecord = $this->ci->cache->getArenaRecord($character->id, true, true);
            if($this->ci->arena->checkSeasonalUpdate($arenaRecord)) {
                $this->ci->cache->saveArenaRecord($arenaRecord);
            }
            else {
                $this->ci->mutex->release(ArenaRecordModel::class, $character->id);
            }

            $skills = $this->ci->gamedata->getGameDataForType('skills');
        }
        catch(\Exception $e){
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("Error getting character {$characterId}: " . $e->getMessage());
            return $response->withJson([
                "success" => false,
                "error" => $e->getMessage(),
                "errorCode" => ErrorCodes::EXCEPTION
            ]);
        }

        // return response
        return $response->withJson([
            "success" => true,
            "character" => $character->jsonable(),
            "cards" => $playerCards->map(function($playerCard) use ($skills) {
                $ret = $playerCard->jsonable();
                $ret["skills"] = $skills
                    ->filter(function($skill) use ($playerCard) {
                        return $skill->card_id == $playerCard->card_id;
                    })
                    ->map(function($skill) {
                        return $skill->id;
                    })
                    ->values();
                return $ret;
            }),
            "arenaRecord" => $arenaRecord
        ]);
    }

    /**
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return Response
     */
    public function create($request, $response, $args) {

        // parse the incoming request data
        $data = $request->getParsedBody() ?: [];
        list($success, $errors) = RequestValidator::validate($data, [
            'faction' => 'required|numeric|min:1'
        ]);

        if(!$success){
            $this->ci->logger->error($request->getUri()->getPath(), $errors);
            return $response->withJson([
                "success" => false,
                "error" => implode(' ', $errors),
                "errorCode" => ErrorCodes::INVALID_INPUT
            ]);
        }

        $auth = $request->getAttribute("auth");
        if(empty($auth) or empty($auth->playerId)){
            return $response->withJson([
                "success" => false,
                "error" => "must_be_logged_in",
                "errorCode" => ErrorCodes::ACL_LOGIN_REQUIRED
            ]);
        }

        $player = null;
        $character = null;
        $playerCards = null;
        $arenaRecord = null;
        try {

            // start transaction
            $this->ci->database->beginTransaction();

            $faction = $this->ci->gamedata->getFaction($data['faction']);
            if(!$faction) {
                return $response->withJson([
                    "success" => false,
                    "error" => "unknown_faction",
                    "playerId" => $auth->playerId,
                    "faction_id" => $data['faction']
                ]);
            }

            $player = $this->ci->cache->getPlayer(intval($auth->playerId));
            if(empty($player)){
                return $response->withJson([
                    "success" => false,
                    "error" => "could_not_find_player",
                    "playerId" => $auth->playerId
                ]);
            }

            // check if a character already exist for this faction
            $conditions = [
                ["player_id", '=', $player->id],
                ["faction_id", '=', $faction->id]
            ];
            if(PlayerCharacterModel::where($conditions)->count() > 0) {
                return $response->withJson([
                    "success" => false,
                    "error" => "character_for_faction_already_exist",
                    "playerId" => $auth->playerId,
                    "faction_id" => $data['faction']
                ]);
            }

            // Deduct cost of character and incr character count and save
            // TODO handle other type of faction costs
            if(!$player->hasEnoughGems($faction->cost_amount)) {
                $need = $faction->cost_amount - $player->gems;
                return $response->withJson([
                    "success" => false,
                    "error" => "Not enough gems. Need {$need} more. Use Shop to purchase more gems.",
                    "errorCode" => ErrorCodes::NOT_ENOUGH_GEMS,
                    "errorTitle" => "Not enough gems",
                    "player" => $player
                ]);
            }
            $player->deductGems($faction->cost_amount);
            $player->cc++;
            $this->ci->cache->savePlayer($player);

            // set current character if any to active=false
            $conditions = [
                ["player_id", '=', $player->id],
                ["active", '=', true]
            ];
            $character = PlayerCharacterModel::where($conditions)->first();
            if($character) {
                $character->active = false;
                $this->ci->cache->saveCharacter($character);
            }

            // Create new character
            $character = new PlayerCharacterModel();
            $character->loadup([
                'player_id' => $player->id,
                'active' => true,
                'faction_id' => $data['faction'],
                'gold' => $this->ci->gamedata->getConfigValue("starter_gold", 99)
            ]);
            $this->ci->cache->saveCharacter($character);

            // Create player cards for this character
            $cards = $this->ci->gamedata->getCards($character->faction_id);
            foreach($cards as $card) {
                $playerCard = new PlayerCardModel();
                $playerCard->loadup([
                    "player_id" => $player->id,
                    "character_id" => $character->id,
                    'card_id' => $card->id,
                    'slot' => $card->slot,
                    'tier_id' => 1,
                    'level' => 1,
                ]);
                $playerCard->save();
            }

            // select from database
            $playerCards = $this->ci->cache->getPlayerCards($character->id);

            // create arena record
            $arenaRecord = new ArenaRecordModel();
            $arenaRecord->loadup([
                "player_id" => $player->id,
                "character_id" => $character->id,
                "season_id" => $this->ci->arena->getCurrentSeasonId(),
                "arena_id" => $this->ci->arena->getDefaultArenaId(),
                "arena_max_id" => $this->ci->arena->getDefaultArenaId(),
            ]);
            $arenaRecord->save();

            // end transaction
            $this->ci->database->commit();

            // send a welcome inbox message
            $this->ci->inbox->sendWelcomeMessage($player->id, $character->id);

            $skills = $this->ci->gamedata->getGameDataForType('skills');
        }
        catch (\Exception $e){

            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("Error creating character for player {$auth->playerId}: " . $e->getMessage());

            $this->ci->database->rollback();

            return $response->withJson([
                "success" => false,
                "error" => "Failed to create character",
                "detail" => $e->getMessage()
            ]);
        }

        // return response
        return $response->withJson([
            "success" => true,
            "character" => $character->jsonable(),
            "cards" => $playerCards->map(function($playerCard) use ($cards, $skills) {
                $ret = $playerCard->jsonable();
                $ret["skills"] = $skills
                    ->filter(function($skill) use ($playerCard) {
                        return $skill->card_id == $playerCard->card_id;
                    })
                    ->map(function($skill) {
                        return $skill->id;
                    })
                    ->values();
                return $ret;
            }),
            "arenaRecord" => $arenaRecord
        ]);


    }

    /**
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return Response
     */
    public function switchCharacter($request, $response, $args) {

        // parse the incoming request data
        $data = $request->getParsedBody() ?: [];
        list($success, $errors) = RequestValidator::validate($data, [
            'id' => 'required|numeric|min:1',
        ]);

        if(!$success){
            $this->ci->logger->error($request->getUri()->getPath(), $errors);
            return $response->withJson([
                "success" => false,
                "error" => implode(' ', $errors)
            ]);
        }

        $auth = $request->getAttribute("auth");
        if(empty($auth) or empty($auth->playerId)){
            return $response->withJson([
                "success" => false,
                "error" => "must_be_logged_in",
            ]);
        }

        $player = null;
        $character = null;
        $current = null;
        $playerCards = null;
        $arenaRecord = null;
        try {

            // start transaction
            $this->ci->database->beginTransaction();

            $player = $this->ci->cache->getPlayer(intval($auth->playerId));
            if(empty($player)){
                return $response->withJson([
                    "success" => false,
                    "error" => "could_not_find_player",
                    "playerId" => $auth->playerId
                ]);
            }

            // check if a character already exist for this faction
            $character = $this->ci->cache->getCharacter($data['id']);

            if(!$character) {
                return $response->withJson([
                    "success" => false,
                    "error" => "character_not_found",
                    "playerId" => $auth->playerId,
                    "characterId" => $data['id']
                ]);
            }

            if($character->active) {
                $this->ci->database->rollback();
                return $response->withJson([
                    "success" => true,
                    "msg" => "already_active"
                ]);
            }

            // set current character if any to active=false
            $current = PlayerCharacterModel::where([
                ["player_id", '=', $player->id],
                ["active", '=', true]
            ])->first();

            if($current) {
                $current->active = false;
                $this->ci->cache->saveCharacter($current);
            }

            // update new character to be active
            $character->active = true;
            $this->ci->cache->saveCharacter($character);

            // end transaction
            $this->ci->database->commit();

        }
        catch (\Exception $e){

            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("Error switching character {$data['id']} for player {$auth->playerId}: " . $e->getMessage());

            $this->ci->database->rollback();

            foreach([$character, $current] as $tbd) {
                if($tbd &&$tbd->id > 0 ) {
                    $this->ci->cache->delete($character->getCacheKey());
                }
            }

            return $response->withJson([
                "success" => false,
                "error" => "Failed to switch character",
                "detail" => $e->getMessage()
            ]);
        }

        // return response
        return $response->withJson([
            "success" => true,
        ]);

    }
}
