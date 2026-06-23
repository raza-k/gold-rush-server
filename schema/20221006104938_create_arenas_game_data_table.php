<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateArenasGameDataTable extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('game_data_arenas', ['engine' => 'innodb']);
        $table->addColumn('name', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('trophies', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('reward', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('battle_cost', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('created_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('updated_at', 'integer', ['signed' => false, 'null' => false])
            ->create();
    }

    public function down()
    {
        $this->table('game_data_arenas')
            ->drop()
            ->save();
    }
}
