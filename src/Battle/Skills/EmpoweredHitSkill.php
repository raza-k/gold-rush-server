<?php

namespace GoldRush\Battle\Skills;

use GoldRush\Battle\BattleActionResult;
use GoldRush\Models\BattleCardModel;
use GoldRush\Battle\BattleFormation;
use GoldRush\Models\BattleModel;

/**
 * Class EmpoweredHitSkill
 * Used by knight to increase attack value at the cost of lower defense
 * @package GoldRush\Battle\Skills
 */
class EmpoweredHitSkill extends BaseSkill {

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

        // calculate transfer of defense to attack
        $transfer = ceil ($source->attack * (($source->tier_id * 10) + min(30, $source->level) / 100));
        $newAttack = $source->attack + $transfer;

        // target always looses some defense
        $targetResult->defense -= intval($newAttack * 0.1);

        // calculate win loss
        $diff = $newAttack - $target->defense;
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
            $targetResult->health = -$diff;
        }

        // transfer attack
        $sourceResult->attack = $transfer;
        $sourceResult->defense = -$transfer;

        return [$sourceResult, $targetResult];
    }
}
