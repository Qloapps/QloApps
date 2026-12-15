<?php
/**
* NOTICE OF LICENSE
*
* This source file is subject to the Open Software License version 3.0
* that is bundled with this package in the file LICENSE.md
* It is also available through the world-wide-web at this URL:
* https://opensource.org/license/osl-3-0-php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to support@qloapps.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade this module to a newer
* versions in the future. If you wish to customize this module for your needs
* please refer to https://store.webkul.com/customisation-guidelines for more information.
*
* @author Webkul IN
* @copyright Since 2010 Webkul
* @license https://opensource.org/license/osl-3-0-php Open Software License version 3.0
*/

if (!defined('_PS_VERSION_')) {
    exit;
}

function upgrade_module_7_0_1($module)
{
    $objUpgrade = new UpgradeQloCMConnector701($module);

    return $objUpgrade->splitChannelManagerTab();
}

class UpgradeQloCMConnector701
{
    public function __construct($module)
    {
        $this->module = $module;
    }

    /**
     * Pre-7.0.1 installs have a single top-level "Channel Manager" tab
     * (QloCMConnector::CM_BOOKING_LIST_TAB_CLASS). From 7.0.1 this becomes a parent menu entry
     * with two children: the existing Booking tab (reparented, relabeled) and a new
     * Configuration tab - no behavior change to the Booking controller itself, so this
     * reparents the existing tab in place instead of deleting/recreating it (which would lose
     * any custom per-profile permissions already granted on it).
     */
    public function splitChannelManagerTab()
    {
        if (!Tab::getIdFromClassName(QloCMConnector::CM_PARENT_TAB_CLASS)) {
            $this->module->installTab(QloCMConnector::CM_PARENT_TAB_CLASS, 'Channel Manager');
        }

        $idParent = (int) Tab::getIdFromClassName(QloCMConnector::CM_PARENT_TAB_CLASS);

        $idBookingTab = (int) Tab::getIdFromClassName(QloCMConnector::CM_BOOKING_LIST_TAB_CLASS);
        if ($idBookingTab && $idParent) {
            $bookingTab = new Tab($idBookingTab);
            if (Validate::isLoadedObject($bookingTab) && (int) $bookingTab->id_parent !== $idParent) {
                $bookingTab->id_parent = $idParent;
                foreach (Language::getLanguages(true) as $lang) {
                    $bookingTab->name[$lang['id_lang']] = 'Bookings';
                }
                $bookingTab->save();
            }
        }

        if (!Tab::getIdFromClassName(QloCMConnector::CM_CONFIGURATION_TAB_CLASS)) {
            $this->module->installTab(QloCMConnector::CM_CONFIGURATION_TAB_CLASS, 'Configuration', QloCMConnector::CM_PARENT_TAB_CLASS);
        }

        return true;
    }
}
