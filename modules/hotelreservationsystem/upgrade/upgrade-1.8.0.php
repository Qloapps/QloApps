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

function upgrade_module_1_8_0($module)
{
    $objUpgrade = new UpgradeHotelreservationSystem180($module);

    return $objUpgrade->initUpgrade();
}

class UpgradeHotelreservationSystem180
{
    private $module;

    /**
     * @var array<int,int> Maps a duplicate legacy htl_features.id to the surviving id it was
     * merged into - computed once in migrateFeaturesToAmenities() and reused by
     * migrateBranchFeaturesToBranchAmenities() so branch associations follow the merge.
     */
    private $featureIdRemap = array();

    public function __construct($module)
    {
        $this->module = $module;
    }

    public function initUpgrade()
    {
        return $this->updateTables()
            && $this->addFeatureDisplayColumns()
            && $this->seedBookingStatuses()
            && $this->seedPropertyTypes()
            && $this->backfillHotelPropertyType()
            && $this->installPropertyTypesTab()
            && $this->installRemainingTabs()
            && $this->registerMissingDashguestcycleHook()
            && $this->migrateFeaturesToAmenities()
            && $this->migrateBranchFeaturesToBranchAmenities()
            && $this->dropMigratedFeatureTables()
            && $this->migrateTemporaryInactiveRooms()
            && $this->backfillBookingStatusHistory()
            && $this->dropObsoleteColumns()
            && $this->addHeaderImageSettingsLink()
            && $this->dropDeadDemandTables()
            && $this->removeDeadAdditionalFacilitiesSettingsLink()
            && $this->addRoomTypeFeatureDisplayDefaults()
            && $this->addHeaderAndMiscConfigDefaults()
            && $this->backfillRoomTypeSellingObject()
            && $this->seedDefaultHeaderImage();
    }

    public function updateTables()
    {
        if ($sql = $this->getModuleSql()) {
            foreach ($sql as $query) {
                if ($query && !Db::getInstance()->execute(trim($query))) {
                    return false;
                }
            }
        }

        return true;
    }

