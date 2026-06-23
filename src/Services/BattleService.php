<?php

namespace GoldRush\Services;

use GoldRush\Battle\BattleActionResult;
use GoldRush\Battle\BattleEffect;
use GoldRush\Battle\BattleFormation;
use GoldRush\Battle\Skills\BaseSkill;
use GoldRush\Battle\Skills\NormalAttackSkill;
use GoldRush\Battle\Skills\NullSkill;
use GoldRush\Models\BattleCardModel;
use GoldRush\Models\BattleModel;
use GoldRush\Models\GameData\CardGameDataModel;
use GoldRush\Models\GameData\SkillGameDataModel;
use GoldRush\Models\PlayerCardModel;
use GoldRush\Models\PlayerCharacterModel;
use GoldRush\Utils\ErrorCodes;


class BattleService extends BaseService {

    const BATTLE_DURATION = 600;

    const NULL_SKILL_ID = 1;

    const BATTLE_STATUS_IN_PROGRESS = 1;
    const BATTLE_STATUS_FINISHED = 2;
    const BATTLE_STATUS_ABANDONED = 3;

    const BATTLE_RESULT_UNDECIDED = 0;
    const BATTLE_RESULT_WIN       = 1;
    const BATTLE_RESULT_LOSS      = 2;
    const BATTLE_RESULT_TIE       = 3;

    const ARMY_SIZE = 6;

    /**
     * @param $attacker
     * @param $defender
     * @return mixed
     */
    public function createBattle(PlayerCharacterModel $attacker, PlayerCharacterModel $defender){

        $battle = null;
        try {

            $attackerArena = $this->ci->cache->getArenaRecord($attacker->id);
            $battleCost = $this->ci->arena->getBattleCost($attackerArena->arena_id);
            if($attacker->gold < $battleCost) {
                return [
                    false,
                    "Not Enough Gold",
                    ErrorCodes::NOT_ENOUGH_GOLD,
                    "Not enough gold! Need " . ($battleCost - $attacker->gold) . " more. Use the shop to purchase more."
                ];
            }

            $this->ci->database->beginTransaction();

            // deduct gold
            $attacker->gold = max(0, $attacker->gold - $battleCost);
            $this->ci->cache->saveCharacter($attacker);

            // create main battle object
            $battle = new BattleModel([
                'attacker_id' => $attacker->id,
                'defender_id' => $defender->id,
                'status' => self::BATTLE_STATUS_IN_PROGRESS,
                'result' => self::BATTLE_RESULT_UNDECIDED,
                'ends_at' => time() + self::BATTLE_DURATION
            ]);
            $this->ci->cache->saveBattle($battle);

            // fetch all player cards
            $playerCards = $this->ci->cache->getPlayerCards($attacker->id)->merge($this->ci->cache->getPlayerCards($defender->id));
            if(!$playerCards || count($playerCards) != (self::ARMY_SIZE * 2))  {
                throw new \Exception("Failed to fetch the cards for attacker:{$attacker->id} against defender:{$defender->id}");
            }

            // create battle cards
            $cardsGameData = $this->ci->gamedata->getCards();
            foreach($playerCards as $playerCard) {
                $cardGameData = $cardsGameData[$playerCard->card_id];
                $battleCard = new BattleCardModel([
                    'battle_id' => $battle->id,
                    'character_id' => $playerCard->character_id,
                    'card_id' => $playerCard->card_id,
                    'faction_id' => $cardGameData->faction_id,
                    'player_card_id' => $playerCard->id,
                    'tier_id' => $playerCard->tier_id,
                    'level' => $playerCard->level,
                    'slot' => $cardGameData->slot,
                    'health' => $playerCard->getMaxHealth($cardGameData),
                    'health_max' => $playerCard->getMaxHealth($cardGameData),
                    'attack' => $playerCard->getMaxAttack($cardGameData),
                    'attack_max' => $playerCard->getMaxAttack($cardGameData),
                    'defense' => $playerCard->getMaxDefense($cardGameData),
                    'defense_max' => $playerCard->getMaxDefense($cardGameData)
                ]);
                $battleCard->save();
            }

            $this->ci->database->commit();
        }
        catch (\Exception $ex) {
            $this->ci->database->rollback();
            $this->ci->bugsnag->notifyException($ex);
            $this->ci->logger->error("Error creating battle for attacker:{$attacker->id} against defender:{$defender->id}: " . $ex->getMessage());

            return [
                false,
                "Server Error",
                ErrorCodes::EXCEPTION,
                "Failed to create battle: " . $ex->getMessage()
            ];
        }

        $this->ci->cache->setActiveBattleId($attacker->id, $battle->id);

        return [true, $battle, null, null];
    }

