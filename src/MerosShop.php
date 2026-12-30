<?php

namespace MM\Meros\Shop;

use MM\Meros\App\Package;
use MM\Meros\Contracts\Features\Admin\Setting;

use MM\Meros\Shop\Fields\Currency;
use MM\Meros\Shop\FormActions\StartStripeCheckout;
use MM\Meros\Shop\Integrations\Stripe;

use MM\Meros\Shop\Support\CurrencyHelpers;

final class MerosShop extends Package {
    /**
     * Initialises the package.
     *
     * @return void
     */
    protected function init(): void {
        $this->setAuthor('Meros');
        $this->setAuthorUrl('https://meroscrm.com');
        $this->setSupportUrl('https://meroscrm.com/support');
        $this->setDescription('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua');
    }

    public function configure(): void {
        $this->fields()->register(Currency::class, 'currency');
        $this->formActions()->register(StartStripeCheckout::class, 'start_stripe_checkout');
        $this->integrations(Stripe::class)->make();

        $this->settings()->add('string', function (Setting $setting) {
            $setting->name('meros_shop_currency');
            $setting->label('Shop Currency');
            $setting->description('Sets the currency for the shop.');
            $setting->default(CurrencyHelpers::DEFAULT_CURRENCY);
            $setting->field('select', [
                'options' => CurrencyHelpers::$supportedCurrencies
            ]);
        });
    }

    /**
     * Reads the currency from the shop settings container, using the configured default if unset.
     *
     * @param boolean $refresh
     *
     * @return string
     */
    public function getShopCurrency(bool $refresh = false): string {
        return $this->getSettingValue('meros_shop_currency', $refresh) ?? CurrencyHelpers::DEFAULT_CURRENCY;
    }
}
