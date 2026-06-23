<?php

namespace GoldRush\Battle\Skills;

use GoldRush\Models\BattleCardModel;
use GoldRush\Battle\BattleActionResult;
use GoldRush\Battle\BattleFormation;
use GoldRush\Models\BattleModel;
use GoldRush\Models\PlayerCardModel;

/**
 * Class HeadbuttSkill
 * Used by the Hammerhead to reduce defense value
 * @package GoldRush\Battle\Skills
 */
class HeadbuttSkill extends BaseSkill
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

        // calculate win loss
        $diff = $source->attack - $target->defense;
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

        // calculate defense reduction value
        $reduction = ceil($target->defense  * (($source->tier_id * 10) + min(30, $source->level)) / 100);
        if ($sourceResult->outcome == BattleActionResult::OUTCOME_WIN) {
            $targetResult->defense = $reduction * -1;
        }
        else {
            $targetResult->defense = ceil($reduction / 3) * -1;
        }

        $sourceResult->health = ceil($source->health * 0.1) * -1;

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
            return [false, "The dead wield no power"];
        }

        return [true, null];
    }
}