    /**
     * Performance a skill and counter skill during a battle
     * @param BattleModel $battle
     * @param BattleFormation $formation
     * @param BattleCardModel $source
     * @param BattleCardModel $target
     * @param BaseSkill $skill
     * @param BaseSkill $counter
     * @return mixed
     */
    public function commence(BattleModel $battle, BattleFormation $formation, BattleCardModel $source, BattleCardModel $target, BaseSkill $skill, BaseSkill $counterSkill)
    {
        list($success, $result) = $this->canCommence($battle, $formation, $source, $target, $skill, $counterSkill);
        if (!$success) {
            return [false, $result];
        }

        try {

            $this->ci->database->beginTransaction();

            // perform the skill
            $skillResults = $this->performSkill($battle, $formation, $skill, $source, $target);

            // replace counter with null if attacker becomes invisible or immune
            if($skillResults[0]->checkEffect(BattleEffect::EFFECT_INVISIBLE) || $skillResults[0]->checkEffect(BattleEffect::EFFECT_IMMUNE)) {
                $counterSkill = $this->getSkill(self::NULL_SKILL_ID);
            }

            // perform counter skill
            $counterResults = $this->performSkill($battle, $formation, $counterSkill, $target, $source);

            $dirty = [];

            // apply skill results to the battle
            foreach($skillResults as $skillResult)
            {
                list($success, $result) = $this->applyResults($battle, $formation, $source, $skill, $skillResult);
                if(!$success) {
                    $this->ci->database->rollback();
                    return [false, $result];
                }

                $dirty[] = $skillResult->subject;
            }

            // apply counter results to the battle
            foreach($counterResults as $counterResult)
            {
                list($success, $result) = $this->applyResults($battle, $formation, $target, $counterSkill, $counterResult);
                if (!$success) {
                    $this->ci->database->rollback();
                    return [false, $result];
                }

                $dirty[] = $counterResult->subject;
            }

            // save in one shot
            foreach($dirty as $item) {
                $item->save();
            }

            // reload the formation to update the card objects
            $this->ci->cache->delete($this->ci->cache->getBattleCardsCacheKey($battle->id));
            $formation->reload($battle);

            $this->ci->database->commit();
        }
        catch (\Exception $ex) {
            $this->ci->database->rollback();
            $this->ci->bugsnag->notifyException($ex);
            $this->ci->logger->error("Error attacking in battle for attacker:{$source->id} against defender:{$source->id}: " . $ex->getMessage());
            return [false, "Failed: " . $ex->getMessage()];
        }

        return [true, [
            "skillResults" => $skillResults,
            "counterResults" => $counterResults,
            "battle" => $battle,
            "formation" => $formation
        ]];
    }

    /**
     * @param BattleModel $battle
     * @param BattleFormation $formation
     * @param BaseSkill $skill
     * @param BattleCardModel $source
     * @param BattleCardModel $target
     * @return array
     */
    public function performSkill(BattleModel $battle, BattleFormation $formation, BaseSkill $skill, BattleCardModel $source, BattleCardModel $target) {

        $skillResults = $skill->perform($battle, $formation, $source, $target);

        $tier = $this->ci->gamedata->getTier($skillResults[0]->subject->tier_id);

        if($skillResults[0]->outcome == BattleActionResult::OUTCOME_WIN) {
            $skillResults[0]->xp += $tier->xp_per_win;
        }
        else {
            $skillResults[0]->xp += floor($tier->xp_per_win / 2);
        }

        return $skillResults;
    }

