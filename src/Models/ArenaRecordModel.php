<?php

namespace GoldRush\Models;

/**
 * Class ArenaRecordModel
 * Represents Seasonal Arena Record of a Player's Character
 * @package GoldRush\Models
 */
class ArenaRecordModel extends BaseModel {

    protected $table = 'arena_records';

    public static $fields = [
        'player_id' => ['type' => 'number', 'default' => 0, 'jsonable' => false],
        'character_id' => ['type' => 'number', 'default' => 0, 'jsonable' => false],
        'season_id' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'arena_id' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'arena_max_id' => ['type' => 'number', 'default' => 0, 'jsonable' => false],
        'position' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'trophies' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'wins' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'losses' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'ties' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'streak' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
    ];

    /**
     * @param int $characterId
     * @return string
     */
    public static function getCacheKey(int $characterId)
    {
        return "ar_{$characterId}";
    }

    /**
     * @param $amount
     * @return $this
     */
    public function deductTrophies($amount) {
        $this->trophies = max(0, $this->trophies - $amount);
        return $this;
    }
}
