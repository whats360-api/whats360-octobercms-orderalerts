<?php namespace Whats360\OrderAlerts\Controllers;

use Backend\Classes\Controller;
use BackendMenu;
use Whats360\OrderAlerts\Models\Recipient;

/**
 * The recipient numbers. One row per store account, kept in the plugin's own
 * table, so no other plugin's table is touched.
 */
class Recipients extends Controller
{
    public $implement = [
        'Backend.Behaviors.ListController',
        'Backend.Behaviors.FormController',
    ];

    public $listConfig = 'config_list.yaml';

    public $formConfig = 'config_form.yaml';

    public $requiredPermissions = ['whats360.order_alerts.manage'];

    public function __construct()
    {
        parent::__construct();

        BackendMenu::setContext('Whats360.OrderAlerts', 'whats360-orderalerts', 'recipients');
    }

    public function create()
    {
        $this->pageTitle = trans('whats360.orderalerts::lang.recipients.create');
    }

    public function update($recordId = null, $context = null)
    {
        $this->pageTitle = trans('whats360.orderalerts::lang.recipients.update');

        return parent::update($recordId, $context);
    }
}