    /**
     * @param BattleModel $battle
     * @param BattleFormation $formation
     * @return bool if battle was modified
     */
    public function checkEndBattle(BattleModel $battle, BattleFormation $formation = null)
    {
        if($battle->hasEnded()) {
            $this->ci->mutex->release(BattleModel::class, $battle->id);
            return false;
        }

        $ret = false;
        try {

            $this->ci->database->beginTransaction();

            if (empty($formation)) {
                $formation = new BattleFormation($this->ci, $battle);
            }

            $defensiveBossHealth = $formation->getBossHealth(BattleFormation::TEAM_DEFENDERS);
            $offensiveBossHealth = $formation->getBossHealth(BattleFormation::TEAM_ATTACKERS);

            $attacker = $this->ci->cache->getCharacter($battle->attacker_id);
            if(!$attacker) {
                throw new \Exception("Could not load character for id {$battle->attacker_id}");
            }

            $defender = $this->ci->cache->getCharacter($battle->defender_id);
            if(!$defender) {
                throw new \Exception("Could not load opponent character for id {$defender}");
            }

            $attackerElo = $attacker->elo;
            $defenderElo = $defender->elo;

            // if battle was started in a different season we don't count it towards the current season
            if($this->ci->arena->getCurrentSeasonId() != $this->ci->arena->getSeasonFromTimestamp($battle->created_at))
            {
                $battle->status = BattleService::BATTLE_STATUS_ABANDONED;
                $battle->result = self::BATTLE_RESULT_LOSS;

                $ret = true;
            }
            // if both bosses die its a defeat for both
            elseif($offensiveBossHealth <= 0 && $defensiveBossHealth <= 0) {
                $battle->status = self::BATTLE_STATUS_FINISHED;
                $battle->result = self::BATTLE_RESULT_TIE;

                $this->ci->arena->punishOffenseForDefeat($battle, $battle->attacker_id, $defenderElo);
                $this->ci->arena->punishDefenseForDefeat($battle, $battle->defender_id, $attackerElo);

                $this->ci->arena->rewardSpoilsToCards($battle);

                $this->ci->inbox->sendOffenseDefeatMessage($battle, $formation);
                $this->ci->inbox->sendDefensiveDefeatMessage($battle, $formation);

                $ret = true;
            }
            // if only opponent boss dies you win
            elseif($defensiveBossHealth <= 0) {

                $battle->status = self::BATTLE_STATUS_FINISHED;
                $battle->result = self::BATTLE_RESULT_WIN;

                $this->ci->arena->rewardOffenseForVictory($battle, $battle->attacker_id, $defenderElo);
                $this->ci->arena->punishDefenseForDefeat($battle, $battle->defender_id, $attackerElo);

                $this->ci->arena->rewardSpoilsToCards($battle);

                $this->ci->inbox->sendOffenseVictoryMessage($battle, $formation);
                $this->ci->inbox->sendDefensiveDefeatMessage($battle, $formation);

                $ret = true;
            }
            // if only your boss dies you lose
            elseif ($offensiveBossHealth <= 0) {

                $battle->status = self::BATTLE_STATUS_FINISHED;
                $battle->result = self::BATTLE_RESULT_LOSS;

                $this->ci->arena->punishOffenseForDefeat($battle, $battle->attacker_id, $defenderElo);
                $this->ci->arena->rewardDefenseForVictory($battle, $battle->defender_id, $attackerElo);

                $this->ci->arena->rewardSpoilsToCards($battle);

                $this->ci->inbox->sendOffenseDefeatMessage($battle, $formation);
                $this->ci->inbox->sendDefensiveVictoryMessage($battle, $formation);

                $ret = true;
            }
            // if we ran out of time defense wins
            elseif ($battle->status == BattleService::BATTLE_STATUS_IN_PROGRESS && time() >= $battle->ends_at) {

                $battle->status = BattleService::BATTLE_STATUS_ABANDONED;
                $battle->result = self::BATTLE_RESULT_LOSS;

                $this->ci->arena->punishOffenseForDefeat($battle, $battle->attacker_id, $defenderElo);
                $this->ci->arena->rewardDefenseForVictory($battle, $battle->defender_id, $attackerElo);

                $this->ci->arena->rewardSpoilsToCards($battle);

                $this->ci->inbox->sendOffenseTimeoutMessage($battle, $formation);
                $this->ci->inbox->sendDefensiveTimeoutMessage($battle, $formation);

                $ret = true;
            }

            if($ret == true) {
                $this->ci->cache->saveBattle($battle);
                $this->ci->database->commit();
            }
            else {
                $this->ci->mutex->release(BattleModel::class, $battle->id);
                $this->ci->database->rollback();
            }
        }
        catch(\Exception $ex) {
            $this->ci->database->rollback();
            $this->ci->bugsnag->notifyException($ex);
            $this->ci->logger->error("Error during checkEndBattle: " . $ex->getMessage());
        }

        return $ret;
    }

