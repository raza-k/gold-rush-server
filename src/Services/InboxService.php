<?php

namespace GoldRush\Services;

use Exception;
use GoldRush\Battle\BattleFormation;
use GoldRush\Models\ArenaRecordModel;
use GoldRush\Models\BattleModel;
use GoldRush\Models\GameData\SeasonGameDataModel;
use GoldRush\Models\InboxMessageModel;

/**
 * Character messages stuff
 */
class InboxService extends BaseService {

    /**
     * @param $characterId
     * @return string
     */
    private function getTotalCountCacheKey($characterId) {
        return "inbxt_{$characterId}";
    }

    /**
     * @param $characterId
     * @return string
     */
    private function getUnreadCountCacheKey($characterId) {
        return "inbxu_{$characterId}";
    }

    /**
     * @param $characterId
     * @param $offset
     * @param $length
     * @param $total
     * @param $unread
     * @return string
     */
    private function getInboxPageCacheKey($characterId, $offset, $length, $total, $unread) {
        return "inbxp_{$characterId}_{$offset}_{$length}_{$total}_{$unread}";
    }

    /**
     * @param $playerId
     * @param $characterId
     * @param $offset
     * @param $length
     * @return array
     */
    public function fetch($playerId, $characterId, $offset, $length) {

        try {

            $total = $this->total($playerId, $characterId);
            $unread = $this->unread($playerId, $characterId);

            $messages = $this->ci->cache->getCollection(
                $this->getInboxPageCacheKey($characterId, $offset, $length, $total, $unread),
                InboxMessageModel::where('character_id', '=', $characterId)
                    ->orderBy('created_at', 'desc')
                    ->skip($offset)
                    ->take($length)
            );
        }
        catch(Exception $e){
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("DATABASE EXCEPTION WHILE FETCHING INBOX MSGS FOR PLAYER/{$playerId} CHARACTER/{$characterId}:" . $e->getMessage());
            return [false, "Failed to get messages, error:" . $e->getMessage()];
        }

        return [true, $messages];
    }

    /**
     * @param $playerId
     * @param $characterId
     * @param $msgId
     * @param int|null $offset
     * @param int|null $length
     * @return array
     */
    public function delete($playerId, $characterId, $msgId, $offset = null, $length = null)
    {
        try {
            $msg = InboxMessageModel::find($msgId);
            if (!$msg || $msg->player_id != $playerId || $msg->character_id != $characterId) {
                return [false, 'Message not found'];
            }

            $read = $msg->read;
            $msg->delete();

            $this->ci->cache->delete($this->getTotalCountCacheKey($characterId));

            if (!$read) {
                $this->ci->cache->delete($this->getUnreadCountCacheKey($characterId));
            }
        }
        catch(Exception $e){
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("DATABASE EXCEPTION WHILE DELETING MSG {$msgId} FOR PLAYER/{$playerId} CHARACTER/{$characterId}:" . $e->getMessage());
            return [false, "Failed to delete msg {$msgId}, error:" . $e->getMessage()];
        }

        return [true, 'Message deleted successfully'];
    }

    /**
     * @param $playerId
     * @param $characterId
     * @param $msgId
     * @param int|null $offset
     * @param int|null $length
     * @return array
     */
    public function claim($playerId, $characterId, $msgId, $offset = null, $length = null)
    {
        try
        {
            $msg = InboxMessageModel::find($msgId);
            if(!$msg || $msg->player_id != $playerId || $msg->character_id != $characterId) {
                return [false, 'Message not found'];
            }

            if(!$msg->read)
            {
                $msg->read = true;
                $msg->save();

                $this->ci->cache->delete($this->getUnreadCountCacheKey($characterId));
            }

        }
        catch(Exception $e){
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("DATABASE EXCEPTION WHILE CLAIMING MSG {$msgId}:" . $e->getMessage());
            return [false, "Failed to claim message {$msgId}, error:" . $e->getMessage()];
        }

        return [true, 'Message claimed successfully'];
    }

    /**
     * @param int $playerId
     * @param int $characterId
     * @param string $subject
     * @param string $content
     * @param int $type
     * @param string $action
     * @param int $expiresInDays
     * @return array
     */
    public function send($playerId, $characterId, $subject, $content, $type = InboxMessageModel::MESSAGE_TYPE_NORMAL, $action = null, $expiresInDays = 7) {

        try {

            $expires = null;
            if($expiresInDays) {
                $expires = time() + (86400 * $expiresInDays);
            }

            $msg = new InboxMessageModel([
                "player_id" => $playerId,
                "character_id" => $characterId,
                "type" => $type,
                "subject" => $subject,
                "content" => $content,
                "action" => $action,
                "expires" => $expires
            ]);

            $msg->save();

            $this->ci->cache->delete($this->getTotalCountCacheKey($characterId));
            $this->ci->cache->delete($this->getUnreadCountCacheKey($characterId));
        }
        catch(Exception $e){
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("DATABASE EXCEPTION WHILE SENDING MSG TO PLAYER:{$playerId} CHARACTER:{$characterId}:" . $e->getMessage());
            return [false, "Failed to send message:" . $e->getMessage()];
        }

        return [true, $msg];
    }

