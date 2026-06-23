<?php

namespace GoldRush\Services;

use GoldRush\Traits\KeyValueStoreTrait;

/**
 * Class MutexService
 * @package GoldRush\Services
 */
class MutexService extends BaseService
{

    const LOCK_MAX_RETRIES = 3;
    const LOCK_WAIT_TIME_SECONDS = 3;
    const LOCK_RETRY_SLEEP_TIME_MICROSECONDS = 300;

    /**
     * Keeps locks in the key value store
     */
    use KeyValueStoreTrait;

    /**
     * @param string $className
     * @param int $id
     * @return string
     */
    private function getLockKey(string $className, int $id)
    {
        return forward_static_call([$className, 'getCacheKey'], $id) . "_lock";
    }

    /**
     * @param string $className
     * @param int $id
     * @throws \Exception
     */
    public function lock(string $className, int $id)
    {
        $lockKey = $this->getLockKey($className, $id);
        $this->lockWithKey($lockKey);
    }

    /**
     * @param $lockKey
     * @throws \Exception
     */
    public function lockWithKey($lockKey)
    {
        for($i=0; $i<self::LOCK_MAX_RETRIES; $i++) {

            $lock = $this->ci->cache->setNx($lockKey, time(), self::LOCK_WAIT_TIME_SECONDS);
            if($lock) {
                $this->setValue($lockKey, 1);
                return;
            }

            usleep(self::LOCK_RETRY_SLEEP_TIME_MICROSECONDS * ($i + 1));
        }

        throw new \Exception("Failed to lock:{$lockKey}");
    }

    /**
     * @param string $className
     * @param int $id
     */
    public function release(string $className, int $id)
    {
        $lockKey = $this->getLockKey($className, $id);
        $this->releaseWithKey($lockKey);
    }

    /**
     * @param $lockKey
     */
    public function releaseWithKey($lockKey)
    {
        if($this->getValue($lockKey))
        {
            $this->ci->cache->delete($lockKey);
            $this->setValue($lockKey, 0);
        }
    }

    /**
     * @param $lockKey
     */
    public function releaseWithKeyNoFail($lockKey)
    {
        try {
            $this->releaseWithKey($lockKey);
        }
        catch(\Exception $e) {
            // nothing
        }
    }
}
