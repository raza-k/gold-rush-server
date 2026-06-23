<?php

namespace GoldRush\Models\GameData;

class CardGameDataModel extends BaseGameDataModel {

    protected $table = 'game_data_cards';

    const CARD_TYPE_BOSS    = 'boss';
    const CARD_TYPE_DEFENSE = 'defense';
    const CARD_TYPE_ATTACK  = 'attack';
    const CARD_TYPE_MEDIUM  = 'medium';
    const CARD_TYPE_AOE     = 'aoe';
    const CARD_TYPE_BLOCKER = 'blocker';

    public static $fields = [
        'faction_id' => ['type' => 'number', 'default' => null, 'jsonable' => true],
        'name' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'type' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'slot' => ['type' => 'number', 'default' => null, 'jsonable' => true],
        'attack' => ['type' => 'number', 'default' => null, 'jsonable' => true],
        'defense' => ['type' => 'number', 'default' => null, 'jsonable' => true],
        'health' => ['type' => 'number', 'default' => null, 'jsonable' => true],
        'image_full' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'image_half' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'image_small' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'description' => ['type' => 'string', 'default' => null, 'jsonable' => true],
    ];

    /**
     * @return bool
     */
    public function isBoss() {
        return ($this->type === self::CARD_TYPE_BOSS);
    }
}
