<?php

namespace GoldRush\Controllers;

use GoldRush\Utils\ErrorCodes;
use GoldRush\Models\PlayerCharacterModel;
use Psr\Http\Message\ServerRequestInterface;
use Slim\Http\Response;
use GoldRush\Models\PlayerModel;
use GoldRush\Utils\RequestValidator;

/**
 * Inbox controller class
 */
class InboxController extends BaseController
{
    /**
     * Get list of inbox messages
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return Response
     */
    public function fetch($request, $response, $args)
    {
        $auth = $request->getAttribute("auth");
        if (empty($auth) or empty($auth->playerId)) {
            return $response->withJson([
                "success" => false,
                "error" => "must_be_logged_in",
                'errorTitle' => "Login Required",
                'errorCode' => ErrorCodes::ACL_LOGIN_REQUIRED
            ]);
        }

        $playerId = $auth->playerId;
        $characterId = intval($args['id']);
        $offset = intval($args['offset'] ?? 0);
        $length = intval($args['length'] ?? 20);

        $result = [];
        if($length > 0 ) {
            list($success, $result) = $this->ci->inbox->fetch(
                $playerId,
                $characterId,
                $offset,
                $length
            );

            if (!$success) {
                return $response->withJson([
                    "success" => false,
                    "error" => "failed to fetch messages",
                    'errorTitle' => "Server Error",
                    'errorCode' => ErrorCodes::INBOX_FETCH_FAIL,
                    "details" => $result
                ]);
            }
        }


        $total = $this->ci->inbox->total($playerId, $characterId);
        $unread = $this->ci->inbox->unread($playerId, $characterId);
        $collect = $this->ci->cache->getTimeToCollect($characterId);

        // return response
        return $response->withJson([
            "success" => true,
            "total" => $total,
            "unread" => $unread,
            "collect" => $collect,
            "messages" => $result
        ]);
    }

    /**
     * Delete
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return Response
     * @deprecated replaced with _v2 versio
     */
    public function delete_v1($request, $response, $args)
    {
        $auth = $request->getAttribute("auth");
        if (empty($auth) or empty($auth->playerId)) {
            return $response->withJson([
                "success" => false,
                "error" => "must_be_logged_in",
                'errorTitle' => "Login Required",
                'errorCode' => ErrorCodes::ACL_LOGIN_REQUIRED
            ]);
        }

        list($success, $result) = $this->ci->inbox->delete(
            $auth->playerId,
            intval($args['id']),
            intval($args['msgId'])
        );

        if (!$success) {
            return $response->withJson([
                "success" => false,
                "error" => "failed to delete message",
                'errorTitle' => "Server Error",
                'errorCode' => ErrorCodes::INBOX_DELETE_FAIL,
                "details" => $result
            ]);
        }

        // return response
        return $response->withJson([
            "success" => true,
            "result" => $result
        ]);
    }

