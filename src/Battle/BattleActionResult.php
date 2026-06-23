<?php

namespace GoldRush\Battle;

use GoldRush\Models\BattleCardModel;
use JsonSerializable;

/**
 * Class BattleActionResult
 * Each battle action can result in a series of chained BattleActionResult
 * @package GoldRush\Battle
 */
class BattleActionResult implements JsonSerializable
{
    const OUTCOME_TIE = 1;
    const OUTCOME_WIN = 2;
    const OUTCOME_LOSS = 3;
    const OUTCOME_ALLY_HELP_SUCCESS = 4;
    const OUTCOME_ALLY_HELP_FAILED = 5;
    const OUTCOME_MOVE_SUCCESS = 6;
    const OUTCOME_MOVE_FAILED = 7;

    private static $outcome_desc = [
        self::OUTCOME_WIN => 'win',
        self::OUTCOME_LOSS => 'loss',
        self::OUTCOME_TIE => 'tie',
        self::OUTCOME_MOVE_SUCCESS => 'moved',
        self::OUTCOME_MOVE_FAILED => 'failed',
    ];

    /**
     * @var int
     */
    public $outcome = self::OUTCOME_TIE;

    /**
     * Subject identifies the battle card this action result applies to
     * @var BattleCardModel $subject
     */
    public $subject = null;

    /**
     * null means not change
     * @var int|null
     */
    public $slot = null;

    /**
     * Health can be + or -
     * @var int
     */
    public $health = 0;

    /**
     * Defense could be + or -
     * @var int
     */
    public $defense = 0;

    /**
     * Attack could be + or negative
     * @var int
     */
    public $attack = 0;

    /**
     * List of effects that are add (+) or removed (-)
     * @var BattleEffect[]
     */
    public $effects = null;

    /**
     * XP gained during this action
     * @var int
     */
    public $xp = 0;

    /**
     * BattleActionResult constructor.
     * @param BattleCardModel $subject
     */
    public function __construct(BattleCardModel $subject)
    {
        $this->subject = $subject;
        $this->effects = collect();
    }

    /**
     * @param string $effect
     * @param string $color
     * @param int|null $duration
     * @return BattleActionResult
     */
    public function addEffect(string $effect, string $color = '0xffffff', int $duration = null)
    {
        $this->effects->push(new BattleEffect($effect, $color, $duration));
        return $this;
    }

    /**
     * @param string $effect
     * @return BattleActionResult
     */
    public function removeEffect(string $effect) {
        $this->effects->filter(function($value) use ($effect) {
            return $value->effect ==- $effect;
        });

        return $this;
    }

    /**
     * @param string $effect
     * @return bool
     */
    public function checkEffect(string $effect) {
        return $this->effects->contains(function ($value) use ($effect) {
            return $value->effect == $effect;
        });
    }

    /**
     * @return array|mixed
     */
    public function jsonSerialize()
    {
        return [
            'card'=> $this->subject->id,
            'outcome' => self::$outcome_desc[$this->outcome],
            'slot' => $this->slot,
            'health' => $this->health,
            'defense' => $this->defense,
            'attack' => $this->attack,
            'xp' => $this->xp,
            'effects' => $this->effects,
        ];
    }

}
