<?php

namespace GoldRush\Models\GameData;

class ArenaGameDataModel extends BaseGameDataModel {

    protected $table = 'game_data_arenas';

    public static $fields = [
        'name' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'trophies' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'reward' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'battle_cost' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
    ];
}
