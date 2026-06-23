<?php

namespace GoldRush\Services;

use GoldRush\Models\ArenaRecordModel;
use GoldRush\Models\BattleCardModel;
use GoldRush\Models\BattleModel;
use GoldRush\Models\GameData\ArenaGameDataModel;
use GoldRush\Models\GameData\SeasonGameDataModel;
use GoldRush\Models\PlayerCardModel;
use GoldRush\Models\PlayerCharacterModel;
use GoldRush\Models\PlayerModel;
use Psr\Container\ContainerInterface;

/**
 * Class ArenaService
 * @package GoldRush\Services
 */
class ArenaService extends BaseService {

    const MIN_TROPHIES_TO_QUALIFY = 100;

    /**
     * GameDataService constructor.
     * @param ContainerInterface $container
     */
    public function __construct(ContainerInterface $container)
    {
        parent::__construct($container);
    }

    /**
     * @return int
     */
    public function getCurrentSeasonId()
    {
        return $this->getSeasonFromTimestamp(time());
    }

    /**
     * @param $time
     * @return int
     */
    public function getSeasonFromTimestamp($time) {
        return intval(date('m', $time));
    }

    /**
     * @return int
     */
    public function getCurrentSeasonEndTime() {
        return strtotime ('+1 month', strtotime (date("Y-m-01"))) - 1;
    }

    /**
     * @return int
     */
    public function getDefaultArenaId() {
        return 1;
    }

    public function checkSeasonalUpdate(ArenaRecordModel $arenaRecord) {

        // if season has switched since the last time we fetched then we need to update
        if ($arenaRecord->season_id != $this->getCurrentSeasonId()) {

            // notify this player for their arena standing in the last season
            $season = $this->ci->gamedata->getSeason($arenaRecord->season_id);
            $this->ci->inbox->sendSeasonHasEndedMessage($arenaRecord->player_id, $arenaRecord->character_id, $arenaRecord, $season);

            // update arena to the current season
            $arenaRecord->season_id    = $this->getCurrentSeasonId();
            $arenaRecord->arena_id     = $this->getDefaultArenaId();
            $arenaRecord->arena_max_id = $this->getDefaultArenaId();
            $arenaRecord->wins         = 0;
            $arenaRecord->losses       = 0;
            $arenaRecord->ties         = 0;
            $arenaRecord->streak       = 0;
            $arenaRecord->position     = 0;
            $arenaRecord->trophies     = 0;

            return true;
        }

        return false;
    }

    /**
     * @param ArenaGameDataModel|int|null $arena
     * @return mixed
     */
    public function getBattleCost($arena = null) {

        if(empty($arena)) {
            $arena = $this->getDefaultArenaId();
        }

        if(is_numeric($arena)) {
            $arena = $this->ci->gamedata->getArena($arena);
        }

        return $arena->battle_cost;
    }

    /**
     * @param ArenaRecordModel $arenaRecord
     * @param int $trophyDelta
     * @return int reward gold for reaching new arena
     */
    public function updateArenaRecord(ArenaRecordModel $arenaRecord, int $trophyDelta) {

        if($trophyDelta < 0) {
            $arenaRecord->losses++;
            $arenaRecord->streak = 0;
        }
        elseif($trophyDelta > 0) {
            $arenaRecord->wins++;
            $arenaRecord->streak++;
        }

        // find arena based on number of trophies
        $totalNewTrophies = max(0, ($arenaRecord->trophies + $trophyDelta));
        $newArena = $this->calculateArenaFromTrophies($totalNewTrophies);

        // update position in old arena and add to new arena
        if($arenaRecord->arena_id != $newArena->id) {
            $this->removeFromLeaderboard($arenaRecord);
        }

        // update arena
        $arenaRecord->trophies = $totalNewTrophies;
        $arenaRecord->arena_id = $newArena->id;

        // update leaderboard
        $this->addToLeaderboard($arenaRecord);
        $arenaRecord->position = $this->getLeaderboardPosition($arenaRecord);

        // reward if first time in this arena
        $rewardGold = 0;
        if($newArena->id > $arenaRecord->arena_max_id) {
            $arenaRecord->arena_max_id = $newArena->id;
            $rewardGold = $newArena->reward;
        }

        return $rewardGold;
    }

    /*
     * Calculate arena based on number of trophies
     */
    private function calculateArenaFromTrophies($trophies)
    {
        $arenas = $this->ci->gamedata->getArenas()->sortKeys();

        $ret = null;
        foreach($arenas as $id=>$arena)
        {
            if($trophies < $arena->trophies) {
                break;
            }

            $ret = $arena;
        }

        return $ret;
    }