    /**
     * @param int $playerId
     * @param int $characterId
     * @return int
     */
    public function total($playerId, $characterId) {

        try {

            $key = $this->getTotalCountCacheKey($characterId);
            $total = $this->ci->cache->get($key);
            if(is_null($total)) {
                $total = InboxMessageModel::where("character_id", $characterId)->count();
                $this->ci->cache->set($key, $total, 3600);
            }
        }
        catch(Exception $e){
            $this->ci->logger->error("DATABASE EXCEPTION WHILE GETTING TOTAL COUNT FOR PLAYER:{$playerId} CHARACTER:{$characterId}:" . $e->getMessage());
            return 0;
        }

        return intval($total);
    }

    /**
     * @param int $playerId
     * @param int $characterId
     * @return int
     */
    public function unread($playerId, $characterId) {

        try {
            $key = $this->getUnreadCountCacheKey($characterId);
            $unread = $this->ci->cache->get($key);
            if(is_null($unread)) {
                $unread = InboxMessageModel::where("character_id", $characterId)->where("read", 0)->count();
                $this->ci->cache->set($key, $unread, 3600);
            }
        }
        catch(Exception $e){
            $this->ci->logger->error("DATABASE EXCEPTION WHILE GETTING UNREAD COUNT FOR PLAYER:{$playerId} CHARACTER:{$characterId}:" . $e->getMessage());
            return 0;
        }

        return intval($unread);
    }

    /**
     * @param $playerId
     * @param $characterId
     */
    public function sendWelcomeMessage($playerId, $characterId) {

        try {
            $this->send(
                $playerId,
                $characterId,
                'Welcome to Gold Rush:Battles',
                "Hello and Welcome!\n\n" .
                "GoldRush:Battles is a deck building and card battle game. Your objective is to fight against other players to win gold and trophies.\n\n" .
                "You can use the collect button above to get your first supply of free gold, but don't forget to come back to collect more free gold every day.\n\n" .
                "Reminder: Save your account by adding your email in the account settings.\n\n" .
                "We look forward to playing with you.\n\nGoldRush:Battles Team\n"
            );
        }
        catch (\Exception $e) {
            $this->ci->bugsnag->notifyException($e);
        }
    }

    /**
     * @param $playerId
     * @param $characterId
     * @param ArenaRecordModel $arenaRecord
     * @param SeasonGameDataModel $season
     */
    public function sendSeasonHasEndedMessage($playerId, $characterId, ArenaRecordModel $arenaRecord, SeasonGameDataModel $season) {
        try {

            $position = $arenaRecord->position;
            if ($arenaRecord->trophies < ArenaService::MIN_TROPHIES_TO_QUALIFY) {
                $position = 'unranked';
            }

            $this->send($playerId, $characterId,
                "Season Of The {$season->name} Results",
                "Congratulations on finishing #{$position} in Season of the {$season->name}.\n\n" .
                "You ended with {$arenaRecord->trophies} trophies.\n" .
                "You won {$arenaRecord->wins} and lost {$arenaRecord->losses} battles.\n" .
                "You finished with a streak of {$arenaRecord->streak} wins.\n\n" .
                "See you in the new season!\nGoldRush:Battles team"
            );
        }
        catch (\Exception $e) {
            $this->ci->bugsnag->notifyException($e);
        }
    }

    /**
     * @param BattleModel $battle
     * @param BattleFormation $formation
     * @return bool
     */
    public function sendOffenseVictoryMessage(BattleModel $battle, BattleFormation $formation) {

        try {
            $attacker = $this->ci->cache->getCharacter($battle->attacker_id);
            $defender = $this->ci->cache->getCharacter($battle->defender_id);
            $defenderPlayer = $this->ci->cache->getPlayer($defender->player_id);
            $arenaRecord = $this->ci->cache->getArenaRecord($attacker->id);

            $content =
                "Report for battle #{$battle->id}\n\n" .
                "Congratulations on defeating {$defenderPlayer->name} in Battle.\n\n" .
                "You gained:\n\n" .
                "+{$battle->reward_trophies} Trophies\n" .
                "+{$battle->reward_gold} Gold\n\n";

            if($arenaRecord->streak > 1) {
                $content .= "Woohoo! {$arenaRecord->streak} straight wins in a row! Keep going!\n\n";
            }
            else {
                $content .= "You are just getting started! Keep going!\n\n";
            }

            $content .= "See you in battle!\nGoldRush:Battles team";

            $this->send($attacker->player_id, $attacker->id, "Victory! You were unstoppable!", $content, InboxMessageModel::MESSAGE_TYPE_BATTLE_RESULTS, null, 3);

        }
        catch (\Exception $e) {
            $this->ci->bugsnag->notifyException($e);
        }

        return true;
    }

