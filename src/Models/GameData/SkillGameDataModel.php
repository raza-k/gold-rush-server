<?php

namespace GoldRush\Models\GameData;

class SkillGameDataModel extends BaseGameDataModel {

    const TARGET_ALL = 0;
    const TARGET_ALLIES = 1;
    const TARGET_ENEMIES = 2;

    protected $table = 'game_data_skills';

    public static $fields = [
        'card_id' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'is_visible' => ['type' => 'number', 'default' => null, 'jsonable' => true],
        'applicable' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'tier' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'name' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'handler' => ['type' => 'string', 'default' => null, 'jsonable' => false],
        'timeout' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'image' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'description' => ['type' => 'string', 'default' => null, 'jsonable' => true],
    ];

    /**
     * @param array|null $params
     * @return array
     */
    public function jsonable($params = null)
    {
        $ret = parent::jsonable($params);
        $ret['isVisible'] = (bool) $ret['isVisible'];
        return $ret;
    }
}
