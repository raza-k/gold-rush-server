<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreatePlayerCardsTable extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('player_cards', ['engine' => 'innodb']);
        $table
            ->addColumn('player_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('character_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('card_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('tier_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('level', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('xp', 'integer', ['signed' => false, 'null' => false, 'default' => 0])
            ->addColumn('wins', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('losses', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('created_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('updated_at', 'integer', ['signed' => false, 'null' => false])
            ->addForeignKey('player_id', 'players', ['id'])
            ->addForeignKey('character_id', 'player_characters', ['id'])
            ->addForeignKey('card_id', 'game_data_cards', ['id'])
            ->addForeignKey('tier_id', 'game_data_tiers', ['id'])
            ->create();
    }

    public function down()
    {
        $this->table('player_cards')
            ->drop()
            ->save();
    }
}
