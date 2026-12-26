<?php namespace Whats360\OrderAlerts;

use Backend;
use Lang;
use System\Classes\PluginBase;
use System\Classes\PluginManager;
use Whats360\OrderAlerts\Classes\Adapters\Mall;
use Whats360\OrderAlerts\Classes\Adapters\Shopaholic;
use Whats360\OrderAlerts\Console\PruneLog;
use Whats360\OrderAlerts\Console\SendQueue;
use Whats360\OrderAlerts\Models\Settings;

/**
 * Whats360 Order Alerts sends a WhatsApp message to the store when an order is
 * created or its status changes.
 *
 * One plugin, one install. The store adapters live in this plugin too, and each
 * one only switches itself on when its store plugin is installed: the plugin
 * installs and boots on a plain October site, with or without Shopaholic,
 * OFFLINE Mall or RainLab.User.
 */
class Plugin extends PluginBase
{
    public function pluginDetails()
    {
        return [
            'name'        => Lang::get('whats360.orderalerts::lang.plugin.name'),
            'description' => Lang::get('whats360.orderalerts::lang.plugin.description'),
            'author'      => 'Whats360',
            'icon'        => 'icon-comments',
            'homepage'    => 'https://whats360.live',
        ];
    }

    public function register()
    {
        $this->registerConsoleCommand('whats360.alerts.send', SendQueue::class);
        $this->registerConsoleCommand('whats360.alerts.prune', PruneLog::class);
    }

    public function boot()
    {
        // Nothing here needs a store plugin. Each adapter is switched on only
        // when the plugin it talks to is really installed.
        try {
            $obPluginManager = PluginManager::instance();

            if ($obPluginManager->exists('Lovata.OrdersShopaholic')) {
                Shopaholic::register();
            }

            if ($obPluginManager->exists('OFFLINE.Mall')) {
                Mall::register();
            }
        }
        catch (\Throwable $obException) {
            // A site that cannot answer this question still gets the settings,
            // the queue and the log; it just gets no adapter.
        }
    }

    public function registerPermissions()
    {
        return [
            'whats360.order_alerts.manage' => [
                'tab'   => 'Whats360',
                'label' => 'whats360.orderalerts::lang.permission.manage',
            ],
        ];
    }

    public function registerSettings()
    {
        return [
            'settings' => [
                'label'       => Lang::get('whats360.orderalerts::lang.plugin.name'),
                'description' => Lang::get('whats360.orderalerts::lang.plugin.description'),
                'category'    => 'Whats360',
                'icon'        => 'icon-comments',
                'class'       => Settings::class,
                'order'       => 500,
                'keywords'    => 'whatsapp whats360 order alert',
                'permissions' => ['whats360.order_alerts.manage'],
            ],
            'messages' => [
                'label'       => Lang::get('whats360.orderalerts::lang.log.title'),
                'description' => Lang::get('whats360.orderalerts::lang.log.description'),
                'category'    => 'Whats360',
                'icon'        => 'icon-list',
                'url'         => Backend::url('whats360/orderalerts/messages'),
                'order'       => 510,
                'permissions' => ['whats360.order_alerts.manage'],
            ],
            'recipients' => [
                'label'       => Lang::get('whats360.orderalerts::lang.recipients.title'),
                'description' => Lang::get('whats360.orderalerts::lang.recipients.description'),
                'category'    => 'Whats360',
                'icon'        => 'icon-user',
                'url'         => Backend::url('whats360/orderalerts/recipients'),
                'order'       => 520,
                'permissions' => ['whats360.order_alerts.manage'],
            ],
        ];
    }

    public function registerNavigation()
    {
        return [
            'whats360-orderalerts' => [
                'label' => 'Whats360',
                'url' => Backend::url('whats360/orderalerts/guide'),
                'icon' => 'icon-comments',
                'permissions' => ['whats360.order_alerts.manage'],
                'sideMenu' => [
                    'guide' => [
                        'label' => Lang::get('whats360.orderalerts::lang.guide.menu'),
                        'url' => Backend::url('whats360/orderalerts/guide'),
                        'icon' => 'icon-book',
                    ],
                    'messages' => [
                        'label' => Lang::get('whats360.orderalerts::lang.log.menu'),
                        'url' => Backend::url('whats360/orderalerts/messages'),
                        'icon' => 'icon-list',
                    ],
                    'recipients' => [
                        'label' => Lang::get('whats360.orderalerts::lang.recipients.menu'),
                        'url' => Backend::url('whats360/orderalerts/recipients'),
                        'icon' => 'icon-user',
                    ],
                ],
            ],
        ];
    }

    public function registerSchedule($schedule)
    {
        $schedule->command('whats360:alerts:send')->everyMinute()->withoutOverlapping();
        $schedule->command('whats360:alerts:prune')->dailyAt('03:10')->withoutOverlapping();
    }
}
