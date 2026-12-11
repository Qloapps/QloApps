<?php
/*
* 2007-2017 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Open Software License (OSL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/osl-3.0.php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to license@prestashop.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
*
*  @author PrestaShop SA <contact@prestashop.com>
*  @copyright  2007-2017 PrestaShop SA
*  @license	http://opensource.org/licenses/osl-3.0.php  Open Software License (OSL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*/

class OrderCore extends ObjectModel
{
    const ROUND_ITEM = 1;
    const ROUND_LINE = 2;
    const ROUND_TOTAL = 3;

    // payment type for the customer on checkout page
    const ORDER_PAYMENT_TYPE_FULL = 1;
    const ORDER_PAYMENT_TYPE_ADVANCE = 2;

    // actions when overbooking will be created
    const OVERBOOKING_ORDER_CANCEL_ACTION = 1;
    const OVERBOOKING_ORDER_NO_ACTION = 2;

    //Consts for: In the order list in which currency prices should be displayed
    const ORDER_LIST_PRICE_DISPLAY_IN_PAYMENT_CURRENCY = 1;
    const ORDER_LIST_PRICE_DISPLAY_IN_DEFAULT_CURRENCY = 2;

    const ORDER_COMPLETE_REFUND_FLAG = 1;
    const ORDER_COMPLETE_CANCELLATION_FLAG = 2;
    const ORDER_COMPLETE_CANCELLATION_OR_REFUND_REQUEST_FLAG = 3;
    const ORDER_COMPLETE_NOSHOW_FLAG = 4;


    /** @var int Delivery address id */
    public $id_address_delivery;

    /** @var int Invoice address id */
    public $id_address_invoice;

    /** @var int Hotel address id */
    public $id_address_tax;

    public $id_shop_group;

    public $id_shop;

    /** @var int Cart id */
    public $id_cart;

    /** @var int Currency id */
    public $id_currency;

    /** @var int Language id */
    public $id_lang;

    /** @var int Customer id */
    public $id_customer;

    /** @var int Carrier id */
    public $id_carrier;

    /** @var int Order Status id */
    public $current_state;

    /** @var string Secure key */
    public $secure_key;

    /** @var string Payment method */
    public $payment;

    /** @var string Payment type */
    public $payment_type;

    /** @var string Payment module */
    public $module;

    /** @var float Currency exchange rate */
    public $conversion_rate;

    /** @var bool Customer is ok for a recyclable package */
    public $recyclable = 1;

    /** @var bool True if the customer wants a gift wrapping */
    public $gift = 0;

    /** @var string Gift message if specified */
    public $gift_message;

    /** @var bool Mobile Theme */
    public $mobile_theme;

    /**
     * @var string Shipping number
     * @deprecated 1.5.0.4
     * @see OrderCarrier->tracking_number
     */
    public $shipping_number;

    /** @var float Discounts total */
    public $total_discounts;

    public $total_discounts_tax_incl;
    public $total_discounts_tax_excl;

    /** @var float Total to pay */
    public $total_paid;

    /** @var float Total to pay tax included */
    public $total_paid_tax_incl;

    /** @var float Total to pay tax excluded */
    public $total_paid_tax_excl;

    /** @var float Total really paid @deprecated 1.5.0.1 */
    public $total_paid_real;

    /** @var float Products total */
    public $total_products;

    /** @var float Products total tax included */
    public $total_products_wt;

    /** @var float Shipping total */
    public $total_shipping;

    /** @var float Shipping total tax included */
    public $total_shipping_tax_incl;

    /** @var float Shipping total tax excluded */
    public $total_shipping_tax_excl;

    /** @var float Shipping tax rate */
    public $carrier_tax_rate;

    /** @var float Wrapping total */
    public $total_wrapping;

    /** @var float Wrapping total tax included */
    public $total_wrapping_tax_incl;

    /** @var float Wrapping total tax excluded */
    public $total_wrapping_tax_excl;

    /** @var int Invoice number */
    public $invoice_number;

    /** @var int Delivery number */
    public $delivery_number;

    /** @var string Invoice creation date */
    public $invoice_date;

    /** @var string Delivery creation date */
    public $delivery_date;

    /** @var string source */
    public $source;

    /** @var bool Order validity: current order status is logable (usually paid and not canceled) */
    public $valid;

    /** @var string Object creation date */
    public $date_add;

    /** @var string Object last modification date */
    public $date_upd;

    /**
     * @var string Order reference, this reference is not unique, but unique for a payment
     */
    public $reference;

    /**
     * @var int Round mode method used for this order
     */
    public $round_mode;

    /**
    * @var int Round type method used for this order
    */
    public $round_type;

    /**
    * @var int is_advance_payment used to determine if this order is paid as advance payment or full payment
    */
    public $is_advance_payment;

    /**
    * @var float advance_paid_amount used to save paid amount for the advance payment
    */
    public $advance_paid_amount;

    /**
    * @var int is occupancy provided in this order
    */
    public $with_occupancy;

    /**
     * @var float
     */
    public $amount_paid;

    /**
     * @var array
     */
    public $product_list = [];

