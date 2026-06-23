<?php

namespace GoldRush\Battle\Skills;

use GoldRush\Battle\BattleActionResult;
use GoldRush\Models\BattleCardModel;
use GoldRush\Battle\BattleFormation;
use GoldRush\Models\BattleModel;

/**
 * Class DivineInterventionSkill
 * Used by the queen
 * @package GoldRush\Battle\Skills
 */
class DivineInterventionSkill extends BaseSkill {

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

        // this is always a win
        $sourceResult->outcome = BattleActionResult::OUTCOME_WIN;

        // queen always looses chunk of her health for using this attack
        $sourceResult->defense -= intval($source->defense_max * 0.2);

        if($formation->getArmyHealth(BattleFormation::TEAM_DEFENDERS) > 0) {
            $targets = $formation->getArmy(BattleFormation::TEAM_DEFENDERS);
        }
        else {
            $targets = [$formation->getBoss(BattleFormation::TEAM_DEFENDERS)];
        }

        $skillResults = [$sourceResult];
        foreach($targets as $pawn) {

            $targetResult = new BattleActionResult($target);
            $targetResult->outcome = BattleActionResult::OUTCOME_LOSS;

            $diff = $source->attack - $pawn->defense;
            $pct = ($source->tier_id * 10) + min(30, $source->level);

            if ($diff > 0) {
                $targetResult->health = ceil($diff  *  ($pct/ 100));
            } else {
                $targetResult->defense -= ceil($target->defense_max * ($pct - 50) / 100);
            }

            $skillResults[] = $targetResult;
        }

        return $skillResults;
    }
}
