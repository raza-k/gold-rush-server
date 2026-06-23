<?php

namespace GoldRush\Battle;

use GoldRush\Models\BattleCardModel;
use GoldRush\Models\BattleModel;
use GoldRush\Models\GameData\CardGameDataModel;
use GoldRush\Services\BattleService;
use JsonSerializable;
use Psr\Container\ContainerInterface;

/**
 * Battle formation is a collection of battle cards, categorized and organized.
 */
class BattleFormation implements JsonSerializable
{
    const TEAM_ATTACKERS = 'attackers';
    const TEAM_DEFENDERS = 'defenders';

    private $attackers = null;
    private $defenders = null;
    private $ci = null;

    private static $slots_around = [
        1 => [2, 3],
        2 => [1, 3, 4, 5],
        3 => [1, 2, 5, 6],
        4 => [2, 5],
        5 => [2, 3, 4, 6],
        6 => [3, 5]
    ];

    private static $slots_behind = [
        1 => [2, 3, 4, 5, 6],
        2 => [4, 5],
        3 => [5, 6],
        4 => [],
        5 => [],
        6 => []
    ];

    private static $slots_in_front = [
        1 => [],
        2 => [1],
        3 => [1],
        4 => [1, 2, 3],
        5 => [1, 2, 3],
        6 => [1, 2, 3]
    ];

    /**
     * BattleFormation constructor.
     * @param BattleModel $battle
     * @throws \Exception
     */
    public function __construct(ContainerInterface $ci, BattleModel $battle)
    {
        $this->ci = $ci;
        $this->reload($battle);
    }

    /**
     * @param BattleModel $battle
     * @throws \Exception
     */
    public function reload(BattleModel $battle)
    {
        $cards = $this->ci->cache->getBattleCards($battle->id);
        if(!$cards || $cards->count() != (BattleService::ARMY_SIZE * 2)) {
            throw new \Exception("failed_to_fetch_battle_formation");
        }

        $this->attackers = $cards->filter(function ($card) use ($battle) {
            return ($card->character_id == $battle->attacker_id);
        })->values();

        $this->defenders = $cards->filter(function ($card) use ($battle) {
            return ($card->character_id == $battle->defender_id);
        })->values();
    }

    /**
     * @return array|mixed
     */
    public function jsonSerialize()
    {
        // TODO hack for ernest to include skills data - will discuss later
        $skills = $this->ci->gamedata->getGameDataForType("skills");

        return [
            self::TEAM_ATTACKERS => $this->attackers->map(function($card) use ($skills) {

                $param = [
                    'skills' => $skills->filter(function($skill) use ($card) {
                        return ($skill->card_id == $card->card_id);
                    })->values()
                ];

                return $card->jsonable($param);
            }),

            self::TEAM_DEFENDERS => $this->defenders->map(function($card) use ($skills) {

                $param = [
                    'skills' => $skills->filter(function($skill) use ($card) {
                        return ($skill->card_id == $card->card_id);
                    })->values()
                ];

                return $card->jsonable($param);
            })
        ];
    }

    /**
     * @param string $team
     * @return BattleCardModel
     */
    public function getBoss(string $team) {

        $cards = $this->ci->gamedata->getCards();

        return $this->$team->first(function($battleCard, $key) use ($cards) {
            return $cards[$battleCard->card_id]->type == CardGameDataModel::CARD_TYPE_BOSS;
        });
    }

    /**
     * @param string $team
     * @return int
     */
    public function getBossHealth(string $team) {
        return $this->getBoss($team)->health;
    }

    /**
     * @param string $team
     * @return array
     */
    public function getArmy(string $team) {

        $cards = $this->ci->gamedata->getCards();

        return $this->$team->filter(function($battleCard, $key) use ($cards) {
            return $cards[$battleCard->card_id]->type != CardGameDataModel::CARD_TYPE_BOSS;
        });
    }

    /**
     * @param string $team
     * @return int
     */
    public function getArmyHealth(string $team) {
        return $this->getArmy($team)->sum('health');
    }

    /**
     * @param BattleCardModel $battleCard
     * @return bool
     */
    public function isAttacker(BattleCardModel $battleCard) {
        return ($this->attackers->first()->character_id == $battleCard->character_id);
    }

    /**
     * @param BattleCardModel $targetBattleCard
     * @return BattleCardModel[]
     */
    public function getAround(BattleCardModel $targetBattleCard) {

        $around = self::$slots_around[$targetBattleCard->slot];

        $team = null;
        if($this->isAttacker($targetBattleCard)) {
            $team = $this->attackers;
        }
        else {
            $team = $this->defenders;
        }

        return $team->filter(function ($battleCard) use ($around) {
            return in_array($battleCard->slot, $around);
        });

    }

}