    /**
     * @see ObjectModel::$definition
     */
    public static $definition = array(
        'table' => 'orders',
        'primary' => 'id_order',
        'fields' => array(
            'id_address_delivery' =>        array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'required' => true),
            'id_address_invoice' =>        array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'required' => true),
            'id_address_tax' =>        array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'required' => true),
            'id_cart' =>                    array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'required' => true),
            'id_currency' =>                array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'required' => true),
            'id_shop_group' =>                array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId'),
            'id_shop' =>                    array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId'),
            'id_lang' =>                    array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'required' => true),
            'id_customer' =>                array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'required' => true),
            'id_carrier' =>                array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId'),
            'current_state' =>                array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId'),
            'secure_key' =>                array('type' => self::TYPE_STRING, 'validate' => 'isMd5'),
            'payment' =>                    array('type' => self::TYPE_STRING, 'validate' => 'isGenericName', 'required' => true),
            'payment_type' =>                array('type' => self::TYPE_INT, 'validate' => 'isUnsignedInt'),
            'module' =>                    array('type' => self::TYPE_STRING, 'validate' => 'isModuleName', 'required' => true),
            'recyclable' =>                array('type' => self::TYPE_BOOL, 'validate' => 'isBool'),
            'gift' =>                        array('type' => self::TYPE_BOOL, 'validate' => 'isBool'),
            'gift_message' =>                array('type' => self::TYPE_STRING, 'validate' => 'isMessage'),
            'mobile_theme' =>                array('type' => self::TYPE_BOOL, 'validate' => 'isBool'),
            'total_discounts' =>            array('type' => self::TYPE_FLOAT, 'validate' => 'isPrice'),
            'total_discounts_tax_incl' =>    array('type' => self::TYPE_FLOAT, 'validate' => 'isPrice'),
            'total_discounts_tax_excl' =>    array('type' => self::TYPE_FLOAT, 'validate' => 'isPrice'),
            'total_paid' =>                array('type' => self::TYPE_FLOAT, 'validate' => 'isPrice', 'required' => true),
            'total_paid_tax_incl' =>        array('type' => self::TYPE_FLOAT, 'validate' => 'isPrice'),
            'total_paid_tax_excl' =>        array('type' => self::TYPE_FLOAT, 'validate' => 'isPrice'),
            'total_paid_real' =>            array('type' => self::TYPE_FLOAT, 'validate' => 'isPrice', 'required' => true),
            'total_products' =>            array('type' => self::TYPE_FLOAT, 'validate' => 'isPrice', 'required' => true),
            'total_products_wt' =>            array('type' => self::TYPE_FLOAT, 'validate' => 'isPrice', 'required' => true),
            'total_shipping' =>            array('type' => self::TYPE_FLOAT, 'validate' => 'isPrice'),
            'total_shipping_tax_incl' =>    array('type' => self::TYPE_FLOAT, 'validate' => 'isPrice'),
            'total_shipping_tax_excl' =>    array('type' => self::TYPE_FLOAT, 'validate' => 'isPrice'),
            'carrier_tax_rate' =>            array('type' => self::TYPE_FLOAT, 'validate' => 'isFloat'),
            'total_wrapping' =>            array('type' => self::TYPE_FLOAT, 'validate' => 'isPrice'),
            'total_wrapping_tax_incl' =>    array('type' => self::TYPE_FLOAT, 'validate' => 'isPrice'),
            'total_wrapping_tax_excl' =>    array('type' => self::TYPE_FLOAT, 'validate' => 'isPrice'),
            'round_mode' =>                    array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId'),
            'round_type' =>                    array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId'),
            'shipping_number' =>            array('type' => self::TYPE_STRING, 'validate' => 'isTrackingNumber'),
            'conversion_rate' =>            array('type' => self::TYPE_FLOAT, 'validate' => 'isFloat', 'required' => true),
            'invoice_number' =>            array('type' => self::TYPE_INT),
            'delivery_number' =>            array('type' => self::TYPE_INT),
            'invoice_date' =>                array('type' => self::TYPE_DATE),
            'delivery_date' =>                array('type' => self::TYPE_DATE),
            'source' =>                        array('type' => self::TYPE_STRING),
            'id_source' =>                    array('type' => self::TYPE_INT),
            'valid' =>                        array('type' => self::TYPE_BOOL),
            'reference' =>                    array('type' => self::TYPE_STRING),
            'is_advance_payment' =>         array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'default' => 0),
            'advance_paid_amount' =>        array('type' => self::TYPE_FLOAT, 'validate' => 'isPrice'),
            'with_occupancy' =>      array('type' => self::TYPE_INT, 'validate' => 'isUnsignedId', 'default' => 0),
            'date_add' =>                    array('type' => self::TYPE_DATE, 'validate' => 'isDate'),
            'date_upd' =>                    array('type' => self::TYPE_DATE, 'validate' => 'isDate'),
        ),
    );

    // This variable is created to hold the transaction id received from api order
    public $transaction_id;
    protected $webserviceParameters = array(
        'objectMethods' => array('add' => 'addWs'),
        'objectNodeName' => 'order',
        'objectsNodeName' => 'orders',
        'fields' => array(
            'id_address_delivery' => array('xlink_resource'=> 'addresses'),
            'id_address_invoice' => array('xlink_resource'=> 'addresses'),
            'id_address_tax' => array('xlink_resource'=> 'addresses', 'required' => false),
            'id_cart' => array('xlink_resource'=> 'carts'),
            'id_currency' => array('xlink_resource'=> 'currencies'),
            'id_lang' => array('xlink_resource'=> 'languages'),
            'id_customer' => array('xlink_resource'=> 'customers'),
            'current_state' => array(
                'xlink_resource'=> 'order_states',
                'setter' => 'setWsCurrentState'
            ),
            'module' => array('required' => false),
            'invoice_number' => array(),
            'invoice_date' => array(),
            'valid' => array(),
            'date_add' => array(),
            'date_upd' => array(),
            'transaction_id' => array(
                'getter' => false,
                'setter' => 'setWsTransactionId'
            ),
        ),
        'hidden_fields' => array (
            'total_shipping',
            'total_shipping_tax_incl',
            'total_shipping_tax_excl',
            'carrier_tax_rate',
            'id_carrier',
            'total_wrapping',
            'total_wrapping_tax_incl',
            'total_wrapping_tax_excl',
            'delivery_date',
            'delivery_number',
            'shipping_number',
            'id_shop',
            'id_shop_group',
            'recyclable',
            'gift',
            'gift_message',
            'mobile_theme',
            'round_mode',
            'round_type',
        ),
        'associations' => array(
            'bookings' => array(
                'resource' => 'booking',
                'setter' => false,
                'virtual_entity' => true
            ),
        ),

    );

    protected $_taxCalculationMethod = PS_TAX_EXC;

    protected static $_historyCache = array();

    public function __construct($id = null, $id_lang = null)
    {
        parent::__construct($id, $id_lang);

        $is_admin = (is_object(Context::getContext()->controller) && Context::getContext()->controller->controller_type == 'admin');
        if ($this->id_customer && !$is_admin) {
            $customer = new Customer((int)$this->id_customer);
            $this->_taxCalculationMethod = Group::getPriceDisplayMethod((int)$customer->id_default_group);
        } else {
            $this->_taxCalculationMethod = Group::getDefaultPriceDisplayMethod();
        }
    }

    /**
     * @see ObjectModel::getFields()
     * @return array
     */
    public function getFields()
    {
        if (!$this->id_lang) {
            $this->id_lang = Configuration::get('PS_LANG_DEFAULT', null, null, $this->id_shop);
        }

        return parent::getFields();
    }

    public function add($autodate = true, $null_values = true)
    {
        if (parent::add($autodate, $null_values)) {
            return SpecificPrice::deleteByIdCart($this->id_cart);
        }
        return false;
    }

    public function getTaxCalculationMethod()
    {
        return (int)$this->_taxCalculationMethod;
    }

    /**
     * Does NOT delete a product but "cancel" it (which means return/refund/delete it depending of the case)
     *
     * @param $order
     * @param OrderDetail $order_detail
     * @param int $quantity
     * @return bool
     * @throws PrestaShopException
     */
    public function deleteProduct($order, $order_detail, $quantity)
    {
        if (!(int)$this->getCurrentState() || !validate::isLoadedObject($order_detail)) {
            return false;
        }

        if ($this->hasBeenDelivered()) {
            if (!Configuration::get('PS_ORDER_RETURN', null, null, $this->id_shop)) {
                throw new PrestaShopException('PS_ORDER_RETURN is not defined in table configuration');
            }
            $order_detail->product_quantity_return += (int)$quantity;
            return $order_detail->update();
        } elseif ($this->hasBeenPaid()) {
            $order_detail->product_quantity_refunded += (int)$quantity;
            return $order_detail->update();
        }
        return $this->_deleteProduct($order_detail, (int)$quantity);
    }

    /**
     * This function return products of the orders
     * It's similar to Order::getProducts but with similar outputs of Cart::getProducts
     *
     * @return array
     */
    public function getCartProducts()
    {
        $product_id_list = array();
        $products = $this->getProducts();
        foreach ($products as &$product) {
            $product['id_product_attribute'] = $product['product_attribute_id'];
            $product['cart_quantity'] = $product['product_quantity'];
            $product_id_list[] = $this->id_address_delivery.'_'
                .$product['product_id'].'_'
                .$product['product_attribute_id'].'_'
                .(isset($product['id_customization']) ? $product['id_customization'] : '0');
        }
        unset($product);

        $product_list = array();
        foreach ($products as $product) {
            $key = $this->id_address_delivery.'_'
                .$product['id_product'].'_'
                .(isset($product['id_product_attribute']) ? $product['id_product_attribute'] : '0').'_'
                .(isset($product['id_customization']) ? $product['id_customization'] : '0');

            if (in_array($key, $product_id_list)) {
                $product_list[] = $product;
            }
        }
        return $product_list;
    }

    /**
     * DOES delete the product
     *
     * @param OrderDetail $order_detail
     * @param int $quantity
     * @return bool
     * @throws PrestaShopException
     */
    protected function _deleteProduct($order_detail, $quantity)
    {
        $product_price_tax_excl = $order_detail->unit_price_tax_excl * $quantity;
        $product_price_tax_incl = $order_detail->unit_price_tax_incl * $quantity;

        /* Update cart */
        $cart = new Cart($this->id_cart);
        $cart->updateQty($quantity, $order_detail->product_id, $order_detail->product_attribute_id, false, 'down'); // customization are deleted in deleteCustomization
        $cart->update();

        /* Update order */
        $shipping_diff_tax_incl = $this->total_shipping_tax_incl - $cart->getPackageShippingCost($this->id_carrier, true, null, $this->getCartProducts());
        $shipping_diff_tax_excl = $this->total_shipping_tax_excl - $cart->getPackageShippingCost($this->id_carrier, false, null, $this->getCartProducts());
        $this->total_shipping -= $shipping_diff_tax_incl;
        $this->total_shipping_tax_excl -= $shipping_diff_tax_excl;
        $this->total_shipping_tax_incl -= $shipping_diff_tax_incl;
        $this->total_products -= $product_price_tax_excl;
        $this->total_products_wt -= $product_price_tax_incl;
        $this->total_paid -= $product_price_tax_incl + $shipping_diff_tax_incl;
        $this->total_paid_tax_incl -= $product_price_tax_incl + $shipping_diff_tax_incl;
        $this->total_paid_tax_excl -= $product_price_tax_excl + $shipping_diff_tax_excl;
        $this->total_paid_real -= $product_price_tax_incl + $shipping_diff_tax_incl;

        $fields = array(
            'total_shipping',
            'total_shipping_tax_excl',
            'total_shipping_tax_incl',
            'total_products',
            'total_products_wt',
            'total_paid',
            'total_paid_tax_incl',
            'total_paid_tax_excl',
            'total_paid_real'
        );

        /* Prevent from floating precision issues */
        foreach ($fields as $field) {
            if ($this->{$field} < 0) {
                $this->{$field} = 0;
            }
        }

        /* Prevent from floating precision issues */
        foreach ($fields as $field) {
            $this->{$field} = number_format($this->{$field}, _PS_PRICE_COMPUTE_PRECISION_, '.', '');
        }

        /* Update order detail */
        $order_detail->product_quantity -= (int)$quantity;
        if ($order_detail->product_quantity == 0) {
            if (!$order_detail->delete()) {
                return false;
            }
            if (count($this->getProductsDetail()) == 0) {
                $history = new OrderHistory();
                $history->id_order = (int)$this->id;
                $history->changeIdOrderState(Configuration::get('PS_OS_CANCELED'), $this);
                if (!$history->addWithemail()) {
                    return false;
                }
            }
            return $this->update();
        } else {
            $order_detail->total_price_tax_incl -= $product_price_tax_incl;
            $order_detail->total_price_tax_excl -= $product_price_tax_excl;
            $order_detail->total_shipping_price_tax_incl -= $shipping_diff_tax_incl;
            $order_detail->total_shipping_price_tax_excl -= $shipping_diff_tax_excl;
        }
        return $order_detail->update() && $this->update();
    }

    public function deleteCustomization($id_customization, $quantity, $order_detail)
    {
        if (!(int)$this->getCurrentState()) {
            return false;
        }

        if ($this->hasBeenDelivered()) {
            return Db::getInstance()->execute('UPDATE `'._DB_PREFIX_.'customization` SET `quantity_returned` = `quantity_returned` + '.(int)$quantity.' WHERE `id_customization` = '.(int)$id_customization.' AND `id_cart` = '.(int)$this->id_cart.' AND `id_product` = '.(int)$order_detail->product_id);
        } elseif ($this->hasBeenPaid()) {
            return Db::getInstance()->execute('UPDATE `'._DB_PREFIX_.'customization` SET `quantity_refunded` = `quantity_refunded` + '.(int)$quantity.' WHERE `id_customization` = '.(int)$id_customization.' AND `id_cart` = '.(int)$this->id_cart.' AND `id_product` = '.(int)$order_detail->product_id);
        }
        if (!Db::getInstance()->execute('UPDATE `'._DB_PREFIX_.'customization` SET `quantity` = `quantity` - '.(int)$quantity.' WHERE `id_customization` = '.(int)$id_customization.' AND `id_cart` = '.(int)$this->id_cart.' AND `id_product` = '.(int)$order_detail->product_id)) {
            return false;
        }
        if (!Db::getInstance()->execute('DELETE FROM `'._DB_PREFIX_.'customization` WHERE `quantity` = 0')) {
            return false;
        }
        return $this->_deleteProduct($order_detail, (int)$quantity);
    }

    /**
     * Get order history
     *
     * @param int $id_lang Language id
     * @param int $id_order_state Filter a specific order status
     * @param int $no_hidden Filter no hidden status
     * @param int $filters Flag to use specific field filter
     *
     * @return array History entries ordered by date DESC
     */
    public function getHistory($id_lang, $id_order_state = false, $no_hidden = false, $filters = 0)
    {
        if (!$id_order_state) {
            $id_order_state = 0;
        }

        $logable = false;
        $delivery = false;
        $paid = false;
        $shipped = false;
        if ($filters > 0) {
            if ($filters & OrderState::FLAG_NO_HIDDEN) {
                $no_hidden = true;
            }
            if ($filters & OrderState::FLAG_DELIVERY) {
                $delivery = true;
            }
            if ($filters & OrderState::FLAG_LOGABLE) {
                $logable = true;
            }
            if ($filters & OrderState::FLAG_PAID) {
                $paid = true;
            }
            if ($filters & OrderState::FLAG_SHIPPED) {
                $shipped = true;
            }
        }

        if (!isset(self::$_historyCache[$this->id.'_'.$id_order_state.'_'.$filters]) || $no_hidden) {
            $id_lang = $id_lang ? (int)$id_lang : 'o.`id_lang`';
            $result = Db::getInstance()->executeS('
			SELECT os.*, oh.*, e.`firstname` as employee_firstname, e.`lastname` as employee_lastname, osl.`name` as ostate_name
			FROM `'._DB_PREFIX_.'orders` o
			LEFT JOIN `'._DB_PREFIX_.'order_history` oh ON o.`id_order` = oh.`id_order`
			LEFT JOIN `'._DB_PREFIX_.'order_state` os ON os.`id_order_state` = oh.`id_order_state`
			LEFT JOIN `'._DB_PREFIX_.'order_state_lang` osl ON (os.`id_order_state` = osl.`id_order_state` AND osl.`id_lang` = '.(int)($id_lang).')
			LEFT JOIN `'._DB_PREFIX_.'employee` e ON e.`id_employee` = oh.`id_employee`
			WHERE oh.id_order = '.(int)$this->id.'
			'.($no_hidden ? ' AND os.hidden = 0' : '').'
			'.($logable ? ' AND os.logable = 1' : '').'
			'.($delivery ? ' AND os.delivery = 1' : '').'
			'.($paid ? ' AND os.paid = 1' : '').'
			'.($shipped ? ' AND os.shipped = 1' : '').'
			'.((int)$id_order_state ? ' AND oh.`id_order_state` = '.(int)$id_order_state : '').'
			ORDER BY oh.date_add DESC, oh.id_order_history DESC');
            if ($no_hidden) {
                return $result;
            }
            self::$_historyCache[$this->id.'_'.$id_order_state.'_'.$filters] = $result;
        }
        return self::$_historyCache[$this->id.'_'.$id_order_state.'_'.$filters];
    }

    public function getProductsDetail(
        $is_booking = null,
        $selling_preference_type = null,
        $product_auto_add = null,
        $product_price_addition_type = null,
        $ids_order_detail = []
    ) {
        $sql = 'SELECT *, od.`selling_preference_type` as selling_preference_type
            FROM `'._DB_PREFIX_.'order_detail` od
            LEFT JOIN `'._DB_PREFIX_.'product` p ON (p.id_product = od.product_id)
            LEFT JOIN `'._DB_PREFIX_.'product_shop` ps ON (ps.id_product = p.id_product AND ps.id_shop = od.id_shop)
            WHERE od.`id_order` = '.(int)$this->id;

        if ($ids_order_detail) {
            $sql .= ' AND od.`id_order_detail` IN ('.implode(',', $ids_order_detail).')';
        }

        if ($is_booking !== null) {
            $sql .= ' AND od.`is_booking_product` = '. (int)$is_booking;
            if (!$is_booking && $selling_preference_type !== null) {
                $sql .= ' AND od.`selling_preference_type` = '. (int)$selling_preference_type;
            }
            if (!$is_booking && $selling_preference_type == Product::SELLING_PREFERENCE_WITH_ROOM_TYPE && $product_auto_add !== null) {
                $sql .= ' AND od.`product_auto_add` = '. (int)$product_auto_add;
            }
            if (!$is_booking && $selling_preference_type == Product::SELLING_PREFERENCE_WITH_ROOM_TYPE && $product_auto_add == 1 && $product_price_addition_type !== null) {
                $sql .= ' AND od.`product_price_addition_type` = '. (int)$product_price_addition_type;
            }
        }
        return Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS($sql);
    }

    public function getFirstMessage()
    {
        return Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue('
			SELECT `message`
			FROM `'._DB_PREFIX_.'message`
			WHERE `id_order` = '.(int)$this->id.'
			ORDER BY `id_message`
		');
    }

    /**
     * Marked as deprecated but should not throw any "deprecated" message
     * This function is used in order to keep front office backward compatibility 14 -> 1.5
     * (Order History)
     *
     * @deprecated
     */
    public function setProductPrices(&$row)
    {
        $tax_calculator = OrderDetail::getTaxCalculatorStatic((int)$row['id_order_detail']);
        $row['tax_calculator'] = $tax_calculator;
        $row['tax_rate'] = $tax_calculator->getTotalRate();

        $row['product_price'] = Tools::ps_round($row['unit_price_tax_excl'], 2);
        $row['product_price_wt'] = Tools::ps_round($row['unit_price_tax_incl'], 2);

        $group_reduction = 1;
        if ($row['group_reduction'] > 0) {
            $group_reduction = 1 - $row['group_reduction'] / 100;
        }

        $row['product_price_wt_but_ecotax'] = $row['product_price_wt'] - $row['ecotax'];

        $row['total_wt'] = $row['total_price_tax_incl'];
        $row['total_price'] = $row['total_price_tax_excl'];
    }


    /**
     * Get order products
     *
     * @return array Products with price, quantity (with taxe and without)
     */
    public function getProducts($products = false, $selected_products = false, $selected_qty = false)
    {
        if (!$products) {
            $products = $this->getProductsDetail();
        }

        $customized_datas = Product::getAllCustomizedDatas($this->id_cart);

        $result_array = array();
        foreach ($products as $row) {
            // Change qty if selected
            if ($selected_qty) {
                $row['product_quantity'] = 0;
                if (is_array($selected_products)) {
                    foreach ($selected_products as $key => $id_product) {
                        if ($row['id_order_detail'] == $id_product) {
                            $row['product_quantity'] = (int)$selected_qty[$key];
                        }
                    }
                }
                if (!$row['product_quantity']) {
                    continue;
                }
            }

            $this->setProductImageInformations($row);
            $this->setProductCurrentStock($row);

            // Backward compatibility 1.4 -> 1.5
            $this->setProductPrices($row);

            $this->setProductCustomizedDatas($row, $customized_datas);

            // Add information for virtual product
            if ($row['download_hash'] && !empty($row['download_hash'])) {
                $row['filename'] = ProductDownload::getFilenameFromIdProduct((int)$row['product_id']);
                // Get the display filename
                $row['display_filename'] = ProductDownload::getFilenameFromFilename($row['filename']);
            }

            $row['id_address_delivery'] = $this->id_address_delivery;

            /* Stock product */
            $result_array[(int)$row['id_order_detail']] = $row;
        }

        if ($customized_datas) {
            Product::addCustomizationPrice($result_array, $customized_datas);
        }

        return $result_array;
    }

    public static function getIdOrderProduct($id_customer, $id_product)
    {
        return (int)Db::getInstance()->getValue('
			SELECT o.id_order
			FROM '._DB_PREFIX_.'orders o
			LEFT JOIN '._DB_PREFIX_.'order_detail od
				ON o.id_order = od.id_order
			WHERE o.id_customer = '.(int)$id_customer.'
				AND od.product_id = '.(int)$id_product.'
			ORDER BY o.date_add DESC
		');
    }

    protected function setProductCustomizedDatas(&$product, $customized_datas)
    {
        $product['customizedDatas'] = null;
        if (isset($customized_datas[$product['product_id']][$product['product_attribute_id']])) {
            $product['customizedDatas'] = $customized_datas[$product['product_id']][$product['product_attribute_id']];
        } else {
            $product['customizationQuantityTotal'] = 0;
        }
    }

    /**
     *
     * This method allow to add stock information on a product detail
     *
     * If advanced stock management is active, get physical stock of this product in the warehouse associated to the ptoduct for the current order
     * Else get the available quantity of the product in fucntion of the shop associated to the order
     *
     * @param array &$product
     */
    protected function setProductCurrentStock(&$product)
    {
        if (Configuration::get('PS_ADVANCED_STOCK_MANAGEMENT')
            && (int)$product['advanced_stock_management'] == 1
            && (int)$product['id_warehouse'] > 0) {
            $product['current_stock'] = StockManagerFactory::getManager()->getProductPhysicalQuantities($product['product_id'], $product['product_attribute_id'], (int)$product['id_warehouse'], true);
        } else {
            $product['current_stock'] = StockAvailable::getQuantityAvailableByProduct($product['product_id'], $product['product_attribute_id'], (int)$this->id_shop);
        }
    }

    /**
     *
     * This method allow to add image information on a product detail
     * @param array &$product
     */
    protected function setProductImageInformations(&$product)
    {
        if (isset($product['product_attribute_id']) && $product['product_attribute_id']) {
            $id_image = Db::getInstance()->getValue('
				SELECT `image_shop`.id_image
				FROM `'._DB_PREFIX_.'product_attribute_image` pai'.
                Shop::addSqlAssociation('image', 'pai', true).'
				LEFT JOIN `'._DB_PREFIX_.'image` i ON (i.`id_image` = pai.`id_image`)
				WHERE id_product_attribute = '.(int)$product['product_attribute_id']. ' ORDER by i.position ASC');
        }

        if (!isset($id_image) || !$id_image) {
            $id_image = Db::getInstance()->getValue('
				SELECT `image_shop`.id_image
				FROM `'._DB_PREFIX_.'image` i'.
                Shop::addSqlAssociation('image', 'i', true, 'image_shop.cover=1').'
				WHERE i.id_product = '.(int)$product['product_id']);
        }

        $product['image'] = null;
        $product['image_size'] = null;

        if ($id_image) {
            $product['image'] = new Image($id_image);
        }
    }

    public function getTaxesAverageUsed()
    {
        $cart = new Cart((int) $this->id_cart);

        return $cart->getAverageProductsTaxRate() * 100;
    }

    /**
     * Count virtual products in order
     *
     * @return int number of virtual products
     */
    public function getVirtualProducts()
    {
        $sql = '
			SELECT `product_id`, `product_attribute_id`, `download_hash`, `download_deadline`
			FROM `'._DB_PREFIX_.'order_detail` od
			WHERE od.`id_order` = '.(int)$this->id.'
				AND `download_hash` <> \'\'';
        return Db::getInstance()->executeS($sql);
    }

    /**
    * Check if order contains (only) virtual products
    *
    * @param bool $strict If false return true if there are at least one product virtual
    * @return bool true if is a virtual order or false
    *
    */
    public function isVirtual($strict = true)
    {
        $products = $this->getProducts();
        if (count($products) < 1) {
            return false;
        }

        $virtual = true;

        foreach ($products as $product) {
            if ($strict === false && (bool)$product['is_virtual']) {
                return true;
            }

            $virtual &= (bool)$product['is_virtual'];
        }

        return $virtual;
    }

    /**
     * @deprecated 1.5.0.1
     */
    public function getDiscounts($details = false)
    {
        Tools::displayAsDeprecated();
        return Order::getCartRules();
    }

    public function getCartRules()
    {
        return Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
		SELECT *
		FROM `'._DB_PREFIX_.'order_cart_rule` ocr
		WHERE ocr.`id_order` = '.(int)$this->id);
    }

    public function getCartRulesTotal($useTax = false)
    {
        return Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue(
            'SELECT '.($useTax ? 'SUM(ocr.`value`)' : 'SUM(ocr.`value_tax_excl`)').' FROM `'._DB_PREFIX_.'order_cart_rule` ocr WHERE ocr.`id_order` = '.(int)$this->id);
    }

    public static function getDiscountsCustomer($id_customer, $id_cart_rule)
    {
        $cache_id = 'Order::getDiscountsCustomer_'.(int)$id_customer.'-'.(int)$id_cart_rule;
        if (!Cache::isStored($cache_id)) {
            $result = (int)Db::getInstance()->getValue('
			SELECT COUNT(*) FROM `'._DB_PREFIX_.'orders` o
			LEFT JOIN '._DB_PREFIX_.'order_cart_rule ocr ON (ocr.id_order = o.id_order)
			WHERE o.id_customer = '.(int)$id_customer.'
			AND ocr.id_cart_rule = '.(int)$id_cart_rule);
            Cache::store($cache_id, $result);
            return $result;
        }
        return Cache::retrieve($cache_id);
    }

    /**
     * Get current order status (eg. Awaiting payment, Delivered...)
     *
     * @return int Order status id
     */
    public function getCurrentState()
    {
        return $this->current_state;
    }

    /**
     * Get current order status name (eg. Awaiting payment, Delivered...)
     *
     * @return array Order status details
     */
    public function getCurrentStateFull($id_lang)
    {
        return Db::getInstance()->getRow('
			SELECT os.`id_order_state`, osl.`name`, os.`logable`, os.`shipped`
			FROM `'._DB_PREFIX_.'order_state` os
			LEFT JOIN `'._DB_PREFIX_.'order_state_lang` osl ON (osl.`id_order_state` = os.`id_order_state`)
			WHERE osl.`id_lang` = '.(int)$id_lang.' AND os.`id_order_state` = '.(int)$this->current_state);
    }

    public function hasBeenDelivered()
    {
        return count($this->getHistory((int)$this->id_lang, false, false, OrderState::FLAG_DELIVERY));
    }

    /**
     * Has products returned by the merchant or by the customer?
     */
    public function hasProductReturned()
    {
        return Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue('
			SELECT IFNULL(SUM(ord.product_quantity), SUM(product_quantity_return))
			FROM `'._DB_PREFIX_.'orders` o
			INNER JOIN `'._DB_PREFIX_.'order_detail` od
			ON od.id_order = o.id_order
			LEFT JOIN `'._DB_PREFIX_.'order_return_detail` ord
			ON ord.id_order_detail = od.id_order_detail
			WHERE o.id_order = '.(int)$this->id);
    }

    public function hasBeenPaid()
    {
        return count($this->getHistory((int)$this->id_lang, false, false, OrderState::FLAG_PAID));
    }

    public function hasBeenShipped()
    {
        return count($this->getHistory((int)$this->id_lang, false, false, OrderState::FLAG_SHIPPED));
    }

    public function isInPreparation()
    {
        return count($this->getHistory((int)$this->id_lang, Configuration::get('PS_OS_PROCESSING')));
    }

    /**
     * Checks if the current order status is paid and shipped
     *
     * @return bool
     */
    public function isPaidAndShipped()
    {
        $order_state = $this->getCurrentOrderState();
        if ($order_state && $order_state->paid && $order_state->shipped) {
            return true;
        }
        return false;
    }

    /**
     * Get customer orders
     *
     * @param int $id_customer Customer id
     * @param bool $show_hidden_status Display or not hidden order statuses
     * @param bool $skip_id_address_invoice Skip orders from this id_address_invoice
     * @return array Customer orders
     */
    public static function getCustomerOrders($id_customer, $show_hidden_status = false, ?Context $context = null, $id_address_invoice = null, $skip_address = 0)
    {
        if (!$context) {
            $context = Context::getContext();
        }

        $sql = 'SELECT o.*, (SELECT SUM(od.`product_quantity`) FROM `'._DB_PREFIX_.'order_detail` od WHERE od.`id_order` = o.`id_order`) nb_products
        FROM `'._DB_PREFIX_.'orders` o
        WHERE o.`id_customer` = '.(int)$id_customer;

        // if you want orders from / not from a specific id_address_invoice
        if (!is_null($id_address_invoice)) {
            $sql .= ' AND o.`id_address_invoice`';
            $sql .= ($skip_address ? ' != ' : ' = ').(int)$id_address_invoice;
        }

        $sql .= Shop::addSqlRestriction(Shop::SHARE_ORDER).'
        GROUP BY o.`id_order`
        ORDER BY o.`date_add` DESC';

        $res = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS($sql);
        if (!$res) {
            return array();
        }

        foreach ($res as $key => $val) {
            $res2 = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS('
				SELECT os.`id_order_state`, osl.`name` AS order_state, os.`invoice`, os.`color` as order_state_color
				FROM `'._DB_PREFIX_.'order_history` oh
				LEFT JOIN `'._DB_PREFIX_.'order_state` os ON (os.`id_order_state` = oh.`id_order_state`)
				INNER JOIN `'._DB_PREFIX_.'order_state_lang` osl ON (os.`id_order_state` = osl.`id_order_state` AND osl.`id_lang` = '.(int)$context->language->id.')
			WHERE oh.`id_order` = '.(int)$val['id_order'].(!$show_hidden_status ? ' AND os.`hidden` != 1' : '').'
				ORDER BY oh.`date_add` DESC, oh.`id_order_history` DESC
			LIMIT 1');

            if ($res2) {
                $res[$key] = array_merge($res[$key], $res2[0]);
            }
        }
        return $res;
    }

    public static function getOrdersIdByDate($date_from, $date_to, $id_customer = null, $type = null)
    {
        $sql = 'SELECT `id_order`
				FROM `'._DB_PREFIX_.'orders`
				WHERE DATE_ADD(date_upd, INTERVAL -1 DAY) <= \''.pSQL($date_to).'\' AND date_upd >= \''.pSQL($date_from).'\'
					'.Shop::addSqlRestriction()
                    .($type ? ' AND `'.bqSQL($type).'_number` != 0' : '')
                    .($id_customer ? ' AND id_customer = '.(int)$id_customer : '');
        $result = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS($sql);

        $orders = array();
        foreach ($result as $order) {
            $orders[] = (int)$order['id_order'];
        }
        return $orders;
    }

    public static function getOrdersWithInformations($limit = null, ?Context $context = null, $applyHotelRestriction = false)
    {
        if (!$context) {
            $context = Context::getContext();
        }

        $hotelJoin = '';
        $hotelRestriction = '';
        $groupBy = '';
        if ($applyHotelRestriction) {
            $hotelJoin = ' INNER JOIN `'._DB_PREFIX_.'htl_booking_detail` hbd ON (hbd.`id_order` = o.`id_order`)';
            $hotelRestriction = HotelBranchInformation::addHotelRestriction(false, 'hbd');
            $groupBy = ' GROUP BY o.`id_order`';
        }

        $sql = 'SELECT *, (
					SELECT osl.`name`
					FROM `'._DB_PREFIX_.'order_state_lang` osl
					WHERE osl.`id_order_state` = o.`current_state`
					AND osl.`id_lang` = '.(int)$context->language->id.'
					LIMIT 1
				) AS `state_name`, o.`date_add` AS `date_add`, o.`date_upd` AS `date_upd`
				FROM `'._DB_PREFIX_.'orders` o
				LEFT JOIN `'._DB_PREFIX_.'customer` c ON (c.`id_customer` = o.`id_customer`)
				'.$hotelJoin.'
				WHERE 1
					'.Shop::addSqlRestriction(false, 'o').'
					'.$hotelRestriction.'
				'.$groupBy.'
				ORDER BY o.`date_add` DESC
				'.((int)$limit ? 'LIMIT 0, '.(int)$limit : '');
        return Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS($sql);
    }

    /**
     * @deprecated since 1.5.0.2
     *
     * @param $date_from
     * @param $date_to
     * @param $id_customer
     * @param $type
     *
     * @return array
     */
    public static function getOrdersIdInvoiceByDate($date_from, $date_to, $id_customer = null, $type = null)
    {
        Tools::displayAsDeprecated();
        $sql = 'SELECT `id_order`
				FROM `'._DB_PREFIX_.'orders`
				WHERE DATE_ADD(invoice_date, INTERVAL -1 DAY) <= \''.pSQL($date_to).'\' AND invoice_date >= \''.pSQL($date_from).'\'
					'.Shop::addSqlRestriction()
                    .($type ? ' AND `'.bqSQL($type).'_number` != 0' : '')
                    .($id_customer ? ' AND id_customer = '.(int)$id_customer : '').
                ' ORDER BY invoice_date ASC';
        $result = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS($sql);

        $orders = array();
        foreach ($result as $order) {
            $orders[] = (int)$order['id_order'];
        }
        return $orders;
    }

    /**
     * @deprecated 1.5.0.3
     *
     * @param $id_order_state
     * @return array
     */
    public static function getOrderIdsByStatus($id_order_state)
    {
        Tools::displayAsDeprecated();
        $sql = 'SELECT id_order
				FROM '._DB_PREFIX_.'orders o
				WHERE o.`current_state` = '.(int)$id_order_state.'
				'.Shop::addSqlRestriction(false, 'o').'
				ORDER BY invoice_date ASC';
        $result = Db::getInstance(_PS_USE_SQL_SLAVE_)->executeS($sql);

        $orders = array();
        foreach ($result as $order) {
            $orders[] = (int)$order['id_order'];
        }
        return $orders;
    }

    /**
     * Get product total without taxes
     *
     * @return Product total without taxes
     */
    public function getTotalProductsWithoutTaxes(
        $products = false,
        $bookingProducts = null,
        $selling_preference_type = null,
        $product_auto_add = null,
        $product_price_addition_type = null,
        $ids_order_detail = [],
    ) {
        // update
        if (!$products) {
            $products = $this->getProductsDetail($bookingProducts, $selling_preference_type, $product_auto_add, $product_price_addition_type, $ids_order_detail);
        }

        $return = 0;
        foreach ($products as $row) {
            $return += $row['total_price_tax_excl'];
        }

        return $return;
    }

    /**
     * Get product total with taxes
     *
     * @return Product total with taxes
     */
    public function getTotalProductsWithTaxes(
        $products = false,
        $bookingProducts = null,
        $selling_preference_type = null,
        $product_auto_add = null,
        $product_price_addition_type = null,
        $ids_order_detail = [],
        $includeTourismTax = true
    ) {
        /* Retro-compatibility (now set directly on the validateOrder() method) */
        if (!$products) {
            $products = $this->getProductsDetail($bookingProducts, $selling_preference_type, $product_auto_add, $product_price_addition_type, $ids_order_detail);
        }

        $tourismTaxByOrderDetail = array();
        if (!$includeTourismTax && $products) {
            $tourismTaxByOrderDetail = OrderTaxDetail::getAmountsByOrderDetail((int) $this->id);
        }

        $return = 0;
        foreach ($products as $row) {
            $return += $row['total_price_tax_incl'];
            if (!$includeTourismTax) {
                $return -= isset($tourismTaxByOrderDetail[$row['id_order_detail']]) ? $tourismTaxByOrderDetail[$row['id_order_detail']] : 0;
            }
        }

        return $return;
    }

    /**
     * used to cache order customer
     */
    protected $cacheCustomer = null;

    /**
     * Get order customer
     *
     * @return Customer $customer
     */
    public function getCustomer()
    {
        if (is_null($this->cacheCustomer)) {
            $this->cacheCustomer = new Customer((int)$this->id_customer);
        }

        return $this->cacheCustomer;
    }

    /**
     * Get customer orders number
     *
     * @param int $id_customer Customer id
     * @return array Customer orders number
     */
    public static function getCustomerNbOrders($id_customer)
    {
        $sql = 'SELECT COUNT(`id_order`) AS nb
				FROM `'._DB_PREFIX_.'orders`
				WHERE `id_customer` = '.(int)$id_customer
                    .Shop::addSqlRestriction();
        $result = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow($sql);

        return isset($result['nb']) ? $result['nb'] : 0;
    }

    /**
     * Get an order by its cart id
     *
     * @param int $id_cart Cart id
     * @return array Order details
     */
    public static function getOrderByCartId($id_cart)
    {
        $sql = 'SELECT `id_order`
				FROM `'._DB_PREFIX_.'orders`
				WHERE `id_cart` = '.(int)$id_cart
                    .Shop::addSqlRestriction();
        $result = Db::getInstance()->getRow($sql);

        return isset($result['id_order']) ? $result['id_order'] : false;
    }

    /**
     * @deprecated 1.5.0.1
     * @see Order::addCartRule()
     * @param int $id_cart_rule
     * @param string $name
     * @param float $value
     * @return bool
     */
    public function addDiscount($id_cart_rule, $name, $value)
    {
        Tools::displayAsDeprecated();
        return Order::addCartRule($id_cart_rule, $name, array('tax_incl' => $value, 'tax_excl' => '0.00'));
    }

    /**
     * @since 1.5.0.1
     * @param int $id_cart_rule
     * @param string $name
     * @param array $values
     * @param int $id_order_invoice
     * @return bool
     */
    public function addCartRule($id_cart_rule, $name, $values, $id_order_invoice = 0, $free_shipping = null)
    {
        $order_cart_rule = new OrderCartRule();
        $order_cart_rule->id_order = $this->id;
        $order_cart_rule->id_cart_rule = $id_cart_rule;
        $order_cart_rule->id_order_invoice = $id_order_invoice;
        $order_cart_rule->name = $name;
        $order_cart_rule->value = $values['tax_incl'];
        $order_cart_rule->value_tax_excl = $values['tax_excl'];
        if ($free_shipping === null) {
            $cart_rule = new CartRule($id_cart_rule);
            $free_shipping = $cart_rule->free_shipping;
        }
        $order_cart_rule->free_shipping = (int)$free_shipping;
        $order_cart_rule->add();
    }

    public function getNumberOfDays()
    {
        $nb_return_days = (int)Configuration::get('PS_ORDER_RETURN_NB_DAYS', null, null, $this->id_shop);
        if (!$nb_return_days) {
            return true;
        }
        $result = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow('
		SELECT TO_DAYS("'.date('Y-m-d').' 00:00:00") - TO_DAYS(`delivery_date`)  AS days FROM `'._DB_PREFIX_.'orders`
		WHERE `id_order` = '.(int)$this->id);
        if ($result['days'] <= $nb_return_days) {
            return true;
        }
        return false;
    }

    /**
     * Can this order be returned by the client?
     * @return bool
    */
    public function isReturnable()
    {
        $vatAddress = new Address((int)$this->id_address_tax);
        if ($vatAddress->id_hotel) {
            $objHotelBranch = new HotelBranchInformation($vatAddress->id_hotel);

            // check if global as well as hotel refund is allowed
            return (Configuration::get('WK_ORDER_REFUND_ALLOWED') && $objHotelBranch->active_refund);
        } else {
            return Configuration::get('WK_ORDER_REFUND_ALLOWED');
        }
        return false;
    }

    public static function getLastInvoiceNumber()
    {
        $sql = 'SELECT MAX(`number`) FROM `'._DB_PREFIX_.'order_invoice`';
        if (Configuration::get('PS_INVOICE_RESET')) {
            $sql .= ' WHERE DATE_FORMAT(`date_add`, "%Y") = '.(int)date('Y');
        }
        return Db::getInstance()->getValue($sql);
    }

    public static function setLastInvoiceNumber($order_invoice_id, $id_shop)
    {
        if (!$order_invoice_id) {
            return false;
        }

        $number = Configuration::get('PS_INVOICE_START_NUMBER', null, null, $id_shop);
        // If invoice start number has been set, you clean the value of this configuration
        if ($number) {
            Configuration::updateValue('PS_INVOICE_START_NUMBER', false, false, null, $id_shop);
        }

        $sql = 'UPDATE `'._DB_PREFIX_.'order_invoice` SET number =';

        if ($number) {
            $sql .= (int)$number;
        } else {
            // Find the next number
            $new_number_sql = 'SELECT (MAX(`number`) + 1) AS new_number
                FROM `'._DB_PREFIX_.'order_invoice`'.(Configuration::get('PS_INVOICE_RESET') ?
                ' WHERE DATE_FORMAT(`date_add`, "%Y") = '.(int)date('Y') : '');
            $new_number = DB::getInstance()->getValue($new_number_sql);

            $sql .= (int)$new_number;
        }

        $sql .= ' WHERE `id_order_invoice` = '.(int)$order_invoice_id;

        return Db::getInstance()->execute($sql);
    }

    public function getInvoiceNumber($order_invoice_id)
    {
        if (!$order_invoice_id) {
            return false;
        }

        return Db::getInstance()->getValue('
			SELECT `number`
			FROM `'._DB_PREFIX_.'order_invoice`
			WHERE `id_order_invoice` = '.(int)$order_invoice_id);
    }

    /**
     * This method allows to generate first invoice of the current order
     */
    public function setInvoice($use_existing_payment = false)
    {
        if (!$this->hasInvoice()) {
            if ($id = (int)$this->getOrderInvoiceIdIfHasDelivery()) {
                $order_invoice = new OrderInvoice($id);
            } else {
                $order_invoice = new OrderInvoice();
            }
            $order_invoice->id_order = $this->id;
            if (!$id) {
                $order_invoice->number = 0;
            }

            // Save Order invoice

            Order::setInvoiceDetails($order_invoice);

            if (Configuration::get('PS_INVOICE')) {
                $this->setLastInvoiceNumber($order_invoice->id, $this->id_shop);
            }

            // Update order_carrier
            $id_order_carrier = Db::getInstance()->getValue('
				SELECT `id_order_carrier`
				FROM `'._DB_PREFIX_.'order_carrier`
				WHERE `id_order` = '.(int)$order_invoice->id_order.'
				AND (`id_order_invoice` IS NULL OR `id_order_invoice` = 0)');

            if ($id_order_carrier) {
                $order_carrier = new OrderCarrier($id_order_carrier);
                $order_carrier->id_order_invoice = (int)$order_invoice->id;
                $order_carrier->update();
            }

            // Update order detail
            Db::getInstance()->execute('
				UPDATE `'._DB_PREFIX_.'order_detail`
				SET `id_order_invoice` = '.(int)$order_invoice->id.'
				WHERE `id_order` = '.(int)$order_invoice->id_order);
            Cache::clean('objectmodel_OrderDetail_*');

            // Update order payment
            if ($use_existing_payment) {
                $id_order_payments = Db::getInstance()->executeS('
					SELECT DISTINCT op.id_order_payment, opd.id_order_payment_detail
					FROM `'._DB_PREFIX_.'order_payment` op
					INNER JOIN `'._DB_PREFIX_.'orders` o ON (o.reference = op.order_reference)
					LEFT JOIN `'._DB_PREFIX_.'order_payment_detail` opd ON (op.id_order_payment = opd.id_order_payment)
					LEFT JOIN `'._DB_PREFIX_.'order_invoice_payment` oip ON (oip.id_order_payment = op.id_order_payment)
					WHERE (oip.id_order != '.(int)$order_invoice->id_order.' OR oip.id_order IS NULL) AND o.id_order = '.(int)$order_invoice->id_order.'
                    AND opd.`id_order` = '.$order_invoice->id_order);

                if (count($id_order_payments)) {
                    foreach ($id_order_payments as $order_payment) {
                        Db::getInstance()->execute('
							INSERT INTO `'._DB_PREFIX_.'order_invoice_payment`
							SET
								`id_order_invoice` = '.(int)$order_invoice->id.',
								`id_order_payment_detail` = '.(int)$order_payment['id_order_payment_detail'].',
								`id_order_payment` = '.(int)$order_payment['id_order_payment'].',
								`id_order` = '.(int)$order_invoice->id_order);
                    }
                    // Clear cache
                    Cache::clean('order_invoice_paid_*');
                }
            }
            // Update order cart rule
            Db::getInstance()->execute('
				UPDATE `'._DB_PREFIX_.'order_cart_rule`
				SET `id_order_invoice` = '.(int)$order_invoice->id.'
				WHERE `id_order` = '.(int)$order_invoice->id_order);

            // Keep it for backward compatibility, to remove on 1.6 version
            $this->invoice_date = $order_invoice->date_add;

            if (Configuration::get('PS_INVOICE')) {
                $this->invoice_number = $this->getInvoiceNumber($order_invoice->id);
                $invoice_number = Hook::exec('actionSetInvoice', array(
                    get_class($this) => $this,
                    get_class($order_invoice) => $order_invoice,
                    'use_existing_payment' => (bool)$use_existing_payment
                ));

                if (is_numeric($invoice_number)) {
                    $this->invoice_number = (int)$invoice_number;
                } else {
                    $this->invoice_number = $this->getInvoiceNumber($order_invoice->id);
                }
            }

            $this->update();
        }
    }

    /**
     * This method allows to fulfill the object order_invoice with sales figures
     */
    protected function setInvoiceDetails($order_invoice)
    {
        if (!$order_invoice || !is_object($order_invoice)) {
            return;
        }

        $address = new Address((int)$this->id_address_tax);
        $carrier = new Carrier((int)$this->id_carrier);
        $tax_calculator = $carrier->getTaxCalculator($address);
        $order_invoice->total_discount_tax_excl = $this->total_discounts_tax_excl;
        $order_invoice->total_discount_tax_incl = $this->total_discounts_tax_incl;
        $order_invoice->total_paid_tax_excl = $this->total_paid_tax_excl;
        $order_invoice->total_paid_tax_incl = $this->total_paid_tax_incl;
        $order_invoice->total_products = $this->total_products;
        $order_invoice->total_products_wt = $this->total_products_wt;
        $order_invoice->total_shipping_tax_excl = $this->total_shipping_tax_excl;
        $order_invoice->total_shipping_tax_incl = $this->total_shipping_tax_incl;
        $order_invoice->shipping_tax_computation_method = $tax_calculator->computation_method;
        $order_invoice->total_wrapping_tax_excl = $this->total_wrapping_tax_excl;
        $order_invoice->total_wrapping_tax_incl = $this->total_wrapping_tax_incl;
        $order_invoice->save();

        if (Configuration::get('PS_ATCP_SHIPWRAP')) {
            $wrapping_tax_calculator = Adapter_ServiceLocator::get('AverageTaxOfProductsTaxCalculator')->setIdOrder($this->id);
        } else {
            $wrapping_tax_manager = TaxManagerFactory::getManager($address, (int)Configuration::get('PS_GIFT_WRAPPING_TAX_RULES_GROUP'));
            $wrapping_tax_calculator = $wrapping_tax_manager->getTaxCalculator();
        }

        $order_invoice->saveCarrierTaxCalculator(
            $tax_calculator->getTaxesAmount(
                $order_invoice->total_shipping_tax_excl,
                $order_invoice->total_shipping_tax_incl,
                _PS_PRICE_COMPUTE_PRECISION_,
                $this->round_mode
            )
        );
        $order_invoice->saveWrappingTaxCalculator(
            $wrapping_tax_calculator->getTaxesAmount(
                $order_invoice->total_wrapping_tax_excl,
                $order_invoice->total_wrapping_tax_incl,
                _PS_PRICE_COMPUTE_PRECISION_,
                $this->round_mode
            )
        );
    }

    /**
     * This method allows to generate first delivery slip of the current order
     */
    public function setDeliverySlip()
    {
        if (!$this->hasInvoice()) {
            $order_invoice = new OrderInvoice();
            $order_invoice->id_order = $this->id;
            $order_invoice->number = 0;
            $this->setInvoiceDetails($order_invoice);
            $this->delivery_date = $order_invoice->date_add;
            $this->delivery_number = $this->getDeliveryNumber($order_invoice->id);
            $this->update();
        }
    }

    public function setDeliveryNumber($order_invoice_id, $id_shop)
    {
        if (!$order_invoice_id) {
            return false;
        }

        $id_shop = shop::getTotalShops() > 1 ? $id_shop : null;

        $number = Configuration::get('PS_DELIVERY_NUMBER', null, null, $id_shop);
        // If delivery slip start number has been set, you clean the value of this configuration
        if ($number) {
            Configuration::updateValue('PS_DELIVERY_NUMBER', false, false, null, $id_shop);
        }

        $sql = 'UPDATE `'._DB_PREFIX_.'order_invoice` SET delivery_number =';

        if ($number) {
            $sql .= (int)$number;
        } else {
            $sql .= '(SELECT new_number FROM (SELECT (MAX(`delivery_number`) + 1) AS new_number
			FROM `'._DB_PREFIX_.'order_invoice`) AS result)';
        }

        $sql .= ' WHERE `id_order_invoice` = '.(int)$order_invoice_id;

        return Db::getInstance()->execute($sql);
    }

    public function getDeliveryNumber($order_invoice_id)
    {
        if (!$order_invoice_id) {
            return false;
        }

        return Db::getInstance()->getValue('
			SELECT `delivery_number`
			FROM `'._DB_PREFIX_.'order_invoice`
			WHERE `id_order_invoice` = '.(int)$order_invoice_id);
    }

    public function setDelivery()
    {
        // Get all invoice
        $order_invoice_collection = $this->getInvoicesCollection();
        foreach ($order_invoice_collection as $order_invoice) {
            /** @var OrderInvoice $order_invoice */
            if ($order_invoice->delivery_number) {
                continue;
            }

            // Set delivery number on invoice
            $order_invoice->delivery_number = 0;
            $order_invoice->delivery_date = date('Y-m-d H:i:s');
            // Update Order Invoice
            $order_invoice->update();
            $this->setDeliveryNumber($order_invoice->id, $this->id_shop);
            $this->delivery_number = $this->getDeliveryNumber($order_invoice->id);
        }

        // Keep it for backward compatibility, to remove on 1.6 version
        // Set delivery date
        $this->delivery_date = date('Y-m-d H:i:s');
        // Update object
        $this->update();
    }

    public static function getByDelivery($id_delivery)
    {
        $sql = 'SELECT id_order
				FROM `'._DB_PREFIX_.'orders`
				WHERE `delivery_number` = '.(int)$id_delivery.'
				'.Shop::addSqlRestriction();
        $res = Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow($sql);
        return new Order((int)$res['id_order']);
    }

    /**
     * Get a collection of orders using reference
     *
     * @since 1.5.0.14
     *
     * @param string $reference
     * @return PrestaShopCollection Collection of Order
     */
    public static function getByReference($reference)
    {
        $orders = new PrestaShopCollection('Order');
        $orders->where('reference', '=', $reference);
        return $orders;
    }

    public function getTotalWeight()
    {
        $result = Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue('
		SELECT SUM(product_weight * product_quantity)
		FROM '._DB_PREFIX_.'order_detail
		WHERE id_order = '.(int)$this->id);
        return (float)$result;
    }

    /**
     *
     * @param int $id_invoice
     * @deprecated 1.5.0.1
     */
    public static function getInvoice($id_invoice)
    {
        Tools::displayAsDeprecated();
        return Db::getInstance(_PS_USE_SQL_SLAVE_)->getRow('
		SELECT `invoice_number`, `id_order`
		FROM `'._DB_PREFIX_.'orders`
		WHERE invoice_number = '.(int)$id_invoice);
    }

    public function isAssociatedAtGuest($email)
    {
        if (!$email) {
            return false;
        }
        $sql = 'SELECT COUNT(*)
				FROM `'._DB_PREFIX_.'orders` o
				LEFT JOIN `'._DB_PREFIX_.'customer` c ON (c.`id_customer` = o.`id_customer`)
				WHERE o.`id_order` = '.(int)$this->id.'
					AND c.`email` = \''.pSQL($email).'\'
					AND c.`is_guest` = 1
					'.Shop::addSqlRestriction(false, 'c');
        return (bool)Db::getInstance()->getValue($sql);
    }

    /**
     * @param int $id_order
     * @param int $id_customer optionnal
     * @return int id_cart
     */
    public static function getCartIdStatic($id_order, $id_customer = 0)
    {
        return (int)Db::getInstance(_PS_USE_SQL_SLAVE_)->getValue('
			SELECT `id_cart`
			FROM `'._DB_PREFIX_.'orders`
			WHERE `id_order` = '.(int)$id_order.'
			'.($id_customer ? 'AND `id_customer` = '.(int)$id_customer : ''));
    }

    public function getWsOrderRows()
    {
        $query = '
			SELECT
			`id_order_detail` as `id`,
			`product_id`,
			`product_price`,
			`id_order`,
			`product_attribute_id`,
			`product_quantity`,
			`product_name`,
			`product_reference`,
			`product_ean13`,
			`product_upc`,
			`unit_price_tax_incl`,
			`unit_price_tax_excl`
			FROM `'._DB_PREFIX_.'order_detail`
			WHERE id_order = '.(int)$this->id;
        $result = Db::getInstance()->executeS($query);
        return $result;
    }

    /** Set current order status
     * @param int $id_order_state
     * @param int $id_employee (/!\ not optional except for Webservice.
     */
    public function setCurrentState($id_order_state, $id_employee = 0)
    {
        if (empty($id_order_state)) {
            return false;
        }
        $history = new OrderHistory();
        $history->id_order = (int)$this->id;
        $history->id_employee = (int)$id_employee;
        $history->changeIdOrderState((int)$id_order_state, $this);
        $res = Db::getInstance()->getRow('
			SELECT `invoice_number`, `invoice_date`, `delivery_number`, `delivery_date`
			FROM `'._DB_PREFIX_.'orders`
			WHERE `id_order` = '.(int)$this->id);
        $this->invoice_date = $res['invoice_date'];
        $this->invoice_number = $res['invoice_number'];
        $this->delivery_date = $res['delivery_date'];
        $this->delivery_number = $res['delivery_number'];
        $this->update();

        $history->addWithemail();
    }

    public function addWs($autodate = true, $null_values = false)
    {
        /** @var PaymentModule $payment_module */
        $paymentModule = new WebserviceOrder();
        $paymentModule->orderSource = $this->source;
        $customer = new Customer($this->id_customer);

        $extraVars = array();
        if (isset($this->transaction_id)) {
            $extraVars['transaction_id'] = $this->transaction_id;
        }

        if ($this->total_paid_real > 0) {
            $orderStatus = Configuration::get('PS_OS_REMOTE_PAYMENT_ACCEPTED');
        } else {
            $orderStatus = Configuration::get('PS_OS_AWAITING_REMOTE_PAYMENT');
        }

        $paymentModule->validateOrder(
            $this->id_cart,
            $orderStatus,
            $this->total_paid,
            $paymentModule->displayName,
            'Order created by API request',
            $extraVars,
            null,
            false,
            $customer->secure_key
        );

        $this->id = $paymentModule->currentOrder;

        return true;
    }

    public function deleteAssociations()
    {
        return (Db::getInstance()->execute('
				DELETE FROM `'._DB_PREFIX_.'order_detail`
				WHERE `id_order` = '.(int)$this->id) !== false);
    }

    /**
     * This method return the ID of the previous order
     * @since 1.5.0.1
     * @return int
     */
    public function getPreviousOrderId()
    {
        return Db::getInstance()->getValue('
			SELECT id_order
			FROM '._DB_PREFIX_.'orders
			WHERE id_order < '.(int)$this->id
            .Shop::addSqlRestriction().'
			ORDER BY id_order DESC');
    }

    /**
     * This method return the ID of the next order
     * @since 1.5.0.1
     * @return int
     */
    public function getNextOrderId()
    {
        return Db::getInstance()->getValue('
			SELECT id_order
			FROM '._DB_PREFIX_.'orders
			WHERE id_order > '.(int)$this->id
            .Shop::addSqlRestriction().'
			ORDER BY id_order ASC');
    }

    /**
     * Get the an order detail list of the current order
     * @return array
     */
    public function getOrderDetailList()
    {
        return OrderDetail::getList($this->id);
    }

    /**
     * Gennerate a unique reference for orders generated with the same cart id
     * This references, is usefull for check payment
     *
     * @return String
     */
    public static function generateReference()
    {
        return strtoupper(Tools::passwdGen(9, 'NO_NUMERIC'));
    }

    public function orderContainProduct($id_product)
    {
        $product_list = $this->getOrderDetailList();
        foreach ($product_list as $product) {
            if ($product['product_id'] == (int)$id_product) {
                return true;
            }
        }
        return false;
    }
    /**
     * This method returns true if at least one order details uses the
     * One After Another tax computation method.
     *
     * @since 1.5.0.1
     * @return bool
     */
    public function useOneAfterAnotherTaxComputationMethod()
    {
        // if one of the order details use the tax computation method the display will be different
        return Db::getInstance()->getValue('
            SELECT od.`tax_computation_method`
            FROM `'._DB_PREFIX_.'order_tax_detail` odt
            LEFT JOIN `'._DB_PREFIX_.'order_detail` od ON (od.`id_order_detail` = odt.`id_order_detail`)
            WHERE od.`id_order` = '.(int)$this->id.'
            AND od.`tax_computation_method` = '.(int)TaxCalculator::ONE_AFTER_ANOTHER_METHOD.'
            AND NOT EXISTS (SELECT 1 FROM `'._DB_PREFIX_.'tax` tc WHERE tc.`id_tax` = odt.`id_tax` AND tc.`is_tourism_tax` = 1)'
        );
    }

    /**
     * This method allows to get all Order Payment for the current order
     * @since 1.5.0.1
     * @return PrestaShopCollection Collection of OrderPayment
     */
    public function getOrderPaymentCollection()
    {
        $order_payments = new PrestaShopCollection('OrderPayment');
        $order_payments->where('order_reference', '=', $this->reference);
        return $order_payments;
    }

    /**
     * This method allows to get all Order Payment detail for the current order
     * @since 1.5.0.1
     * @return array of OrderPaymentDetails
     */
    public function getOrderPaymentDetail()
    {
        return Db::getInstance()->executeS('
            SELECT opd.`amount` as `real_paid_amount`, opd.*, op.*
            FROM `'._DB_PREFIX_.'order_payment_detail` opd
            INNER JOIN `'._DB_PREFIX_.'order_payment` op ON (opd.`id_order_payment` = op.`id_order_payment`)
            WHERE `id_order` = '.(int) $this->id
        );
    }

    /**
     *
     * This method allows to add a payment to the current order
     * @since 1.5.0.1
     * @param float $amount_paid
     * @param string $payment_method
     * @param string $payment_transaction_id
     * @param Currency $currency
     * @param string $date
     * @param OrderInvoice $order_invoice
     * @param bool $update_payment_detail :: if false, be sure to add payment detail in payment detail table
     * @param bool $sync_order_status :: if true, order status is updated according to the due amount after the payment is added
     * @return bool
     */
    public function addOrderPayment($amount_paid, $payment_method = null, $payment_transaction_id = null, $currency = null, $date = null, $order_invoice = null, $payment_type = null, $update_payment_detail = true, $sync_order_status = true)
    {
        $order_payment = new OrderPayment();
        $order_payment->order_reference = $this->reference;
        $order_payment->id_currency = ($currency ? $currency->id : $this->id_currency);
        // we kept the currency rate for historization reasons
        $order_payment->conversion_rate = (
            $currency ?
            $currency->conversion_rate :
            (new Currency($this->id_currency))->getConversationRate()
        );
        // if payment_method is define, we used this
        $order_payment->payment_method = ($payment_method ? $payment_method : $this->payment);
        $order_payment->payment_type = ($payment_type ? $payment_type : $this->payment_type);
        $order_payment->transaction_id = $payment_transaction_id;
        $order_payment->amount = $amount_paid;
        $order_payment->date_add = ($date ? $date : null);

        // Add time to the date if needed
        if ($order_payment->date_add != null && preg_match('/^[0-9]+-[0-9]+-[0-9]+$/', $order_payment->date_add)) {
            $order_payment->date_add .= ' '.date('H:i:s');
        }

        // We put autodate parameter of add method to true if date_add field is null
        if ($res = $order_payment->add(is_null($order_payment->date_add))) {
            if ($update_payment_detail) {
                $res = $res && $this->addOrderPaymentDetail($order_payment, $amount_paid, $order_invoice);
            }
        }

        // Whenever payment is adding in any order then set a cumulative conversion rate for the payment currency in the order
        if ($avgConversionRate = $order_payment->getAverageConversionRate($this->reference, $this->id_currency)) {
            $this->conversion_rate = $avgConversionRate;
        }
        $this->save();

        // Payment detail must be saved to get the correct paid amount, so sync only in that case
        if ($res && $update_payment_detail && $sync_order_status) {
            $this->syncPaymentStatus();
        }

        return $res;
    }

    /**
     * Set the order status according to the due amount of the order and the overbooking state of its rooms.
     *
     * The status group is decided from the order state at the time of the sync:
     * - the order has an overbooked room: Overbooking Not paid / Partial / Paid;
     * - no overbooked room and the order is in a remote payment status: Awaiting remote payment /
     *   Partial payment accepted / Remote payment accepted;
     * - no overbooked room and the order is in an overbooking status: the group the order was in before it
     *   was overbooked (remote payment or normal);
     * - otherwise: Awaiting payment / Partial payment accepted / Payment accepted.
     * Orders in Processing in progress are kept as they are until some payment is received.
     * Orders in any other status (refunded, cancelled, no-show, error etc.) are left untouched.
     *
     * @param bool $useEmail whether to email the customer about the change
     * @return bool whether the order status was actually changed
     */
    public function syncPaymentStatus($useEmail = false)
    {
        $statusGroups = $this->getPaymentStatusGroups();

        // Only payment related statuses are synced, any other status is left untouched
        $currentGroupKey = $this->getPaymentStatusGroupKey((int) $this->current_state);

        // Processing in progress is an in-flight status, it is kept as it is until some payment is received
        $isInFlight = ((int) $this->current_state == (int) Configuration::get('PS_OS_PROCESSING'));
        if ($isInFlight) {
            if (Tools::ps_round($this->total_paid_real, _PS_PRICE_COMPUTE_PRECISION_) <= 0) {
                return false;
            }
            $currentGroupKey = 'normal';
        }

        if (!$currentGroupKey) {
            return false;
        }

        $idOrderState = $this->getPaymentLevelStatus(
            $statusGroups[$this->getPaymentStatusGroupToApply($currentGroupKey)]
        );

        return $this->changeStatusFromPaymentSync($idOrderState, $useEmail);
    }

    /**
     * Set the order status according to its refund state if the order is completely refunded, cancelled
     * or no-show, otherwise according to its due amount and overbooking state.
     * To be called after any change which may impact the order status (order edit, room reallocation/swap,
     * overbooking resolution, room status change, refund etc.).
     *
     * @param bool $useEmail whether to email the customer about the change
     * @return bool whether the order status was actually changed
     */
    public function syncOrderStatus($useEmail = false)
    {
        if ($this->getOrderCompleteRefundStatus()) {
            return $this->syncRefundStatus($useEmail);
        }

        return $this->syncPaymentStatus($useEmail);
    }

    /**
     * Get the payment related order statuses by group (normal, overbooking, remote payment) and payment level
     * (awaiting, partial, complete).
     *
     * @return array
     */
    protected function getPaymentStatusGroups()
    {
        return array(
            'normal' => array(
                'awaiting' => (int) Configuration::get('PS_OS_AWAITING_PAYMENT'),
                'partial' => (int) Configuration::get('PS_OS_PARTIAL_PAYMENT_ACCEPTED'),
                'complete' => (int) Configuration::get('PS_OS_PAYMENT_ACCEPTED'),
            ),
            'overbooking' => array(
                'awaiting' => (int) Configuration::get('PS_OS_OVERBOOKING_UNPAID'),
                'partial' => (int) Configuration::get('PS_OS_OVERBOOKING_PARTIAL_PAID'),
                'complete' => (int) Configuration::get('PS_OS_OVERBOOKING_PAID'),
            ),
            // there is no partial remote payment status, so the normal partial payment status is used
            'remote' => array(
                'awaiting' => (int) Configuration::get('PS_OS_AWAITING_REMOTE_PAYMENT'),
                'partial' => (int) Configuration::get('PS_OS_PARTIAL_PAYMENT_ACCEPTED'),
                'complete' => (int) Configuration::get('PS_OS_REMOTE_PAYMENT_ACCEPTED'),
            ),
        );
    }

    /**
     * Get the key of the payment status group an order status belongs to.
     * Partial payment accepted is shared by the normal and the remote groups and is returned as normal.
     *
     * @param int $idOrderState
     * @return string|false group key (normal, overbooking, remote) or false if the status is not a payment status
     */
    protected function getPaymentStatusGroupKey($idOrderState)
    {
        if (!$idOrderState) {
            return false;
        }

        foreach ($this->getPaymentStatusGroups() as $groupKey => $group) {
            if (in_array((int) $idOrderState, $group)) {
                return $groupKey;
            }
        }

        return false;
    }

    /**
     * Decide the payment status group to apply to the order, according to its current rooms and status.
     *
     * @param string $currentGroupKey payment status group the order is currently in
     * @return string group key (normal, overbooking, remote)
     */
    protected function getPaymentStatusGroupToApply($currentGroupKey)
    {
        if ($this->hasOverbookedRooms()) {
            return 'overbooking';
        }

        if ($currentGroupKey == 'remote') {
            return 'remote';
        }

        if ($currentGroupKey == 'overbooking') {
            return $this->getPaymentStatusGroupBeforeOverbooking();
        }

        return 'normal';
    }

    /**
     * Check if the order has overbooked rooms which are not cancelled or refunded.
     *
     * @return bool
     */
    public function hasOverbookedRooms()
    {
        $objHotelBookingDetail = new HotelBookingDetail();

        return (bool) $objHotelBookingDetail->getOverbookedRooms((int) $this->id, 0, '', '', 0, 1);
    }

    /**
     * Get the payment status group (normal or remote) the order was in before it was moved to an overbooking
     * status the last time, from the order history.
     *
     * @return string group key (normal, remote)
     */
    protected function getPaymentStatusGroupBeforeOverbooking()
    {
        $history = Db::getInstance()->executeS(
            'SELECT `id_order_state` FROM `'._DB_PREFIX_.'order_history`
            WHERE `id_order` = '.(int) $this->id.'
            ORDER BY `date_add` ASC, `id_order_history` ASC'
        );

        $groupBeforeOverbooking = 'normal';
        $previousGroupKey = false;
        if ($history) {
            foreach ($history as $row) {
                $groupKey = $this->getPaymentStatusGroupKey((int) $row['id_order_state']);
                // the order enters the overbooking group, keep the group it was in before
                if ($groupKey == 'overbooking' && $previousGroupKey != 'overbooking') {
                    $groupBeforeOverbooking = ($previousGroupKey == 'remote') ? 'remote' : 'normal';
                }
                $previousGroupKey = $groupKey;
            }
        }

        return $groupBeforeOverbooking;
    }

    /**
     * Get the status of a payment status group matching the paid amount of the order:
     * nothing paid => awaiting, less than the order total => partial, otherwise => complete.
     *
     * @param array $statusGroup statuses by payment level (awaiting, partial, complete)
     * @return int
     */
    protected function getPaymentLevelStatus($statusGroup)
    {
        // getTotalPaid() rounds to 2 decimals, so use total_paid_real to compare at the configured precision
        $totalPaid = Tools::ps_round($this->total_paid_real, _PS_PRICE_COMPUTE_PRECISION_);
        $orderTotal = Tools::ps_round($this->getOrderTotal(), _PS_PRICE_COMPUTE_PRECISION_);

        if ($totalPaid <= 0 && $orderTotal > 0) {
            return (int) $statusGroup['awaiting'];
        } elseif ($totalPaid < $orderTotal) {
            return (int) $statusGroup['partial'];
        }

        return (int) $statusGroup['complete'];
    }

    /**
     * Change the order status decided from the payments already received, without adding any remaining payment.
     *
     * @param int $idOrderState
     * @param bool $useEmail whether to email the customer about the change
     * @return bool whether the order status was actually changed
     */
    protected function changeStatusFromPaymentSync($idOrderState, $useEmail = false)
    {
        if (!$idOrderState || $idOrderState == (int) $this->current_state) {
            return false;
        }

        $objOrderHistory = new OrderHistory();
        $objOrderHistory->id_order = (int) $this->id;
        $objOrderHistory->id_employee = isset(Context::getContext()->employee->id) ? (int) Context::getContext()->employee->id : 0;
        // status is set according to the payments already received, so no remaining payment must be added
        $objOrderHistory->changeIdOrderState($idOrderState, $this, !$this->hasInvoice(), false);
        $useEmail ? $objOrderHistory->addWithemail() : $objOrderHistory->add();

        return true;
    }

    public function addOrderPaymentDetail(OrderPayment $payment, $amount = null, $order_invoice = null)
    {
        if (Validate::isLoadedObject($payment)) {
            if (is_null($amount)) {
                $amount = $payment->amount;
            }
            $order_payment_detail = new OrderPaymentDetail();
            $order_payment_detail->id_order = $this->id;
            $order_payment_detail->id_order_payment = (int)$payment->id;
            $order_payment_detail->amount = $amount;
            $receipt_number = Configuration::get('PS_PAYMENT_RECEIPTS_START_NUMBER', null, null, $this->id_shop);
            // If payment start number has been set, you clean the value of this configuration
            if ($receipt_number) {
                Configuration::updateValue('PS_PAYMENT_RECEIPTS_START_NUMBER', false, false, null, $this->id_shop);
            }else{
                $receipt_number = OrderPaymentDetail::getLastPaymentReceiptNumber() + 1;
            }

            $order_payment_detail->receipt_number = $receipt_number;
            if ($payment->id_currency == $this->id_currency) {
                $this->total_paid_real += $order_payment_detail->amount;
            } else {
                $this->total_paid_real += Tools::ps_round(
                    Tools::convertPriceFull($order_payment_detail->amount, new Currency($payment->id_currency), new Currency($this->id_currency)),
                    6
                );
            }

            if (!validate::isPrice($this->total_paid_real)) {
                return false;
            }

            if ($order_payment_detail->add() && $this->update()) {
                if (!is_null($order_invoice)) {
                    $res = Db::getInstance()->execute('
                    INSERT INTO `'._DB_PREFIX_.'order_invoice_payment` (`id_order_invoice`, `id_order_payment`, `id_order_payment_detail`, `id_order`)
                    VALUES('.(int)$order_invoice->id.', '.(int)(int)$payment->id.', '.(int)$order_payment_detail->id.', '.(int)$this->id.')');

                    // Clear cache
                    Cache::clean('order_invoice_paid_*');
                }

                return $order_payment_detail->id;
            }
        }
        return false;
    }



    /**
     * Returns the correct product taxes breakdown.
     *
     * Get all documents linked to the current order
     *
     * @since 1.5.0.1
     * @return array
     */
    public function getDocuments()
    {
        $invoices = $this->getInvoicesCollection()->getResults();
        foreach ($invoices as $key => $invoice) {
            if (!$invoice->number) {
                unset($invoices[$key]);
            }
        }
        // $delivery_slips = $this->getDeliverySlipsCollection()->getResults();
        // // @TODO review
        // foreach ($delivery_slips as $key => $delivery) {
        //     $delivery->is_delivery = true;
        //     $delivery->date_add = $delivery->delivery_date;
        //     if (!$invoice->delivery_number) {
        //         unset($delivery_slips[$key]);
        //     }
        // }
        $order_slips = $this->getOrderSlipsCollection()->getResults();

        $documents = array_merge($invoices, $order_slips);
        usort($documents, array('Order', 'sortDocuments'));

        return $documents;
    }

    public function getReturn()
    {
        return OrderReturn::getOrdersReturn($this->id_customer, $this->id);
    }

    /**
     * @return array return all shipping method for the current order
     * state_name sql var is now deprecated - use order_state_name for the state name and carrier_name for the carrier_name
     */
    public function getShipping()
    {
        return Db::getInstance()->executeS('
			SELECT DISTINCT oc.`id_order_invoice`, oc.`weight`, oc.`shipping_cost_tax_excl`, oc.`shipping_cost_tax_incl`, c.`url`, oc.`id_carrier`, c.`name` as `carrier_name`, oc.`date_add`, "Delivery" as `type`, "true" as `can_edit`, oc.`tracking_number`, oc.`id_order_carrier`, osl.`name` as order_state_name, c.`name` as state_name
			FROM `'._DB_PREFIX_.'orders` o
			LEFT JOIN `'._DB_PREFIX_.'order_history` oh
				ON (o.`id_order` = oh.`id_order`)
			LEFT JOIN `'._DB_PREFIX_.'order_carrier` oc
				ON (o.`id_order` = oc.`id_order`)
			LEFT JOIN `'._DB_PREFIX_.'carrier` c
				ON (oc.`id_carrier` = c.`id_carrier`)
			LEFT JOIN `'._DB_PREFIX_.'order_state_lang` osl
				ON (oh.`id_order_state` = osl.`id_order_state` AND osl.`id_lang` = '.(int)Context::getContext()->language->id.')
			WHERE o.`id_order` = '.(int)$this->id.'
			GROUP BY c.id_carrier');
    }


    /**
     *
     * Get all order_slips for the current order
     * @since 1.5.0.2
     * @return PrestaShopCollection Collection of OrderSlip
     */
    public function getOrderSlipsCollection()
    {
        $order_slips = new PrestaShopCollection('OrderSlip');
        $order_slips->where('id_order', '=', $this->id);
        return $order_slips;
    }

    /**
     *
     * Get all invoices for the current order
     * @since 1.5.0.1
     * @return PrestaShopCollection Collection of OrderInvoice
     */
    public function getInvoicesCollection()
    {
        $order_invoices = new PrestaShopCollection('OrderInvoice');
        $order_invoices->where('id_order', '=', $this->id);
        return $order_invoices;
    }

    /**
     *
     * Get all delivery slips for the current order
     * @since 1.5.0.2
     * @return PrestaShopCollection Collection of OrderInvoice
     */
    public function getDeliverySlipsCollection()
    {
        $order_invoices = new PrestaShopCollection('OrderInvoice');
        $order_invoices->where('id_order', '=', $this->id);
        $order_invoices->where('delivery_number', '!=', '0');
        return $order_invoices;
    }

    /**
     * Get all not paid invoices for the current order
     * @since 1.5.0.2
     * @return PrestaShopCollection Collection of Order invoice not paid
     */
    public function getNotPaidInvoicesCollection()
    {
        $invoices = $this->getInvoicesCollection();
        foreach ($invoices as $key => $invoice) {
            /** @var OrderInvoice $invoice */
            if ($invoice->isPaid()) {
                unset($invoices[$key]);
            }
        }

        return $invoices;
    }

    /**
     * Get total paid
     *
     * @since 1.5.0.1
     * @param Currency $currency currency used for the total paid of the current order
     * @return float amount in the $currency
     */
    public function getTotalPaid($currency = null)
    {
        if (!$currency) {
            $currency = new Currency($this->id_currency);
        }

        $total = 0;

        // Retrieve all payments
        $payments = $this->getOrderPaymentDetail();
        foreach ($payments as $payment) {
            /** @var OrderPayment $payment */
            if ($payment['id_currency'] == $currency->id) {
                $total += $payment['real_paid_amount'];
            } else {
                $amount = Tools::convertPrice($payment['real_paid_amount'], $payment['id_currency'], false);
                if ($currency->id == Configuration::get('PS_CURRENCY_DEFAULT', null, null, $this->id_shop)) {
                    $total += $amount;
                } else {
                    $total += Tools::convertPrice($amount, $currency->id, true);
                }
            }
        }

        return Tools::ps_round($total, 2);
    }

    /**
     * Get the sum of total_paid_tax_incl/advance_paid_amount of the orders with similar reference
     * @param integer $getAdvancePaid (send 1 if want total advance paid amount)
     * @return float
     */
    public function getOrdersTotalPaid($getAdvancePaid = 0)
    {
        $sql = 'SELECT';
        if ($getAdvancePaid) {
            $sql .= ' SUM(advance_paid_amount)';
        } else {
            $sql .= ' SUM(total_paid_tax_incl)';
        }
        $sql .=  'FROM `'._DB_PREFIX_.'orders` WHERE `reference` = \''.pSQL($this->reference).
        '\' AND `id_cart` = '.(int)$this->id_cart;

        return Db::getInstance()->getValue($sql);
    }

    /**
     *
     * This method allows to change the shipping cost of the current order
     * @since 1.5.0.1
     * @param float $amount
     * @return bool
     */
    public function updateShippingCost($amount)
    {
        $difference = $amount - $this->total_shipping;
        // if the current amount is same as the new, we return true
        if ($difference == 0) {
            return true;
        }

        // update the total_shipping value
        $this->total_shipping = $amount;
        // update the total of this order
        $this->total_paid += $difference;

        // update database
        return $this->update();
    }

    /**
     * Returns the shipping taxes breakdown
     *
     * @since 1.5.0.1
     * @return array
     */
    public function getShippingTaxesBreakdown()
    {
        $taxes_breakdown = array();

        $shipping_tax_amount = $this->total_shipping_tax_incl - $this->total_shipping_tax_excl;

        if ($shipping_tax_amount > 0) {
            $taxes_breakdown[] = array(
                'rate' => $this->carrier_tax_rate,
                'total_amount' => $shipping_tax_amount
            );
        }

        return $taxes_breakdown;
    }

    /**
     * Returns the wrapping taxes breakdown
     * @todo

     * @since 1.5.0.1
     * @return array
     */
    public function getWrappingTaxesBreakdown()
    {
        $taxes_breakdown = array();
        return $taxes_breakdown;
    }

    /**
     * Returns the ecotax taxes breakdown
     *
     * @since 1.5.0.1
     * @return array
     */
    public function getEcoTaxTaxesBreakdown()
    {
        return Db::getInstance()->executeS('
		SELECT `ecotax_tax_rate`, SUM(`ecotax`) as `ecotax_tax_excl`, SUM(`ecotax`) as `ecotax_tax_incl`
		FROM `'._DB_PREFIX_.'order_detail`
		WHERE `id_order` = '.(int)$this->id);
    }

    /**
     * Has invoice return true if this order has already an invoice
     *
     * @return bool
     */
    public function hasInvoice()
    {
        return (bool)Db::getInstance()->getValue('
			SELECT `id_order_invoice`
			FROM `'._DB_PREFIX_.'order_invoice`
			WHERE `id_order` =  '.(int)$this->id.
            (Configuration::get('PS_INVOICE') ? ' AND `number` > 0' : '')
        );
    }

    /**
     * Has Delivery return true if this order has already a delivery slip
     *
     * @return bool
     */
    public function hasDelivery()
    {
        return (bool)$this->getOrderInvoiceIdIfHasDelivery();
    }

    /**
     * Get order invoice id if has delivery return id_order_invoice if this order has already a delivery slip
     *
     * @return int
     */
    public function getOrderInvoiceIdIfHasDelivery()
    {
        return (int)Db::getInstance()->getValue('
			SELECT `id_order_invoice`
			FROM `'._DB_PREFIX_.'order_invoice`
			WHERE `id_order` =  '.(int)$this->id.'
			AND `delivery_number` > 0');
    }

    /**
     * Get warehouse associated to the order
     *
     * return array List of warehouse
     */
    public function getWarehouseList()
    {
        $results = Db::getInstance()->executeS('
			SELECT id_warehouse
			FROM `'._DB_PREFIX_.'order_detail`
			WHERE `id_order` =  '.(int)$this->id.'
			GROUP BY id_warehouse');
        if (!$results) {
            return array();
        }

        $warehouse_list = array();
        foreach ($results as $row) {
            $warehouse_list[] = $row['id_warehouse'];
        }

        return $warehouse_list;
    }

    /**
     * @since 1.5.0.4
     * @return OrderState or null if Order haven't a state
     */
    public function getCurrentOrderState()
    {
        if ($this->current_state) {
            return new OrderState($this->current_state);
        }
        return null;
    }

    /**
     * @see ObjectModel::getWebserviceObjectList()
     */
    public function getWebserviceObjectList($sql_join, $sql_filter, $sql_sort, $sql_limit)
    {
        $sql_filter .= Shop::addSqlRestriction(Shop::SHARE_ORDER, 'main');
        return parent::getWebserviceObjectList($sql_join, $sql_filter, $sql_sort, $sql_limit);
    }

    /**
     * Get all other orders with the same reference
     *
     * @since 1.5.0.13
     */
    public function getBrother()
    {
        $collection = new PrestaShopCollection('order');
        $collection->where('reference', '=', $this->reference);
        $collection->where('id_order', '<>', $this->id);
        return $collection;
    }

    /**
     * Get a collection of order payments
     *
     * @since 1.5.0.13
     */
    public function getOrderPayments()
    {
        return OrderPayment::getByOrderReference($this->reference);
    }

    public function getOrderPaymentsDetail()
    {
        return OrderPaymentDetail::getByOrderId($this->id);
    }

    /**
     * Return a unique reference like : GWJTHMZUN#2
     *
     * With multishipping, order reference are the same for all orders made with the same cart
     * in this case this method suffix the order reference by a # and the order number
     *
     * @since 1.5.0.14
     */
    public function getUniqReference()
    {
        $query = new DbQuery();
        $query->select('MIN(id_order) as min, MAX(id_order) as max');
        $query->from('orders');
        $query->where('id_cart = '.(int)$this->id_cart);

        $order = Db::getInstance()->getRow($query);

        if ($order['min'] == $order['max']) {
            return $this->reference;
        } else {
            return $this->reference.'#'.($this->id + 1 - $order['min']);
        }
    }

    /**
     * Return a unique reference like : GWJTHMZUN#2
     *
     * With multishipping, order reference are the same for all orders made with the same cart
     * in this case this method suffix the order reference by a # and the order number
     *
     * @since 1.5.0.14
     */
    public static function getUniqReferenceOf($id_order)
    {
        $order = new Order($id_order);
        return $order->getUniqReference();
    }

    /**
     * Return id of carrier
     *
     * Get id of the carrier used in order
     *
     * @since 1.5.5.0
     */
    public function getIdOrderCarrier()
    {
        return (int)Db::getInstance()->getValue('
				SELECT `id_order_carrier`
				FROM `'._DB_PREFIX_.'order_carrier`
				WHERE `id_order` = '.(int)$this->id);
    }

    public static function sortDocuments($a, $b)
    {
        if ($a->date_add == $b->date_add) {
            return 0;
        }
        return ($a->date_add < $b->date_add) ? -1 : 1;
    }

    public function getWsShippingNumber()
    {
        $id_order_carrier = Db::getInstance()->getValue('
			SELECT `id_order_carrier`
			FROM `'._DB_PREFIX_.'order_carrier`
			WHERE `id_order` = '.(int)$this->id);
        if ($id_order_carrier) {
            $order_carrier = new OrderCarrier($id_order_carrier);
            return $order_carrier->tracking_number;
        }
        return $this->shipping_number;
    }

    public function setWsShippingNumber($shipping_number)
    {
        $id_order_carrier = Db::getInstance()->getValue('
			SELECT `id_order_carrier`
			FROM `'._DB_PREFIX_.'order_carrier`
			WHERE `id_order` = '.(int)$this->id);
        if ($id_order_carrier) {
            $order_carrier = new OrderCarrier($id_order_carrier);
            $order_carrier->tracking_number = $shipping_number;
            $order_carrier->update();
        } else {
            $this->shipping_number = $shipping_number;
        }
        return true;
    }

    /**
     * @deprecated since 1.6.1
     */
    public function getWsCurrentState()
    {
        return $this->getCurrentState();
    }

    public function setWsCurrentState($state)
    {
        if ($this->id) {
            $this->setCurrentState($state);
        }
        return true;
    }


    /**
     * By default this function was made for invoice, to compute tax amounts and balance delta (because of computation made on round values).
     * If you provide $limitToOrderDetails, only these item will be taken into account. This option is usefull for order slip for example,
     * where only sublist of the order is refunded.
     *
     * @param $limitToOrderDetails Optional array of OrderDetails to take into account. False by default to take all OrderDetails from the current Order.
     * @return array A list of tax rows applied to the given OrderDetails (or all OrderDetails linked to the current Order).
     */
    public function getProductTaxesDetails($limitToOrderDetails = false, $bookingProducts = null, $selling_preference_type = null)
    {
        $round_type = $this->round_type;
        if ($round_type == 0) {
            // if this is 0, it means the field did not exist
            // at the time the order was made.
            // Set it to old type, which was closest to line.
            $round_type = Order::ROUND_LINE;
        }

        // compute products discount
        $order_discount_tax_excl = $this->total_discounts_tax_excl;

        $free_shipping_tax = 0;
        $product_specific_discounts = array();

        $expected_total_base = $this->total_products - $this->total_discounts_tax_excl;
        $expected_total_base = (float)$this->getTotalProductsWithoutTaxes(
            $limitToOrderDetails,
            $bookingProducts,
            $selling_preference_type
        );

        foreach ($this->getCartRules() as $order_cart_rule) {
            if ($order_cart_rule['free_shipping'] && $free_shipping_tax === 0) {
                $free_shipping_tax = $this->total_shipping_tax_incl - $this->total_shipping_tax_excl;
                $order_discount_tax_excl -= $this->total_shipping_tax_excl;
                $expected_total_base += $this->total_shipping_tax_excl;
            }

            $cart_rule = new CartRule($order_cart_rule['id_cart_rule']);
            if ($cart_rule->reduction_product > 0) {
                if (empty($product_specific_discounts[$cart_rule->reduction_product])) {
                    $product_specific_discounts[$cart_rule->reduction_product] = 0;
                }

                $product_specific_discounts[$cart_rule->reduction_product] += $order_cart_rule['value_tax_excl'];
                $order_discount_tax_excl -= $order_cart_rule['value_tax_excl'];
            }
        }

        $expected_total_tax = $this->total_products_wt - $this->total_products;
        $actual_total_tax = 0;
        $actual_total_base = 0;

        $order_detail_tax_rows = array();

        $breakdown = array();

        // Get order_details
        if ($limitToOrderDetails !== false) {
            $order_details = $limitToOrderDetails;
        } else {
            $order_details = $this->getOrderDetailList();
        }
        $expected_total_tax = (float)$this->getTotalProductsWithTaxes($limitToOrderDetails, null, null, null, null, [], false) - (float)$this->getTotalProductsWithoutTaxes($limitToOrderDetails);

        $order_ecotax_tax = 0;

        $objAddress = new Address((int)$this->id_address_tax);
        foreach ($order_details as $order_detail) {
            $tax_rates = array();
            $groupedTaxDetails = array();
            $id_order_detail = $order_detail['id_order_detail'];
            $id_order_slip = $order_detail['id_order_slip'] ?? 0; // Only in case of order slip

            $tax_calculator = OrderDetail::getTaxCalculatorStatic($id_order_detail);

            $quantity = $order_detail['product_quantity'];
            $unit_price_tax_excl = $order_detail['unit_price_tax_excl'];

            /*
             * Discounted taxes are intentionally not calculated here, as we do not want to display them.
             *
             * TODO: Consider implementing a proper ecotax breakdown if needed in future.
             * However, it is unlikely that different tax rates would apply to ecotax within the same order.
             *
             *
             * $unit_ecotax_tax = $order_detail['ecotax'] * $order_detail['ecotax_tax_rate'] / 100.0;
             * $order_ecotax_tax += $order_detail['product_quantity'] * $unit_ecotax_tax;
             *
             * $discount_ratio = 0;
             * if ($this->total_products > 0) {
             *     $discount_ratio = ($order_detail['unit_price_tax_excl'] + $order_detail['ecotax']) / $this->total_products;
             * }
             *
             * // Apply share of global discount
             * $discounted_price_tax_excl = $order_detail['unit_price_tax_excl'] - $discount_ratio * $order_discount_tax_excl;
             *
             * // Apply specific product-level discount
             * if (!empty($product_specific_discounts[$order_detail['product_id']])) {
             *     $discounted_price_tax_excl -= $product_specific_discounts[$order_detail['product_id']];
             * }
             */

            foreach ($tax_calculator->taxes as $tax) {
                $tax_rates[$tax->id] = $tax->rate;
            }

            $totalTaxBase = $order_detail['total_price_tax_excl'];

            // Note: Only calculate in case of Order Invoice
            if (!$id_order_slip) {
                $taxesList = OrderDetail::getTaxListStatic($id_order_detail);
                if (!$taxesList) {
                    continue;
                }

                if (!$order_detail['is_booking_product']) {
                    $objServiceProductOrderDetail = new ServiceProductOrderDetail();
                    if ($serviceProductDetail = $objServiceProductOrderDetail->getServiceProductsInOrder(
                        $order_detail['id_order'],
                        $id_order_detail
                    )) {
                        $totals = array_reduce($serviceProductDetail, function ($carry, $item) use ($order_detail) {
                            $objHotelBookingDetail = new HotelBookingDetail((int) $item['id_htl_booking_detail']);
                            $numDays = Product::getServicePriceBillableDays(
                                $order_detail['product_price_calculation_method'],
                                $objHotelBookingDetail->date_from,
                                $objHotelBookingDetail->date_to
                            );

                            if (!empty($item['id_tax_rules_group'])) {
                                $qty = isset($item['quantity']) ? $item['quantity'] : 0;
                                $price = isset($item['total_price_tax_excl']) ? $item['total_price_tax_excl'] : 0;

                                $carry['quantity'] += ($qty * $numDays);
                                $carry['total_price_tax_excl'] += $price;
                            }
                            return $carry;
                        }, ['quantity' => 0, 'total_price_tax_excl' => 0]);
                        $quantity = $totals['quantity'];
                        $totalTaxBase = $totals['total_price_tax_excl'];
                    }
                }

                $objServiceProductOrderDetail = new ServiceProductOrderDetail();
                $additionalTaxAmounts = array();

                if ($order_detail['is_booking_product']
                    && ($autoAddedServiceData = $objServiceProductOrderDetail->getRoomTypeServiceProducts(
                        $order_detail['id_order'],
                        0,
                        0,
                        $order_detail['product_id'],
                        0,
                        0,
                        0,
                        0,
                        0,
                        1,
                        Product::PRICE_ADDITION_TYPE_WITH_ROOM
                    ))
                ) {
                    $autoAddedPriceExcl = $objServiceProductOrderDetail->getRoomTypeServiceProducts(
                        $order_detail['id_order'],
                        0,
                        0,
                        $order_detail['product_id'],
                        0,
                        0,
                        0,
                        1,
                        0,
                        1,
                        Product::PRICE_ADDITION_TYPE_WITH_ROOM
                    );

                    // We are getting auto added service for specific room.There will be only on htl_booking_detail but can have multiple auto added service with room.
                    // Note: All the auto added service with room  have same id_tax_rule group 
                    $autoAddedServiceData = array_shift($autoAddedServiceData);
                    $numDays = Product::getServicePriceBillableDays(
                        $order_detail['product_price_calculation_method'],
                        $autoAddedServiceData['date_from'],
                        $autoAddedServiceData['date_to']
                    );
                    $autoAddedServices = $autoAddedServiceData['additional_services'];

                    // Calculate total quantity of auto-added services
                    $totalAutoAddedQty = array_reduce($autoAddedServices, function ($quantity, $service) {
                        $qty = isset($service['quantity']) ? $service['quantity'] : 0;
                        return $quantity + $qty;
                    }, 0);

                    $totalAutoAddedQty = $totalAutoAddedQty * $numDays;

                    $firstAutoAddedService = array_shift($autoAddedServices);
                    $idTaxRuleGroup = $firstAutoAddedService['id_tax_rules_group'];

                    // If tax group is different from order detail, add tax info separately
                    if ($order_detail['id_tax_rules_group'] != $idTaxRuleGroup) {
                        $autoAddedServiceTaxManager = TaxManagerFactory::getManager($objAddress, (int)$idTaxRuleGroup);
                        $autoAddedServiceTaxCalculator = $autoAddedServiceTaxManager->getTaxCalculator();
                        // Calculate tax for the total price
                        $additionalTaxAmounts = $autoAddedServiceTaxCalculator->getTaxesAmount($autoAddedPriceExcl);
                        foreach ($additionalTaxAmounts as $taxId => $amount) {
                            $objTax = new Tax((int)$taxId);
                            $groupedTaxDetails[$taxId] = array(
                                'id_order_detail' => $firstAutoAddedService['id_order_detail'],
                                'id_tax' => $taxId,
                                'tax_rate' => $objTax->rate,
                                'unit_tax_base' => $autoAddedPriceExcl / $totalAutoAddedQty,
                                'total_tax_base' => $autoAddedPriceExcl,
                                'unit_amount' => $amount,
                                'total_amount' => Tools::processPriceRounding($amount, $totalAutoAddedQty, $this->round_type, $this->round_mode),
                            );
                        }
                    } else {
                        // Calculate tax for the total price
                        $additionalTaxAmounts = $tax_calculator->getTaxesAmount($autoAddedPriceExcl);
                        $totalTaxBase += $autoAddedPriceExcl;
                    }
                }

                $taxBaseShare = $totalTaxBase;

                // In case of Order Invoice, we need to calculate the tax base share as there are services
                // which have different tax group with room types. So we are using order detail tax data
                foreach ($taxesList as $detailTax) {
                    if ($detailTax['total_amount'] > 0) {
                        $taxId = $detailTax['id_tax'];

                        $unitAmount = $detailTax['unit_amount'] + ($additionalTaxAmounts[$taxId] ?? 0);
                        $totalAmount = $detailTax['total_amount'] + ($additionalTaxAmounts[$taxId] ?? 0);

                        if (!isset($groupedTaxDetails[$taxId])) {
                            $groupedTaxDetails[$taxId] = array(
                                'id_order_detail' => $id_order_detail,
                                'id_tax' => $taxId,
                                'tax_rate' => $tax_rates[$taxId],
                                'unit_tax_base' => $unit_price_tax_excl,
                                'total_tax_base' => $taxBaseShare,
                                // When order cancelled order detail amount is set to 0 but not the order detail tax. So we check is there any amount where the tax can be applied otherwise tax is 0
                                'unit_amount' => $taxBaseShare > 0 ? $unitAmount : 0,
                                'total_amount' => $taxBaseShare > 0 ? $totalAmount : 0,
                            );
                        } else {
                            if ($taxBaseShare > 0) {
                                $groupedTaxDetails[$taxId]['unit_amount'] += $unitAmount;
                                $groupedTaxDetails[$taxId]['total_amount'] += $totalAmount;
                            }
                        }
                    }
                }
            } else {
                $taxBaseShare = $totalTaxBase;
                $taxManager = TaxManagerFactory::getManager($objAddress, (int)$order_detail['id_tax_rules_group']);
                $tax_calculator = $taxManager->getTaxCalculator();

                foreach ($tax_calculator->getTaxesAmount($unit_price_tax_excl) as $id_tax => $unit_amount) {
                    $total_tax_base = 0;
                    $total_amount = Tools::processPriceRounding($unit_amount, $quantity, $this->round_type, $this->round_mode);

                    if (!isset($groupedTaxDetails[$id_tax])) {
                        $groupedTaxDetails[$id_tax] = array(
                            'id_order_detail' => $id_order_detail,
                            'id_tax' => $id_tax,
                            'tax_rate' => $tax_rates[$id_tax],
                            'unit_tax_base' => $unit_price_tax_excl,
                            'total_tax_base' => $taxBaseShare,
                            'unit_amount' => $taxBaseShare > 0 ? $unit_amount : 0,
                            'total_amount' => $taxBaseShare > 0 ? $total_amount : 0
                        );
                    } else {
                        if ($taxBaseShare > 0) {
                            $groupedTaxDetails[$id_tax]['unit_amount'] += $unit_amount;
                            $groupedTaxDetails[$id_tax]['total_amount'] += $total_amount;
                        }
                    }
                }
            }

            if (!empty($groupedTaxDetails)) {
                foreach ($groupedTaxDetails as $item) {
                    $order_detail_tax_rows[] = $item;
                }
            }

            /*
             * This tax recalculation logic is intentionally disabled.
             *
             * Taxes have already been calculated and stored in the `order_detail_tax` table,
             * so there is no need to recompute them here.
             *
             * foreach ($tax_calculator->getTaxesAmount($discounted_price_tax_excl) as $id_tax => $unit_amount) {
             *     $total_tax_base = 0;
             *     $total_tax_base = Tools::processPriceRounding($discounted_price_tax_excl, $quantity);
             *     $total_amount = Tools::processPriceRounding($unit_amount, $quantity);
             *
             *     if (!isset($breakdown[$id_tax])) {
             *         $breakdown[$id_tax] = array('tax_base' => 0, 'tax_amount' => 0);
             *     }
             *
             *     $breakdown[$id_tax]['tax_base'] += $total_tax_base;
             *     $breakdown[$id_tax]['tax_amount'] += $total_amount;
             *
             *     $order_detail_tax_rows[] = array(
             *         'id_order_detail' => $id_order_detail,
             *         'id_tax' => $id_tax,
             *         'tax_rate' => $tax_rates[$id_tax],
             *         'unit_tax_base' => $discounted_price_tax_excl,
             *         'total_tax_base' => $total_tax_base,
             *         'unit_amount' => $unit_amount,
             *         'total_amount' => $total_amount
             *     );
             * }
             */

        }

        /*
         * The following tax adjustment logic was disabled as it is not currently in use.
         * It was intended to handle rounding errors in tax and base amounts by spreading 
         * the discrepancy across order detail tax rows. However, this logic is not required 
         * due to updated tax calculation and breakdown handling.
         */

        // if (!empty($order_detail_tax_rows)) {
        //     foreach ($breakdown as $data) {
        //         $actual_total_tax += Tools::ps_round($data['tax_amount'], _PS_PRICE_COMPUTE_PRECISION_, $this->round_mode);
        //         $actual_total_base += Tools::ps_round($data['tax_base'], _PS_PRICE_COMPUTE_PRECISION_, $this->round_mode);
        //     }

        //     $order_ecotax_tax = Tools::ps_round($order_ecotax_tax, _PS_PRICE_COMPUTE_PRECISION_, $this->round_mode);

        //     $tax_rounding_error = $expected_total_tax - $actual_total_tax - $order_ecotax_tax;
        //     if ($tax_rounding_error != 0) {
        //         Tools::spreadAmount($tax_rounding_error, _PS_PRICE_COMPUTE_PRECISION_, $order_detail_tax_rows, 'total_amount');
        //     }

        //     $base_rounding_error = $expected_total_base - $actual_total_base;
        //     if ($base_rounding_error != 0) {
        //         Tools::spreadAmount($base_rounding_error, _PS_PRICE_COMPUTE_PRECISION_, $order_detail_tax_rows, 'total_tax_base');
        //     }
        // }
        return $order_detail_tax_rows;
    }

    /**
     * The primary purpose of this method is to be
     * called at the end of the generation of each order
     * in PaymentModule::validateOrder, to fill in
     * the order_detail_tax table with taxes
     * that will add up in such a way that
     * the sum of the tax amounts in the product tax breakdown
     * is equal to the difference between products with tax and
     * products without tax.
     */
    public function updateOrderDetailTax()
    {
        $order_detail_tax_rows_to_insert = $this->getProductTaxesDetails();

        if (empty($order_detail_tax_rows_to_insert)) {
            return;
        }

        $old_id_order_details = array();
        $values = array();
        foreach ($order_detail_tax_rows_to_insert as $row) {
            $old_id_order_details[] = (int)$row['id_order_detail'];
            $values[] = '('.(int)$row['id_order_detail'].', '.(int)$row['id_tax'].', '.(float)$row['unit_amount'].', '.(float)$row['total_amount'].')';
        }

        // Remove current order_detail_tax'es
        Db::getInstance()->execute(
            'DELETE FROM `'._DB_PREFIX_.'order_detail_tax` WHERE id_order_detail IN ('.implode(', ', $old_id_order_details).')'
        );

        // Insert the adjusted ones instead
        Db::getInstance()->execute(
            'INSERT INTO `'._DB_PREFIX_.'order_detail_tax` (id_order_detail, id_tax, unit_amount, total_amount) VALUES '.implode(', ', $values)
        );
    }

    public function getOrderDetailTaxes()
    {
        return Db::getInstance()->executeS(
            'SELECT od.id_tax_rules_group, od.product_quantity, odt.*, t.* FROM '._DB_PREFIX_.'orders o '.
            'INNER JOIN '._DB_PREFIX_.'order_detail od ON od.id_order = o.id_order '.
            'INNER JOIN '._DB_PREFIX_.'order_detail_tax odt ON odt.id_order_detail = od.id_order_detail '.
            'INNER JOIN '._DB_PREFIX_.'tax t ON t.id_tax = odt.id_tax '.
            'WHERE o.id_order = '.(int)$this->id
        );
    }

    public static function getAllOrdersByCartId($id_cart)
    {
        return Db::getInstance()->executeS('SELECT  * FROM '._DB_PREFIX_.'orders WHERE id_cart = '.(int)$id_cart);
    }

    /**
     * Get all orders linked to a cart, either as the order's own cart or through a room
     * added to an existing order from the back office (that creates a new cart whose
     * rooms belong to the order, while orders.id_cart still points at the original cart).
     *
     * @param int $idCart
     * @return array of orders
     */
    public static function getAllOrdersLinkedToCart($idCart)
    {
        return Db::getInstance()->executeS(
            'SELECT o.* FROM `'._DB_PREFIX_.'orders` o
            WHERE o.`id_cart` = '.(int) $idCart.'
            OR o.`id_order` IN (
                SELECT hbd.`id_order` FROM `'._DB_PREFIX_.'htl_booking_detail` hbd
                WHERE hbd.`id_cart` = '.(int) $idCart.'
            )
            ORDER BY o.`id_order` ASC'
        );
    }

    /**
     * Function to check if order has been completely refunded
     * @param integer action: can have 3 values as below
     * Order::ORDER_COMPLETE_REFUND_FLAG for complete refunded and
     * Order::ORDER_COMPLETE_CANCELLATION_FLAG for completely cancelled and
     * Order::ORDER_COMPLETE_CANCELLATION_OR_REFUND_REQUEST_FLAG for all rooms are either cancelled or requested for refunded
     *
     * @param integer includeCheckIn = 1: If you want to get result for rooms that are refunded or cancelled Or Checkin/Checkout. Send $action = 0
     *
     * @return boolean: true if order has been completely refunded as per requested parameters or false
     */
    public function hasCompletelyRefunded($action = 0, $includeCheckIn = 0, $mustHaveRoomsOrProducts = 1)
    {
        $res = true;

        // Check if order has bookings or products for refund
        if ($mustHaveRoomsOrProducts) {
            $hasRoomsOrProducts = 0;
        } else {
            $hasRoomsOrProducts = 1;
        }

        // check rooms in booking
        $objHotelBooking = new HotelBookingdetail();
        $orderBookings = $objHotelBooking->getOrderCurrentDataByOrderId($this->id);

        // No-show is a room-only concept — a product-only order (no rooms at all)
        // can never be "No-show", no matter how resolved its products are
        if ($action == Order::ORDER_COMPLETE_NOSHOW_FLAG && !$orderBookings) {
            return false;
        }

        if ($orderBookings) {
            $res &= $this->checkList($orderBookings, $action, $includeCheckIn);
            $hasRoomsOrProducts = 1;
        }
        // check hotel linked products
        $objServiceProductOrderDetail = new ServiceProductOrderDetail();
        if ($hotelProducts = $objServiceProductOrderDetail->getServiceProductsInOrder($this->id, 0, 0, Product::SELLING_PREFERENCE_WITH_HOTEL)) {
            $res &= $this->checkList($hotelProducts, $action, false);
            $hasRoomsOrProducts = 1;
        }

        if ($standaloneProducts = $objServiceProductOrderDetail->getServiceProductsInOrder($this->id, 0, 0, Product::SELLING_PREFERENCE_WITH_STANDALONE)) {
            $res &= $this->checkList($standaloneProducts, $action, false);
            $hasRoomsOrProducts = 1;
        }

        return ($hasRoomsOrProducts && $res);
    }

    public function checkList($list, $action = 0, $includeCheckIn = 0) {
        // room-booking rows (from htl_booking_detail) carry id_status; service-product
        // rows (from service_product_order_detail) never do — that's a different table
        // with its own, unrelated is_refunded/is_cancelled columns, out of scope for
        // this migration (only htl_booking_detail's flags are being retired). checkList()
        // is always called with one or the other, never a mix of both (see callers in
        // hasCompletelyRefunded()), so this check only needs to happen once per call.
        $isRoomList = $list && isset($list[0]['id_status']);
        if ($isRoomList) {
            // one query for the whole list instead of one query per row
            $refundedIds = array_flip(array_column(
                Db::getInstance()->executeS(OrderReturn::getRefundedBookingIdsSubquery()),
                'id_htl_booking'
            ));
        }

        // If action is Order::ORDER_COMPLETE_REFUND_FLAG (for refunded) then we will check
        // that all rooms must be refunded and at least one booking is not cancelled
        if ($action == Order::ORDER_COMPLETE_REFUND_FLAG) {
            if ($isRoomList) {
                $hasNonCancelled = false;
                foreach ($list as $product) {
                    if (!isset($refundedIds[$product['id']])) {
                        return false;
                    }
                    if ($product['id_status'] != HotelBookingDetail::STATUS_CANCELLED) {
                        $hasNonCancelled = true;
                    }
                }
                return $hasNonCancelled;
            }
            $uniqueRefunded = array_unique(array_column($list, 'is_refunded'));
            if (count($uniqueRefunded) == 1 && $uniqueRefunded[0] == 1) {
                foreach ($list as $product) {
                    if ($product['is_cancelled'] == 0) {
                        return true;
                    }
                }
            }
        // If action is Order::ORDER_COMPLETE_CANCELLATION_FLAG (for cancelled) then we will check that all rooms must be cancelled
        } elseif ($action == Order::ORDER_COMPLETE_CANCELLATION_FLAG) {
            if ($isRoomList) {
                foreach ($list as $product) {
                    if ($product['id_status'] != HotelBookingDetail::STATUS_CANCELLED) {
                        return false;
                    }
                }
                return true;
            }
            $uniqueRefunded = array_unique(array_column($list, 'is_cancelled'));
            if (count($uniqueRefunded) == 1 && $uniqueRefunded[0] == 1) {
                return true;
            }
        // If action is Order::ORDER_COMPLETE_NOSHOW_FLAG then every room must be
        // terminal (No-show or Cancelled), with at least one actually No-show —
        // No-show wins over Cancelled when an order mixes both.
        } elseif ($action == Order::ORDER_COMPLETE_NOSHOW_FLAG) {
            if (empty($list)) {
                return false;
            }
            $hasNoShow = false;
            foreach ($list as $product) {
                if (isset($product['id_status'])) {
                    // room booking row
                    if ($product['id_status'] != HotelBookingDetail::STATUS_NO_SHOW
                        && $product['id_status'] != HotelBookingDetail::STATUS_CANCELLED
                    ) {
                        return false;
                    }
                    if ($product['id_status'] == HotelBookingDetail::STATUS_NO_SHOW) {
                        $hasNoShow = true;
                    }
                } elseif (!$product['is_cancelled']) {
                    // service products can't be "no-show" — just require them to
                    // already be resolved, same bar as ORDER_COMPLETE_CANCELLATION_FLAG
                    return false;
                }
            }

            return $hasNoShow;
        // If action is Order::ORDER_COMPLETE_CANCELLATION_OR_REFUND_REQUEST_FLAG (for cancelled and refund requests) then we will check that all rooms are either cancelled or requested for refund
        } elseif ($action == Order::ORDER_COMPLETE_CANCELLATION_OR_REFUND_REQUEST_FLAG) {
            foreach ($list as $product) {
                $isResolved = $isRoomList ? isset($refundedIds[$product['id']]) : $product['is_refunded'];
                if (!$isResolved) {
                    // If booking refund request is created and request is completed but booking is not refunded then return false
                    if ($refundDetail = OrderReturn::getOrdersReturnDetail(
                        $this->id,
                        0,
                        isset($product['id']) ? $product['id'] : 0,
                        isset($product['id_service_product_order_detail']) ? $product['id_service_product_order_detail'] : 0
                    )) {
                        $refundDetail = reset($refundDetail);
                        if ($refundDetail['refunded']) {
                            return false;
                        }
                    } else {
                        return false;
                    }
                }
            }

            return true;
        // Default process to check if order is fully refunded or cancelled or not
        } else {
            if ($isRoomList) {
                $allResolved = !empty($list);
                foreach ($list as $product) {
                    if (!isset($refundedIds[$product['id']])) {
                        $allResolved = false;
                        break;
                    }
                }
                if ($allResolved) {
                    return true;
                } elseif ($includeCheckIn) {
                    foreach ($list as $product) {
                        if (!isset($refundedIds[$product['id']])
                            && !OrderReturn::getOrdersReturnDetail($this->id, 0, $product['id'])
                            && $product['id_status'] == HotelBookingDetail::STATUS_ASSIGNED
                        ) {
                            return false;
                        }
                    }
                    return true;
                }
            } else {
                // if is_refunded is 1 means booking either is cancelled or refunded. So check all bookings must have is_refunded = 1
                $uniqueRefunded = array_unique(array_column($list, 'is_refunded'));
                if (count($uniqueRefunded) == 1 && $uniqueRefunded[0] == 1) {
                    return true;
                }
                // note: $includeCheckIn is never true here in practice — hasCompletelyRefunded()
                // always calls checkList() with $includeCheckIn=false for product lists
            }
        }

        return false;
    }

    public function getOrderCompleteRefundStatus()
    {
        $objHotelBooking = new HotelBookingdetail();
        foreach ($objHotelBooking->getOrderCurrentDataByOrderId($this->id) as $booking) {
            if ($booking['id_status'] != HotelBookingDetail::STATUS_CANCELLED
                && $booking['id_status'] != HotelBookingDetail::STATUS_NO_SHOW
            ) {
                return 0;
            }
        }
        // any completed refund anywhere in the order takes priority over
        // No-show/Cancelled and is sticky (a refund never un-completes)
        if ((new OrderReturn())->getRefundedAmount($this->id) > 0) {
            return Configuration::get('PS_OS_REFUND');
        }

        $idOrderState = 0;
        if ($this->hasCompletelyRefunded(Order::ORDER_COMPLETE_NOSHOW_FLAG)) {
            $idOrderState = Configuration::get('PS_OS_NO_SHOW');
        } elseif ($this->hasCompletelyRefunded(Order::ORDER_COMPLETE_CANCELLATION_FLAG)) {
            $idOrderState = Configuration::get('PS_OS_CANCELED');
        } elseif ($this->hasCompletelyRefunded()) {
            $idOrderState = Configuration::get('PS_OS_REFUND');
        }

        return $idOrderState;
    }

    /**
     * Bump the order's own status to match getOrderCompleteRefundStatus(),
     * if it needs to change — the single place every caller that used to
     * repeat this same 6-line block now goes through, so the "already at
     * this state, don't re-bump" guard applies everywhere, not just one caller.
     *
     * @param bool $useEmail whether to email the customer about the change
     * @return bool whether the order status was actually changed
     */
    public function syncRefundStatus($useEmail = true)
    {
        $idOrderState = $this->getOrderCompleteRefundStatus();
        if (!$idOrderState || $idOrderState == $this->current_state) {
            return false;
        }

        $objOrderHistory = new OrderHistory();
        $objOrderHistory->id_order = (int) $this->id;
        $objOrderHistory->changeIdOrderState($idOrderState, $this, !$this->hasInvoice());
        $useEmail ? $objOrderHistory->addWithemail() : $objOrderHistory->add();

        return true;
    }

    /**
     * Restore the order status from the paid amount once the order is no longer
     * completely No-show/Cancelled, e.g. when the admin reverts a No-show room back
     * to Assigned or Checked-in.
     *
     * Paid amount 0 => Awaiting payment, less than order total => Partial payment
     * accepted, otherwise => Payment accepted. If a room of the order is still overbooked,
     * the overbooking statuses (Not paid / Partial / Paid) are used instead.
     *
     * @param bool $useEmail whether to email the customer about the change
     * @return bool whether the order status was actually changed
     */
    public function changeOrderStatusOnRoomBookingStatusChange($useEmail = true)
    {
        if (!in_array($this->current_state, array(
            Configuration::get('PS_OS_NO_SHOW'),
            Configuration::get('PS_OS_CANCELED'),
        ))) {
            return false;
        }

        // every room is still No-show/Cancelled, keep the order status as it is
        if ($this->getOrderCompleteRefundStatus()) {
            return false;
        }

        // overbooking statuses if a reverted room is still overbooked, otherwise the normal payment statuses
        $statusGroups = $this->getPaymentStatusGroups();
        $idOrderState = $this->getPaymentLevelStatus($statusGroups[$this->getPaymentStatusGroupToApply('normal')]);

        return $this->changeStatusFromPaymentSync($idOrderState, $useEmail);
    }

    public function getWsBookings()
    {
        return Db::getInstance()->executeS(
            'SELECT `id` FROM `'._DB_PREFIX_.'htl_booking_detail` WHERE `id_order` = '.(int)$this->id.' ORDER BY `id` ASC'
        );
    }

    public function setWsTransactionId($transactionId)
    {
        $this->transaction_id = $transactionId;
    }

    /**
     * Validate and change order status
     * @return array of status, errors, has_mail_error(if order status is changes but mail error occurs while sending mail)
     */
    public function ChangeOrderStatus()
    {
        $result = array();
        $result['status'] = false;
        $result['has_mail_error'] = false;
        $result['errors'] = array();
        $objNewOrderState = new OrderState(Tools::getValue('id_order_state'));
        if (!Validate::isLoadedObject($objNewOrderState)) {
            $result['errors'][] = Tools::displayError('The new order status is invalid.');
        } else {
            $objHotelBooking = new HotelBookingDetail();
            $objCurrentOrderState = $this->getCurrentOrderState();

            // if new status is partial payment then do not allow if no entry is done for the payment in that order
            if (($objNewOrderState->id == Configuration::get('PS_OS_PARTIAL_PAYMENT_ACCEPTED')) && $this->total_paid_real <= 0) {
                $result['errors'][] = Tools::displayError('The order status cannot be changed to Partial payment received until at least one partial payment has been made for this order.');
            } elseif ($objCurrentOrderState->id == Configuration::get('PS_OS_REFUND')) {
                $result['errors'][] = Tools::displayError('Order status can not be changed once order status is set to Refunded.');
            } elseif ($objCurrentOrderState->id == Configuration::get('PS_OS_CANCELED')) {
                $result['errors'][] = Tools::displayError('Order status can not be changed once order status is set to Cancelled.');
            } elseif (in_array($objNewOrderState->id, array (Configuration::get('PS_OS_OVERBOOKING_PAID'), Configuration::get('PS_OS_OVERBOOKING_UNPAID'), Configuration::get('PS_OS_OVERBOOKING_PARTIAL_PAID')))) {
                if (!$objHotelBooking->getOverbookedRooms($this->id)) {
                    $result['errors'][] = Tools::displayError('Order status can not be changed to any overbooking status as there are no overbooked rooms in the order.');
                }
            } elseif (in_array($objNewOrderState->id, array(
                Configuration::get('PS_OS_REFUND'),
                Configuration::get('PS_OS_CANCELED'),
                Configuration::get('PS_OS_NO_SHOW'),
            ))) {
                // Refunded/Cancelled/No-show are never a direct manual pick — they're
                // only ever reached automatically, via Order::syncRefundStatus(), when
                // a refund completes or a room's status changes to Cancelled/No-show.
                $result['errors'][] = Tools::displayError('Order status cannot be changed directly to Refunded, Cancelled, or No-show — it is set automatically based on the booking/refund status.');
            } elseif ($objCurrentOrderState->id == Configuration::get('PS_OS_ERROR') && !($objNewOrderState->id == Configuration::get('PS_OS_ERROR'))) {
                // All rooms must be available before changing status from Payment Error to Other status in which rooms are getting blocked again
                if ($orderBookings = $objHotelBooking->getOrderCurrentDataByOrderId($this->id)) {
                    $objOrderReturn = new OrderReturn();
                    foreach ($orderBookings as $orderBooking) {
                        // If booking is refunded (or cancelled) then no need to check inventory
                        if ($objOrderReturn->hasCompletelyRefundedBooking($orderBooking['id'])
                            || $orderBooking['id_status'] == HotelBookingDetail::STATUS_CANCELLED
                        ) {
                            continue;
                        } else {
                            // if inventory is available for that booking
                            $bookingParams = array(
                                'date_from' => $orderBooking['date_from'],
                                'date_to' => $orderBooking['date_to'],
                                'hotel_id' => $orderBooking['id_hotel'],
                                'id_room_type' => $orderBooking['id_product'],
                                'only_search_data' => 1
                            );

                            if ($searchRoomsInfo = $objHotelBooking->getBookingData($bookingParams)) {
                                if (isset($searchRoomsInfo['rm_data'][$orderBooking['id_product']]['data']['available'])
                                    && $searchRoomsInfo['rm_data'][$orderBooking['id_product']]['data']['available']
                                ) {
                                    $availableRoomsInfo = $searchRoomsInfo['rm_data'][$orderBooking['id_product']]['data']['available'];
                                    if ($roomIdsAvailable = array_column($availableRoomsInfo, 'id_room')) {
                                        // Check If room is still there in the available rooms list
                                        if (!in_array($orderBooking['id_room'], $roomIdsAvailable)) {
                                            $result['errors'][] = Tools::displayError('You can not change the order status as some rooms are not available now in this order. You can reallocate/swap rooms with other rooms to make rooms available and then change the order status.');

                                            break;
                                        }
                                    } else {
                                        $result['errors'][] = Tools::displayError('You can not change the order status as some rooms are not available now in this order. You can reallocate/swap rooms with other rooms to make rooms available and then change the order status.');
                                        break;
                                    }
                                }
                            } else {
                                $result['errors'][] = Tools::displayError('You can not change the order status as some rooms are not available now in this order. You can reallocate/swap rooms with other rooms to make rooms available and then change the order status.');

                                break;
                            }
                        }
                    }
                }
            } elseif ($objCurrentOrderState->id == $objNewOrderState->id) {
                $result['errors'][] = Tools::displayError('The order has already been assigned this status.');
            }
        }

        if (!count($result['errors'])) {
            // Create new OrderHistory
            $context = Context::getContext();
            $history = new OrderHistory();
            $history->id_order = $this->id;
            $history->id_employee = (int)$context->employee->id;

            $useExistingsPayment = false;
            if (!$this->hasInvoice()) {
                $useExistingsPayment = true;
            }
            $history->changeIdOrderState((int)$objNewOrderState->id, $this, $useExistingsPayment);

            // Save all changes
            $templateVars = array();
            if ($history->add(true)) {
                if (!$history->sendEmail($this, $templateVars)) {
                    // if an error occurred while sending an email the set has_mail_error to true
                    $result['has_mail_error'] = true;
                    $result['errors'][] = Tools::displayError('We were unable to send an email to the customer while changing order status.');
                }

                // synchronizes quantities if needed..
                if (Configuration::get('PS_ADVANCED_STOCK_MANAGEMENT')) {
                    foreach ($this->getProducts() as $product) {
                        if (StockAvailable::dependsOnStock($product['product_id'])) {
                            StockAvailable::synchronize($product['product_id'], (int)$product['id_shop']);
                        }
                    }
                }
            } else {
                $result['errors'][] = Tools::displayError('An error occurred while changing order status.');
            }
        }

        // if no errors then return status true
        if (!count($result['errors'])) {
            $result['status'] = true;
        }

        return $result;
    }

    /**
     * @param bool $useTax: if true, total with tax, if false, total without tax
     * @param bool $withDiscounts: if true, total including discount, if false, total excluding discount
     * @return float total of the order
     */
    public function getOrderTotal($useTax = true, $withDiscounts = true)
    {
        // Get total of rooms and services
        if ($useTax) {
            $totalRoomsAndServices = $this->getTotalProductsWithTaxes();
        } else {
            $totalRoomsAndServices = $this->getTotalProductsWithoutTaxes();
        }

        // Get cart rules total
        $orderTotalDiscount = $this->getCartRulesTotal($useTax);

        // Update order with new amounts after removing cart rule
        $totalOrder = $totalRoomsAndServices - $orderTotalDiscount;
        $totalOrder = $totalOrder > 0 ? $totalOrder : 0;

        return $totalOrder;
    }

    public function getPaymentsTypes()
    {
        $module = Module::getInstanceByName('hotelreservationsystem');
        return array(
            OrderPayment::PAYMENT_TYPE_PAY_AT_HOTEL => array(
                'key' => 'PAYMENT_TYPE_PAY_AT_HOTEL',
                'value' => OrderPayment::PAYMENT_TYPE_PAY_AT_HOTEL,
                'name' => $module->l('Pay at hotel')
            ),
            OrderPayment::PAYMENT_TYPE_ONLINE => array(
                'key' => 'PAYMENT_TYPE_ONLINE',
                'value' => OrderPayment::PAYMENT_TYPE_ONLINE,
                'name' => $module->l('Online')
            ),
            OrderPayment::PAYMENT_TYPE_REMOTE_PAYMENT => array(
                'key' => 'PAYMENT_TYPE_REMOTE_PAYMENT',
                'value' => OrderPayment::PAYMENT_TYPE_REMOTE_PAYMENT,
                'name' => $module->l('Remote payment')
            ),
        );
    }

    // ── REPORT METHODS ────────────────────────────────────────────────────────

    /**
     * Orders with unpaid balance for the outstanding-payments report.
     *
     * @param array $params date_from, date_to, id_hotel, id_order
     * @return array
     */
    public static function getOutstandingBalance(array $params)
    {
        $dateFrom = pSQL($params['date_from']);
        $dateTo   = pSQL(isset($params['date_to']) ? $params['date_to'] : $params['date_from']);
        $idsHotel = isset($params['ids_hotel']) ? $params['ids_hotel'] : (isset($params['id_hotel']) ? $params['id_hotel'] : false);
        $idOrder  = isset($params['id_order'])  ? (int) $params['id_order']  : 0;

        $hotelFilter = HotelBranchInformation::addHotelRestriction($idsHotel, 'hbd');
        $hotelExists = $hotelFilter
            ? ' AND EXISTS (SELECT 1 FROM `'._DB_PREFIX_.'htl_booking_detail` hbd WHERE hbd.`id_order` = o.`id_order`'.$hotelFilter.')'
            : '';

        return Db::getInstance()->executeS(
            'SELECT o.`id_order`, o.`reference`, o.`id_customer`,
            CONCAT(c.`firstname`, " ", c.`lastname`) AS customer_name,
            c.`email`, a.`phone`,
            o.`total_paid_tax_incl` / o.`conversion_rate` AS total_charges,
            IFNULL((
                SELECT SUM(op.`amount`)
                FROM `'._DB_PREFIX_.'order_payment` op
                WHERE op.`order_reference` = o.`reference`
            ), 0) / o.`conversion_rate` AS total_paid,
            (o.`total_paid_tax_incl` - IFNULL((
                SELECT SUM(op.`amount`)
                FROM `'._DB_PREFIX_.'order_payment` op
                WHERE op.`order_reference` = o.`reference`
            ), 0)) / o.`conversion_rate` AS balance_due,
            (
                SELECT MAX(op.`date_add`)
                FROM `'._DB_PREFIX_.'order_payment` op
                WHERE op.`order_reference` = o.`reference`
            ) AS last_payment_date
            FROM `'._DB_PREFIX_.'orders` o
            INNER JOIN `'._DB_PREFIX_.'customer` c ON (c.`id_customer` = o.`id_customer`)
            LEFT JOIN `'._DB_PREFIX_.'address` a ON (a.`id_address` = o.`id_address_invoice`)
            WHERE o.`valid` = 1
            AND o.`date_add` BETWEEN "'.$dateFrom.' 00:00:00" AND "'.$dateTo.' 23:59:59"'
            .($idOrder ? ' AND o.`id_order` = '.$idOrder : '')
            .$hotelExists.'
            HAVING balance_due > 0.01
            ORDER BY balance_due DESC'
        );
    }

    /**
     * Total order-level discounts applied to hotel orders in the date range.
     * Returns positive number representing the discount amount.
     *
     * @param array $params date_from, date_to, id_hotel, id_customer
     * @return float
     */
    public static function getTotalDiscounts(array $params)
    {
        $dateFrom    = pSQL($params['date_from']);
        $dateTo      = pSQL(isset($params['date_to']) ? $params['date_to'] : $params['date_from']);
        $idsHotel = isset($params['ids_hotel']) ? $params['ids_hotel'] : (isset($params['id_hotel']) ? $params['id_hotel'] : false);
        $idCustomer  = isset($params['id_customer']) ? (int) $params['id_customer'] : 0;

        $hotelExists = ' AND EXISTS (
            SELECT 1 FROM `'._DB_PREFIX_.'htl_booking_detail` hbd
            WHERE hbd.`id_order` = o.`id_order`'
            .HotelBranchInformation::addHotelRestriction($idsHotel, 'hbd')
            .')';

        return (float) Db::getInstance()->getValue(
            'SELECT IFNULL(SUM(o.`total_discounts_tax_excl` / o.`conversion_rate`), 0)
            FROM `'._DB_PREFIX_.'orders` o
            WHERE o.`valid` = 1
            AND o.`date_add` BETWEEN "'.$dateFrom.' 00:00:00" AND "'.$dateTo.' 23:59:59"'
            .($idCustomer ? ' AND o.`id_customer` = '.$idCustomer : '')
            .$hotelExists
        );
    }

    /**
     * Guest directory — one row per customer with lifetime stay stats and contact info.
     * Date range (if given) filters by stay overlap (HAVING).
     *
     * @param array $params date_from, date_to, id_hotel, id_product, id_lang
     * @return array
     */
    public static function getGuestDirectory(array $params)
    {
        $dateFrom  = isset($params['date_from']) ? pSQL($params['date_from']) : '';
        $dateTo    = isset($params['date_to'])   ? pSQL($params['date_to'])   : '';
        $idsHotel = isset($params['ids_hotel']) ? $params['ids_hotel'] : (isset($params['id_hotel']) ? $params['id_hotel'] : false);
        $idProduct = isset($params['id_product']) ? (int) $params['id_product'] : 0;
        $idLang    = isset($params['id_lang'])    ? (int) $params['id_lang']    : 0;
        if (!$idLang) {
            $idLang = Context::getContext()->language->id;
        }

        return Db::getInstance()->executeS(
            'SELECT c.`id_customer`,
            CONCAT(c.`firstname`, " ", c.`lastname`) AS customer_name,
            c.`email`,
            c.`phone`, a.`address1`, a.`address2`, a.`city`, a.`postcode`, a.`vat_number`, a.`company`,
            cl.`name` AS country,
            st.`name` AS state,
            COUNT(DISTINCT o.`id_order`) AS total_stays,
            SUM(DATEDIFF(hbd.`date_to`, hbd.`date_from`)) AS total_nights,
            IFNULL(SUM(hbd.`total_price_tax_incl` / o.`conversion_rate`), 0) AS lifetime_revenue,
            IFNULL(SUM(hbd.`total_price_tax_incl` / o.`conversion_rate`) / NULLIF(COUNT(DISTINCT o.`id_order`), 0), 0) AS avg_spend_per_stay,
            MAX(hbd.`date_from`) AS last_stay
            FROM `'._DB_PREFIX_.'orders` o
            INNER JOIN `'._DB_PREFIX_.'customer` c ON (c.`id_customer` = o.`id_customer`)
            INNER JOIN `'._DB_PREFIX_.'htl_booking_detail` hbd
                ON (hbd.`id_order` = o.`id_order` AND hbd.`id` NOT IN ('.OrderReturn::getRefundedBookingIdsSubquery().')
                AND hbd.`id_status` != '.HotelBookingDetail::STATUS_CANCELLED.')
            LEFT JOIN `'._DB_PREFIX_.'address` a
                ON (a.`id_customer` = c.`id_customer` AND a.`deleted` = 0
                AND a.`id_address` = (SELECT MAX(`id_address`) FROM `'._DB_PREFIX_.'address`
                    WHERE `id_customer` = c.`id_customer` AND `deleted` = 0))
            LEFT JOIN `'._DB_PREFIX_.'country_lang` cl
                ON (cl.`id_country` = a.`id_country` AND cl.`id_lang` = '.(int) $idLang.')
            LEFT JOIN `'._DB_PREFIX_.'state` st ON (st.`id_state` = a.`id_state`)
            WHERE o.`valid` = 1'
            .($idProduct ? ' AND hbd.`id_product` = '.$idProduct : '')
            .HotelBranchInformation::addHotelRestriction($idsHotel, 'hbd').'
            GROUP BY c.`id_customer`'
            .($dateFrom && $dateTo
                ? ' HAVING MAX(IF(hbd.`date_from` <= "'.$dateTo.'" AND hbd.`date_to` > "'.$dateFrom.'", 1, 0)) = 1'
                : '').'
            ORDER BY total_stays DESC, lifetime_revenue DESC'
        );
    }
}
