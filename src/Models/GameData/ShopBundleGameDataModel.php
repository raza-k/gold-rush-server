<?php

namespace GoldRush\Models\GameData;

/**
 * Class ShopBundleGameDataModel
 * @package GoldRush\Models\GameData
 */
class ShopBundleGameDataModel extends BaseGameDataModel {

    protected $table = 'game_data_shop_bundles';

    public static $fields = [
        'priority' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'enabled' => ['type' => 'bool', 'default' => false, 'jsonable' => true],
        'title' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'label' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'key' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'type' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'cost' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'reward_gold' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'reward_gems' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'limit' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'image' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'expires' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'start_date' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'end_date' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
    ];

    /**
     * @return bool
     */
    public function isIAP() {
        return in_array($this->type, ["IAP", "PROMO"]);
    }
}
