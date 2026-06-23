<?php

namespace GoldRush\Tasks;

use GoldRush\Models\PlayerCharacterModel;
use GoldRush\Models\PlayerModel;

class PlayerCcUpdateTask extends BaseTask {

    /**
     * Command to update the character count for each player
     * It is just a cached value - not saved in DB
     *
     * @param array $args
     * @return mixed
     */
    public function command($args)
    {
        $players = PlayerModel::all();
        $players->each(function($player) {

            $cc = PlayerCharacterModel::where('player_id', $player->id)->count();
            $player->cc = $cc;
            $this->ci->cache->savePlayer($player);
            echo ("{$player->id} has {$player->cc} characters\n");
        });
    }
}
