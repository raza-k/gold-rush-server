<?php

namespace GoldRush\Models;

class InboxMessageModel extends BaseModel
{
    const MESSAGE_TYPE_NORMAL         = 1;
    const MESSAGE_TYPE_BATTLE_RESULTS = 2;

    protected static $message_type_str = [
        null => 'normal',
        self::MESSAGE_TYPE_NORMAL => 'normal',
        self::MESSAGE_TYPE_BATTLE_RESULTS => 'battle'
    ];

    protected $table = 'inbox_messages';

    public static $fields = [
        'player_id' => ['type' => 'number', 'default' => 0, 'jsonable' => false],
        'character_id' => ['type' => 'number', 'default' => 0, 'jsonable' => false],
        'type' => ['type' => 'number', 'default' => self::MESSAGE_TYPE_NORMAL, 'jsonable' => true],
        'subject' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'content' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'action' => ['type' => 'string', 'default' => null, 'jsonable' => true],
        'expires' => ['type' => 'number', 'default' => 0, 'jsonable' => false],
        'read' => ['type' => 'bool', 'default' => false, 'jsonable' => true],
    ];

    public function jsonable($params = null)
    {
        $ret = parent::jsonable($params);
        $ret['sent'] = $this->created_at;
        $ret['type'] = self::$message_type_str[$ret['type']];
        return $ret;
    }
}
