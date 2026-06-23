<?php

namespace GoldRush\Controllers;

use Exception;
use GoldRush\Models\ArenaRecordModel;
use GoldRush\Utils\RequestValidator;
use Slim\Http\Response;
use Psr\Http\Message\ServerRequestInterface;

/**
 * Class ArenaAdminController
 * @package GoldRush\Controllers
 */
class ArenaAdminController extends BaseAdminController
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

        $message = null;
        $arenaRecord = null;
        try
        {
            $arenaRecord = $this->ci->cache->getArenaRecord($characterId, true, true);
            if(!$arenaRecord) {
                throw new Exception("Could not get arena record for character {$characterId}");
            }

            // check for seasonal update on this arena record
            if($this->ci->arena->checkSeasonalUpdate($arenaRecord)) {
                $this->ci->cache->saveArenaRecord($arenaRecord);
            }
            else {
                $this->ci->mutex->release(ArenaRecordModel::class, $characterId);
            }

            if($request->isPost()) {

                $data = $request->getParsedBody() ?: [];
                list($success, $errors) = RequestValidator::validate($data, [
                    'season'   => 'required|numeric|min:1',
                    'arena'    => 'required|numeric|min:1',
                    'arenaMax' => 'required|numeric|min:1',
                    'wins'     => 'required|numeric|min:0',
                    'losses'   => 'required|numeric|min:0',
                    'ties'     => 'required|numeric|min:0',
                    'trophies' => 'required|numeric|min:0',
                    'position' => 'required|numeric|min:0',
                    'streak'   => 'required|numeric|min:0',
                ]);

                if(!$success){
                    return $this->ci->view->render(
                        $response,
                        'arena/index.html',
                        [
                            'msg' => implode(' ', $errors),
                            'arenaRecord' => $arenaRecord,
                        ]
                    );
                }

                $arenaRecord->season_id = $data['season'];
                $arenaRecord->arena_id = $data['arena'];
                $arenaRecord->arena_max_id = $data['arenaMax'];
                $arenaRecord->wins = intval($data['wins']);
                $arenaRecord->losses = intval($data['losses']);
                $arenaRecord->ties = intval($data['ties']);
                $arenaRecord->position = intval($data['position']);
                $arenaRecord->streak = intval($data['streak']);

                $diff = intval($data['trophies']) - $arenaRecord->trophies;
                if($diff != 0) {
                    $this->ci->arena->updateArenaRecord($arenaRecord, $diff);
                }

                $this->ci->cache->saveArenaRecord($arenaRecord);

                $message = "Arena Record #{$arenaRecord->id} saved successfully.";
            }
        }
        catch (Exception $ex) {
            return $this->ci->view->render(
                $response,
                'arena/index.html',
                [
                    'msg' => $ex->getMessage(),
                    'arenaRecord' => $arenaRecord,
                ]
            );
        }

        return $this->ci->view->render(
            $response,
            'arena/index.html',
            [
                'msg' => $message,
                'arenaRecord' => $arenaRecord,
            ]
        );
    }

}
