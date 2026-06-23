<?php

namespace GoldRush\Controllers;

use Exception;
use Psr\Http\Message\ServerRequestInterface;

class GameDataAdminController extends BaseAdminController
{
    /**
     * @param ServerRequestInterface $request
     * @param $response
     * @param $args
     * @return mixed
     */
    public function index($request, $response, $args)
    {
        return $this->ci->view->render(
            $response,
            'gamedata/index.html',
            [
                'msg' => null
            ]
        );
    }

    /**
     * Detail page of a game data object
     * @param ServerRequestInterface $request
     * @param $response
     * @param $args
     * @return mixed
     */
    public function detail($request, $response, $args) {

        $type = $args['type'];

        $msg = null;
        if(isset($args['action']) && $args['action'] === 'reload'){

            // parse the incoming request data
            $fileName = __DIR__ . "/../../game-data/{$type}-game-data.csv";
            if(!is_readable($fileName)){
                return $this->ci->view->render(
                    $response,
                    "gamedata/detail.html", [
                        'msg' => "Unreadable file: {$fileName}",
                        'type' => $type,
                        'fields' => $this->ci->gamedata->getFieldNamesForType($type),
                        'data' => null
                    ]
                );
            }

            // convert the csv into a array
            $data = $this->parseCsvFile(file_get_contents($fileName));
            if(empty($data) || count($data) < 1) {
                return $this->ci->view->render(
                    $response,
                    "gamedata/detail.html", [
                        'msg' => "Failed to parse: {$fileName}",
                        'type' => $type,
                        'fields' => $this->ci->gamedata->getFieldNamesForType($type),
                        'data' => null
                    ]
                );
            }

            // upload the game data into the database
            list($success, $result) = $this->updateGameData($data, $type);
            if(!$success) {
                return $this->ci->view->render(
                    $response,
                    "gamedata/detail.html", [
                        'msg' => $result,
                        'type' => $type,
                        'fields' => $this->ci->gamedata->getFieldNamesForType($type),
                        'data' => null
                    ]
                );
            }

            $msg = $result . " From file: " . basename($fileName);
        }
    
        try {
            $data = $this->ci->gamedata->getGameDataForType($type);
        }
        catch(Exception $e) {
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error($e->getMessage());
            return $this->ci->view->render(
                $response,
                "gamedata/detail.html", [
                    'msg' => $e->getMessage(),
                    'type' => $type,
                    'fields' => $this->ci->gamedata->getFieldNamesForType($type),
                    'data' => null,
                    'assetBaseUrl' => $this->ci->gamedata->getConfigValue("assets_base_url")
                ]
            );
        }

        return $this->ci->view->render(
            $response,
            "gamedata/detail.html", [
                'msg' => $msg,
                'type' => $type,
                'fields' => $this->ci->gamedata->getFieldNamesForType($type),
                'data' => $data,
                'assetBaseUrl' => $this->ci->gamedata->getConfigValue("assets_base_url")
            ]
        );
    }

    /**
     * Upload the game data into the database
     * @param array $data
     * @param string $type
     * @return array
     */
    protected function updateGameData ($data, $type)
    {
        $model = $this->ci->gamedata->getModelForType($type);

        try {

            $this->ci->database->beginTransaction();

            $model::all()->each(function($item) {
                $item->delete();
            });

            foreach($data as $row) {
                $obj = new $model();
                foreach($this->ci->gamedata->getFieldNamesForType($type) as $fieldName) {
                    $obj->$fieldName = $row[$fieldName];
                }
                $obj->created_at = time();
                $obj->updated_at = time();
                $obj->save();
            }

            $this->ci->database->commit();
        }
        catch(Exception $e) {
            $this->ci->database->rollback();
            $this->ci->bugsnag->notifyException($e);
            return [false, "Error uploading game data {$model}:{$e->getMessage()}"];
        }

        $this->ci->apcu->deleteItem($this->ci->gamedata->getCacheKeyForType($type));

        if($type == "config") {
            foreach($this->ci->gamedata->getGameDataForType($type) as $config) {
                $this->ci->apcu->deleteItem($this->ci->gamedata->getCacheKeyForType("config", $config->key));
            }
        }

        return [true, 'Game data loaded successfully.'];
    }

}
