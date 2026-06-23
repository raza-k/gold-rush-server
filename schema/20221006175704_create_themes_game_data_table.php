<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class CreateThemesGameDataTable extends AbstractMigration
{
    public function up()
    {
        $table = $this->table('game_data_themes', ['engine' => 'innodb']);
        $table
            ->addColumn('name', 'string', ['limit' => 16, 'null' => false])
            ->addColumn('playback', 'string', ['limit' => 128])
            ->addColumn('loading_bg', 'string', ['limit' => 128])
            ->addColumn('loading_fg', 'string', ['limit' => 128])
            ->addColumn('loading_marker', 'string', ['limit' => 128])
            ->addColumn('character_select_bg', 'string', ['limit' => 128])
            ->addColumn('character_select_card', 'string', ['limit' => 128])
            ->addColumn('help_icon', 'string', ['limit' => 128])
            ->addColumn('info_icon', 'string', ['limit' => 128])
            ->addColumn('shop_icon', 'string', ['limit' => 128])
            ->addColumn('inbox_icon', 'string', ['limit' => 128])
            ->addColumn('news_icon', 'string', ['limit' => 128])
            ->addColumn('account_icon', 'string', ['limit' => 128])
            ->addColumn('battle_icon', 'string', ['limit' => 128])
            ->addColumn('coin_icon', 'string', ['limit' => 128])
            ->addColumn('gem_icon', 'string', ['limit' => 128])
            ->addColumn('main_bg', 'string', ['limit' => 128])
            ->addColumn('card_lrg', 'string', ['limit' => 128])
            ->addColumn('card_sml', 'string', ['limit' => 128])
            ->addColumn('card_bg_lrg', 'string', ['limit' => 128])
            ->addColumn('card_bg_sml', 'string', ['limit' => 128])
            ->addColumn('faction_desc_box', 'string', ['limit' => 128])
            ->addColumn('character_icon', 'string', ['limit' => 128])
            ->addColumn('skill_place', 'string', ['limit' => 128])
            ->addColumn('created_at', 'integer', ['signed' => false, 'null' => false])
            ->addColumn('updated_at', 'integer', ['signed' => false, 'null' => false])
            ->create();
    }

    public function down()
    {
        $this->table('game_data_themes')
            ->drop()
            ->save();
    }
}
