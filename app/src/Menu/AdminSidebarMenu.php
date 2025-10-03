<?php
// src/Menu/AdminSidebarMenu.php
declare(strict_types=1);

namespace App\Menu;

use Knp\Menu\FactoryInterface;
use Knp\Menu\ItemInterface;
use Sylius\AdminUi\Knp\Menu\MenuBuilderInterface;
use Symfony\Component\DependencyInjection\Attribute\AsDecorator;

#[AsDecorator(decorates: 'sylius_admin_ui.knp.menu_builder')]
final readonly class AdminSidebarMenu implements MenuBuilderInterface
{
    public function __construct(private FactoryInterface $factory) {}

    public function createMenu(array $options): ItemInterface
    {
        $m = $this->factory->createItem('root');

        // 1) Dashboard
        $m->addChild('dashboard', ['route' => 'sylius_admin_dashboard'])
          ->setLabel('sylius.ui.dashboard')
          ->setLabelAttribute('icon', 'tabler:layout-dashboard')
          ->setExtra('priority', 1000);

        // 2) Catalog
        $catalog = $m->addChild('catalog')
                     ->setLabel('sylius.ui.catalog')
                     ->setLabelAttribute('icon', 'tabler:box')
                     ->setExtra('priority', 900);

        $catalog->addChild('products', ['route' => 'sylius_admin_product_index'])
                ->setLabel('sylius.ui.products')->setLabelAttribute('icon', 'tabler:shirt');

        $catalog->addChild('taxons', ['route' => 'sylius_admin_taxon_index'])
                ->setLabel('sylius.ui.taxons')->setLabelAttribute('icon', 'tabler:category');

        $catalog->addChild('product_attributes', ['route' => 'sylius_admin_product_attribute_index'])
                ->setLabel('sylius.ui.attributes')->setLabelAttribute('icon', 'tabler:list-details');

        $catalog->addChild('product_options', ['route' => 'sylius_admin_product_option_index'])
                ->setLabel('sylius.ui.options')->setLabelAttribute('icon', 'tabler:sliders');

        $catalog->addChild('product_association_types', ['route' => 'sylius_admin_product_association_type_index'])
                ->setLabel('sylius.ui.product_association_types')->setLabelAttribute('icon', 'tabler:affiliate');

        $catalog->addChild('product_reviews', ['route' => 'sylius_admin_product_review_index'])
                ->setLabel('sylius.ui.reviews')->setLabelAttribute('icon', 'tabler:message-2');

        // 3) Sales
        $sales = $m->addChild('sales')
                   ->setLabel('sylius.ui.sales')
                   ->setLabelAttribute('icon', 'tabler:shopping-cart')
                   ->setExtra('priority', 800);

        $sales->addChild('orders', ['route' => 'sylius_admin_order_index'])
              ->setLabel('sylius.ui.orders')->setLabelAttribute('icon', 'tabler:receipt');

        $sales->addChild('payments', ['route' => 'sylius_admin_payment_index'])
              ->setLabel('sylius.ui.payments')->setLabelAttribute('icon', 'tabler:credit-card');

        $sales->addChild('shipments', ['route' => 'sylius_admin_shipment_index'])
              ->setLabel('sylius.ui.shipments')->setLabelAttribute('icon', 'tabler:truck');

        // 4) Marketing / Promotions
        $marketing = $m->addChild('marketing')
                       ->setLabel('sylius.ui.marketing')
                       ->setLabelAttribute('icon', 'tabler:sparkles')
                       ->setExtra('priority', 700);

        $marketing->addChild('promotions', ['route' => 'sylius_admin_promotion_index'])
                  ->setLabel('sylius.ui.promotions')->setLabelAttribute('icon', 'tabler:discount');

        // Если у тебя включены Catalog Promotions (Sylius >=1.12/2.x), оставь пункт ниже,
        // иначе закомментируй, чтобы не ловить 404 при генерации ссылок.
        $marketing->addChild('catalog_promotions', ['route' => 'sylius_admin_catalog_promotion_index'])
                  ->setLabel('sylius.ui.catalog_promotions')->setLabelAttribute('icon', 'tabler:tags');

        // 5) Customers
        $customers = $m->addChild('customers')
                       ->setLabel('sylius.ui.customers')
                       ->setLabelAttribute('icon', 'tabler:users')
                       ->setExtra('priority', 600);

        $customers->addChild('customers_list', ['route' => 'sylius_admin_customer_index'])
                  ->setLabel('sylius.ui.customers')->setLabelAttribute('icon', 'tabler:user');

        $customers->addChild('customer_groups', ['route' => 'sylius_admin_customer_group_index'])
                  ->setLabel('sylius.ui.groups')->setLabelAttribute('icon', 'tabler:users-group');

        // 6) Settings / Configuration
        $settings = $m->addChild('settings')
                      ->setLabel('sylius.ui.settings')
                      ->setLabelAttribute('icon', 'tabler:settings')
                      ->setExtra('priority', 100);

        $settings->addChild('channels', ['route' => 'sylius_admin_channel_index'])
                 ->setLabel('sylius.ui.channels')->setLabelAttribute('icon', 'tabler:world');

        $settings->addChild('locales', ['route' => 'sylius_admin_locale_index'])
                 ->setLabel('sylius.ui.locales')->setLabelAttribute('icon', 'tabler:language');

        $settings->addChild('currencies', ['route' => 'sylius_admin_currency_index'])
                 ->setLabel('sylius.ui.currencies')->setLabelAttribute('icon', 'tabler:currency');

        $settings->addChild('exchange_rates', ['route' => 'sylius_admin_exchange_rate_index'])
                 ->setLabel('sylius.ui.exchange_rates')->setLabelAttribute('icon', 'tabler:arrows-exchange');

        $settings->addChild('countries', ['route' => 'sylius_admin_country_index'])
                 ->setLabel('sylius.ui.countries')->setLabelAttribute('icon', 'tabler:flag');

        $settings->addChild('zones', ['route' => 'sylius_admin_zone_index'])
                 ->setLabel('sylius.ui.zones')->setLabelAttribute('icon', 'tabler:map');

        $settings->addChild('shipping_categories', ['route' => 'sylius_admin_shipping_category_index'])
                 ->setLabel('sylius.ui.shipping_categories')->setLabelAttribute('icon', 'tabler:boxes');

        $settings->addChild('shipping_methods', ['route' => 'sylius_admin_shipping_method_index'])
                 ->setLabel('sylius.ui.shipping_methods')->setLabelAttribute('icon', 'tabler:truck-delivery');

        $settings->addChild('payment_methods', ['route' => 'sylius_admin_payment_method_index'])
                 ->setLabel('sylius.ui.payment_methods')->setLabelAttribute('icon', 'tabler:credit-card');

        $settings->addChild('tax_categories', ['route' => 'sylius_admin_tax_category_index'])
                 ->setLabel('sylius.ui.tax_categories')->setLabelAttribute('icon', 'tabler:receipt-tax');

        $settings->addChild('tax_rates', ['route' => 'sylius_admin_tax_rate_index'])
                 ->setLabel('sylius.ui.tax_rates')->setLabelAttribute('icon', 'tabler:percentage');

        $settings->addChild('admin_users', ['route' => 'sylius_admin_admin_user_index'])
                 ->setLabel('sylius.ui.administrators')->setLabelAttribute('icon', 'tabler:shield-lock');

        // Плагины (пример, оставь только если уверены в маршрутах плагинов)
        // $plugins = $m->addChild('plugins')
        //     ->setLabel('Plugins')
        //     ->setLabelAttribute('icon', 'tabler:plug-connected');
        // $plugins->addChild('paypal', ['route' => 'sylius_paypal_plugin_admin_configuration_index'])
        //     ->setLabel('PayPal');
        // $plugins->addChild('mollie', ['route' => 'sylius_mollie_plugin_admin_methods_index'])
        //     ->setLabel('Mollie');

        return $m;
    }
}