    /**
     * @param int $myElo
     * @param int $theirElo
     * @return int
     */
    public function calculateEloOnWin(int $myElo, int $theirElo) {

        $delta = $myElo - $theirElo;

        if($delta >= 0) {
            $movement = max (1, ceil((100 - $delta) * 0.05));
        }
        else {
            $movement = ceil($delta * -1 * 0.3);
        }

        return $myElo + min(10, $movement);
    }

    /**
     * @param int $myElo
     * @param int $theirElo
     * @return float|int|mixed
     */
    public function calculateEloOnLoss(int $myElo, int $theirElo) {

        $delta = $myElo - $theirElo;

        if($delta <= 0) {
            $movement = max (1, ceil((100 + $delta) * 0.05));
        }
        else {
            $movement = ceil($delta * 0.3);
        }

        return $myElo - min(10, $movement);
    }

    /**
     * @param BattleModel $battle
     * @param $characterId
     * @param $opponentElo
     * @throws \Exception
     */
    public function rewardOffenseForVictory(BattleModel $battle, $characterId, $opponentElo) {

        $character = $this->ci->cache->getCharacter($characterId);
        if(!$character) {
            throw new \Exception("Could not load character for id {$characterId}");
        }

        $player = $this->ci->cache->getPlayer(intval($character->player_id));
        if(!$player) {
            throw new \Exception("Could not load player for id: {$character->player_id}");
        }

        $arenaRecord = $this->ci->cache->getArenaRecord($character->id, true, true);
        if(!$arenaRecord) {
            throw new \Exception("Could not load arena record for player: {$player->id} and character: {$character->id}");
        }

        $rewardTrophies = 10;
        $rewardGold = $this->getBattleCost($arenaRecord->arena_id);
        $rewardGold += $this->updateArenaRecord($arenaRecord, $rewardTrophies);

        $this->ci->cache->saveArenaRecord($arenaRecord);

        $character->addGold($rewardGold);

        $elo = $this->calculateEloOnWin($character->elo, $opponentElo);
        $character->setElo($elo);

        $this->ci->cache->saveCharacter($character);

        $battle->reward_gold = $rewardGold;
        $battle->reward_trophies = $rewardTrophies;
    }

    /**
     * @param BattleModel $battle
     * @param $characterId
     * @param $opponentElo
     * @throws \Exception
     */
    public function punishOffenseForDefeat(BattleModel $battle, $characterId, $opponentElo) {

        $character = $this->ci->cache->getCharacter($characterId);
        if(!$character) {
            throw new \Exception("Could not load character for id {$characterId}");
        }

        $player = $this->ci->cache->getPlayer(intval($character->player_id));
        if(!$player) {
            throw new \Exception("Could not load player for id: {$character->player_id}");
        }

        $arenaRecord = $this->ci->cache->getArenaRecord($character->id, true, true);
        if(!$arenaRecord) {
            throw new \Exception("Could not load arena record for player: {$player->id} and character: {$character->id}");
        }

        $lostTrophies = 5;
        $lostGold = $this->getBattleCost($arenaRecord->arena_id);

        $this->updateArenaRecord($arenaRecord, -$lostTrophies);
        $this->ci->cache->saveArenaRecord($arenaRecord);

        $elo = $this->calculateEloOnLoss($character->elo, $opponentElo);
        $character->setElo($elo);

        $this->ci->cache->saveCharacter($character);

        $battle->reward_gold = -$lostGold;
        $battle->reward_trophies = -$lostTrophies;
    }

    /**
     * @param BattleModel $battle
     * @param $characterId
     * @param $opponentElo
     * @throws \Exception
     */
    public function rewardDefenseForVictory(BattleModel $battle, $characterId, $opponentElo) {

        $character = $this->ci->cache->getCharacter($characterId);
        if(!$character) {
            throw new \Exception("Could not load character for id {$characterId}");
        }

        $player = $this->ci->cache->getPlayer(intval($character->player_id));
        if(!$player) {
            throw new \Exception("Could not load player for id: {$character->player_id}");
        }

        $arenaRecord = $this->ci->cache->getArenaRecord($character->id, true, true);
        if(!$arenaRecord) {
            throw new \Exception("Could not load arena record for player: {$player->id} and character: {$character->id}");
        }

        $rewardTrophies = 5;
        $rewardGold = ceil($this->getBattleCost($arenaRecord->arena_id) / 2);

        $rewardGold += $this->updateArenaRecord($arenaRecord, $rewardTrophies);
        $this->ci->cache->saveArenaRecord($arenaRecord);

        $character->addGold($rewardGold);

        $elo = $this->calculateEloOnWin($character->elo, $opponentElo);
        $character->setElo($elo);

        $this->ci->cache->saveCharacter($character);
    }

