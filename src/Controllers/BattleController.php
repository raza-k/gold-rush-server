<?php

namespace GoldRush\Controllers;

use GoldRush\Battle\BattleFormation;
use GoldRush\Battle\Skills\SkillFactory;
use GoldRush\Services\BattleService;
use GoldRush\Utils\ErrorCodes;
use GoldRush\Models\BattleModel;
use GoldRush\Models\GameData\SkillGameDataModel;
use GoldRush\Models\PlayerModel;
use GoldRush\Models\PlayerCharacterModel;
use GoldRush\Models\BattleCardModel;
use GoldRush\Utils\RequestValidator;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Http\Response;

/**
 * Class BattleController
 * @package GoldRush\Controllers
 */
class BattleController extends BaseController
{
    /**
     * @param $request
     * @param $response
     * @param $args
     * @return Response
     */
    public function find(ServerRequestInterface $request, Response $response, $args)
    {
        $auth = $request->getAttribute('auth');
        if (empty($auth) or empty($auth->playerId)) {
            return $response->withJson( [
                'success' => false,
                'error' => 'must_be_logged_in',
                'errorTitle' => "Server Error",
                'errorCode' => ErrorCodes::ACL_LOGIN_REQUIRED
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

        $battle = null;
        $opponent = null;
        $formation = null;
        $defender = null;
        $arenaRecord = null;
        try {

            $player = $this->ci->cache->getPlayer(intval($auth->playerId));
            if (empty($player)) {
                return $response->withJson( [
                    'success' => false,
                    'error' => 'could_not_find_player',
                    'errorTitle' => "Server Error",
                    'errorCode' => ErrorCodes::ACL_PLAYER_NOT_FOUND,
                    'playerId' => $auth->playerId,
                ]);
            }

            $attacker = $this->ci->cache->getCharacter($characterId);
            if(empty($attacker) || $attacker->player_id != $player->id){
                return $response->withJson([
                    "success" => false,
                    "error" => "could_not_find_character",
                    'errorTitle' => "Server Error",
                    'errorCode' => ErrorCodes::ACL_INVALID_CHARACTER,
                    "player" => $player,
                    "characterId" => $characterId,
                ]);
            }

            // get and lock the active battle
            $battleId = $this->ci->cache->getActiveBattleId($attacker->id);
            if($battleId) {
                $battle = $this->ci->cache->getBattle($battleId, true, true);
                if($battle->hasEnded() || $this->ci->battle->checkEndBattle($battle)) {
                    $battle = null;
                }
            }

            // create a new one if not found
            if(!$battle) {

                // check for season ending
                $seasonEndTime = $this->ci->arena->getCurrentSeasonEndTime();
                $block = $this->ci->settings['jwt']['exp'] + BattleService::BATTLE_DURATION;
                if(time() > ($seasonEndTime - $block)) {
                    return $response->withJson([
                        "success" => false,
                        "error" => "We are excited to announce to end of the battle season. Come back at " . date(DATE_RFC822, $seasonEndTime) . " to see your results and play in the next season.",
                        "errorTitle" => "Calculating Results",
                        "errorCode" => ErrorCodes::ARENA_SEASON_OVER
                    ]);
                }

                $target = $this->ci->matchmaking->findMatch($attacker);
                if(!$target) {
                    return $response->withJson([
                        "success" => false,
                        "error" => "Everyone scurried away in fear. Try again soon to find a worthy opponent.",
                        'errorTitle' => "Could not find Battle",
                        'errorCode' => ErrorCodes::BATTLE_NO_MATCH,
                        "player" => $player,
                        "character" => $attacker,
                        "opponent" => $target
                    ]);
                }

                list($success, $result, $errorCode, $errorMessage) = $this->ci->battle->createBattle($attacker, $target);
                if(!$success) {
                    return $response->withJson([
                        "success" => false,
                        "error" => $errorMessage,
                        'errorTitle' => $result,
                        'errorCode' => $errorCode,
                        "player" => $player,
                        "character" => $attacker,
                        "opponent" => $target
                    ]);
                }

                $battle = $result;
            }
            else {
                $target = $this->ci->cache->getCharacter($battle->defender_id);
            }

            $defender = $this->ci->cache->getPlayer(intval($target->player_id));

            // at this point battle and formation should exist
            if(!$battle) {
                return $response->withJson([
                    "success" => false,
                    "error" => "Everyone scurried away in fear! Try again soon",
                    'errorTitle' => "Could not find Battle",
                    'errorCode' => ErrorCodes::BATTLE_FIND_FAIL,
                    "player" => $player,
                    "character" => $attacker,
                    "opponent" => $target,
                    "arenaRecord" => $arenaRecord
                ]);
            }

            $formation = new BattleFormation($this->ci, $battle);

            $arenaRecord = $this->ci->cache->getArenaRecord($characterId);
        }
        catch (\Exception $e){

            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("Error finding battle for player {$auth->playerId}: " . $e->getMessage());

            return $response->withJson([
                "success" => false,
                "error" => $e->getMessage(),
                "errorCode" => ErrorCodes::BATTLE_FIND_FAIL,
                "player" => $player,
                "character" => $attacker,
                "opponent" => $target,
                "arenaRecord" => $arenaRecord
            ]);
        }

        return $response->withJson([
            'success' => true,
            'battle' => $battle->jsonable([
                'attackerName' => $player->name,
                'defenderName' => $defender->name,
            ]),
            'formation' => $formation,
            "player" => $player,
            "character" => $attacker,
            "opponent" => $target,
            "arenaRecord" => $arenaRecord
        ]);
    }

    /**
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return Response
     */
    public function commence(ServerRequestInterface $request, Response $response, $args)
    {
        $auth = $request->getAttribute('auth');
        if (empty($auth) or empty($auth->playerId)) {
            return $response->withJson( [
                'success' => false,
                'error' => 'must_be_logged_in',
                'errorTitle' => "Login Required",
                'errorCode' => ErrorCodes::ACL_LOGIN_REQUIRED
            ]);
        }

        $characterId = intval($args['id']);
        if(empty($characterId)) {
            return $response->withJson([
                "success" => false,
                "error" => "invalid_character_id",
                'errorTitle' => "Server Error",
                'errorCode' => ErrorCodes::ACL_INVALID_CHARACTER
            ]);
        }

        // parse the incoming request data
        $data = $request->getParsedBody() ?: [];
        list($success, $errors) = RequestValidator::validate($data, [
            'battle' => 'required|numeric|min:1',
            'source' => 'required|numeric|min:1',
            'target' => 'required|numeric|min:1',
            'skill' => 'required|numeric|min:1',
        ]);

        if(!$success){
            $this->ci->logger->error($request->getUri()->getPath(), $errors);
            return $response->withJson([
                "success" => false,
                "error" => implode(' ', $errors),
                'errorTitle' => "Invalid Input",
                'errorCode' => ErrorCodes::INVALID_INPUT
            ]);
        }

        // get and lock the battle
        $battleId = intval($data['battle']);
        $battle = $this->ci->cache->getBattle($battleId, true, true);

        // check battle already over
        if($battle->hasEnded()) {
            $this->ci->mutex->release(BattleModel::class, $battleId);
            return $response->withJson([
                "success" => false,
                "error" => "Battle is over",
                "errorCode" => ErrorCodes::BATTlE_COMMENCE_FAIL
            ]);
        }

        // check if battle needs to end now
        if($this->ci->battle->checkEndBattle($battle)) {
            return $response->withJson([
                "success" => false,
                "error" => "Battle is over",
                "errorCode" => ErrorCodes::BATTlE_COMMENCE_FAIL
            ]);
        }

        // load up battle objects
        list($success, $result) = $this->ci->battle->getBattleObjects(
            $battle,
            $data['source'],
            $data['target'],
            $data['skill']
        );

        if(!$success) {
            return $response->withJson([
                "success" => false,
                "error" => $result,
                "errorCode" => ErrorCodes::BATTlE_COMMENCE_FAIL
            ]);
        }

        list($battle, $formation, $source, $target, $skill, $counter) = [
            $result['battle'],
            $result['formation'],
            $result['source'],
            $result['target'],
            $result['skill'],
            $result['counter']
        ];

        // perform the skill and counter skill then apply the results in a single transaction
        list($success, $result) = $this->ci->battle->commence(
            $battle,
            $formation,
            $source,
            $target,
            $skill,
            $counter
        );

        if(!$success) {
            return $response->withJson([
                "success" => false,
                "error" => $result,
                'errorTitle' => "Failed to Commence",
                'errorCode' => ErrorCodes::BATTlE_COMMENCE_FAIL
            ]);
        }

        return $response->withJson( [
            'success' => true,
            'result' => $result
        ]);
    }

    /**
     * Gets the summary of the battle
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return Response
     */
    public function summary(ServerRequestInterface $request, Response $response, $args) {

        $auth = $request->getAttribute('auth');
        if (empty($auth) or empty($auth->playerId)) {
            return $response->withJson( [
                'success' => false,
                'error' => 'must_be_logged_in',
                'errorTitle' => "Login Required",
                'errorCode' => ErrorCodes::ACL_LOGIN_REQUIRED
            ]);
        }

        $characterId = intval($args['id']);
        if(empty($characterId)) {
            return $response->withJson([
                "success" => false,
                "error" => "invalid_character_id",
                'errorTitle' => "Server Error",
                'errorCode' => ErrorCodes::ACL_INVALID_CHARACTER
            ]);
        }

        // parse the incoming request data
        $data = $request->getParsedBody() ?: [];
        list($success, $errors) = RequestValidator::validate($data, [
            'battle' => 'required|numeric|min:1',
        ]);

        if(!$success){
            $this->ci->logger->error($request->getUri()->getPath(), $errors);
            return $response->withJson([
                "success" => false,
                "error" => implode(' ', $errors),
                'errorTitle' => "Invalid Input",
                'errorCode' => ErrorCodes::INVALID_INPUT
            ]);
        }

        $battleId = intval($data['battle']);
        try
        {
            $battle = $this->ci->cache->getBattle($battleId, true, true);
            if(!$battle) {
                throw new \InvalidArgumentException("Battle with id {$battleId} not found");
            }

            $formation = new BattleFormation($this->ci, $battle);
            $this->ci->battle->checkEndBattle($battle, $formation);
        }
        catch (\Exception $e) {
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("Error loading battle for id:{$battleId}: " . $e->getMessage());
            return $response->withJson([
                "success" => false,
                "error" => "Battle with id {$battleId} not found",
                'errorTitle' => "Server Error",
                'errorCode' => ErrorCodes::INVALID_INPUT
            ]);
        }

        return $response->withJson( [
            'success' => true,
            'result' => [
                'battle' => $battle,
                'formation' => $formation,
            ]
        ]);

    }
}
