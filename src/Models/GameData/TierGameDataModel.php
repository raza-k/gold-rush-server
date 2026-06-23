<?php

namespace GoldRush\Models\GameData;

class TierGameDataModel extends BaseGameDataModel {

    protected $table = 'game_data_tiers';

    public static $fields = [
        'name' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'xp_min' => ['type' => 'number', 'default' => null, 'jsonable' => true],
        'xp_max' => ['type' => 'number', 'default' => null, 'jsonable' => true],
        'xp_per_win' => ['type' => 'number', 'default' => null, 'jsonable' => true],
        'levels' => ['type' => 'number', 'default' => null, 'jsonable' => true],
        'image' => ['type' => 'string', 'default' => null, 'jsonable' => true],
    ];
}
