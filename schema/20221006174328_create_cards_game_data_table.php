<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateCardsGameDataTable extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('game_data_cards', ['engine' => 'innodb']);
        $table
            ->addColumn('faction_id', 'integer', ['signed' => false])
            ->addColumn('name', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('type', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('slot', 'integer', ['signed' => false])
            ->addColumn('attack', 'integer', ['signed' => false])
            ->addColumn('defense', 'integer', ['signed' => false])
            ->addColumn('health', 'integer', ['signed' => false])
            ->addColumn('image_full', 'string', ['limit' => 128])
            ->addColumn('image_half', 'string', ['limit' => 128])
            ->addColumn('image_small', 'string', ['limit' => 128])
            ->addColumn('description', 'string', ['limit' => 256])
            ->addColumn('created_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('updated_at', 'integer', ['signed' => false, 'null' => false])
            ->addForeignKey('faction_id', 'game_data_factions', ['id'])
            ->create();
    }

    public function down()
    {
        $this->table('game_data_cards')
            ->drop()
            ->save();
    }
}
