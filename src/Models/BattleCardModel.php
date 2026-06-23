<?php

namespace GoldRush\Models;

class BattleCardModel extends BaseModel {

    protected $table = 'battle_cards';

    private $effects = [];

    public static $fields = [
        'battle_id' => ['type' => 'number', 'default' => 0, 'jsonable' => false],
        'character_id' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'slot' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'card_id' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'faction_id' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'player_card_id' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'tier_id' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'level' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'xp' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'wins' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'losses' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'health' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'health_max' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'attack' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'attack_max' => ['type' => 'number', 'default' => 0, 'jsonable' => false],
        'defense' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'defense_max' => ['type' => 'number', 'default' => 0, 'jsonable' => false],
        'timeout' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'effects' => ['type' => 'object', 'default' => null, 'jsonable' => true],
    ];

    /**
     * @param array $params
     * @return array
     */
    public function jsonable($params = null)
    {
        $ret = parent::jsonable($params);
        $ret['skills'] = $params['skills']->map(function($skill) {
            return $skill->id;
        });
        return $ret;
    }
}