    /**
     * @param BattleModel $battle
     * @param $characterId
     * @param $opponentElo
     * @throws \Exception
     */
    public function punishDefenseForDefeat(BattleModel $battle, $characterId, $opponentElo) {
        $character = $this->ci->cache->getCharacter($characterId);
        if(!$character) {
            throw new \Exception("Could not load character for id {$characterId}");
        }

        $player = $this->ci->cache->getPlayer(intval($character->player_id));
        if(!$player) {
            throw new \Exception("Could not load player for id: {$character->player_id}");
        }

        $arenaRecord = $this->ci->cache->getArenaRecord($character->id, true, true);
        if(!$arenaRecord) {
            throw new \Exception("Could not load arena record for player: {$player->id} and character: {$character->id}");
        }

        $lostTrophies = 3;
        $lostGold = $this->getBattleCost($arenaRecord->arena_id);

        $this->updateArenaRecord($arenaRecord, -$lostTrophies);
        $this->ci->cache->saveArenaRecord($arenaRecord);

        $character->deductGold($lostGold);

        $elo = $this->calculateEloOnLoss($character->elo, $opponentElo);
        $character->setElo($elo);

        $this->ci->cache->saveCharacter($character);
    }

    /**
     * @param BattleModel $battle
     */
    public  function rewardSpoilsToCards(BattleModel $battle)
    {
        $battleCards = $this->ci->cache->getBattleCards($battle->id);
        $battleCards->each(function ($battleCard) {
            $card = PlayerCardModel::find($battleCard->player_card_id);
            $card->xp += $battleCard->xp;
            list($card->tier_id, $card->level) = $this->ci->gamedata->calculateTierAndLevelFromXP($card->xp);
            $card->save();
        });

        foreach ([$battle->attacker_id, $battle->defender_id] as $characterId) {
            $this->ci->cache->delete($this->ci->cache->getPlayerCardsCacheKey($characterId));
        }
    }

    /**
     * @param int $year
     * @param $seasonId
     * @param $arenaId
     * @return string
     */
    private function getLeaderboardKey($year, $seasonId, $arenaId)
    {
        return "leaderboard_{$year}_{$seasonId}_{$arenaId}";
    }

    /**
     * @param $characterId
     * @param $year
     * @param $seasonId
     * @param $arenaId
     * @return string
     */
    private function getSelfLeaderboardCacheKey($characterId, $year, $seasonId, $arenaId){
        return "leaderboard_self_{$characterId}_{$year}_{$seasonId}_{$arenaId}";
    }

    /**
     * @param array $raw
     * @return array
     * @throws \Exception
     */
    private function normalizeRawLeaderboard(array $raw)
    {
        $rank = 0;
        $leaderboard = [];
        foreach($raw as $characterId=>$trophies) {

            $rank++;

            $character = $this->ci->cache->getCharacter($characterId);
            if(!$character) {
                throw new \Exception("Failed to load character for id:{$characterId} for leaderboard");
            }

            $player = $this->ci->cache->getPlayer($character->player_id);
            if(!$player) {
                throw new \Exception("Failed to load player for id:{$character->player_id} for leaderboard");
            }

            $arenaRecord = $this->ci->cache->getArenaRecord($characterId);
            if(!$arenaRecord) {
                throw new \Exception("Failed to load arena record for id:{$characterId} for leaderboard");
            }

            $leaderboard[] = [
                "rank" => $rank,
                "characterId" => $character->id,
                "factionId" => $character->faction_id,
                "name" => $player->name,
                "trophies" => $trophies,
                "wins" => $arenaRecord->wins,
                "losses" => $arenaRecord->losses
            ];
        }
        return $leaderboard;
    }

