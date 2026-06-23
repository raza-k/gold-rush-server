<?php

namespace GoldRush\Battle\Skills;

use GoldRush\Models\BattleCardModel;
use GoldRush\Battle\BattleActionResult;
use GoldRush\Battle\BattleFormation;
use GoldRush\Models\BattleModel;
use GoldRush\Models\PlayerCardModel;

/**
 * Class StareSkill
 * Used by the King to improve attack value
 * @package GoldRush\Battle\Skills
 */
class StareSkill extends BaseSkill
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

        $targetResult->attack += ceil($target->attack  * $source->tier_id / 10);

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

        if($target->health <= 0) {
            return [false, "Pathetic, weak, and dead. Leave them"];
        }

        return [true, null];
    }
}
