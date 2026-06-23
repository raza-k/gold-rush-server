<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateTiersGameDataTable extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('game_data_tiers', ['engine' => 'innodb']);
        $table
            ->addColumn('name', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('xp_min', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('xp_max', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('xp_per_win', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('levels', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('image', 'string', ['limit' => 128])
            ->addColumn('created_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('updated_at', 'integer', ['signed' => false, 'null' => false])
            ->create();
    }

    public function down()
    {
        $this->table('game_data_tiers')
            ->drop()
            ->save();
    }
}