    /**
     * Delete
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return Response
     */
    public function delete_v2($request, $response, $args)
    {
        $auth = $request->getAttribute("auth");
        if (empty($auth) or empty($auth->playerId)) {
            return $response->withJson([
                "success" => false,
                "error" => "must_be_logged_in",
                'errorTitle' => "Login Required",
                'errorCode' => ErrorCodes::ACL_LOGIN_REQUIRED
            ]);
        }

        // parse the incoming request data
        $data = $request->getParsedBody() ?: [];
        list($success, $errors) = RequestValidator::validate($data, [
            'msg_id' => 'required|numeric|min:1',
            'offset' => 'optional',
            'length' => 'optional'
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

        $msgId = intval($data['msg_id']);
        $offset = $data['offset'] ? intval($data['offset']) : null;
        $length = $data['length'] ? intval($data['length']) : null;

        list($success, $result) = $this->ci->inbox->delete(
            $auth->playerId,
            intval($args['id']),
            $msgId,
            $offset,
            $length
        );

        if (!$success) {
            return $response->withJson([
                "success" => false,
                "error" => "failed to delete message",
                'errorTitle' => "Server Error",
                'errorCode' => ErrorCodes::INBOX_DELETE_FAIL,
                "details" => $result
            ]);
        }

        // return response
        return $response->withJson([
            "success" => true,
            "result" => $result
        ]);
    }


    /**
     * Delete
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return Response
     * @deprecated use _v2 version
     */
    public function claim_v1($request, $response, $args)
    {
        $auth = $request->getAttribute("auth");
        if (empty($auth) or empty($auth->playerId)) {
            return $response->withJson([
                "success" => false,
                "error" => "must_be_logged_in",
                'errorTitle' => "Login Required",
                'errorCode' => ErrorCodes::ACL_LOGIN_REQUIRED
            ]);
        }

        $characterId = intval($args['id']);
        $msgId = intval($args['msgId']);

        return $response->withJson($this->claim($auth->playerId, $characterId, $msgId));
    }

    /**
     * claim_v2 includes offset length stuff
     * @param ServerRequestInterface $request
     * @param Response $response
     * @param $args
     * @return Response
     */
    public function claim_v2($request, $response, $args)
    {
        $auth = $request->getAttribute("auth");
        if (empty($auth) or empty($auth->playerId)) {
            return $response->withJson([
                "success" => false,
                "error" => "must_be_logged_in",
                'errorTitle' => "Login Required",
                'errorCode' => ErrorCodes::ACL_LOGIN_REQUIRED
            ]);
        }

        // parse the incoming request data
        $data = $request->getParsedBody() ?: [];
        list($success, $errors) = RequestValidator::validate($data, [
            'msg_id' => 'required|numeric',
            'offset' => 'optional',
            'length' => 'optional'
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

        $offset = $data['offset'] ? intval($data['offset']) : null;
        $length = $data['length'] ? intval($data['length']) : null;
        $msgId = intval($data['msg_id']);
        $characterId = intval($args['id']);

        return $response->withJson($this->claim($auth->playerId, $characterId, $msgId, $offset, $length));
    }

    /**
     * Claim implementation
     * @param int $playerId
     * @param int $characterId
     * @param int $msgId
     * @param int|null $offset
     * @param int|null $length
     * @return array
     */
    private function claim($playerId, $characterId, $msgId, $offset = null, $length = null)
    {
        // daily reward claim processing
        if($msgId == -1) {

            try {

                $this->ci->database->beginTransaction();

                $timeToCollect = $this->ci->cache->getTimeToCollect($characterId);
                if ($timeToCollect > 0) {
                    return [
                        "success" => false,
                        "error" => "Sorry! You must wait another {$timeToCollect} seconds before collecting the daily reward.",
                        'errorTitle' => "Wait! Too Soon",
                        'errorCode' => ErrorCodes::INBOX_COLLECT_FAIL,
                        'wait' => $timeToCollect
                    ];
                }

                $character = $this->ci->cache->getCharacter($characterId, false, true);
                if(!$character) {
                    return [
                        "success" => false,
                        "error" => "invalid_character",
                        'errorTitle' => "Server Error",
                        'errorCode' => ErrorCodes::ACL_INVALID_CHARACTER,
                        'characterId' => $characterId
                    ];
                }

                $goldReward = 99;
                $character->gold += $goldReward;
                $this->ci->cache->saveCharacter($character);

                $this->ci->cache->resetTimeToCollect($characterId);

                $this->ci->database->commit();

                // return response
                return [
                    "success" => true,
                    "result" => "Daily reward message claimed successfully",
                    "reward" => [
                        "gold" => $goldReward,
                        "gems" => 0,
                        "xp" => 0
                    ]
                ];

            }
            catch(\Exception $e) {

                $this->ci->database->rollback();

                $this->ci->bugsnag->notifyException($e);
                $this->ci->logger->error("Error during inbox claim for character {$characterId}:" . $e->getMessage());
                return [
                    "success" => false,
                    'errorTitle' => "Server Error",
                    'errorCode' => ErrorCodes::EXCEPTION,
                    "error" => $e->getMessage(),
                ];
            }

        }

        // regular inbox message processing
        list($success, $result) = $this->ci->inbox->claim($playerId, $characterId, $msgId, $offset, $length);
        return [
            'success' => $success,
            'result' => $result
        ];
    }
}