    /**
     * @param BattleModel $battle
     * @param BattleFormation $formation
     * @return bool
     */
    public function sendDefensiveDefeatMessage(BattleModel $battle, BattleFormation $formation)
    {
        try {
            $attacker = $this->ci->cache->getCharacter($battle->attacker_id);
            $defender = $this->ci->cache->getCharacter($battle->defender_id);
            $attackerPlayer = $this->ci->cache->getPlayer($attacker->player_id);

            $content =
                "Report for battle #{$battle->id}\n\n" .
                "Oh no! {$attackerPlayer->name} attacked you and took your gold!\n" .
                "Lets get back in there to get it right back.\n\n" .
                "See you in battle!\nGoldRush:Battles team";

            $this->send($defender->player_id, $defender->id, "Defeat! You were defeated!", $content, InboxMessageModel::MESSAGE_TYPE_BATTLE_RESULTS, null, 3);

        }
        catch (\Exception $e) {
            $this->ci->bugsnag->notifyException($e);
        }

        return true;
    }

    /**
     * @param BattleModel $battle
     * @param BattleFormation $formation
     * @return bool
     */
    public function sendDefensiveVictoryMessage(BattleModel $battle, BattleFormation $formation) {
        try {
            $attacker = $this->ci->cache->getCharacter($battle->attacker_id);
            $defender = $this->ci->cache->getCharacter($battle->defender_id);
            $attackerPlayer = $this->ci->cache->getPlayer($attacker->player_id);

            $content =
                "Report for battle #{$battle->id}\n\n" .
                "Congratulations! {$attackerPlayer->name} attacked you and got decimated!\n\n" .
                "Hope they learned their lesson, or else.\n\n" .
                "See you in battle!\nGoldRush:Battles team";

            $this->send($defender->player_id, $defender->id, "Victory! Great defense!", $content, InboxMessageModel::MESSAGE_TYPE_BATTLE_RESULTS, null, 3);
        }
        catch (\Exception $e) {
            $this->ci->bugsnag->notifyException($e);
        }

        return true;
    }

    /**
     * @param BattleModel $battle
     * @param BattleFormation $formation
     * @return bool
     */
    public function sendOffenseDefeatMessage(BattleModel $battle, BattleFormation $formation) {
        try {
            $attacker = $this->ci->cache->getCharacter($battle->attacker_id);
            $defender = $this->ci->cache->getCharacter($battle->defender_id);
            $defenderPlayer = $this->ci->cache->getPlayer($defender->player_id);

            $content =
                "Report for battle #{$battle->id}\n\n" .
                "You tried but {$defenderPlayer->name} was too strong!\n\n" .
                "Lets regroup and find a weaker target to make up for that lost gold.\n\n" .
                "See you in battle!\nGoldRush:Battles team";

            $this->send($attacker->player_id, $attacker->id, "Defeat! You lost!", $content, InboxMessageModel::MESSAGE_TYPE_BATTLE_RESULTS, null, 3);

        }
        catch (\Exception $e) {
            $this->ci->bugsnag->notifyException($e);
        }

        return true;
    }

    /**
     * @param BattleModel $battle
     * @param BattleFormation $formation
     * @return bool
     */
    public function sendOffenseTimeoutMessage(BattleModel $battle, BattleFormation $formation) {
        try {
            $attacker = $this->ci->cache->getCharacter($battle->attacker_id);
            $defender = $this->ci->cache->getCharacter($battle->defender_id);
            $defenderPlayer = $this->ci->cache->getPlayer($defender->player_id);

            $content =
                "Report for battle #{$battle->id}\n\n" .
                "{$defenderPlayer->name} defense held the line well!\n\n" .
                "GGs to both. Lets find a better (and weaker) target next time and get back that lost gold.\n\n" .
                "See you in battle!\nGoldRush:Battles team";

            $this->send($attacker->player_id, $attacker->id, "Defeat! You ran out of time", $content, InboxMessageModel::MESSAGE_TYPE_BATTLE_RESULTS, null, 3);

        }
        catch (\Exception $e) {
            $this->ci->bugsnag->notifyException($e);
        }

        return true;
    }

    /**
     * @param BattleModel $battle
     * @param BattleFormation $formation
     * @return bool
     */
    public function sendDefensiveTimeoutMessage(BattleModel $battle, BattleFormation $formation)
    {
        try {
            $attacker = $this->ci->cache->getCharacter($battle->attacker_id);
            $defender = $this->ci->cache->getCharacter($battle->defender_id);
            $attackerPlayer = $this->ci->cache->getPlayer($attacker->player_id);

            $content =
                "Report for battle #{$battle->id}\n\n" .
                "Congratulations! {$attackerPlayer->name} attacked you but your defense did not let them pass!\n\n" .
                "Lets find some more losers for gold and glory.\n\n" .
                "See you in battle!\nGoldRush:Battles team";

            $this->send($defender->player_id, $defender->id, "Victory! Your defense held the line!", $content, InboxMessageModel::MESSAGE_TYPE_BATTLE_RESULTS, null, 3);
        } catch (\Exception $e) {
            $this->ci->bugsnag->notifyException($e);
        }

        return true;
    }
}
