<?php namespace Whats360\OrderAlerts\Updates;

use October\Rain\Database\Updates\Migration;
use October\Rain\Database\Schema\Blueprint;
use Schema;

/**
 * The message log keeps recipient numbers and message text, so it is pruned
 * by age (Settings → Delivery → Keep log rows for). This index makes that
 * delete cheap.
 */
class AddLogRetentionIndex extends Migration
{
    const TABLE_NAME = 'whats360_order_alerts_messages';

    public function up()
    {
        if (!Schema::hasTable(self::TABLE_NAME)) {
            return;
        }

        // October runs a migration once, and this guard keeps a re-run on an
        // install that already has the index from failing.
        try {
            Schema::table(self::TABLE_NAME, function (Blueprint $obTable) {
                $obTable->index('created_at');
            });
        }
        catch (\Throwable $obException) {
            // The index is already there.
        }
    }

    public function down()
    {
        if (!Schema::hasTable(self::TABLE_NAME)) {
            return;
        }

        Schema::table(self::TABLE_NAME, function (Blueprint $obTable) {
            $obTable->dropIndex(['created_at']);
        });
    }
}
