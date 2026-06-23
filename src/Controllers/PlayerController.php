<?php

namespace GoldRush\Controllers;

use Firebase\JWT\JWT;
use GoldRush\Models\ArenaRecordModel;
use GoldRush\Services\BattleService;
use GoldRush\Utils\ErrorCodes;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Http\Response;
use GoldRush\Models\PlayerModel;
use GoldRush\Utils\RequestValidator;
use GoldRush\Models\PlayerCharacterModel;

/**
 * Player controller class
 */
class PlayerController extends BaseController {

    /**
     * @param ServerRequestInterface $request
     * @param $response
     * @param $args
     * @return mixed
     */
    public function login($request, $response, $args)
    {
        // parse the incoming request data
        $data = $request->getParsedBody() ?: [];
        list($success, $errors) = RequestValidator::validate($data, [
            'device_id' => 'required',
            'email_id' => 'optional',
            'test' => 'optional'
        ]);

        if(!$success){
            $this->ci->logger->error($request->getUri()->getPath(), $errors);
            return $response->withJson([
                "success" => false,
                "error" => implode(' ', $errors),
                'errorTitle' => "Invalid Input",
                'errorCode' => ErrorCodes::INVALID_INPUT,
            ]);
        }

        // check for server maintenance
        $maintenance = false;
        if($maintenance) {
            return $response->withJson([
                "success" => false,
                "error" => "Sorry the server is currently down for maintenance. Please try later.",
                "errorTitle" => "Server Maintenance",
                "errorCode" => ErrorCodes::SERVER_DOWN
            ]);
        }

        // check for min version
        if(version_compare($this->ci->client->getVersion(), $this->ci->gamedata->getConfigValue('min_version')) < 0) {
            return $response->withJson([
                "success" => false,
                "error" => "Please upgrade to the latest app version to continue playing.",
                "errorTitle" => "Upgrade Required",
                "errorCode" => ErrorCodes::UPGRADE_REQUIRED
            ]);
        }

        $player = null;
        $playerId = null;

        // find this player using email token
        if(!empty($data['email_token'])){
            $cacheKey = "emltkn_" . md5($data['email_token']);
            $playerId = $this->ci->cache->get($cacheKey);
            if(!$playerId) {
                $playerId = PlayerModel::where('email_token', $data['email_token'])->value('id');
            }
        }

        // find using device id
        if(!$playerId){
            $cacheKey = "did_" . md5($data['device_id']);
            $playerId = $this->ci->cache->get($cacheKey);
            if(!$playerId) {
                $playerId = PlayerModel::where('device_id', hash('sha256', $data['device_id']))->value('id');
                if($playerId) {
                    $this->ci->cache->set($cacheKey, $playerId, 3600);
                }
            }
        }

        if($playerId) {
            $player = $this->ci->cache->getPlayer($playerId, true, true);
        }

        // ready up the main player object
        $nuf = false;
        if(empty($player)){
            list($success, $result) = $this->createNewPlayer($data['device_id']);
            if(!$success){
                return $response->withJson([
                    "success" => false,
                    "error" => "Failed to create new player:{$result}",
                    'errorTitle' => "Server Error",
                    'errorCode' => ErrorCodes::PLAYER_CREATE_FAIL,
                ]);
            }
            $player = $result;
            $nuf = true;
        }
        else {
            $player->last_login = time();
            $player->user_agent = $this->ci->client->getUserAgent();
            $this->ci->cache->savePlayer($player);
        }

        // build a jwt auth token
        $exp = time() + $this->ci->settings['jwt']['exp'];
        $jwt = JWT::encode([
            "iss" => $this->ci->settings['jwt']['iss'],
            "aud" => $this->ci->settings['jwt']['aud'],
            "iat" => time(),
            "nbf" => time(),
            "exp" => $exp,
            'playerId' => $player->id
        ], $this->ci->settings['jwt']['key']);


        return $response->withJson([
            "success" => true,
            "token"  => $jwt,
            "exp" => $this->ci->settings['jwt']['exp'],
            "nuf" => $nuf,
            "id"  => crc32($player->id) . $player->id,
            "cc" => $player->cc
        ]);
    }

    /**
     * @param string $deviceId
     * @return mixed
     */
    private function createNewPlayer($deviceId){

        $player = null;
        try {

            // create player
            $player = new PlayerModel([
                'name' => uniqid('Player-'),
                'device_id' => hash('sha256', $deviceId),
                'last_login' => time(),
                'user_agent' => $this->ci->client->getUserAgent(),
                'gems' => $this->ci->gamedata->getConfigValue("starter_gems", 298)
            ]);

            $player->save();

            $this->ci->logger->info("CREATED PLAYER: ID:{$player->id} // DEVICE:{$deviceId}");

        }
        catch(\Exception $e){

            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error('Error creating new player:' . $e->getMessage());
            return [false, $e->getMessage()];
        }

        return [true, $player];
    }

    /**
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return
     */
    public function details($request, $response, $args)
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

