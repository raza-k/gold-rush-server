<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreatePlayersTable extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('players', ['engine' => 'innodb']);
        $table
            ->addColumn('device_id', 'string', ['limit' => 64, 'null' => false])
            ->addColumn('email', 'string', ['limit' => 128])
            ->addColumn('email_token', 'string', ['limit' => 64])
            ->addColumn('push_token', 'string', ['limit' => 128])
            ->addColumn('name', 'string', ['limit' => 32, 'null' => false])
            ->addColumn('gems', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('spend', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('last_login', 'integer', ['signed' => false])
            ->addColumn('last_collected', 'integer', ['signed' => false])
            ->addColumn('cc', 'integer', ['signed' => false, 'null' => false, 'default' => 0])
            ->addColumn('user_agent', 'string', ['limit' => 128, 'null' => false])
            ->addColumn('created_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('updated_at', 'integer', ['signed' => false, 'null' => false])
            ->addIndex(['device_id'], ['unique' => true])
            ->addIndex(['email'], ['unique' => true])
            ->addIndex(['email_token'], ['unique' => true])
            ->addIndex(['push_token'], ['unique' => true])
            ->create();
    }

    public function down()
    {
        $this->table('players')
            ->drop()
            ->save();
    }
}
