<?php

namespace GoldRush\Models;

class PlayerCharacterModel extends BaseModel {

    protected $table = 'player_characters';

    public static $fields = [
        'player_id' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'active' => ['type' => 'bool', 'default' => false, 'jsonable' => true],
        'gold' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'faction_id' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'protection' => ['type' => 'number', 'default' => 0, 'jsonable' => false],
        'elo' => ['type' => 'number', 'default' => 50, 'jsonable' => false],
    ];

    /**
     * @param int $id
     * @return string
     */
    public static function getCacheKey(int $id) {
        return "chrtr_{$id}";
    }

    /**
     * @param $amount
     * @return $this
     */
    public function deductGold($amount) {
        $this->gold = max(0, $this->gold - $amount);
        return $this;
    }

    /**
     * @param $amount
     * @return $this
     */
    public function addGold($amount) {
        $this->gold += $amount;
        return $this;
    }

    /**
     * Set elo by limiting a value of 1-100
     * @param int $elo
     */
    public function setElo(int $elo) {
        $this->elo = min(100, max(1, $elo));
    }

    /**
     * @param array|null $params
     * @return array
     */
    public function jsonable($params = null)
    {
        $ret = parent::jsonable($params);
        $ret['playerId'] = crc32($this->player_id) . $this->player_id;

        return $ret;
    }
}
