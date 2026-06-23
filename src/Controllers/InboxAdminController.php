<?php

namespace GoldRush\Controllers;

use Exception;
use GoldRush\Models\InboxMessageModel;
use GoldRush\Models\PlayerCharacterModel;
use GoldRush\Models\PlayerModel;
use Psr\Http\Message\ServerRequestInterface;
use GoldRush\Utils\RequestValidator;

/**
 * Class InboxAdminController
 * @package GoldRush\Controllers
 */
class InboxAdminController extends BaseAdminController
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
        $offset = intval($args['offset']) ?: 0;
        $limit = intval($args['limit']) ?: 20;

        try {

            $character = $this->ci->cache->getCharacter($characterId);
            if(!$character){
                throw new \InvalidArgumentException("character with id:{$characterId} not found");
            }

            list($success, $result) = $this->ci->inbox->fetch(
                $character->player_id,
                $character->id,
                $offset,
                $limit
            );

            if (!$success) {
                throw new \Exception("Could not fetch inbox for {$characterId}:{$result}");
            }
        }
        catch (Exception $ex) {
            return $this->ci->view->render(
                $response,
                'inbox/index.html',
                [
                    'msg' => $ex->getMessage(),
                    'characterId' => $characterId,
                    'inbox' => []
                ]
            );
        }

        $collect = $this->ci->cache->getTimeToCollect($characterId);

        return $this->ci->view->render(
            $response,
            'inbox/index.html',
            [
                'msg' => null,
                'characterId' => $characterId,
                'inbox' => $result,
                'collect' => date('H:i:s', $collect)
            ]
        );
    }

    /**
     * @param ServerRequestInterface $request
     * @param $response
     * @param $args
     * @return mixed
     */
    public function resetDaily($request, $response, $args)
    {
        $characterId = intval($args['id']);
        $this->ci->cache->resetTimeToCollect($characterId, 10);
        return $response->withRedirect($this->ci->get('router')->pathFor("inbox.index", ['id' => $characterId]));
    }

    /**
     * @param ServerRequestInterface $request
     * @param $response
     * @param $args
     * @return mixed
     */
    public function detail($request, $response, $args)
    {
        $message = null;
        try {

            $inboxMsg = InboxMessageModel::find(intval($args['id']));

            if($request->isPost()) {

                $data = $request->getParsedBody() ?: [];
                list($success, $errors) = RequestValidator::validate($data, [
                    'subject' => 'required|trim|min:1',
                    'content' => 'required|trim|min:1',
                    'type' => 'required|trim|min:1|max:2',
                ]);

                if(!$success){
                    return $this->ci->view->render(
                        $response,
                        'inbox/detail.html',
                        [
                            'msg' => implode(' ', $errors),
                            'message' => $message
                        ]
                    );
                }

                $inboxMsg->subject = $data['subject'];
                $inboxMsg->content = $data['content'];
                $inboxMsg->type = intval($data['type']);
                $inboxMsg->expires = $data['expires'] ? strtotime($data['expires']) : null;
                $inboxMsg->save();

                $message = "Inbox message #{$inboxMsg->id} saved successfully.";
            }
        }
        catch (Exception $ex) {
            return $this->ci->view->render(
                $response,
                'inbox/detail.html',
                [
                    'msg' => $ex->getMessage(),
                    'inboxMsg' => $inboxMsg
                ]
            );
        }

        return $this->ci->view->render(
            $response,
            'inbox/detail.html',
            [
                'msg' => $message,
                'inboxMsg' => $inboxMsg
            ]
        );
    }

    /**
     * @param ServerRequestInterface $request
     * @param $response
     * @param $args
     * @return mixed
     */
    public function create($request, $response, $args)
    {
        $characterId = intval($args['id']);

        $message = null;
        $inboxMsg = new InboxMessageModel();

        try {

            $character = $this->ci->cache->getCharacter($characterId);
            if(!$character) {
                throw new Exception("Invalid character id {$characterId}");
            }

            $player = $this->ci->cache->getPlayer($character->player_id);
            if(!$player) {
                throw new Exception("Invalid player {$character->player_id} for character {$characterId}");
            }

            $inboxMsg->loadup([
                'read' => 0,
                'player_id' => $player->id,
                'character_id' => $character->id,
            ]);

            if($request->isPost()) {

                $data = $request->getParsedBody() ?: [];
                list($success, $errors) = RequestValidator::validate($data, [
                    'subject' => 'required|trim|min:1',
                    'content' => 'required|trim|min:1',
                ]);

                if(!$success){
                    return $this->ci->view->render(
                        $response,
                        'inbox/detail.html',
                        [
                            'msg' => implode(' ', $errors),
                            'inboxMsg' => $inboxMsg
                        ]
                    );
                }

                $inboxMsg->loadup([
                    'player_id' => $player->id,
                    'character_id' => $character->id,
                    'subject' => $data['subject'],
                    'content' => $data['content']
                ]);
                $inboxMsg->save();

                return $response->withRedirect($this->ci->get('router')->pathFor("inbox.index", ['id' => $character->id]));
            }
        }
        catch (Exception $ex) {
            return $this->ci->view->render(
                $response,
                'inbox/detail.html',
                [
                    'msg' => $ex->getMessage(),
                    'inboxMsg' => $inboxMsg
                ]
            );
        }

        return $this->ci->view->render(
            $response,
            'inbox/detail.html',
            [
                'msg' => null,
                'inboxMsg' => $inboxMsg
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
        $message = null;
        try {

            $inboxMsg = InboxMessageModel::find(intval($args['id']));
            if(!$inboxMsg) {
                throw new Exception("Could not find message with id {$args['id']}");
            }

            $inboxMsg->delete();

        }
        catch (Exception $ex) {
            return $this->ci->view->render(
                $response,
                'inbox/detail.html',
                [
                    'msg' => $ex->getMessage(),
                    'inboxMsg' => null
                ]
            );
        }

        return $response->withRedirect($this->ci->get('router')->pathFor("inbox.index", ['id' => $inboxMsg->character_id]));

    }
}
