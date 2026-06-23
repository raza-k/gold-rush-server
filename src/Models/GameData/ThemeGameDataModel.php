<?php

namespace GoldRush\Models\GameData;

class ThemeGameDataModel extends BaseGameDataModel {

    protected $table = 'game_data_themes';

    public static $fields = [
        'name' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'playback' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'main_bg' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'card_lrg' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'card_sml' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'card_bg_lrg' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'card_bg_sml' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'faction_desc_box' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'character_icon' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'skill_place' => ['type' => 'string', 'default' => null, 'jsonable' => true],
    ];
}
