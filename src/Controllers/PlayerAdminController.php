<?php

namespace GoldRush\Controllers;

use Exception;
use GoldRush\Models\PlayerModel;
use Illuminate\Support\Str;
use Psr\Http\Message\ServerRequestInterface;
use GoldRush\Utils\RequestValidator;

/**
 * Class PlayerAdminController
 * @package GoldRush\Controllers
 */
class PlayerAdminController extends BaseAdminController 
{
    /**
     * @param ServerRequestInterface $request
     * @param $response
     * @param $args
     * @return mixed
     */
    public function index($request, $response, $args)
    {
        $players = null;
        try {

            $players = PlayerModel::orderBy('id', 'desc')
                ->limit(1000)
                ->get();
        }
        catch (Exception $ex) {
            return $this->ci->view->render(
                $response,
                'player/index.html',
                [
                    'msg' => $ex->getMessage(),
                    'players' => []
                ]
            );
        }

        return $this->ci->view->render(
            $response,
            'player/index.html',
            [
                'msg' => null,
                'players' => $players
            ]
        );
    }

    /**
     * @param ServerRequestInterface $request
     * @param $response
     * @param $args
     * @return mixed
     */
    public function search($request, $response, $args)
    {
        $query = null;
        $players = [];
        try {

            $data = $request->getParsedBody() ?: [];
            list($success, $errors) = RequestValidator::validate($data, [
                'query' => 'required|trim|min:1',
            ]);

            if(!$success){
                return $this->ci->view->render(
                    $response,
                    'player/index.html',
                    [
                        'msg' => implode(' ', $errors),
                        'players' => [],
                        'searched' => true,
                        'query' => null
                    ]
                );
            }

            $query = $data['query'];
            if(is_numeric($query)) {
                // search by player id
                $player = $this->ci->cache->getPlayer(intval($query));
                if($player) {
                    $players[] = $player;
                }
            }
            elseif(Str::contains($query, '@') && filter_var($query, FILTER_VALIDATE_EMAIL)) {
                $players = PlayerModel::where('email_token', $this->ci->email->hash($query))->get();
            }
            else {
                // search by device id
                $player = PlayerModel::where('device_id', hash('sha256', $query))->first();
                if($player) {
                    $players[] = $player;
                }
            }
        }
        catch (Exception $ex) {
            return $this->ci->view->render(
                $response,
                'player/index.html',
                [
                    'msg' => $ex->getMessage(),
                    'players' => [],
                    'searched' => true,
                    'query' => $query
                ]
            );
        }

        return $this->ci->view->render(
            $response,
            'player/index.html',
            [
                'msg' => null,
                'players' => $players,
                'searched' => true,
                'query' => $query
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
        $player = null;
        $message = null;
        try {

            $player = $this->ci->cache->getPlayer(intval($args['id']));

            if($request->isPost()) {

                $data = $request->getParsedBody() ?: [];
                list($success, $errors) = RequestValidator::validate($data, [
                    'name' => 'required|trim|min:3',
                    'email' => 'trim|email',
                    'deviceId' => 'trim|optional|min:30',
                    'gems' => 'optional|numeric|min:0',
                    'spend' => 'optional|numeric|min:0',
                ]);

                if(!$success){
                    return $this->ci->view->render(
                        $response,
                        'player/detail.html',
                        [
                            'msg' => implode(' ', $errors),
                            'player' => $player
                        ]
                    );
                }

                $player->name = $data['name'];
                $player->setEmail($data['email']);
                $player->device_id = $data['deviceId'];
                $player->gems = intval($data['gems']);
                $player->spend = intval($data['spend']);
                $this->ci->cache->savePlayer($player);

                $message = "Player #{$player->id} saved successfully.";
            }
        }
        catch (Exception $ex) {
            return $this->ci->view->render(
                $response,
                'player/detail.html',
                [
                    'msg' => $ex->getMessage(),
                    'player' => $player
                ]
            );
        }

        return $this->ci->view->render(
            $response,
            'player/detail.html',
            [
                'msg' => $message,
                'player' => $player
            ]
        );
    }

    /**
     * @param ServerRequestInterface $request
     * @param $response
     * @param $args
     * @return mixed
     */
    public function reset($request, $response, $args)
    {
        $player = null;
        $message = null;
        try {

            $player = $this->ci->cache->getPlayer(intval($args['id']));
            if($player) {

                if(strstr($player->device_id, 'DELETED:') !== false) {
                    throw new Exception("Cannot reset and already reset player");
                }

                $player->device_id = uniqid("DELETED:", true);
                $this->ci->cache->savePlayer($player);
                $message = "Player {$player->id} was reset successfully";
            }
        }
        catch (Exception $ex) {
            return $this->ci->view->render(
                $response,
                'player/detail.html',
                [
                    'msg' => $ex->getMessage(),
                    'player' => $player
                ]
            );
        }

        return $this->ci->view->render(
            $response,
            'player/detail.html',
            [
                'msg' => $message,
                'player' => $player
            ]
        );
    }
}
