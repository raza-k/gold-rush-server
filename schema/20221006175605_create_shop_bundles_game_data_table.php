<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateShopBundlesGameDataTable extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('game_data_shop_bundles', ['engine' => 'innodb']);
        $table
            ->addColumn('priority', 'smallinteger', ['signed' => false, 'null' => false])
            ->addColumn('enabled', 'smallinteger', ['signed' => false, 'null' => false])
            ->addColumn('title', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('label', 'string', ['limit' => 64])
            ->addColumn('key', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('type', 'string', ['limit' => 8, 'null' => false])
            ->addColumn('cost', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('reward_gold', 'integer', ['signed' => false, 'null' => false, 'default' => 0])
            ->addColumn('reward_gems', 'integer', ['signed' => false, 'null' => false, 'default' => 0])
            ->addColumn('limit', 'integer', ['signed' => false])
            ->addColumn('image', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('expires', 'integer', ['signed' => false])
            ->addColumn('start_date', 'integer', ['signed' => false])
            ->addColumn('end_date', 'integer', ['signed' => false])
            ->addColumn('created_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('updated_at', 'integer', ['signed' => false, 'null' => false])
            ->create();
    }

    public function down()
    {
        $this->table('game_data_shop_bundles')
            ->drop()
            ->save();
    }
}
