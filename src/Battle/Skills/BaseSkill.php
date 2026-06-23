<?php

namespace GoldRush\Battle\Skills;

use Psr\Container\ContainerInterface;
use GoldRush\Battle\BattleFormation;
use GoldRush\Models\BattleCardModel;
use GoldRush\Models\BattleModel;
use GoldRush\Models\GameData\SkillGameDataModel;

abstract class BaseSkill {

    const SKILL_TARGET_ALLY = 'ally';
    const SKILL_TARGET_ENEMY = 'enemy';

    /**
     * @var ContainerInterface
     */
    protected $ci = null;

    /**
     * @var SkillGameDataModel
     */
    public $gamedata = null;

    /**
     * BaseSkill constructor.
     * @param ContainerInterface $ci
     * @param SkillGameDataModel $gamedata
     */
    public function __construct(ContainerInterface $ci, SkillGameDataModel $gamedata)
    {
        $this->ci = $ci;
        $this->gamedata = $gamedata;
    }

    /**
     * @param BattleModel $battle
     * @param BattleFormation $formation
     * @param BattleCardModel $source
     * @param BattleCardModel $target
     * @return mixed
     */
    public abstract function perform (BattleModel $battle, BattleFormation $formation, BattleCardModel $source, BattleCardModel $target);

    /**
     * @param BattleModel $battle
     * @param BattleFormation $formation
     * @param BattleCardModel $source
     * @param BattleCardModel $target
     * @return array
     */
    public function canCommence(BattleModel $battle, BattleFormation $formation, BattleCardModel $source, BattleCardModel $target) {

        if($source->tier_id < $this->gamedata->tier){
            return [false, "Skill requires tier {$this->gamedata->tier}"];
        }

        if($source->timeout > time()) {
            $diff = intval($source->timeout - time());
            return [false,"Cannot attack again so soon, try again in {$diff} seconds"];
        }

        if($this->gamedata->card_id != $source->card_id){
            return [false, "Cannot use this skill"];
        }

        if($source->character_id == $target->character_id) {
            if($this->gamedata->applicable === 'enemy') {
                return [false, "Cannot use this skill on allies"];
            }
        }
        else {
            if($this->gamedata->applicable === 'ally') {
                return [false, "Cannot use this skill on enemies"];
            }
        }
        
        return [true, null];
    }

}
