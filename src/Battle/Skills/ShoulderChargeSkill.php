<?php

namespace GoldRush\Battle\Skills;

use GoldRush\Battle\BattleActionResult;
use GoldRush\Battle\BattleEffect;
use GoldRush\Models\BattleCardModel;
use GoldRush\Battle\BattleFormation;
use GoldRush\Models\BattleModel;

/**
 * Class ShoulderChargeSkill
 * A knight's skill that gives less damage but there is chance to become immune
 * @package GoldRush\Battle\Skills
 */
class ShoulderChargeSkill extends BaseSkill {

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

        // calculate health dmg
        if ($sourceResult->outcome == BattleActionResult::OUTCOME_WIN) {
            $diff = ceil($diff * ($source->tier_id * 10 + min(30, $source->level)) / 100);
            $targetResult->health = -$diff;
        }

        // chance to become immune
        $chance = $source->tier_id * 10 + min(30, $source->level);
        if(mt_rand(0, 99) < $chance) {
            $sourceResult->addEffect(BattleEffect::EFFECT_IMMUNE);
        }

        return [$sourceResult, $targetResult];
    }
}
