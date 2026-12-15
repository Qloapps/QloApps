{*
* NOTICE OF LICENSE
*
* This source file is subject to the Academic Free License (AFL 3.0)
* that is bundled with this package in the file LICENSE.md
* It is also available through the world-wide-web at this URL:
* https://opensource.org/licenses/afl-3.0.php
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
* @license https://opensource.org/licenses/afl-3.0.php Academic Free License 3.0
*}


<h2 class="page-heading">{l s='Booking confirmation' mod='qloduitkupayment'}</h2>
<p class="alert alert-warning">
    {l s='We could not confirm your booking on this page.' mod='qloduitkupayment'}
    {l s='If your payment is complete, your booking will be confirmed automatically and you will receive a confirmation email.' mod='qloduitkupayment'}
</p>
<p>
    {if isset($is_customer_logged) && $is_customer_logged}
        <a class="btn btn-default button button-small" href="{$link->getPageLink('history', true)|escape:'html':'UTF-8'}"><span>{l s='View my bookings' mod='qloduitkupayment'}</span></a>
    {/if}
    {l s='For any help, please contact us from the' mod='qloduitkupayment'}
    <a href="{$link->getPageLink('contact', true)|escape:'html':'UTF-8'}">{l s='Contact us' mod='qloduitkupayment'}</a>
    {l s='page.' mod='qloduitkupayment'}
</p>
