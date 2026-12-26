<?php namespace Whats360\OrderAlerts\Controllers;

use App;
use BackendMenu;
use Backend\Classes\Controller;
use Lang;

/**
 * The in-plugin usage guide. It ships with the plugin so a store owner can read
 * what every setting does without leaving the backend.
 *
 * English is the default: the page title and the page itself come from the
 * plugin's language files, and the Arabic text is the translation of the same
 * page, shown when the backend language is Arabic.
 */
class Guide extends Controller
{
    public $requiredPermissions = ['whats360.order_alerts.manage'];

    public $pageTitle;

    public function __construct()
    {
        parent::__construct();

        $this->pageTitle = Lang::get('whats360.orderalerts::lang.guide.title');

        BackendMenu::setContext('Whats360.OrderAlerts', 'whats360-orderalerts', 'guide');
    }

    public function index()
    {
        $this->vars['partial'] = $this->partialForLocale();
    }

    /**
     * The guide partial for the backend language: English unless the backend is
     * running in Arabic.
     */
    protected function partialForLocale(): string
    {
        $sLocale = strtolower((string) App::getLocale());

        return strpos($sLocale, 'ar') === 0 ? 'ar' : 'en';
    }
}
