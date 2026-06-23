<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateArenaRecordsTable extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('arena_records', ['engine' => 'innodb']);
        $table
            ->addColumn('player_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('character_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('season_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('arena_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('arena_max_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('position', 'integer', ['signed' => false, 'null' => false, 'default' => 0])
            ->addColumn('trophies', 'integer', ['signed' => false, 'null' => false, 'default' => 0])
            ->addColumn('wins', 'integer', ['signed' => false, 'null' => false, 'default' => 0])
            ->addColumn('losses', 'integer', ['signed' => false, 'null' => false, 'default' => 0])
            ->addColumn('ties', 'integer', ['signed' => false, 'null' => false, 'default' => 0])
            ->addColumn('streak', 'integer', ['signed' => false, 'null' => false, 'default' => 0])
            ->addColumn('created_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('updated_at', 'integer', ['signed' => false, 'null' => false])
            ->addForeignKey('player_id', 'players', ['id'])
            ->addForeignKey('character_id', 'player_characters', ['id'])
            ->addForeignKey('season_id', 'game_data_seasons', ['id'])
            ->addForeignKey('arena_id', 'game_data_arenas', ['id'])
            ->addForeignKey('arena_max_id', 'game_data_arenas', ['id'])
            ->addIndex(['character_id'], ['unique' => true])
            ->create();
    }

    public function down()
    {
        $this->table('arena_records')
            ->drop()
            ->save();
    }
}
