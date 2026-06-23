<?php

namespace GoldRush\Models;

class ShopReceiptModel extends BaseModel {

    protected $table = 'shop_receipts';

    public static $fields = [
        'player_id' => ['type' => 'number', 'default' => 0, 'jsonable' => false],
        'character_id' => ['type' => 'number', 'default' => 0, 'jsonable' => false],
        'bundle_id' => ['type' => 'number', 'default' => 0, 'jsonable' => false],
        'receipt' => ['type' => 'string', 'default' => null, 'jsonable' => false],
    ];
}
