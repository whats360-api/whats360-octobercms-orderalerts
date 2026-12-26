<?php namespace Whats360\OrderAlerts\Models;

use Model;

/**
 * One recipient phone number per store account.
 *
 * The plugin keeps these in its own table keyed by the store's user id, so it
 * never writes to another plugin's table: a site without RainLab.User installs
 * exactly like a site with it.
 */
class Recipient extends Model
{
    public $table = 'whats360_order_alerts_recipients';

    public $guarded = ['id'];

    public $rules = [
        'user_id' => 'nullable|integer|min:1',
        'phone'   => 'required|max:64',
    ];
}
