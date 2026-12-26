<?php namespace Whats360\OrderAlerts\Updates;

use October\Rain\Database\Updates\Migration;
use October\Rain\Database\Schema\Blueprint;
use Schema;

/**
 * The recipient numbers, in the plugin's own table.
 *
 * An earlier draft added a column to RainLab.User's users table. On a site
 * without RainLab.User that migration fails, so the column moved here: the
 * store's user id is kept as a plain key and no other plugin's table is
 * touched.
 */
class CreateRecipientsTable extends Migration
{
    const TABLE_NAME = 'whats360_order_alerts_recipients';

    public function up()
    {
        if (Schema::hasTable(self::TABLE_NAME)) {
            return;
        }

        Schema::create(self::TABLE_NAME, function (Blueprint $obTable) {
            $obTable->increments('id');
            $obTable->integer('user_id')->nullable()->unique();
            $obTable->string('phone', 64);
            $obTable->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists(self::TABLE_NAME);
    }
}