    /**
     * @param BattleModel $battle
     * @param BattleFormation $formation
     * @param BattleCardModel $source
     * @param BattleCardModel $target
     * @param BaseSkill $skill
     * @param BaseSkill $counter
     * @return array
     */
    private function canCommence(BattleModel $battle, BattleFormation $formation, BattleCardModel $source, BattleCardModel $target, BaseSkill $skill, BaseSkill $counter){

        if($source->attack < 1) {
            return [false, "I have no attack"];
        }

        if($source->health < 1) {
            return [false, "The dead wage no wars"];
        }

        if($source->character_id != $target->character_id && $target->health < 1) {
            return [false, "Leave the dead in peace"];
        }

        if($battle->attacker_id != $source->character_id) {
            return [false, "I pick my battles carefully"];
        }

        if($source->timeout && $source->timeout > time()) {
            return [false, "Wait! not so soon"];
        }

        list($success, $result) = $skill->canCommence($battle, $formation, $source, $target);
        if(!$success) {
            return [false, $result];
        }

        $cards = $this->ci->gamedata->getCards();
        if($cards[$target->card_id]->type == CardGameDataModel::CARD_TYPE_BOSS) {

            if($formation->getArmyHealth(BattleFormation::TEAM_DEFENDERS) > 0) {
                return [false, "Cannot hit the boss while the army lives"];
            }

            if($cards[$source->card_id]->type != CardGameDataModel::CARD_TYPE_BOSS) {
                return [false, "Only a boss can hit the boss"];
            }
        }

        return [true, null];
    }

    /**
     * @param BattleModel $battle
     * @param int $sourceId
     * @param int $targetId
     * @param int $skillId
     * @return array
     */
    public function getBattleObjects(BattleModel $battle, int $sourceId, int $targetId, int $skillId)
    {
        try
        {
            $battleCards = $this->ci->cache->getBattleCards($battle->id);

            $source = $battleCards->first(function ($battleCard) use ($sourceId) {
                return ($battleCard->id == $sourceId);
            });

            if(empty($source)){
                return [false, "Could not find source:{$sourceId}"];
            }

            $target = $battleCards->first(function ($battleCard) use ($targetId) {
                return ($battleCard->id == $targetId);
            });

            if(empty($target)){
                return [false, "Could not find target"];
            }

            $skill = $this->getSkill($skillId);
            if(!$skill) {
                return [false, "Could not find skill:{$skillId}"];
            }

            $counter = $this->getCounterSkill($source, $target, $skillId);
            if(!$counter) {
                return [false, "Could not find counter skill for:{$skillId}"];
            }

            $formation = new BattleFormation($this->ci, $battle);

        }
        catch (\Exception $e) {
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("Error loading battle objects for battle:{$battle->id} for source:{$sourceId} vs target:{$targetId} using skill:{$skillId}: " . $e->getMessage());
            return [false, $e->getMessage()];
        }

        return [true, [
            'battle' => $battle,
            'formation' => $formation,
            'source' => $source,
            'target' => $target,
            'skill'  => $skill,
            'counter' => $counter
        ]];
    }

    /**
     * @param BattleModel $battle
     * @param BattleFormation $formation
     * @param BaseSkill $skill
     * @param BattleActionResult $battleActionResult
     * @param BattleCardModel $performer
     * @return array
     */
    public function applyResults(BattleModel $battle, BattleFormation $formation, BattleCardModel $performer, BaseSkill $skill, BattleActionResult $battleActionResult) {

        $battleCard = $battleActionResult->subject;

        foreach(['health', 'defense', 'attack', 'xp'] as $field) {
            $battleCard->$field = max(0, $battleCard->$field + $battleActionResult->$field);
        }

        if($battleActionResult->slot) {
            $battleCard->slot = $battleActionResult->slot;
        }

        // TODO: SAVE EFFECTS??

        if($battleCard->id == $performer->id) {
            $battleCard->timeout = time() + $skill->gamedata->timeout;
        }
        
        return [true, null];
    }

    /**
     * @param $skillId
     * @return BaseSkill
     */
    public function getSkill($skillId) {

        $skillGameData = $this->ci->gamedata->getSkill($skillId);
        if(!$skillGameData){
            return null;
        }

        $skillHandler = "\\GoldRush\\Battle\\Skill\\{$skillGameData->handler}";
        return new $skillHandler($this->ci, $skillGameData);
    }

    /**
     * @param BattleCardModel $source
     * @param BattleCardModel $target
     * @param $sourceSkillId
     * @return BaseSkill
     */
    public function getCounterSkill(BattleCardModel $source, BattleCardModel $target, $sourceSkillId) {

        // null skill for allies
        $counterSkillId = self::NULL_SKILL_ID;
        if($source->character_id != $target->character_id) {
            $counterSkillId = $this->ci->gamedata->getSkillsForCard($target->card_id)->sortBy("id")->first()->id;
        }

        return $this->getSkill($counterSkillId);
    }
}
