<?php

namespace MM\Meros\Shop\Tests\Unit;

use Illuminate\Validation\ValidationException;
use MM\Meros\Facades\Admin\SettingsContainers;
use MM\Meros\Facades\Components\Fields;
use MM\Meros\Facades\Components\Forms;
use MM\Meros\Facades\Framework;
use MM\Meros\Facades\Packages;
use MM\Meros\Shop\Fields\Currency;
use MM\Meros\Shop\MerosShop;
use MM\Meros\Shop\ServiceProvider;
use MM\Meros\Testing\FeatureProvider;
use MM\Meros\Testing\TestCase;

require_once dirname(__DIR__) . '/Support/wordpress-stubs.php';

final class CurrencyFieldTest extends TestCase {
    private FeatureProvider $provider;
    private MerosShop $shop;

    protected function setUp(): void {
        parent::setUp();
        Framework::swap(new class {
            /** Keeps unrelated packages disabled in the unit test. */
            public function __getPackageSettings(): array {
                return [];
            }
        });
        (new ServiceProvider($this->app))->register();
        $shop = Packages::get('meros_shop');
        self::assertInstanceOf(MerosShop::class, $shop);
        $this->shop = $shop;
        $this->app['view']->addNamespace($this->shop->getHandle(), $this->shop->getPreference('views_path'));
        $this->provider = new FeatureProvider($this->directory);
        Fields::checkout($this->provider)->register(Currency::class, 'currency');
    }

    public function test_it_formats_defaults_and_keeps_empty_amounts_blank(): void {
        $settings = SettingsContainers::checkout($this->shop)->make(['name' => 'meros_shop_settings']);
        $settings->add('string', ['name' => 'meros_shop_currency']);
        update_option('meros_shop_settings', ['meros_shop_currency' => 'EUR']);

        $amount = Fields::checkout($this->provider)->makeFrom('currency', [
            'defaultValue' => 1.5,
            'step' => 0.05,
            'attributes' => ['type' => 'number'],
        ]);
        $blank = Fields::checkout($this->provider)->makeFrom('currency');
        $amount->wrapper('site', $amount->toArray()['view']);
        $blank->wrapper('site', $blank->toArray()['view']);

        $html = $amount->html();
        self::assertStringContainsString('type="text"', $html);
        self::assertStringContainsString('inputmode="decimal"', $html);
        self::assertStringContainsString('data-currency-step="0.05"', $html);
        self::assertStringContainsString('aria-description="EUR"', $html);
        self::assertStringContainsString('%3E%E2%82%AC%3C%2Ftext%3E', $html);
        self::assertStringContainsString('value="1.50"', $html);
        $stored = $amount->toStorageArray();
        self::assertSame(1.5, $stored['defaultValue']);
        self::assertStringNotContainsString('data:image/svg+xml', $stored['attributeString']);
        self::assertStringContainsString('value=""', $blank->html());
    }

    /** Verifies that a missing settings container does not prevent rendering. */
    public function test_it_renders_the_default_currency_when_no_currency_is_configured(): void {
        $field = Fields::checkout($this->provider)->makeFrom('currency');
        $field->wrapper('site', $field->toArray()['view']);

        self::assertStringContainsString('aria-description="USD"', $field->html());
    }

    /** @dataProvider invalidAmounts */
    public function test_it_rejects_invalid_amounts_in_form_submissions(string $value): void {
        $form = Forms::checkout($this->provider)->make();
        $form->field('currency', ['name' => 'amount']);
        self::assertSame('1.50', $form->buildSubmissionPayload(['amount' => '1.50'])['data']['amount']['user_value']);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Enter a valid currency amount with at most two decimal places.');
        $form->buildSubmissionPayload(['amount' => $value]);
    }

    /** @return array<string, array{string}> */
    public static function invalidAmounts(): array {
        return [
            'letters' => ['1.50 USD'],
            'fractional cent' => ['1.501'],
        ];
    }
}
