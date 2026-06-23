<?php

namespace GoldRush\Battle\Skills;

use GoldRush\Models\BattleCardModel;
use GoldRush\Battle\BattleActionResult;
use GoldRush\Battle\BattleFormation;
use GoldRush\Models\BattleModel;
/**
 * Class EntangleSkill
 * Used by the Treebeard
 * @package GoldRush\Battle\Skills
 */
class EntangleSkill extends BaseSkill {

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

        // loose some defense each time we attempt entangle an enemy
        $sourceResult->defense -= intval($source->defense_max * 0.1);

        $chance = ($source->tier_id * 10) + min(30, $source->level);
        if(mt_rand(1, 1000) < $chance) {
            $targetResult->attack = -$target->attack_max;
        }

        return [$sourceResult, $targetResult];
    }
}
