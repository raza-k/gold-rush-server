<?php

namespace GoldRush\Services;

use Exception;
use ReceiptValidator\iTunes\Validator as iTunesValidator;
use ReceiptValidator\GooglePlay\Validator as GooglePlayValidator;

/**
 * IAP receipt validation related stuff
 */
class ReceiptValidationService extends BaseService
{
    const MARKETPLACE_FAKE = 'fake';
    const MARKETPLACE_APPLE = 'apple';
    const MARKETPLACE_GOOGLE = 'google';

    /**
     * @param string $marketplace
     * @param string $receipt
     * @param string $product
     * @return array
     */
    public function validateReceipt(string $marketplace, string $receipt, string $product) {

        try {

            if ($marketplace != self::MARKETPLACE_FAKE && $this->checkDuplicateReceipt($marketplace, $receipt)) {
                throw new Exception("Receipt already used");
            }

            switch ($marketplace) {
                case self::MARKETPLACE_FAKE:
                    $valid = $this->validateFakeReceipt($receipt);
                    break;

                case self::MARKETPLACE_APPLE:
                    $valid = $this->validateAppleReceipt($receipt, $product);
                    break;

                case self::MARKETPLACE_GOOGLE:
                    $valid = $this->validateGoogleReceipt($receipt, $product);
                    break;

                default:
                    throw new \InvalidArgumentException("Invalid marketplace:{$marketplace}");
            }

            if(!$valid) {
                throw new Exception("store validation failed");
            }

            if ($marketplace != self::MARKETPLACE_FAKE) {
                $this->saveForDuplicateReceipt($marketplace, $receipt);
            }
        }
        catch (\Exception $ex) {
            $this->ci->bugsnag->notifyException($ex);
            $this->ci->logger->error("EXCEPTION DURING RECEIPT VALIDATION:" . $ex->getMessage(), ['marketplace' => $marketplace, 'product' => $product]);
            return [false, "Invalid receipt:{$ex->getMessage()}"];
        }

        return [true, null];
    }

    /**
     * @param string $marketplace
     * @param string $receipt
     * @return string
     */
    private function getDuplicateReceiptCheckKey(string $marketplace, string $receipt) {
        return "rcpt_" . md5("{$marketplace}:{$receipt}");
    }

    /**
     * Returns true if this is a duplicate - false otherwise
     * @param string $marketplace
     * @param string $receipt
     * @return bool
     */
    private function checkDuplicateReceipt(string $marketplace, string $receipt)
    {
        $key = $this->getDuplicateReceiptCheckKey($marketplace, $receipt);
        return !empty($this->ci->cache->getNoFail($key));
    }

    /**
     * @param string $marketplace
     * @param string $receipt
     * @param int $ttl
     */
    private function saveForDuplicateReceipt(string $marketplace, string $receipt, $ttl = 604800)
    {
        $key = $this->getDuplicateReceiptCheckKey($marketplace, $receipt);
        $this->ci->cache->set($key, time(), $ttl);
    }

    /**
     * @param $receipt
     * @return bool
     */
    private function validateFakeReceipt($receipt)
    {
        if($receipt !== 'fake-hR7krMFfuCrmzneXyJAXFhH9DCMrio4W')
        {
            return false;
        }

        return true;
    }

    /**
     * @param string $receipt
     * @param string $product
     * @return bool
     */
    private function validateAppleReceipt(string $receipt, string $product)
    {
        $decoded = json_decode($receipt, true);
        if(!$decoded || !isset($decoded['Payload'])){
            throw new Exception("Failed to decode receipt data");
        }

        $actualReceipt = $decoded['Payload'];

        $validator = new iTunesValidator(iTunesValidator::ENDPOINT_PRODUCTION); // Or iTunesValidator::ENDPOINT_SANDBOX if sandbox testing
        $response = $validator->setReceiptData($actualReceipt)->validate();

        if (!$response->isValid()) {
            $this->ci->logger->error('Apple receipt validation failed with result code = ' . $response->getResultCode());
            return false;

        }

        // some debug info
        $this->ci->logger->debug('Apple receipt validation success', $response->getReceipt());
        $this->ci->logger->debug('Store', [$response->isProduction() ? "Production" : "Sandbox"]);
        foreach ($response->getPurchases() as $purchase) {
            $this->ci->logger->debug(' getProductId', [$purchase->getProductId()]);
            $this->ci->logger->debug(' getTransactionId', [$purchase->getTransactionId()]);
            $this->ci->logger->debug(' getPurchaseDate', [$purchase->getPurchaseDate()->toIso8601String()]);
        }

        return true;
    }

    /**
     * @param string $receipt
     * @param string $product
     * @return bool
     */
    private function validateGoogleReceipt(string $receipt, string $product) {

        $decoded = json_decode($receipt, true);
        if(!$decoded || !isset($decoded['Payload'])){
            throw new Exception("Failed to decode receipt data");
        }

        $payload = json_decode($decoded['Payload'], true);
        if(!$payload || !isset($payload['json'])){
            throw new Exception("Failed to decode receipt json");
        }

        $json = json_decode($payload['json'], true);
        if(!$json || !isset($json['purchaseToken'])){
            throw new Exception("Failed to decode receipt purchase token");
        }

        $actualReceipt = $json['purchaseToken'];

        $googleClient = new \Google_Client();
        $googleClient->setScopes([\Google_Service_AndroidPublisher::ANDROIDPUBLISHER]);
        $googleClient->setApplicationName('GoldRushBattlesServiceAccount');
        $googleClient->setAuthConfig(__DIR__ . '/../../api/src/settings/google-service-account.json');

        $googleAndroidPublisher = new \Google_Service_AndroidPublisher($googleClient);
        $validator = new GooglePlayValidator($googleAndroidPublisher);

        // throws an exception for invalid receipts
        $response = $validator->setPackageName($this->ci->gamedata->getConfigValue('google_package_name'))
            ->setProductId($product)
            ->setPurchaseToken($actualReceipt)
            ->validatePurchase();

        return true;
    }
}
