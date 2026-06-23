<?php

namespace GoldRush\Models\GameData;

class SeasonGameDataModel extends BaseGameDataModel {

    protected $table = 'game_data_seasons';

    public static $fields = [
        'name' => ['type' => 'string', 'default' => null, 'jsonable' => true],
    ];
}
