<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreatePlayerCharactersTable extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('player_characters', ['engine' => 'innodb']);
        $table
            ->addColumn('player_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('active', 'boolean', ['null' => false, 'default' => 0])
            ->addColumn('gold', 'integer', ['signed' => false, 'null' => false, 'default' => 0])
            ->addColumn('faction_id', 'integer', ['signed' => false, 'null' => false, 'default' => 0])
            ->addColumn('protection', 'integer', ['signed' => false, 'null' => false, 'default' => 0])
            ->addColumn('elo', 'integer', ['signed' => false, 'null' => false, 'default' => 50])
            ->addColumn('created_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('updated_at', 'integer', ['signed' => false, 'null' => false])
            ->addForeignKey('player_id', 'players', ['id'])
            ->addForeignKey('faction_id', 'game_data_factions', ['id'])
            ->create();
    }

    public function down()
    {
        $this->table('player_characters')
            ->drop()
            ->save();
    }
}
