<?php

namespace GoldRush\Controllers;

use Psr\Http\Message\ServerRequestInterface;

/**
 * GameData controller class
 */
class GameDataController extends BaseController {

    /**
     * @param ServerRequestInterface $request
     * @param $response
     * @param $args
     * @return mixed
     */
    public function index($request, $response, $args)
    {
        $data = [];

        $types = $this->ci->gamedata->getTypes();
        if(isset($args['type'])) {
            $types = [$args['type']];
        }

        foreach($types as $type) {
            $data[$type] = $this->ci->gamedata->getGameDataForType($type)->map(function ($row) {
                return $row->jsonable();
            });
        }

        return $response->withJson([
            "success" => true,
            "data"  => $data
        ]);
    }

    /**
     * @param $request
     * @param $response
     * @param $args
     * @return mixed
     */
    public function resources($request, $response, $args) {

        $resources = [];
        $types = $this->ci->gamedata->getTypes();
        if(isset($args['type'])) {
            $types = [$args['type']];
        }

        foreach ($types as $type) {
            $gamedata = $this->ci->gamedata->getGameDataForType($type);
            foreach($gamedata as $row) {
                foreach($this->ci->gamedata->getResourceFields() as $field) {
                    if($row->$field && preg_match('/.jpg$|.png$/', $row->$field)) {
                        $resources[$row->$field] = true;
                    }
                }
            }
        }

        return $response->withJson([
            "success" => true,
            "resources" => array_keys($resources)
        ]);

    }


}
