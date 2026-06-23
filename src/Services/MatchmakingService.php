<?php

namespace GoldRush\Services;

use GoldRush\Models\PlayerCharacterModel;

class MatchmakingService extends BaseService
{
    public function findMatch($character)
    {
        $conditions = [
            ['player_id',  '!=', $character->player_id],
            ['protection', '<',  time()],
        ];

        for($i=1; $i<=10; $i++) {

            $target = PlayerCharacterModel::where([
                ['player_id',  '!=', $character->player_id],
                ['protection', '<',  time()],
                ['elo', '<', min(100, $character->elo + ($i*5))],
                ['elo', '>', max(1, $character->elo - ($i*5))]
            ])
            ->get()
            ->shuffle()
            ->first();
        }

        if($target) {
            try {
                $target->protection = time() + (60 * 30);
                $target->save();
            }
            catch(\Exception $e) {
                $this->ci->logger->error("FAILED TO PUT PROTECTION ON CHARACTER:{$target->id}");
            }
        }

        return $target;
    }

}
