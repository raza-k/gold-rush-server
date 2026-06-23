<?php

namespace GoldRush\Services;

use GoldRush\Models\BaseModel;
use GoldRush\Models\GameData\ArenaGameDataModel;
use GoldRush\Models\GameData\CardGameDataModel;
use GoldRush\Models\GameData\ConfigGameDataModel;
use GoldRush\Models\GameData\FactionGameDataModel;
use GoldRush\Models\GameData\SeasonGameDataModel;
use GoldRush\Models\GameData\SkillGameDataModel;
use Psr\Container\ContainerInterface;

/**
 * Class GameDataService
 * @package GoldRush\Services
 */
class GameDataService extends BaseService {

    /**
     * Type to model mappings
     */
    private static $type_to_model_class = [
        'config' =>  'GoldRush\Models\GameData\ConfigGameDataModel',
        'tiers' => 'GoldRush\Models\GameData\TierGameDataModel',
        'cards' => 'GoldRush\Models\GameData\CardGameDataModel',
        'skills' => 'GoldRush\Models\GameData\SkillGameDataModel',
        'factions' => 'GoldRush\Models\GameData\FactionGameDataModel',
        'themes' => 'GoldRush\Models\GameData\ThemeGameDataModel',
        'seasons' => 'GoldRush\Models\GameData\SeasonGameDataModel',
        'arenas' => 'GoldRush\Models\GameData\ArenaGameDataModel',
        'shop-bundles' => 'GoldRush\Models\GameData\ShopBundleGameDataModel',
    ];

    private static $resource_fields = [
        'icon',
        'image',
        'image_full',
        'image_half',
        'image_small',
        'playback',
        'loading_bg',
        'loading_fg',
        'loading_marker',
        'character_select_bg',
        'character_select_card',
        'help_icon`',
        'info_icon',
        'shop_icon',
        'inbox_icon',
        'news_icon',
        'account_icon',
        'battle_icon',
        'coin_icon',
        'gem_icon',
        'main_bg',
        'card_lrg',
        'card_sml',
        'card_bg_lrg',
        'card_bg_sml',
        'faction_desc_box',
        'character_icon',
        'skill_place'
    ];

    /**
     * GameDataService constructor.
     * @param ContainerInterface $container
     */
    public function __construct(ContainerInterface $container)
    {
        parent::__construct($container);
    }

    /**
     * @return array
     */
    public function getTypes() {
        return array_keys(self::$type_to_model_class);
    }

    /**
     * @param $type
     * @return BaseModel
     */
    public function getModelForType($type) {
        return self::$type_to_model_class[$type];
    }

    /**
     * @param string $type
     * @param string $postfix
     * @return string
     */
    public function getCacheKeyForType(string $type, string $postfix = null) {
        return "gd_{$type}_{$postfix}";
    }

    /**
     * @param $type
     * @return mixed
     */
    public function getGameDataForType($type) {

        $key = $this->getCacheKeyForType($type);
        if($this->ci->apcu->hasItem($key)) {
            return $this->ci->apcu->getItem($key)->get();
        }

        $model =  $this->getModelForType($type);
        $data = $model::all();

        $cacheItem = $this->ci->apcu->getItem($key)->set($data);
        $this->ci->apcu->save($cacheItem);

        return $data;
    }

    /**
     * @param $type
     * @return mixed
     */
    public function getGameDataForTypeWithKeys($type) {
        $ret = $this->getGameDataForType($type);
        if(!$ret) {
            return $ret;
        }

        return $ret->mapWithKeys(function($item) { return [$item->id => $item]; });
    }

    /**
     * @param $type
     * @return mixed
     */
    public function getFieldNamesForType($type) {
        $model = $this->getModelForType($type);
        return $model::getFieldNames();
    }

    /**
     * @param $faction
     * @return array
     */
    public function getCards($faction = null) {

        $ret = $this->getGameDataForType('cards')->mapWithKeys(function($card) {
            return [$card->id => $card];
        });

        if(!$faction) {
            return $ret;
        }

        return $ret->filter(function ($card) use ($faction) {
            return $card->faction_id == $faction;
        });
    }

    /**
     * @param int $cardId
     * @return CardGameDataModel
     */
    public function getCard($cardId) {
        return $this->getCards()[$cardId];
    }

    /**
     * @param $arenaId
     * @return ArenaGameDataModel
     */
    public function getArena($arenaId) {
        return $this->getArenas()[$arenaId];
    }

    /**
     * @return ArenaGameDataModel
     */
    public function getArenas() {
        return $this->getGameDataForTypeWithKeys('arenas');
    }

    /**
     * @param $factionId
     * @return FactionGameDataModel
     */
    public function getFaction($factionId) {
        return $this->getGameDataForTypeWithKeys('factions')[$factionId];
    }

    /**
     * @param $skillId
     * @return SkillGameDataModel
     */
    public function getSkill($skillId) {
        return $this->getGameDataForTypeWithKeys('skills')[$skillId];
    }

    /**
     * @param $cardId
     * @return mixed
     */
    public function getSkillsForCard($cardId) {
        return $this->getGameDataForType('skills')->filter(function($skill) use ($cardId) {
            return ($skill->card_id == $cardId);
        });
    }

    /**
     * @param $seasonId
     * @return SeasonGameDataModel
     */
    public function getSeason($seasonId) {
        return $this->getGameDataForTypeWithKeys('seasons')[$seasonId];
    }

    /**
     * @param $tierId
     * @return mixed
     */
    public function getTier($tierId) {
        return $this->getGameDataForTypeWithKeys('tiers')[$tierId];
    }

    /**
     * @return mixed
     */
    public function getShopBundles() {
        return $this->getGameDataForTypeWithKeys('shop-bundles');
    }

    /**
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function getConfigValue($key, $default = null) {

        $cacheKey = $this->getCacheKeyForType("config", $key);
        if($this->ci->apcu->hasItem($cacheKey)) {
            return $this->ci->apcu->getItem($cacheKey)->get();
        }

        $config = ConfigGameDataModel::where("key", $key)->first();
        if(!$config) {
            return $default;
        }

        $cacheItem = $this->ci->apcu->getItem($cacheKey)->set($config->value);
        $this->ci->apcu->save($cacheItem);

        return $config->value;
    }

    /**
     * @return mixed
     */
    public function getResourceFields() {
        return self::$resource_fields;
    }

    /**
     * @param int $xp
     * @return array
     */
    public function calculateTierAndLevelFromXP(int $xp) {

        $xp = max(1, $xp);

        $tiers = $this->getGameDataForType('tiers');

        $tier = $tiers->last();
        foreach($tiers as $cur) {
            if($xp >= $cur->xp_min && $xp <= $cur->xp_max) {
                $tier = $cur;
                break;
            }
        }

        $xpPerLevel = ($tier->xp_max - $tier->xp_min + 1) / $tier->levels;
        $diff = $xp - $tier->xp_min + 1;
        $level = ceil($diff / $xpPerLevel);

        return [$tier->id, $level];
    }
}
