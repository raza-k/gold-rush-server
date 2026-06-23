<?php

namespace GoldRush\Services;

use Exception;
use GoldRush\Models\GameData\ShopBundleGameDataModel;
use GoldRush\Models\PlayerCharacterModel;
use GoldRush\Models\PlayerModel;
use GoldRush\Models\ShopReceiptModel;

/**
 * Shop related stuff
 */
class ShopService extends BaseService
{
    /**
     * @param PlayerModel $player
     * @param PlayerCharacterModel $character
     * @return array
     */
    public function catalog(PlayerModel $player, PlayerCharacterModel $character)
    {
        $catalog = [];
        try {

            $bundles = $this->ci->gamedata->getGameDataForType("shop-bundles");
            if(!$bundles) {
                return [false, "Could not fetch bundle data"];
            }

            $receipts = $this->ci->cache->getShopReceipts($character->id);

            $counts = $receipts->countBy("bundle_id");

            foreach($bundles as $bundle) {

                if($bundle->limit > 0 && isset($counts[$bundle->id]) && $counts[$bundle->id] > $bundle->limit) {
                    continue;
                }

                if($bundle->expires) {

                    $expiresIn = $player->created_at + $bundle->expires - time();
                    if ($expiresIn < 1) {
                        continue;
                    }

                    $bundle->expires = $expiresIn;
                }

                $catalog[] = $bundle;
            }

        } catch (Exception $e) {
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("DATABASE EXCEPTION DURING SHOP CATALOG PROCESSING FOR FOR PLAYER/{$player->id} CHARACTER/{$character->id}:" . $e->getMessage());
            return [false, "Failed to get shop catalog, error:" . $e->getMessage()];
        }

        return [true, $catalog];
    }

    /**
     * @param PlayerModel $player
     * @param PlayerCharacterModel $character
     * @param string $bundleId
     * @param string $marketplace
     * @param string $receipt
     * @return array
     */
    public function purchase(PlayerModel $player, PlayerCharacterModel $character, string $bundleId, string $marketplace, string $receipt)
    {
        $bundle = $this->getBundle($bundleId);
        if(!$bundle) {
            return [false, "could not find bundle with id {$bundleId}"];
        }

        // check for valid receipt and duplicate receipt
        if ($bundle->isIAP()) {
            if(empty($receipt))
            {
                return [false, "Empty receipt"];
            }

            list($success, $result) = $this->ci->rvs->validateReceipt($marketplace, $receipt, $bundle->key);
            if(!$success) {
                return [false, $result];
            }
        }

        $lastPurchase = $this->checkLastPurchaseTime($character->id);
        if($lastPurchase) {
            return [false, 'Could not purchase, too fast'];
        }

        try {

            $this->ci->database->beginTransaction();

            // deduct cost (for non-IAP purchases)
            if (!$bundle->isIAP()) {
                if(!$player->hasEnoughGems($bundle->cost)) {
                    throw new \Exception('Not enough gems');
                }
                $player->deductGems($bundle->cost);
            }
            else {
                $player->addGems($bundle->reward_gems);
                $player->spend += $bundle->cost;
            }

            if($bundle->reward_gold > 0) {
                $character->gold += $bundle->reward_gold;
            }

            $this->ci->cache->saveCharacter($character);
            $this->ci->cache->savePlayer($player);

            // create a receipt for this purchase
            $shopRecord = new ShopReceiptModel();
            $shopRecord->loadup([
                'player_id' => $player->id,
                'character_id' => $character->id,
                'bundle_id' => $bundleId,
                'receipt' => md5($receipt)
            ]);

            $shopRecord->save();
            $this->ci->cache->delete($this->ci->cache->getShopReceiptsCacheKey($character->id));

            $this->ci->database->commit();
        }
        catch (\Exception $e) {
            $this->ci->database->rollback();
            $this->ci->bugsnag->notifyException($e);
            $this->ci->logger->error("DATABASE EXCEPTION DURING SHOP PURCHASE PLAYER/{$player->id} CHARACTER/{$character->id}:" . $e->getMessage());
            return [false, "Failed to do shop purchase, error:" . $e->getMessage()];
        }

        $this->saveLastPurchaseTime($character->id);

        return [true, $bundle];
    }

    /**
     * @param $characterId
     * @return mixed
     */
    private function checkLastPurchaseTime($characterId) {
        $key = "lp_{$characterId}";
        return $this->ci->cache->getNoFail($key);
    }

    /**
     * @param $characterId
     */
    private function saveLastPurchaseTime($characterId) {
        $key = "lp_{$characterId}";
        $this->ci->cache->set($key, time(), 5);
    }

    /**
     * @param string $bundleId
     * @return ShopBundleGameDataModel|null
     */
    public function getBundle(string $bundleId)
    {
        $bundles = $this->ci->gamedata->getGameDataForType("shop-bundles");
        if(!$bundles) {
            throw new Exception("Could not fetch bundle data for bundle id:{$bundleId}");
        }

        foreach($bundles as $bundle) {
            if ($bundle->id == $bundleId) {
                return $bundle;
            }
        }

        return null;
    }
}
