<?php

namespace GoldRush\Battle\Skills;

use GoldRush\Battle\BattleActionResult;
use GoldRush\Battle\BattleEffect;
use GoldRush\Models\BattleCardModel;
use GoldRush\Battle\BattleFormation;
use GoldRush\Models\BattleModel;

/**
 * Class RainOfFireSkill
 * Multiple chances to do extra damage - used by Spitfire
 * @package GoldRush\Battle\Skills
 */
class RainOfFireSkill extends BaseSkill {

    /**
     * @param BattleModel $battle
     * @param BattleFormation $formation
     * @param BattleCardModel $source
     * @param BattleCardModel $target
     * @return BattleActionResult[]
     */
    public function perform (BattleModel $battle, BattleFormation $formation, BattleCardModel $source, BattleCardModel $target)
    {
        $sourceResult = new BattleActionResult($source);
        $targetResult = new BattleActionResult($target);

        // calculate outcome
        $diff = $source->attack - $target->defense;

        // both participants always looses some defense
        $sourceResult->defense -= intval($target->attack * 0.1);
        $targetResult->defense -= intval($source->attack * 0.1);

        // calculate win loss
        if ($diff > 0) {
            $sourceResult->outcome = BattleActionResult::OUTCOME_WIN;
            $targetResult->outcome = BattleActionResult::OUTCOME_LOSS;
        }
        elseif ($diff == 0) {
            $sourceResult->outcome = BattleActionResult::OUTCOME_TIE;
            $targetResult->outcome = BattleActionResult::OUTCOME_TIE;
        }
        else {
            $sourceResult->outcome = BattleActionResult::OUTCOME_LOSS;
            $targetResult->outcome = BattleActionResult::OUTCOME_WIN;
        }

        // calculate health dmg - ranges from 150% of diff to 300%
        if ($sourceResult->outcome == BattleActionResult::OUTCOME_WIN)
        {
            $diff /= 2;

            $dmg = 0;
            $chance = $source->tier_id * 10 + min(30, $source->level);
            for($i=0;$i<3;$i++)
            {
                $dmg += $diff;
                if(mt_rand(0, 99) < $chance) {
                    $sourceResult->addEffect(BattleEffect::EFFECT_CRITICAL_HIT, 0xff8b00);
                    $dmg += $diff;
                }

            }

            $targetResult->health = ceil($dmg) * -1;
        }

        return [$sourceResult, $targetResult];
    }
}