    public function getModuleSql()
    {
        return array(
            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."htl_image_category` (
                `id_htl_image_category` int(10) unsigned NOT NULL AUTO_INCREMENT,
                `date_add` datetime NOT NULL,
                `date_upd` datetime NOT NULL,
                PRIMARY KEY (`id_htl_image_category`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;",

            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."htl_image_category_lang` (
                `id_htl_image_category` int(10) unsigned NOT NULL,
                `id_lang` int(10) unsigned NOT NULL,
                `name` varchar(128) NOT NULL,
                PRIMARY KEY (`id_htl_image_category`, `id_lang`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8;",

            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."htl_amenity` (
                `id_amenity` int(10) unsigned NOT NULL AUTO_INCREMENT,
                `id_parent` int(10) unsigned NOT NULL,
                `position` int(10) unsigned NOT NULL,
                `active` int(2) NOT NULL DEFAULT '0',
                `logo_type` varchar(10) NOT NULL DEFAULT 'icon',
                `logo` varchar(255) NOT NULL DEFAULT '',
                `date_add` datetime NOT NULL,
                `date_upd` datetime NOT NULL,
                PRIMARY KEY (`id_amenity`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;",

            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."htl_amenity_lang` (
                `id_amenity` int(10) unsigned NOT NULL,
                `id_lang` int(10) unsigned NOT NULL,
                `name` varchar(255) NOT NULL,
                PRIMARY KEY (`id_amenity`, `id_lang`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8;",

            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."htl_branch_amenity` (
                `id_branch_amenity` int(10) unsigned NOT NULL AUTO_INCREMENT,
                `id_hotel` int(10) unsigned NOT NULL,
                `amenity_id` int(10) unsigned NOT NULL,
                `is_featured` tinyint(1) NOT NULL DEFAULT '0',
                `date_add` datetime NOT NULL,
                `date_upd` datetime NOT NULL,
                PRIMARY KEY (`id_branch_amenity`),
                UNIQUE KEY `uniq_hotel_amenity` (`id_hotel`, `amenity_id`),
                CONSTRAINT `fk_htl_branch_amenity_amenity` FOREIGN KEY (`amenity_id`)
                    REFERENCES `"._DB_PREFIX_."htl_amenity` (`id_amenity`) ON DELETE CASCADE
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;",

            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."htl_room_type_amenity` (
                `id_room_type_amenity` int(10) unsigned NOT NULL AUTO_INCREMENT,
                `id_product` int(10) unsigned NOT NULL,
                `amenity_id` int(10) unsigned NOT NULL,
                `is_featured` tinyint(1) NOT NULL DEFAULT '0',
                `date_add` datetime NOT NULL,
                `date_upd` datetime NOT NULL,
                PRIMARY KEY (`id_room_type_amenity`),
                KEY `id_product` (`id_product`),
                CONSTRAINT `fk_htl_room_type_amenity_amenity` FOREIGN KEY (`amenity_id`)
                    REFERENCES `"._DB_PREFIX_."htl_amenity` (`id_amenity`) ON DELETE CASCADE
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;",

            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."htl_property_type` (
                `id_htl_property_type` int(10) unsigned NOT NULL AUTO_INCREMENT,
                `active` tinyint(1) unsigned NOT NULL DEFAULT '1',
                `date_add` datetime NOT NULL,
                `date_upd` datetime NOT NULL,
                PRIMARY KEY (`id_htl_property_type`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;",

            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."htl_property_type_lang` (
                `id_htl_property_type` int(10) unsigned NOT NULL,
                `id_lang` int(10) unsigned NOT NULL,
                `name` varchar(255) NOT NULL,
                `plural_name` varchar(255) NOT NULL,
                PRIMARY KEY (`id_htl_property_type`, `id_lang`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8;",

            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."htl_booking_status` (
                `id_booking_status` int(11) NOT NULL AUTO_INCREMENT,
                `color` varchar(32) NOT NULL,
                `is_terminal` tinyint(1) NOT NULL DEFAULT '0',
                PRIMARY KEY (`id_booking_status`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;",

            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."htl_booking_status_lang` (
                `id_booking_status` int(11) NOT NULL,
                `id_lang` int(11) NOT NULL,
                `name` varchar(64) NOT NULL,
                PRIMARY KEY (`id_booking_status`, `id_lang`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8;",

            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."htl_booking_status_history` (
                `id_booking_status_history` int(11) NOT NULL AUTO_INCREMENT,
                `id_htl_booking` int(11) NOT NULL,
                `id_status_from` int(11) DEFAULT NULL,
                `id_status_to` int(11) NOT NULL,
                `id_employee` int(11) DEFAULT NULL,
                `id_customer` int(11) DEFAULT NULL,
                `remark` text,
                `date_add` datetime NOT NULL,
                PRIMARY KEY (`id_booking_status_history`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;",

            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."htl_connected_room` (
                `id_connected_room` int(11) NOT NULL AUTO_INCREMENT,
                `id_room` int(11) NOT NULL,
                `id_room_connected` int(11) NOT NULL,
                `date_add` datetime NOT NULL,
                `date_upd` datetime NOT NULL,
                PRIMARY KEY (`id_connected_room`),
                UNIQUE KEY `uniq_room_connection` (`id_room`, `id_room_connected`),
                KEY `idx_id_room` (`id_room`),
                KEY `idx_id_room_connected` (`id_room_connected`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;",

            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."htl_header_image` (
                `id_header_image` INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
                `name` VARCHAR(512) NOT NULL,
                `description_color` VARCHAR(7) NOT NULL DEFAULT '#ffffff',
                `description_font_size` TINYINT(3) UNSIGNED NOT NULL DEFAULT '16',
                `description_font_weight` VARCHAR(10) NOT NULL DEFAULT '400',
                `position` INT(10) UNSIGNED NOT NULL DEFAULT '0',
                `active` TINYINT(1) UNSIGNED NOT NULL DEFAULT '1',
                `date_add` DATETIME NOT NULL,
                `date_upd` DATETIME NOT NULL,
                PRIMARY KEY (`id_header_image`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8 AUTO_INCREMENT=1;",

            "CREATE TABLE IF NOT EXISTS `"._DB_PREFIX_."htl_header_image_lang` (
                `id_header_image` INT(10) UNSIGNED NOT NULL,
                `id_lang` INT(11) NOT NULL,
                `title` VARCHAR(512) NOT NULL DEFAULT '',
                `description` VARCHAR(512) NOT NULL DEFAULT '',
                PRIMARY KEY (`id_header_image`, `id_lang`)
            ) ENGINE="._MYSQL_ENGINE_." DEFAULT CHARSET=utf8;",

            "ALTER TABLE `"._DB_PREFIX_."htl_booking_detail`
                ADD COLUMN `id_selling_object` int(10) unsigned DEFAULT NULL,
                ADD COLUMN `selling_object_name` varchar(255) DEFAULT NULL,
                ADD COLUMN `selling_object_plural_name` varchar(255) DEFAULT NULL,
                ADD COLUMN `property_type_name` varchar(255) DEFAULT NULL;",

            "ALTER TABLE `"._DB_PREFIX_."htl_branch_info`
                ADD COLUMN `id_property_type` int(10) unsigned NOT NULL DEFAULT '0',
                ADD COLUMN `tourism_tax_collection_type` tinyint(1) unsigned NOT NULL DEFAULT '0';",

            "ALTER TABLE `"._DB_PREFIX_."htl_image`
                ADD COLUMN `id_htl_image_category` int(10) unsigned DEFAULT NULL,
                ADD KEY `id_hotel` (`id_hotel`),
                ADD KEY `id_htl_image_category` (`id_htl_image_category`);",

            "ALTER TABLE `"._DB_PREFIX_."htl_room_type`
                ADD COLUMN `id_selling_object` int(10) unsigned DEFAULT NULL;",
        );
    }

    /**
     * Fresh installs seed the booking-status catalog via HotelHelper::createDefaultBookingStatuses()
     * (hotelreservationsystem.php::install()) - reuse that exact same method here so an upgraded
     * site ends up with identical colors/names/is_terminal values, not a second, hand-maintained copy.
     */
    public function seedBookingStatuses()
    {
        if (Db::getInstance()->getValue('SELECT `id_booking_status` FROM `'._DB_PREFIX_.'htl_booking_status`')) {
            return true;
        }

        return (new HotelHelper())->createDefaultBookingStatuses();
    }

    /**
     * Fresh installs seed the property-type catalog via HotelHelper::createHotelDefaultPropertyTypes()
     * (hotelreservationsystem.php::install()) - reuse that exact same method here, same reasoning
     * as seedBookingStatuses() above.
     */
    public function seedPropertyTypes()
    {
        if (Db::getInstance()->getValue('SELECT `id_htl_property_type` FROM `'._DB_PREFIX_.'htl_property_type`')) {
            return true;
        }

        return (new HotelHelper())->createHotelDefaultPropertyTypes();
    }

    /**
     * htl_branch_info.id_property_type is added by updateTables() above with DEFAULT '0', which
     * is not a real row in htl_property_type - every pre-existing hotel would otherwise point at
     * a non-existent property type after upgrade. Point them at "Hotel" (the first seeded type,
     * matching the same default HotelHelper::$obj_hotel_info->id_property_type = 1 assumes
     * elsewhere) until the admin picks something else.
     */
    public function backfillHotelPropertyType()
    {
        $idDefaultPropertyType = (int) Db::getInstance()->getValue(
            'SELECT MIN(`id_htl_property_type`) FROM `'._DB_PREFIX_.'htl_property_type`'
        );

        if (!$idDefaultPropertyType) {
            return true;
        }

        Db::getInstance()->execute(
            'UPDATE `'._DB_PREFIX_.'htl_branch_info`
            SET `id_property_type` = '.$idDefaultPropertyType.'
            WHERE `id_property_type` = 0'
        );

        return true;
    }

    /**
     * Fresh installs register this tab in callInstallTab() (hotelreservationsystem.php::install());
     * upgraded sites never go through that method, so the tab - and therefore the "Manage Property
     * Types" sidebar entry - would otherwise never appear after upgrading.
     */
    public function installPropertyTypesTab()
    {
        if (Tab::getIdFromClassName('AdminHotelPropertyTypes')) {
            return true;
        }

        $this->module->installTab('AdminHotelPropertyTypes', 'Manage Property Types', 'AdminHotelReservationSystemManagement');

        return true;
    }

    public function installRemainingTabs()
    {
        if (!Tab::getIdFromClassName('AdminHotelAmenities')) {
            $this->module->installTab('AdminHotelAmenities', 'Manage Amenities', 'AdminHotelReservationSystemManagement');
        }

        if (!Tab::getIdFromClassName('AdminHotelHeaderImage')) {
            $this->module->installTab('AdminHotelHeaderImage', 'Header Image Configuration', 'AdminHotelConfigurationSetting', false);
        }

        if (!Tab::getIdFromClassName('AdminHotelImageCategory')) {
            $this->module->installTab('AdminHotelImageCategory', 'Hotel Image Category', false, false);
        }

        return true;
    }

    /**
     * dashguestcycle is the only module hooking actionAdminDashboardKPIListingModifier
     * (AdminController::renderKpis()), so on an upgraded site with zero rows on that hook the
     * Dashboard shows no KPIs at all. The module predates this upgrade and is already
     * installed, so Module::install() never re-runs to pick up this hook even though the
     * module's own code already registers it - register it explicitly for an already-installed
     * instance instead.
     */
    public function registerMissingDashguestcycleHook()
    {
        $module = Module::getInstanceByName('dashguestcycle');
        if ($module && Module::isInstalled('dashguestcycle')
            && !$module->isRegisteredInHook('actionAdminDashboardKPIListingModifier')
        ) {
            $module->registerHook('actionAdminDashboardKPIListingModifier');
        }

        return true;
    }

    /**
     * htl_features/htl_features_lang -> htl_amenity/htl_amenity_lang.
     * Legacy data can contain multiple htl_features rows with the identical default-language
     * name (repeated per-branch saves pre-upgrade) - a plain id-keyed copy would carry every
     * duplicate forward as its own amenity. Dedup by default-language name first, keep the
     * lowest id as the survivor, and remember the merge in featureIdRemap so
     * migrateBranchFeaturesToBranchAmenities() points every hotel's association at the
     * surviving amenity. Legacy htl_features never had a logo/icon concept, so every migrated
     * row gets an explicit valid default instead of silently inheriting the column defaults.
     */
    public function migrateFeaturesToAmenities()
    {
        if (!$this->tableExists('htl_features')) {
            return true;
        }

        $idDefaultLang = (int) Configuration::get('PS_LANG_DEFAULT');
        $defaultLangNames = (array) Db::getInstance()->executeS(
            'SELECT `id`, `name` FROM `'._DB_PREFIX_.'htl_features_lang`
            WHERE `id_lang` = '.$idDefaultLang.'
            ORDER BY `id` ASC'
        );

        $survivorByName = array();
        foreach ($defaultLangNames as $row) {
            $idFeature = (int) $row['id'];
            if (!isset($survivorByName[$row['name']])) {
                $survivorByName[$row['name']] = $idFeature;
            } elseif ($survivorByName[$row['name']] != $idFeature) {
                $this->featureIdRemap[$idFeature] = $survivorByName[$row['name']];
            }
        }

        $allIds = array_map('intval', array_column(
            (array) Db::getInstance()->executeS('SELECT `id` FROM `'._DB_PREFIX_.'htl_features`'),
            'id'
        ));
        $survivorIds = array_diff($allIds, array_keys($this->featureIdRemap));

        if (!$survivorIds) {
            return true;
        }

        Db::getInstance()->execute(
            'INSERT IGNORE INTO `'._DB_PREFIX_.'htl_amenity`
                (`id_amenity`, `id_parent`, `position`, `active`, `logo_type`, `logo`, `date_add`, `date_upd`)
            SELECT `id`, `parent_feature_id`, `position`, `active`, \'icon\', \'icon-check\', `date_add`, `date_upd`
            FROM `'._DB_PREFIX_.'htl_features`
            WHERE `id` IN ('.implode(',', $survivorIds).')'
        );

        Db::getInstance()->execute(
            'INSERT IGNORE INTO `'._DB_PREFIX_.'htl_amenity_lang`
                (`id_amenity`, `id_lang`, `name`)
            SELECT `id`, `id_lang`, `name`
            FROM `'._DB_PREFIX_.'htl_features_lang`
            WHERE `id` IN ('.implode(',', $survivorIds).')'
        );

        $nameToIcon = $this->getDefaultAmenityNameToIconMap();
        $survivorIdSet = array_flip($survivorIds);
        $idsByIcon = array();
        foreach ($defaultLangNames as $row) {
            $idFeature = (int) $row['id'];
            if (!isset($survivorIdSet[$idFeature])) {
                continue;
            }
            $icon = $nameToIcon[strtolower(trim($row['name']))] ?? null;
            if ($icon !== null) {
                $idsByIcon[$icon][] = $idFeature;
            }
        }
        foreach ($idsByIcon as $icon => $ids) {
            Db::getInstance()->execute(
                'UPDATE `'._DB_PREFIX_.'htl_amenity` SET `logo` = \''.pSQL($icon).'\'
                WHERE `id_amenity` IN ('.implode(',', $ids).')'
            );
        }

        return true;
    }

    /**
     * Mirrors HotelHelper::insertHotelCommonAmenities()'s default amenity -> icon assignments,
     * keyed by lowercased English name instead of seed position, so a migrated legacy feature
     * with the same name as a known default amenity gets that same icon.
     */
    private function getDefaultAmenityNameToIconMap()
    {
        return array(
            'business center' => 'icon-building',
            'audio-visual equipment' => 'icon-video-camera',
            'board room' => 'icon-users',
            'conference facilities' => 'icon-microphone',
            'secretarial services' => 'icon-pencil',
            'fax machine' => 'icon-fax',
            'internet access' => 'icon-wifi',
            'internet access free' => 'icon-wifi',
            'transfer available' => 'icon-bus',
            'newspaper in lobby' => 'icon-newspaper-o',
            'shopping drop facility' => 'icon-shopping-cart',
            'welcome drinks' => 'icon-glass',
            'casino' => 'icon-diamond',
            'dance performances(on demand)' => 'icon-music',
            'karoke' => 'icon-microphone',
            'mini theatre' => 'icon-film',
            'power backup' => 'icon-plug',
            'atm/banking' => 'icon-credit-card',
            'currency exchange' => 'icon-money',
            'library' => 'icon-book',
            'doctor on call' => 'icon-medkit',
            'party hall' => 'icon-gift',
            'pets allowed' => 'icon-paw',
            'kids play zone' => 'icon-child',
            'fire place available' => 'icon-fire',
            'room service' => 'icon-bell',
            'cook service' => 'icon-cutlery',
            'car rental' => 'icon-car',
            'grocery' => 'icon-shopping-cart',
            'medical assistance' => 'icon-hospital-o',
            'postal services' => 'icon-envelope',
            'multilingual staff' => 'icon-language',
            'parking' => 'icon-car',
            'internet access-surcharge' => 'icon-wifi',
            'internet / fax (reception area only)' => 'icon-fax',
            'gardens' => 'icon-tree',
            'outdoor parking - secured' => 'icon-car',
            'barbecue areacampfire / bon fire' => 'icon-fire',
            'childrens park' => 'icon-child',
            'outdoor parking - non secured' => 'icon-car',
            'rooftop garden' => 'icon-leaf',
            'parking (surcharge)' => 'icon-car',
            'parking facilities available' => 'icon-car',
            'valet service' => 'icon-key',
            'health club / gym facility available' => 'icon-heartbeat',
            'bike on rent' => 'icon-bicycle',
            'boating' => 'icon-ship',
            'fun floats' => 'icon-life-ring',
            'games zone' => 'icon-gamepad',
            'marina on site' => 'icon-anchor',
            'nature walk' => 'icon-leaf',
            'bar / lounge' => 'icon-glass',
            'multi cuisine restaurant' => 'icon-cutlery',
            'coffee shop / cafe' => 'icon-coffee',
            'food facility' => 'icon-cutlery',
            'vegetarian food / jain food available' => 'icon-leaf',
        );
    }

    /**
     * htl_branch_features.feature_id is a comma-separated list of old feature ids per hotel
     * (there is no SQL-only way to split it that works on MySQL 5.7) - parse it here and
     * write one htl_branch_amenity row per (id_hotel, amenity_id) pair.
     */
    public function migrateBranchFeaturesToBranchAmenities()
    {
        if (!$this->tableExists('htl_branch_features')) {
            return true;
        }

        $rows = Db::getInstance()->executeS(
            'SELECT `id_hotel`, `feature_id`, `date_add`, `date_upd`
            FROM `'._DB_PREFIX_.'htl_branch_features`
            WHERE `feature_id` IS NOT NULL AND `feature_id` != \'\''
        );

        if (!$rows) {
            return true;
        }

        foreach ($rows as $row) {
            $amenityIds = array_filter(array_map('intval', explode(',', $row['feature_id'])));

            foreach ($amenityIds as $idAmenity) {
                if (isset($this->featureIdRemap[$idAmenity])) {
                    $idAmenity = $this->featureIdRemap[$idAmenity];
                }

                Db::getInstance()->execute(
                    'INSERT IGNORE INTO `'._DB_PREFIX_.'htl_branch_amenity`
                        (`id_hotel`, `amenity_id`, `is_featured`, `date_add`, `date_upd`)
                    VALUES ('.(int) $row['id_hotel'].', '.(int) $idAmenity.', 0, \''.pSQL($row['date_add']).'\', \''.pSQL($row['date_upd']).'\')'
                );
            }
        }

        return true;
    }

    /**
     * Old features data has been copied into htl_amenity/htl_branch_amenity above -
     * the old tables are now safe to remove.
     */
    public function dropMigratedFeatureTables()
    {
        foreach (array('htl_features', 'htl_features_lang', 'htl_branch_features') as $tableName) {
            Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.$tableName.'`');
        }

        return true;
    }


    public function migrateTemporaryInactiveRooms()
    {
        if ($this->columnExists('htl_room_information', 'id_status')) {
            Db::getInstance()->execute(
                'UPDATE `'._DB_PREFIX_.'htl_room_information`
                SET `id_status` = '.(int) HotelRoomInformation::STATUS_ACTIVE.'
                WHERE `id_status` = 3'
            );
        }

        return true;
    }

    /**
     * htl_booking_detail.is_refunded/is_cancelled are being dropped in 1.8.0 (superseded by
     * htl_booking_status_history). Translate any existing 1/0 flags into a status-history row
     * before the columns go away, so the historical state isn't silently lost.
     */
    public function backfillBookingStatusHistory()
    {
        if (!$this->columnExists('htl_booking_detail', 'is_refunded')) {
            return true;
        }

        $bookings = Db::getInstance()->executeS(
            'SELECT `id`, `is_refunded`, `is_cancelled`, `date_upd`
            FROM `'._DB_PREFIX_.'htl_booking_detail`
            WHERE `is_refunded` = 1 OR `is_cancelled` = 1'
        );

        if (!$bookings) {
            return true;
        }

        foreach ($bookings as $booking) {
            $idStatusTo = $booking['is_cancelled'] ? HotelBookingDetail::STATUS_CANCELLED : HotelBookingDetail::STATUS_ASSIGNED;

            // HotelBookingDetail::changeStatus() always writes id_status and the history row
            // together - the history row alone is not enough, every booking query in the
            // codebase reads id_status directly, not the history table.
            Db::getInstance()->execute(
                'UPDATE `'._DB_PREFIX_.'htl_booking_detail`
                SET `id_status` = '.(int) $idStatusTo.'
                WHERE `id` = '.(int) $booking['id']
            );

            Db::getInstance()->execute(
                'INSERT INTO `'._DB_PREFIX_.'htl_booking_status_history`
                    (`id_htl_booking`, `id_status_from`, `id_status_to`, `id_employee`, `id_customer`, `remark`, `date_add`)
                VALUES (
                    '.(int) $booking['id'].', NULL, '.(int) $idStatusTo.', NULL, NULL,
                    \'Migrated from is_refunded/is_cancelled during the 1.8.0 upgrade.\',
                    \''.pSQL($booking['date_upd']).'\'
                )'
            );
        }

        return true;
    }

    /**
     * Drop columns superseded by the migrations above - only after their data has been
     * copied forward, never before.
     */
    public function dropObsoleteColumns()
    {
        if ($this->columnExists('htl_booking_detail', 'is_refunded')) {
            Db::getInstance()->execute(
                'ALTER TABLE `'._DB_PREFIX_.'htl_booking_detail`
                    DROP COLUMN `is_refunded`,
                    DROP COLUMN `is_cancelled`'
            );
        }

        if ($this->columnExists('htl_cart_booking_data', 'extra_demands')) {
            Db::getInstance()->execute(
                'ALTER TABLE `'._DB_PREFIX_.'htl_cart_booking_data`
                    DROP COLUMN `extra_demands`'
            );
        }

        return true;
    }

    /**
     * New "Landing Page Header Media" settings-dashboard card (#1764).
     */
    public function addHeaderImageSettingsLink()
    {
        if (Db::getInstance()->getValue(
            'SELECT `id_settings_link` FROM `'._DB_PREFIX_.'htl_settings_link`
            WHERE `link` = \'index.php?controller=AdminHotelHeaderImage\''
        )) {
            return true;
        }

        $objSettingsLink = new HotelSettingsLink();
        $objSettingsLink->icon = 'icon-picture';
        $objSettingsLink->link = 'index.php?controller=AdminHotelHeaderImage';
        $objSettingsLink->new_window = 0;
        $objSettingsLink->position = $objSettingsLink->getHigherPosition();
        $objSettingsLink->unremovable = 0;
        $objSettingsLink->active = 1;

        foreach (Language::getLanguages(true) as $lang) {
            $objSettingsLink->name[$lang['id_lang']] = 'Landing Page Header Media';
            $objSettingsLink->hint[$lang['id_lang']] = 'Configure and manage header images or videos displayed on the home page.';
        }

        return (bool) $objSettingsLink->add();
    }

    /**
     * The old "Additional Facility" demand system - confirmed zero live code references
     * (only a decade-old, never-rerun upgrade-1.4.0.php mentions these table names); nothing
     * to migrate, just drop.
     */
    public function dropDeadDemandTables()
    {
        $deadTables = array(
            'htl_booking_demands',
            'htl_booking_demands_tax',
            'htl_room_type_global_demand',
            'htl_room_type_global_demand_lang',
            'htl_room_type_global_demand_advance_option',
            'htl_room_type_global_demand_advance_option_lang',
            'htl_room_type_demand_price',
            'htl_room_type_demand',
        );

        foreach ($deadTables as $tableName) {
            Db::getInstance()->execute('DROP TABLE IF EXISTS `'._DB_PREFIX_.$tableName.'`');
        }

        return true;
    }

    public function removeDeadAdditionalFacilitiesSettingsLink()
    {
        $idSettingsLink = (int) Db::getInstance()->getValue(
            'SELECT `id_settings_link` FROM `'._DB_PREFIX_.'htl_settings_link`
            WHERE `link` LIKE "%AdminRoomTypeGlobalDemand%"'
        );

        if ($idSettingsLink) {
            Db::getInstance()->execute(
                'DELETE FROM `'._DB_PREFIX_.'htl_settings_link_lang` WHERE `id_settings_link` = '.$idSettingsLink
            );
            Db::getInstance()->execute(
                'DELETE FROM `'._DB_PREFIX_.'htl_settings_link` WHERE `id_settings_link` = '.$idSettingsLink
            );
        }

        Db::getInstance()->execute(
            'DELETE FROM `'._DB_PREFIX_.'tab` WHERE `class_name` = "AdminRoomTypeGlobalDemand"'
        );

        return true;
    }

    private function tableExists($tableName)
    {
        return (bool) Db::getInstance()->executeS('SHOW TABLES LIKE \''._DB_PREFIX_.pSQL($tableName).'\'');
    }

    public function addRoomTypeFeatureDisplayDefaults()
    {
        Configuration::updateValue('WK_MAX_AMENITIES_ROOM_SEARCH', 6);
        Configuration::updateValue('WK_MAX_FEATURES_ROOM_SEARCH', 4);
        Configuration::updateValue('WK_MAX_FEATURES_CHECKOUT', 0);
        Configuration::updateValue('WK_MAX_ROOM_TYPE_FEATURE_VALUES', 2);

        return true;
    }

    public function addHeaderAndMiscConfigDefaults()
    {
        Configuration::updateValue('QLO_HEADER_MEDIA_TYPE', HotelHeaderImage::MEDIA_TYPE_IMAGE);
        Configuration::updateValue('QLO_HEADER_SLIDER_NAV_TYPE', HotelHeaderImage::NAV_TYPE_ARROWS);
        Configuration::updateValue('QLO_HEADER_SLIDER_AUTO_PLAY', 1);
        Configuration::updateValue('QLO_HEADER_SLIDER_INTERVAL', 5000);
        Configuration::updateValue('QLO_HEADER_SLIDER_ANIM_TYPE', HotelHeaderImage::ANIMATION_TYPE_SLIDE);
        Configuration::updateValue('QLO_HEADER_CONTENT_ALIGN', HotelHeaderImage::CONTENT_ALIGN_CENTER);
        Configuration::updateValue('QLO_HEADER_VIDEO_SOURCE_TYPE', '');
        Configuration::updateValue('QLO_HEADER_VIDEO_NAME', '');
        Configuration::updateValue('QLO_GLOBAL_MAX_INFANT_AGE', 1);

        return true;
    }

    public function backfillRoomTypeSellingObject()
    {
        Db::getInstance()->execute(
            'UPDATE `'._DB_PREFIX_.'product` p
            INNER JOIN `'._DB_PREFIX_.'htl_room_type` hrt ON hrt.id_product = p.id_product
            SET p.id_selling_object = 1
            WHERE p.id_selling_object IS NULL OR p.id_selling_object = 0'
        );

        return true;
    }

    public function addFeatureDisplayColumns()
    {
        if (!$this->columnExists('feature', 'is_featured')) {
            Db::getInstance()->execute(
                'ALTER TABLE `'._DB_PREFIX_.'feature`
                    ADD COLUMN `logo_type` varchar(10) NOT NULL DEFAULT "image",
                    ADD COLUMN `logo` varchar(255) NOT NULL DEFAULT "",
                    ADD COLUMN `is_featured` tinyint(1) unsigned NOT NULL DEFAULT "0"'
            );
        }

        return true;
    }

    /**
     * The new hero-banner image row has nothing to migrate from (legacy WK_TITLE_HEADER_BLOCK/
     * WK_CONTENT_HEADER_BLOCK were themselves dead, never-displayed install-time placeholders
     * even in 1.7.0 - confirmed via a full codebase grep, not just a key-existence check). The
     * client's real "Hotel Name"/"Hotel Tag Line" (WK_HTL_CHAIN_NAME/WK_HTL_TAG_LINE,
     * AdminHotelGeneralSettingsController's genuinely client-saved fields) are the honest
     * source for this slide's title/description. Mirrors that controller's own save-time
     * convention: an empty language falls back to the default language's value, not a blank.
     */
    public function seedDefaultHeaderImage()
    {
        if ((int) Db::getInstance()->getValue('SELECT COUNT(*) FROM `'._DB_PREFIX_.'htl_header_image`')) {
            return true;
        }

        HotelHeaderImage::createMediaDirectory();
        $defaultImgSrc = _PS_IMG_DIR_.'hotel_header_image.jpg';
        $defaultImgDest = 'default_hotel_header_image.jpg';
        $mediaDir = _PS_IMG_DIR_.'hotel_header_media/';
        if (file_exists($defaultImgSrc) && !file_exists($mediaDir.$defaultImgDest)) {
            @copy($defaultImgSrc, $mediaDir.$defaultImgDest);
        }
        if (!file_exists($mediaDir.$defaultImgDest)) {
            return true;
        }

        Db::getInstance()->execute(
            'INSERT INTO `'._DB_PREFIX_.'htl_header_image`
            (`name`, `position`, `active`, `date_add`, `date_upd`)
            VALUES (\''.pSQL($defaultImgDest).'\', 0, 1, NOW(), NOW())'
        );
        $newId = (int) Db::getInstance()->Insert_ID();
        if (!$newId) {
            return true;
        }

        $defaultLangId = (int) Configuration::get('PS_LANG_DEFAULT');
        $defaultTitle = trim((string) Configuration::get('WK_HTL_CHAIN_NAME', $defaultLangId));
        $defaultDesc = trim((string) Configuration::get('WK_HTL_TAG_LINE', $defaultLangId));

        foreach (Language::getLanguages(false) as $lang) {
            $title = trim((string) Configuration::get('WK_HTL_CHAIN_NAME', (int) $lang['id_lang']));
            $description = trim((string) Configuration::get('WK_HTL_TAG_LINE', (int) $lang['id_lang']));
            if ($title === '') {
                $title = $defaultTitle;
            }
            if ($description === '') {
                $description = $defaultDesc;
            }

            Db::getInstance()->execute(
                'INSERT INTO `'._DB_PREFIX_.'htl_header_image_lang`
                (`id_header_image`, `id_lang`, `title`, `description`)
                VALUES ('.$newId.', '.(int) $lang['id_lang'].', \''.pSQL($title).'\', \''.pSQL($description).'\')'
            );
        }

        return true;
    }

    private function columnExists($tableName, $columnName)
    {
        return (bool) Db::getInstance()->getValue(
            'SELECT COUNT(*) FROM information_schema.COLUMNS
            WHERE TABLE_SCHEMA = DATABASE()
            AND TABLE_NAME = \''._DB_PREFIX_.pSQL($tableName).'\'
            AND COLUMN_NAME = \''.pSQL($columnName).'\''
        );
    }
}
