<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateFactionsGameDataTable extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('game_data_factions', ['engine' => 'innodb']);
        $table
            ->addColumn('enabled', 'boolean', ['null' => false, 'default' => 0])
            ->addColumn('name', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('description', 'string', ['limit' => 512, 'null' => false])
            ->addColumn('theme', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('boss_card_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('icon', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('cost_type', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('cost_amount', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('created_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('updated_at', 'integer', ['signed' => false, 'null' => false])
            ->create();
    }

    public function down()
    {
        $this->table('game_data_factions')
            ->drop()
            ->save();
    }
}
