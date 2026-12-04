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
 * order_detail_tax -> order_tax_detail. Pulled out of plain SQL because
 * `service_product_order_detail` doesn't exist yet for a source database still on 1.6.1: that
 * table is only created by hotelreservationsystem's own upgrade-1.7.0.php (a RENAME TABLE from
 * htl_room_type_service_product_order_detail), which runs during upgradeModules - a task that
 * only happens *after* this core upgradeDb step. A real 1.7.0-sourced system never hit this,
 * because that rename happened years earlier in its own history, long before it ever reached
 * 1.8.0. Check for the table instead of assuming it, and fall back to a query that doesn't
 * reference it at all when it's not there yet - a 1.6.1-sourced order never had Service
 * Products in the first place, so 0 is the correct value either way.
 */
function migrate_order_detail_tax_180()
{
    if (!Db::getInstance()->getValue(
        'SELECT COUNT(*) FROM `'._DB_PREFIX_.'order_detail_tax`'
    )) {
        return true;
    }

    $hasServiceProductOrderDetail = (bool) Db::getInstance()->getValue(
        'SELECT COUNT(*) FROM `information_schema`.`TABLES`
        WHERE `TABLE_SCHEMA` = DATABASE()
        AND `TABLE_NAME` = \''._DB_PREFIX_.'service_product_order_detail\''
    );

    $spodSelect = $hasServiceProductOrderDetail ? 'COALESCE(spod.`id_service_product_order_detail`, 0)' : '0';
    $spodJoin = $hasServiceProductOrderDetail
        ? 'LEFT JOIN `'._DB_PREFIX_.'service_product_order_detail` spod ON spod.`id_order_detail` = od.`id_order_detail`'
        : '';

    Db::getInstance()->execute(
        'INSERT IGNORE INTO `'._DB_PREFIX_.'order_tax_detail`
            (`id_order`, `id_order_detail`, `id_htl_booking`, `id_service_product_order_detail`, `id_tax`, `unit_amount`, `total_amount`, `date_add`)
        SELECT
            o.`id_order`, odt.`id_order_detail`,
            COALESCE(hbd.`id`, 0), '.$spodSelect.',
            odt.`id_tax`, odt.`unit_amount`, odt.`total_amount`, o.`date_add`
        FROM `'._DB_PREFIX_.'order_detail_tax` odt
        INNER JOIN `'._DB_PREFIX_.'order_detail` od ON od.`id_order_detail` = odt.`id_order_detail`
        INNER JOIN `'._DB_PREFIX_.'orders` o ON o.`id_order` = od.`id_order`
        LEFT JOIN `'._DB_PREFIX_.'htl_booking_detail` hbd ON hbd.`id_order_detail` = od.`id_order_detail`
        '.$spodJoin
    );

    return true;
}
