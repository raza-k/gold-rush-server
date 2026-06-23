<?php

namespace GoldRush\Battle\Skills;

use GoldRush\Battle\BattleActionResult;
use GoldRush\Models\BattleCardModel;
use GoldRush\Battle\BattleFormation;
use GoldRush\Models\BattleModel;

/**
 * Class WizardAoeBasic
 * Used by warlock and shaman for basic area of effect attack
 * @package GoldRush\Battle\Skills
 */
class WizardAoeBasicSkill extends BaseSkill {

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
        $ret = [$sourceResult];
        if ($sourceResult->outcome == BattleActionResult::OUTCOME_WIN) {

            $targetResult->health = -$diff;
            $ret[] = $targetResult;

            foreach($formation->getAround($target) as $aoeTarget) {
                if($aoeTarget->health > 0) {
                    $aoeTargetResult = new BattleActionResult($aoeTarget);
                    $aoeTargetResult->defense = ceil($diff * 0.05) * -1;
                    $aoeTargetResult->health = ceil($diff * 0.05) * -1;
                    $ret[] = $aoeTargetResult;
                }
            }
        }
        else {
            // target is always added to return - win or loss
            $ret[] = $targetResult;
        }

        return $ret;
    }
}
