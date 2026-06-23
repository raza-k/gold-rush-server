<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateConfigsGameDataTable extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('game_data_configs', ['engine' => 'innodb']);
        $table
            ->addColumn('key', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('value', 'string', ['limit' => 1024, 'null' => false])
            ->addColumn('created_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('updated_at', 'integer', ['signed' => false, 'null' => false])
            ->create();
    }

    public function down()
    {
        $this->table('game_data_configs')
            ->drop()
            ->save();
    }
}
