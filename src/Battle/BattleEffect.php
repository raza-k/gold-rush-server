<?php

namespace GoldRush\Battle;

use JsonSerializable;

/**
 * Class BattleEffect
 * Effects are added/removed by skills to battle action results
 * @package GoldRush\Battle
 */
class BattleEffect implements JsonSerializable
{
    const EFFECT_INVISIBLE = 'invisible';
    const EFFECT_CRITICAL_HIT = 'crit';
    const EFFECT_BURNING = 'burn';
    const EFFECT_IMMUNE = 'immune';

    public $effect = null;

    public $color = null;

    public $duration = null;

    /**
     * BattleEffect constructor.
     * @param string $effect
     * @param string $color
     * @param int $duration
     */
    public function __construct(string $effect, string $color, ?int $duration) {
        $this->effect = $effect;
        $this->color = $color;
        $this->duration = $duration;
    }

    public function jsonSerialize()
    {
        return [
            'effect' => $this->effect,
            'color' => $this->color,
            'duration' => $this->duration
        ];
    }
}
