<?php

namespace GoldRush\Battle\Skills;

use GoldRush\Models\BattleCardModel;
use GoldRush\Battle\BattleActionResult;
use GoldRush\Battle\BattleFormation;
use GoldRush\Models\BattleModel;
use GoldRush\Models\PlayerCardModel;

/**
 * Class HealSkill
 * Used by the Wizard
 * @package GoldRush\Battle\Skills
 */
class HealSkill extends BaseSkill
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

        $diff = $target->health_max - $target->health;
        $heal = ceil($diff * $source->tier_id / 10);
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

        if($target->health <= 0) {
            return [false, "I cannot heal the dead"];
        }

        if($target->health_max == $target->health) {
            return [false, "Looks fine to me"];
        }

        return [true, null];
    }
}