        $player = null;
        try {
            $player = $this->ci->cache->getPlayer($auth->playerId);
            if (empty($player)) {
                return $response->withJson([
                    "success" => false,
                    "error" => "could_not_find_player",
                    'errorTitle' => "Server Error",
                    'errorCode' => ErrorCodes::ACL_PLAYER_NOT_FOUND,
                    "playerId" => $auth->playerId
                ]);
            }
        } catch (\Exception $e) {
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("Error getting player {$auth->playerId} characters:" . $e->getMessage());
            return $response->withJson([
                "success" => false,
                "error" => $e->getMessage(),
                'errorTitle' => "Server Error",
                'errorCode' => ErrorCodes::ACL_LOGIN_REQUIRED,
            ]);
        }

        $complete = $args['complete'] ?? false;

        if(!$complete || $complete !== 'complete') {
            // return response
            return $response->withJson([
                "success" => true,
                "player" => $player->jsonable(),
            ]);
        }


        $ret = [];
        $characters = null;
        try
        {
            $characters = PlayerCharacterModel::where('player_id', $player->id)->get();
            if(!$characters->count()) {
                return $response->withJson([
                    "success" => false,
                    "error" => "no_characters_found",
                    'errorTitle' => "Server Error",
                    'errorCode' => ErrorCodes::ACL_INVALID_CHARACTER,
                ]);
            }

            $skills = $this->ci->gamedata->getGameDataForType('skills');

            foreach($characters as $character) {

                $playerCards = $this->ci->cache->getPlayerCards($character->id);

                $arenaRecord = $this->ci->cache->getArenaRecord($character->id, true, true);
                if($this->ci->arena->checkSeasonalUpdate($arenaRecord)) {
                    $this->ci->cache->saveArenaRecord($arenaRecord);
                }
                else {
                    $this->ci->mutex->release(ArenaRecordModel::class, $character->id);
                }

                $ret[] = [
                    "character" => $character,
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
                ];
            }

        }
        catch(\Exception $e){
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("Error getting player {$player->id} characters:" . $e->getMessage());
            return $response->withJson([
                "success" => false,
                "error" => $e->getMessage(),
                'errorTitle' => "Server Error",
                'errorCode' => ErrorCodes::EXCEPTION,
            ]);
        }

        return $response->withJson([
            "success" => true,
            "player" => $player->jsonable(),
            "characters" => $ret
        ]);

    }

    /**
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return mixed
     */
    public function updateProfile(ServerRequestInterface $request, Response $response, $args) {

        // parse the incoming request data
        $data = $request->getParsedBody() ?: [];
        list($success, $errors) = RequestValidator::validate($data, [
            'name' => 'required|trim|min:8',
            'email' => 'optional|email',
        ]);

        if(!$success){
            $this->ci->logger->error($request->getUri()->getPath(), $errors);
            return $response->withJson([
                "success" => false,
                "error" => implode(' ', $errors),
                'errorTitle' => "Invalid Input",
                'errorCode' => ErrorCodes::INVALID_INPUT,
            ]);
        }

        $data['name'] = preg_replace('/[^\w]+/', '-', trim($data['name']));
        if(is_numeric($data['name'])) {
            $errors = ['Invalid name. Name could not be just a number'];
            $this->ci->logger->error($request->getUri()->getPath(), $errors);
            return $response->withJson([
                "success" => false,
                "error" => implode(' ', $errors),
                'errorTitle' => "Invalid Input",
                'errorCode' => ErrorCodes::INVALID_INPUT,
            ]);
        }

        // TODO profanity check

        $auth = $request->getAttribute("auth");
        if(empty($auth) or empty($auth->playerId)){
            return $response->withJson([
                "success" => false,
                "error" => "must_be_logged_in",
                'errorTitle' => "Server Error",
                'errorCode' => ErrorCodes::ACL_LOGIN_REQUIRED,
            ]);
        }

        $player = $this->ci->cache->getPlayer($auth->playerId, true, true);
        if(empty($player)){
            return $response->withJson([
                "success" => false,
                "error" => "could_not_find_player",
                'errorTitle' => "Server Error",
                'errorCode' => ErrorCodes::ACL_PLAYER_NOT_FOUND,
            ]);
        }

        // TODO FIX THIS TO CHECK FOR NAME CHANGE BEFORE ERRORING FOR MISSING EMAIL
//        if(empty($player->email)) {
//            return $response->withJson([
//                "success" => false,
//                "error" => "must_have_email_to_allow_name_change",
//                'errorTitle' => "Email Required",
//                'errorCode' => ErrorCodes::PLAYER_EMAIL_NOT_SET,
//            ]);
//        }

        try {
            $player->name = $data['name'];
            $player->setEmail(trim($data['email']));

            $this->ci->cache->savePlayer($player);
        }
        catch(\Exception $e){
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("Error updating profile for player {$player->id}:" . $e->getMessage());
            return $response->withJson([
                "success" => false,
                "error" => $e->getMessage(),
                'errorTitle' => "Server Error",
                'errorCode' => ErrorCodes::EXCEPTION,
            ]);
        }

        // return response
        return $response->withJson([
            "success" => true,
            "player" => $player->jsonable()
        ]);
    }
}
