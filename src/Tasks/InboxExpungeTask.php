<?php

namespace GoldRush\Tasks;

use GoldRush\Models\InboxMessageModel;

class InboxExpungeTask extends BaseTask
{
    /**
     * Expire Inbox Task command
     *
     * @param array $args
     * @return mixed
     */
    public function command($args)
    {
        $dryRun = (count($args) > 0 && $args[0] == '--dry-run');

        $msgs = InboxMessageModel::whereNotNull('expires')
            ->where('expires', '>', 0)
            ->where('expires', '<', time() - (86400 * 7))
            ->orderBy('created_at');

        $total = $msgs->count();

        $index = 1;
        $msgs->each(function ($msg) use ($dryRun, &$index, $total)
        {
            echo "DELETING {$index}/{$total} MSG WITH ID:{$msg->id}" .
                 " CREATED: " . date(DATE_RFC822, $msg->created_at) .
                 " EXPIRED: " . date(DATE_RFC822, $msg->expires) .
                 PHP_EOL;

            if(!$dryRun) {
                $msg->delete();
            }

            $index++;
        });

        // Return will be displayed as output
        return;
    }
}
