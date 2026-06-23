<?php

namespace GoldRush\Battle\Skills;

use GoldRush\Battle\BattleActionResult;
use GoldRush\Models\BattleCardModel;
use GoldRush\Battle\BattleFormation;
use GoldRush\Models\BattleModel;

/**
 * @deprecated Move is not supported during battle anymore
 * Class MoveSkill
 * @package GoldRush\Battle\Skills
 */
class MoveSkill extends BaseSkill {

    /**
     * @param BattleModel $battle
     * @param BattleFormation $formation
     * @param BattleCardModel $actor
     * @param BattleCardModel $target
     * @return BattleActionResult[]
     */
    public function perform (BattleModel $battle, BattleFormation $formation, BattleCardModel $actor, BattleCardModel $target) {

        $actorResult = new BattleActionResult($actor);
        $targetResult = new BattleActionResult($target);

        $actorResult->outcome = BattleActionResult::OUTCOME_MOVE_SUCCESS;
        $actorResult->slot = $target->slot;

        $targetResult->outcome = BattleActionResult::OUTCOME_MOVE_SUCCESS;
        $targetResult->slot = $actor->slot;

        return [$actorResult, $targetResult];
    }
}
