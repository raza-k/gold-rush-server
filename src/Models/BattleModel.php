<?php

namespace GoldRush\Models;

use GoldRush\Services\BattleService;

class BattleModel extends BaseModel {

    protected $table = 'battles';

    public static $fields = [
        'id' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'attacker_id' => ['type' => 'number', 'default' => null, 'jsonable' => true],
        'defender_id' => ['type' => 'number', 'default' => null, 'jsonable' => true],
        'status' => ['type' => 'number', 'default' => BattleService::BATTLE_STATUS_IN_PROGRESS, 'jsonable' => true],
        'result' => ['type' => 'number', 'default' => BattleService::BATTLE_RESULT_UNDECIDED, 'jsonable' => true],
        'ends_at' => ['type' => 'number', 'default' => null, 'jsonable' => true],
        'reward_gems' => ['type' => 'number', 'default' => 0, 'jsonable' => false],
        'reward_gold' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'reward_trophies' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
    ];

    /**
     * @param int $id
     * @return string
     */
    public static function getCacheKey(int $id) {
        return "bttl_{$id}";
    }

    /**
     * @return bool
     */
    public function hasEnded()
    {
        return ($this->status != BattleService::BATTLE_STATUS_IN_PROGRESS);
    }

    /**
     * @param null $params
     * @return array
     */
    public function jsonable($params = null)
    {
        $ret = parent::jsonable($params);
        $ret['endsIn'] = max(0, $this->ends_at - time());
        return $ret;
    }
}
