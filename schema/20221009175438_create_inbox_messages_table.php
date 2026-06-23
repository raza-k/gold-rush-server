<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateInboxMessagesTable extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('inbox_messages', ['engine' => 'innodb']);
        $table
            ->addColumn('player_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('character_id', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('type', 'integer', ['signed' => false, 'null' => false, 'default' => \GoldRush\Models\InboxMessageModel::MESSAGE_TYPE_NORMAL])
            ->addColumn('subject', 'string', ['limit' => 128, 'null' => false])
            ->addColumn('content', 'string', ['limit' => 1024])
            ->addColumn('action', 'string', ['limit' => 128, 'null' => false])
            ->addColumn('read', 'boolean', ['null' => false, 'default' => 0])
            ->addColumn('expires', 'integer', ['signed' => false])
            ->addColumn('created_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('updated_at', 'integer', ['signed' => false, 'null' => false])
            ->addForeignKey('player_id', 'players', ['id'])
            ->addForeignKey('character_id', 'player_characters', ['id'])
            ->create();
    }

    public function down()
    {
        $this->table('inbox_messages')
            ->drop()
            ->save();
    }
}
