<?php namespace Whats360\OrderAlerts\Console;

use Illuminate\Console\Command;
use Whats360\OrderAlerts\Classes\Queue;

/**
 * Deletes the log rows older than the retention setting. The scheduler runs it
 * once a day; it can also be run by hand.
 */
class PruneLog extends Command
{
    protected $signature = 'whats360:alerts:prune {--days= : Override the retention setting for this run}';

    protected $description = 'Delete Whats360 order alert log rows older than the retention setting.';

    public function handle()
    {
        $iDays = $this->option('days');
        $iDeleted = Queue::prune($iDays === null ? null : (int) $iDays);

        $this->info(sprintf('Deleted %d old log rows.', $iDeleted));

        return 0;
    }
}
