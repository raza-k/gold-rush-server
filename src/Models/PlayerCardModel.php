<?php

namespace GoldRush\Models;

use GoldRush\Models\GameData\CardGameDataModel;

class PlayerCardModel extends BaseModel {

    protected $table = 'player_cards';

    public static $fields = [
        'player_id' => ['type' => 'number', 'default' => 0, 'jsonable' => false],
        'character_id' => ['type' => 'number', 'default' => 0, 'jsonable' => false],
        'card_id' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'tier_id' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'level' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'xp' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'wins' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
        'losses' => ['type' => 'number', 'default' => 0, 'jsonable' => true],
    ];

    /**
     * @param CardGameDataModel|null $card
     * @return mixed
     */
    public function getMaxHealth($card = null) {

        if(!$card) {
            $card = self::$container->gamedata->getCard($this->card_id);
        }

        return $card->health + ($this->tier_id * 10) + $this->level;
    }

    /**
     * @param CardGameDataModel|null $card
     * @return mixed
     */
    public function getMaxAttack($card = null) {

        if(!$card) {
            $card = self::$container->gamedata->getCard($this->card_id);
        }

        return $card->attack + ($this->tier_id * 10) + $this->level;
    }

    /**
     * @param CardGameDataModel|null $card
     * @return mixed
     */
    public function getMaxDefense($card = null) {

        if(!$card) {
            $card = self::$container->gamedata->getCard($this->card_id);
        }

        return $card->defense + ($this->tier_id * 10) + $this->level;
    }

    /**
     * @param mixed $params
     * @return array
     */
    public function jsonable($params = null)
    {
        return [
            "id"      => $this->id,
            "cardId"  => $this->card_id,
            "tierId"  => $this->tier_id,
            "level"   => $this->level,
            "xp"      => $this->xp,
            "wins"    => $this->wins,
            "losses"  => $this->losses,
            "health"  => $this->getMaxHealth(),
            "attack"  => $this->getMaxAttack(),
            "defense" => $this->getMaxDefense()
        ];
    }
}