    /**
     * @param int $year
     * @param int $seasonId
     * @param int $arenaId
     * @return array
     */
    public function getTopLeaderboard(int $year, int $seasonId, int $arenaId)
    {
        $leaderboard = null;

        $leaderboardKey = $this->getLeaderboardKey($year, $seasonId, $arenaId);
        $cachedLeaderboardKey = "{$leaderboardKey}_cached";
        $cachedLeaderboardLockKey = "{$cachedLeaderboardKey}_lock";

        try
        {
            // lock the cached leaderboard to avoid multiple users trying to build leaderboard cache
            $this->ci->mutex->lockWithKey($cachedLeaderboardLockKey);

            $leaderboard = $this->ci->cache->get($cachedLeaderboardKey);
            if(!$leaderboard) {
                $raw = $this->ci->redis->zrevrange($leaderboardKey, 0, 10, ['withscores' => true]);
                if($raw) {
                    $leaderboard = $this->normalizeRawLeaderboard($raw);
                    $this->ci->cache->set($cachedLeaderboardKey, igbinary_serialize($leaderboard), 600);
                }
            }
            else {
                $leaderboard = igbinary_unserialize($leaderboard);
            }

            // unlock cache leaderboard
            $this->ci->mutex->releaseWithKeyNoFail($cachedLeaderboardLockKey);
        }
        catch (\Exception $ex) {
            $this->ci->bugsnag->notifyException($ex);
            $this->ci->logger->error("EXCEPTION DURING ARENA TOP LEADERBOARD FETCH:" . $ex->getMessage(), ['year' => $year, 'season' => $seasonId, 'arena' => $arenaId]);
            return [false, $ex->getMessage()];
        }

        if(!$leaderboard) {
            return [false, "Missing:{$leaderboardKey}"];
        }

        return [true, $leaderboard];
    }

    /**
     * @param int $year
     * @param int $seasonId
     * @param int $arenaId
     * @param int $characterId
     * @return array
     */
    public function getSelfLeaderboard(int $year, int $seasonId, int $arenaId, int $characterId)
    {
        $leaderboardKey = $this->getLeaderboardKey($year, $seasonId, $arenaId);
        $selfLeaderboardCacheKey = $this->getSelfLeaderboardCacheKey($characterId, $year, $seasonId, $arenaId);

        try
        {
            $leaderboard = $this->ci->cache->get($selfLeaderboardCacheKey);
            if(!$leaderboard)
            {
                $rank = $this->ci->redis->zrevrank($leaderboardKey, $characterId);
                if($rank === false) {
                    throw new \Exception("CHARACTER:{$characterId} NOT FOUND IN LEADERBOARD:{$leaderboardKey}");
                }

                $raw = $this->ci->redis->zrevrange($leaderboardKey, max(0, ($rank - 4)), ($rank + 5), ['withscores' => true]);
                if($raw) {
                    $leaderboard = $this->normalizeRawLeaderboard($raw);
                    $this->ci->cache->set($selfLeaderboardCacheKey, igbinary_serialize($leaderboard), 600);
                }
            }
            else {
                $leaderboard = igbinary_unserialize($leaderboard);
            }
        }
        catch (\Exception $ex) {
            $this->ci->bugsnag->notifyException($ex);
            $this->ci->logger->error("EXCEPTION DURING ARENA SELF LEADERBOARD FETCH:" . $ex->getMessage());
            return [false, $ex->getMessage()];
        }

        return [true, $leaderboard];
    }

    /**
     * @param ArenaRecordModel $arenaRecord
     * @param int $trophies
     * @return bool
     */
    public function addToLeaderboard(ArenaRecordModel $arenaRecord)
    {
        if($arenaRecord->trophies < self::MIN_TROPHIES_TO_QUALIFY) {
            return false;
        }

        $year = date('y');
        $key = $this->getLeaderboardKey($year, $arenaRecord->season_id, $arenaRecord->arena_id);
        return $this->ci->redis->zadd($key, $arenaRecord->trophies, $arenaRecord->character_id);
    }

    /**
     * @param ArenaRecordModel $arenaRecord
     */
    public function removeFromLeaderboard(ArenaRecordModel $arenaRecord)
    {
        if($arenaRecord->trophies < self::MIN_TROPHIES_TO_QUALIFY) {
            return;
        }

        $year = date('y');
        $key = $this->getLeaderboardKey($year, $arenaRecord->season_id, $arenaRecord->arena_id);
        $this->ci->redis->zrem($key, $arenaRecord->character_id);
    }

    /**
     * @param ArenaRecordModel $arenaRecord
     * @return int
     */
    public function getLeaderboardPosition(ArenaRecordModel $arenaRecord)
    {
        if($arenaRecord->trophies < self::MIN_TROPHIES_TO_QUALIFY) {
            return 0;
        }

        $year = date('y');
        $key = $this->getLeaderboardKey($year, $arenaRecord->season_id, $arenaRecord->arena_id);
        $ret = $this->ci->redis->zrevrank($key, $arenaRecord->character_id);
        if(is_null($ret)) {
            return 0;
        }

        return $ret + 1;
    }
}
