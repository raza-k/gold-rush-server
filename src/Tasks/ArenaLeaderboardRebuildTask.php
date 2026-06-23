<?php

namespace GoldRush\Tasks;

use GoldRush\Models\ArenaRecordModel;

class ArenaLeaderboardRebuildTask extends BaseTask {

    /**
     * Rebuild the arena leaderboard from database
     *
     * @param array $args
     */
    public function command($args)
    {
        $records = ArenaRecordModel::where([
            ['updated_at', '>=', strtotime('01 ' . date('F'))],
            ['arena_id', '>', 1]
        ])->get();

        echo "GOT: " . $records->count() . " ARENA RECORDS\n";

        $records->each(function($record) {
            echo ("PROCESSING ID:{$record->id} FOR CHARACTER:{$record->character_id} WITH ARENA:{$record->arena_id} TROPHIES:{$record->trophies}\n");
            $this->ci->arena->addToLeaderboard($record);
        });
    }
}
