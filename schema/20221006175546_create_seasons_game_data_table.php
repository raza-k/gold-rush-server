<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateSeasonsGameDataTable extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('game_data_seasons', ['engine' => 'innodb']);
        $table
            ->addColumn('name', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('created_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('updated_at', 'integer', ['signed' => false, 'null' => false])
            ->create();
    }

    public function down()
    {
        $this->table('game_data_seasons')
            ->drop()
            ->save();
    }
}
