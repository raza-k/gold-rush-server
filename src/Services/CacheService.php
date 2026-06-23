<?php

namespace GoldRush\Services;

use GoldRush\Models\ArenaRecordModel;
use GoldRush\Models\BaseModel;
use GoldRush\Models\BattleCardModel;
use GoldRush\Models\BattleModel;
use GoldRush\Models\PlayerCardModel;
use GoldRush\Models\PlayerCharacterModel;
use GoldRush\Models\PlayerModel;
use GoldRush\Models\ShopReceiptModel;
use GoldRush\Traits\KeyValueStoreTrait;
use Psr\Container\ContainerInterface;
use Redis;

/**
 * Cache Service
 * A redis based cache system
 */
class CacheService extends BaseService {

    use KeyValueStoreTrait;

    /**
     * @param string $key
     * @param string $default
     * @return mixed
     */
    public function get(string $key, $default = null) {

        $value = $this->ci->redis->get($key);
        if($value !== false) {
            return $value;
        }

        return $default;
    }

    /**
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function getNoFail(string $key, $default = null) {

        try{
            return $this->get($key, $default);
        }
        catch (\Exception $e) {
            $this->ci->logger->debug("EXCEPTION DURING FETCH NO FAIL:{$e->getMessage()}");
        }

        return $default;
    }

    /**
     * @param string $key
     * @param mixed $value
     * @param int $ttl
     * @return bool
     */
    public function set(string $key, $value, $ttl = null)
    {
        try
        {
            $this->ci->redis->set($key, $value, $ttl);
        }
        catch(\Exception $e){
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("EXCEPTION WHILE SETTING CACHE VALUE FOR KEY:{$key}:" . $e->getMessage());
            return false;
        }

        return true;
    }

    /**
     * @param string $key
     * @param mixed $value
     * @param int $ttl
     * @return bool
     */
    public function setNx(string $key, $value, int $ttl)
    {
        try
        {
            return $this->ci->redis->set($key, $value, ['nx', 'ex' => $ttl]);
        }
        catch(\Exception $e){
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("EXCEPTION WHILE SETTING CACHE VALUE FOR KEY:{$key}:" . $e->getMessage());
        }

        return false;
    }

    /**
     * @param $key
     * @return bool
     */
    public function delete($key) {
        try {
            return $this->ci->redis->del($key);
        }
        catch(\Exception $e){
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("EXCEPTION WHILE DELETING CACHE VALUE FOR KEY:{$key}:" . $e->getMessage());
        }

        return null;
    }

    /**
     * @param string $key
     * @return int
     */
    public function increment(string $key) {
        return $this->ci->redis->incr($key);
    }

    /**
     * @param string $key
     * @return mixed
     */
    public function decrement(string $key){
        return $this->ci->redis->decr($key);
    }

    /**
     * @param string $className
     * @param int $id
     * @param bool $saveInCache
     * @param bool $lock
     * @return BaseModel|null
     */
    public function getObject(string $className, int $id, $saveInCache = true, $lock = false)
    {
        if($lock) {
            $this->ci->mutex->lock($className, $id);
        }

        $cacheKey = forward_static_call([$className, 'getCacheKey'], $id);

        // check local store
        $obj = $this->getValue($cacheKey);
        if($obj) {
            return $obj;
        }

        // check redis
        $obj = $this->getNoFail($cacheKey);
        if(!is_null($obj)) {
            $obj = igbinary_unserialize($obj);
            $this->setValue($cacheKey, $obj);
            return $obj;
        }

        // load from db
        $obj = forward_static_call([$className, 'find'], $id);
        if(!$obj) {
            return null;
        }

        // save in local store
        $this->setValue($cacheKey, $obj);

        // populate cache
        if($saveInCache) {
            $this->set($cacheKey, igbinary_serialize($obj), forward_static_call([$className, 'getCacheTTL']));
        }

        return $obj;
    }

