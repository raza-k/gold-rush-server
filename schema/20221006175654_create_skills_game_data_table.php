<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateSkillsGameDataTable extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('game_data_skills', ['engine' => 'innodb']);
        $table
            ->addColumn('card_id', 'integer', ['signed' => false])
            ->addColumn('is_visible', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('applicable', 'string', ['limit' => 8, 'null' => false])
            ->addColumn('tier', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('name', 'string', ['limit' => 32, 'null' => false])
            ->addColumn('handler', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('timeout', 'integer', ['signed' => false])
            ->addColumn('image', 'string', ['limit' => 128, 'null' => false])
            ->addColumn('description', 'string', ['limit' => 256, 'null' => false])
            ->addColumn('created_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('updated_at', 'integer', ['signed' => false, 'null' => false])
            ->create();
    }

    public function down()
    {
        $this->table('game_data_skills')
            ->drop()
            ->save();
    }
}
