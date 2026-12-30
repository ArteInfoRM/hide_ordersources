<?php
/**
 *  2009-2025 Tecnoacquisti.com
 *
 *  For support feel free to contact us on our website at http://www.tecnoacquisti.com
 *
 *  @author    Arte e Informatica <helpdesk@tecnoacquisti.com>
 *  @copyright 2009-2025 Arte e Informatica
 *  @license   MIT
 *  @version   1.0.3
 */
if (!defined('_PS_VERSION_')) {
    exit;
}

class Hide_ordersources extends Module
{
    protected $config_form = false;

    public function __construct()
    {
        $this->name = 'hide_ordersources';
        $this->tab = 'administration';
        $this->version = '1.0.0';
        $this->author = 'Tecnoacquisti.com';
        $this->need_instance = 0;

        /**
         * Set $this->bootstrap to true if your module is compliant with bootstrap (PrestaShop 1.6)
         */
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Hide Order Sources');
        $this->description = $this->l('Hides the order sources on the order page, allowing them to be viewed only by clicking a button. This makes the product page more tidy.');

        $this->ps_versions_compliancy = ['min' => '1.7', 'max' => _PS_VERSION_];
    }

    /**
     * Don't forget to create update methods if needed:
     * http://doc.prestashop.com/display/PS16/Enabling+the+Auto-Update
     */
    public function install()
    {
        return parent::install() &&
            $this->registerHook('displayAdminOrderSideBottom') &&
            $this->registerHook('displayBackOfficeHeader');
    }

    public function uninstall()
    {
        return parent::uninstall();
    }

    /**
     * Load the configuration form
     */
    public function getContent()
    {

        $output = $this->context->smarty->fetch($this->local_path.'views/templates/admin/configure.tpl');

        return $output;
    }


    /**
     * Add the CSS & JavaScript files you want to be loaded in the BO.
     */
    public function hookDisplayAdminOrderSideBottom()
    {
        return $this->display(__FILE__, 'views/templates/hook/displayOrderLeft.tpl');
    }

    public function hookDisplayBackOfficeHeader()
    {
        // Check if the current controller is 'AdminOrders'
        if ($this->context->controller->controller_name == 'AdminOrders') {
            $this->context->controller->addCSS($this->_path . 'views/css/hideOrder.css', 'all');
        }
    }

    /**
     * Add the CSS & JavaScript files you want to be added on the FO.
     */
}
