<?php

namespace GoldRush\Models\GameData;

class FactionGameDataModel extends BaseGameDataModel {

    protected $table = 'game_data_factions';

    public static $fields = [
        'enabled' => ['type' => 'number', 'default' => false, 'jsonable' => true],
        'name' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'theme' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'icon' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'boss_card_id' => ['type' => 'number', 'default' => null, 'jsonable' => true],
        'cost_type' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'cost_amount' => ['type' => 'number', 'default' => null, 'jsonable' => true],
        'description' => ['type' => 'string', 'default' => null, 'jsonable' => true],
    ];

    /**
     * @param array|null $params
     * @return array
     */
    public function jsonable($params = null)
    {
        $ret = parent::jsonable($params);
        $ret['enabled'] = boolval($ret['enabled']);
        return $ret;
    }
}
