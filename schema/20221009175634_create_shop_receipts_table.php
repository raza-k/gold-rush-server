<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateShopReceiptsTable extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('shop_receipts', ['engine' => 'innodb']);
        $table
            ->addColumn('player_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('character_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('bundle_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('receipt', 'string', ['limit' => 128, 'null' => false])
            ->addColumn('created_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('updated_at', 'integer', ['signed' => false, 'null' => false])
            ->addForeignKey('player_id', 'players', ['id'])
            ->addForeignKey('character_id', 'player_characters', ['id'])
            ->create();
    }

    public function down()
    {
        $this->table('shop_receipts')
            ->drop()
            ->save();
    }
}
