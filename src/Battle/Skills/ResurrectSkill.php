<?php

namespace GoldRush\Battle\Skills;

use GoldRush\Models\BattleCardModel;
use GoldRush\Battle\BattleActionResult;
use GoldRush\Battle\BattleFormation;
use GoldRush\Models\BattleModel;
use GoldRush\Models\PlayerCardModel;

/**
 * Class ResurrectSkill
 * Used by the Wizard
 * @package GoldRush\Battle\Skills
 */
class ResurrectSkill extends BaseSkill
{
    /**
     * @param BattleModel $battle
     * @param BattleFormation $formation
     * @param BattleCardModel $source
     * @param BattleCardModel $target
     * @return BattleActionResult[]
     */
    public function perform(BattleModel $battle, BattleFormation $formation, BattleCardModel $source, BattleCardModel $target)
    {
        $sourceResult = new BattleActionResult($source);
        $targetResult = new BattleActionResult($target);

        $sourceResult->outcome = BattleActionResult::OUTCOME_WIN;
        $targetResult->outcome = BattleActionResult::OUTCOME_WIN;

        $pct = max(100, ($source->tier * 10) + ($source->level));
        $heal = ceil($target->health_max * $pct / 100);
        $targetResult->health = $heal;

        return [$sourceResult, $targetResult];
    }

    /**
     * @param BattleModel $battle
     * @param BattleFormation $formation
     * @param BattleCardModel $source
     * @param BattleCardModel $target
     * @return array
     */
    public function canCommence(BattleModel $battle, BattleFormation $formation, BattleCardModel $source, BattleCardModel $target)
    {
        list($success, $result) = parent::canCommence($battle, $formation, $source, $target);
        if(!$success) {
            return [false, $result];
        }

        if($target->health > 0) {
            return [false, "Target is not dead!"];
        }

        return [true, null];
    }
}
