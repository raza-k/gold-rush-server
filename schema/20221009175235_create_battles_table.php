<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateBattlesTable extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('battles', ['engine' => 'innodb']);
        $table
            ->addColumn('attacker_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('defender_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('status', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('result', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('created_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('updated_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('ends_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('reward_gems', 'integer', ['signed' => false, 'null' => false, 'default' => 0])
            ->addColumn('reward_gold', 'integer', ['signed' => false, 'null' => false, 'default' => 0])
            ->addColumn('reward_trophies', 'integer', ['signed' => false, 'null' => false, 'default' => 0])
            ->addForeignKey('attacker_id', 'player_characters', ['id'])
            ->addForeignKey('defender_id', 'player_characters', ['id'])
            ->create();
    }

    public function down()
    {
        $this->table('battles')
            ->drop()
            ->save();
    }
}
