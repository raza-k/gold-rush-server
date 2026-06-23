<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateBattleCardsTable extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('battle_cards', ['engine' => 'innodb']);
        $table
            ->addColumn('battle_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('character_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('card_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('faction_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('player_card_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('slot', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('tier_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('level', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('xp', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('wins', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('losses', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('health', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('health_max', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('attack', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('attack_max', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('defense', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('defense_max', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('timeout', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('effects', 'string', ['limit' => 512])
            ->addColumn('created_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('updated_at', 'integer', ['signed' => false, 'null' => false])
            ->addForeignKey('battle_id', 'battles', ['id'])
            ->addForeignKey('character_id', 'player_characters', ['id'])
            ->addForeignKey('card_id', 'game_data_cards', ['id'])
            ->addForeignKey('faction_id', 'game_data_factions', ['id'])
            ->addForeignKey('tier_id', 'game_data_tiers', ['id'])
            ->create();
    }

    public function down()
    {
        $this->table('battle_cards')
            ->drop()
            ->save();
    }
}