    /**
     * @param string $className
     * @param BaseModel $obj
     * @param bool $unlock
     */
    public function setObject(string $className, BaseModel $obj, $unlock = true)
    {
        $cacheKey = null;
        if($obj->id > 0) {
            $cacheKey = forward_static_call([$className, 'getCacheKey'], $obj->id);
        }

        // save in database
        $obj->save();

        // update redis cache
        if($cacheKey) {

            $this->set($cacheKey, igbinary_serialize($obj), forward_static_call([$className, 'getCacheTTL']));

            if($unlock) {
                $this->ci->mutex->release($className, $obj->id);
            }
        }
    }

    /**
     * @param string $className
     * @param string $fkName
     * @param int $fkId
     * @param bool $saveInCache
     * @param bool $lock
     * @return BaseModel|null
     */
    public function getObjectUsingFK(string $className, string $fkName, int $fkId, $saveInCache = true, bool $lock = false)
    {
        if($lock) {
            $this->ci->mutex->lock($className, $fkId);
        }

        $cacheKey = forward_static_call([$className, 'getCacheKey'], $fkId);

        // check local store
        $obj = $this->getValue($cacheKey);
        if($obj) {
            return $obj;
        }

        // check redis
        $obj = $this->getNoFail($cacheKey);
        if(!is_null($obj)) {
            $obj = igbinary_unserialize($obj);
            $this->setValue($cacheKey, $obj);
            return $obj;
        }

        // load from db
        $obj = forward_static_call([$className, 'where'], [$fkName => $fkId])->first();
        if(!$obj) {
            return null;
        }

        // save in local store
        $this->setValue($cacheKey, $obj);

        // populate redis
        if($saveInCache) {
            $this->set($cacheKey, igbinary_serialize($obj), forward_static_call([$className, 'getCacheTTL']));
        }

        return $obj;

    }

    /**
     * @param string $className
     * @param BaseModel $obj
     * @param int $fkId
     * @param bool $unlock
     */
    public function setObjectUsingFK(string $className, BaseModel $obj, int $fkId, bool $unlock = true)
    {
        $cacheKey = forward_static_call([$className, 'getCacheKey'], $fkId);

        // save in database
        $obj->save();

        // update redis cache
        $this->set($cacheKey, igbinary_serialize($obj), forward_static_call([$className, 'getCacheTTL']));

        if($unlock) {
            $this->ci->mutex->release($className, $fkId);
        }
    }

    /**
     * @param $characterId
     * @return string
     */
    private function getCollectKey($characterId) {
        return "clct_{$characterId}";
    }

    /**
     * @param $characterId
     * @return int|mixed
     */
    public function getTimeToCollect($characterId) {

        $timeToCollect = $this->get($this->getCollectKey($characterId));
        if(!$timeToCollect) {
            return 0;
        }

        return max(0, $timeToCollect  - time());
    }

    /**
     * @param $characterId
     * @param int $ttl
     * @return int
     */
    public function resetTimeToCollect($characterId, $ttl = 86400) {

        $this->set($this->getCollectKey($characterId), time() + $ttl, $ttl);
        return $ttl;
    }

    /**
     * @param int $id
     * @param bool $saveInCache
     * @param bool $lock
     * @return PlayerModel|null
     */
    public function getPlayer(int $id, $saveInCache = true, $lock = false)
    {
        return $this->getObject(PlayerModel::class, $id, $saveInCache, $lock);
    }

    /**
     * @param PlayerModel $player
     */
    public function savePlayer(PlayerModel $player) {
        $this->setObject(PlayerModel::class, $player);
    }

    /**
     * @param int $id
     * @param bool $saveInCache
     * @param bool $lock
     * @return PlayerCharacterModel|null
     */
    public function getCharacter(int $id, $saveInCache = true, $lock = false)
    {
        return $this->getObject(PlayerCharacterModel::class, $id, $saveInCache, $lock);
    }

    /**
     * @param PlayerCharacterModel $character
     */
    public function saveCharacter(PlayerCharacterModel $character) {
        $this->setObject(PlayerCharacterModel::class, $character);
    }

