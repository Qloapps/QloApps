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

/**
 * Mirrors install-dev/data/xml/business_source.xml and source.xml, which only run through
 * the fresh installer — an existing install never gets this baseline data otherwise.
 */
function seed_business_sources_180()
{
    $businessSources = array(
        1 => array('code' => 'DIRECT', 'position' => 0, 'unremovable' => 1, 'name' => 'Direct'),
        2 => array('code' => 'OTA', 'position' => 1, 'unremovable' => 1, 'name' => 'OTA'),
        3 => array('code' => 'CORPORATE', 'position' => 2, 'unremovable' => 1, 'name' => 'Corporate'),
        4 => array('code' => 'TRAVEL_AGENT', 'position' => 3, 'unremovable' => 1, 'name' => 'Travel Agent'),
        5 => array('code' => 'GROUP', 'position' => 4, 'unremovable' => 1, 'name' => 'Group'),
        6 => array('code' => 'API', 'position' => 5, 'unremovable' => 1, 'name' => 'API'),
    );

    $sources = array(
        1 => array('id_business_source' => 1, 'code' => 'DIRECT_WEBSITE', 'position' => 0, 'unremovable' => 1, 'name' => 'Direct Website'),
        2 => array('id_business_source' => 1, 'code' => 'WALKIN', 'position' => 1, 'unremovable' => 1, 'name' => 'Walk-in'),
        3 => array('id_business_source' => 1, 'code' => 'PHONE', 'position' => 2, 'unremovable' => 0, 'name' => 'Phone'),
        4 => array('id_business_source' => 1, 'code' => 'EMAIL', 'position' => 3, 'unremovable' => 0, 'name' => 'Email'),
        5 => array('id_business_source' => 1, 'code' => 'SOCIAL_MEDIA', 'position' => 4, 'unremovable' => 0, 'name' => 'Social Media'),
        6 => array('id_business_source' => 1, 'code' => 'WHATSAPP', 'position' => 5, 'unremovable' => 0, 'name' => 'WhatsApp'),
        7 => array('id_business_source' => 2, 'code' => 'BOOKING_COM', 'position' => 0, 'unremovable' => 0, 'name' => 'Booking.com'),
        8 => array('id_business_source' => 2, 'code' => 'EXPEDIA', 'position' => 1, 'unremovable' => 0, 'name' => 'Expedia'),
        9 => array('id_business_source' => 2, 'code' => 'GOMMT', 'position' => 2, 'unremovable' => 0, 'name' => 'GoMMT'),
        10 => array('id_business_source' => 2, 'code' => 'AGODA', 'position' => 3, 'unremovable' => 0, 'name' => 'Agoda'),
        11 => array('id_business_source' => 2, 'code' => 'AIRBNB', 'position' => 4, 'unremovable' => 0, 'name' => 'Airbnb'),
        12 => array('id_business_source' => 2, 'code' => 'TRIP_COM', 'position' => 5, 'unremovable' => 0, 'name' => 'Trip.com'),
        13 => array('id_business_source' => 2, 'code' => 'BAKUUN', 'position' => 6, 'unremovable' => 0, 'name' => 'Bakuun'),
        14 => array('id_business_source' => 2, 'code' => 'DESPEGAR', 'position' => 7, 'unremovable' => 0, 'name' => 'Despegar'),
        15 => array('id_business_source' => 2, 'code' => 'YATRA', 'position' => 8, 'unremovable' => 0, 'name' => 'Yatra'),
        16 => array('id_business_source' => 2, 'code' => 'HOSTELWORLD', 'position' => 9, 'unremovable' => 0, 'name' => 'Hostelworld'),
        17 => array('id_business_source' => 2, 'code' => 'HYPERGUEST', 'position' => 10, 'unremovable' => 0, 'name' => 'HyperGuest'),
        18 => array('id_business_source' => 6, 'code' => 'API_ORDER', 'position' => 0, 'unremovable' => 1, 'name' => 'Api Order'),
    );

    $languages = Language::getLanguages(true);

    foreach ($businessSources as $id => $row) {
        $exists = Db::getInstance()->getValue(
            'SELECT id_business_source FROM `'._DB_PREFIX_.'business_source` WHERE code = \''.pSQL($row['code']).'\''
        );
        if ($exists) {
            continue;
        }

        Db::getInstance()->execute(
            'INSERT INTO `'._DB_PREFIX_.'business_source`
                (id_business_source, code, position, unremovable, active, deleted, date_add, date_upd)
            VALUES
                ('.(int) $id.', \''.pSQL($row['code']).'\', '.(int) $row['position'].', '.(int) $row['unremovable'].', 1, 0, NOW(), NOW())'
        );

        foreach ($languages as $lang) {
            Db::getInstance()->execute(
                'INSERT INTO `'._DB_PREFIX_.'business_source_lang` (id_business_source, id_lang, name)
                VALUES ('.(int) $id.', '.(int) $lang['id_lang'].', \''.pSQL($row['name']).'\')'
            );
        }
    }

    foreach ($sources as $id => $row) {
        $exists = Db::getInstance()->getValue(
            'SELECT id_source FROM `'._DB_PREFIX_.'source` WHERE code = \''.pSQL($row['code']).'\''
        );
        if ($exists) {
            continue;
        }

        Db::getInstance()->execute(
            'INSERT INTO `'._DB_PREFIX_.'source`
                (id_source, id_business_source, code, position, unremovable, active, deleted, date_add, date_upd)
            VALUES
                ('.(int) $id.', '.(int) $row['id_business_source'].', \''.pSQL($row['code']).'\', '.(int) $row['position'].', '.(int) $row['unremovable'].', 1, 0, NOW(), NOW())'
        );

        foreach ($languages as $lang) {
            Db::getInstance()->execute(
                'INSERT INTO `'._DB_PREFIX_.'source_lang` (id_source, id_lang, name)
                VALUES ('.(int) $id.', '.(int) $lang['id_lang'].', \''.pSQL($row['name']).'\')'
            );
        }
    }

    return true;
}
