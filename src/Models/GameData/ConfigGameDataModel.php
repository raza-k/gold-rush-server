<?php

namespace GoldRush\Models\GameData;

class ConfigGameDataModel extends BaseGameDataModel {

    protected $table = 'game_data_configs';

    public static $fields = [
        'key' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'value' => ['type' => 'string', 'default' => null, 'jsonable' => true],
    ];

}