    /**
     * @param $characterId
     * @param bool $saveInCache
     * @param bool $lock
     * @return ArenaRecordModel|null
     */
    public function getArenaRecord($characterId, $saveInCache = true, $lock = false)
    {
        return $this->getObjectUsingFK(ArenaRecordModel::class,'character_id', $characterId, $saveInCache, $lock);
    }

    /**
     * @param ArenaRecordModel $arenaRecord
     * @param bool $unlock
     */
    public function saveArenaRecord(ArenaRecordModel $arenaRecord, $unlock = true)
    {
        $this->setObjectUsingFK(ArenaRecordModel::class, $arenaRecord, $arenaRecord->character_id, $unlock);
    }

    /**
     * @param $battleId
     * @param bool $saveInCache
     * @param bool $lock
     * @return BattleModel|null
     */
    public function getBattle($battleId, $saveInCache = true, $lock = false) : ?BattleModel
    {
        return $this->getObject(BattleModel::class, $battleId, $saveInCache, $lock);
    }

    /**
     * @param BattleModel $battle
     */
    public function saveBattle(BattleModel $battle) {
        $this->setObject(BattleModel::class, $battle);
    }

    /**
     * @param $key
     * @param $query
     * @param int|null $ttl
     * @return mixed|null
     */
    public function getCollection($key, $query, $ttl = 3600) {

        $collection = $this->get($key);
        if($collection) {
            return igbinary_unserialize($collection);
        }

        $collection = $query->get();
        if(!$collection) {
            return null;
        }

        $this->set($key, igbinary_serialize($collection), $ttl);

        return $collection;
    }

    /**
     * @param $characterId
     * @return string
     */
    public function getPlayerCardsCacheKey($characterId) {
        return "crds_{$characterId}";
    }

    /**
     * @param $characterId
     * @return mixed
     */
    public function getPlayerCards($characterId) {
        return $this->ci->cache->getCollection(
            $this->getPlayerCardsCacheKey($characterId),
            PlayerCardModel::where("character_id", $characterId)
        );
    }

    /**
     * @param $battleId
     * @return string
     */
    public function getBattleCardsCacheKey($battleId) {
        return "btlcrds_{$battleId}";
    }

    /**
     * @param $battleId
     * @return mixed
     */
    public function getBattleCards($battleId) {
        return $this->ci->cache->getCollection(
            $this->getBattleCardsCacheKey($battleId),
            BattleCardModel::where("battle_id", $battleId)
        );
    }

    /**
     * @param int $attackerId
     * @return string
     */
    private function getActiveBattleKey(int $attackerId) {
        return "actv_bttl:{$attackerId}";
    }

    /**
     * @param int $attackerId
     * @param int $battleId
     * @return bool
     */
    public function setActiveBattleId(int $attackerId, int $battleId) {
        $key = $this->getActiveBattleKey($attackerId);
        return $this->set($key, $battleId, 3600);
    }

    /**
     * @param int $attackerId
     * @return mixed
     */
    public function getActiveBattleId(int $attackerId)
    {
        $key = $this->getActiveBattleKey($attackerId);

        $battleId = $this->get($key);
        if(!$battleId) {
            // see if a battle already exists in db
            $battleId = BattleModel::where([
                'attacker_id' => $attackerId,
                'status' => BattleService::BATTLE_STATUS_IN_PROGRESS
            ])->orderBy('created_at', 'desc')->value('id');

            if($battleId) {
                $this->set($key, $battleId, 3600);
            }
        }

        return $battleId;
    }

    /**
     * @param $characterId
     * @return string
     */
    public function getShopReceiptsCacheKey($characterId) {
        return "rcpts_{$characterId}";
    }

    /**
     * @param $characterId
     * @return mixed
     */
    public function getShopReceipts($characterId) {
        return $this->ci->cache->getCollection(
            $this->getShopReceiptsCacheKey($characterId),
            ShopReceiptModel::where("character_id", $characterId)->orderBy('created_at', 'DESC')
        );
    }
}

