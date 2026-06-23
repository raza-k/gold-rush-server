<?php

namespace GoldRush\Battle\Skills;

use GoldRush\Models\BattleCardModel;
use GoldRush\Battle\BattleActionResult;
use GoldRush\Battle\BattleFormation;
use GoldRush\Models\BattleModel;
/**
 * Class BossBasicSkill
 * Used by the Queen and King
 * @package GoldRush\Battle\Skills
 */
class BossBasicSkill extends BaseSkill {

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

        // A hack to make the first (few) boss attacks of the player more powerful
        // to make them win on the first boss v boss match
        $sourceAttack = $source->attack;
        if($source->tier_id == 1 && $source->level == 1) {
            if($formation->isAttacker($source)) {
                $card = $this->ci->gamedata->getCard($target->card_id);
                if($card->isBoss()) {
                    $this->ci->logger->debug("BUFFING ATTACK VALUE FOR:{$source->id} TO +100");
                    $sourceAttack += 100;
                }
            }
        }

        // calculate outcome
        $diff = $sourceAttack - $target->defense;

        // both participants always looses some defense
        $sourceResult->defense -= intval($target->attack * 0.1);
        $targetResult->defense -= intval($sourceAttack * 0.1);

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
            $targetResult->health = -$diff;
        }

        // additional damage to attack - reduce effect on bosses to avoid stalemate
        $targetResult->attack = ceil($target->attack * (($source->tier_id * 10) + min(30, $source->level)) / 100) * -1;
        if($targetResult->attack < 0 && $this->ci->gamedata->getCard($target->card_id)->isBoss()) {
            $targetResult->attack = ceil($targetResult->attack * 0.2);
        }

        return [$sourceResult, $targetResult];
    }
}
