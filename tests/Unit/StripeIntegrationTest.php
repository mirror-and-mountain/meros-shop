<?php

namespace MM\Meros\Shop\Tests\Unit;

use MM\Meros\App\Admin\Pages\MerosPackages;
use MM\Meros\App\Admin\Sections\MerosIntegrationsGeneral;
use MM\Meros\App\Admin\Settings\Containers\MerosIntegrationSettings;
use MM\Meros\App\Components\Fields\Checkbox;
use MM\Meros\App\Components\Fields\Password;
use MM\Meros\App\Components\Fields\Select;
use MM\Meros\App\Components\Fields\Text;
use MM\Meros\Facades\Admin\Pages;
use MM\Meros\Facades\Admin\SettingsContainers;
use MM\Meros\Facades\Admin\SettingsSections;
use MM\Meros\Facades\Components\Fields;
use MM\Meros\Facades\Framework;
use MM\Meros\Facades\Integrations;
use MM\Meros\Facades\Packages;
use MM\Meros\Shop\Integrations\Stripe;
use MM\Meros\Shop\MerosShop;
use MM\Meros\Shop\ServiceProvider;
use MM\Meros\Testing\FeatureProvider;
use MM\Meros\Testing\TestCase;

require_once dirname(__DIR__) . '/Support/wordpress-stubs.php';

final class StripeIntegrationTest extends TestCase {
    /** Verifies environment-specific controls through the framework's integration registry. */
    public function test_it_creates_separate_credentials_for_test_and_production(): void {
        $provider = new FeatureProvider($this->directory);
        Framework::swap(new class($provider) {
            public function __construct(private FeatureProvider $provider) {}

            /** Supplies a framework provider for the shared integration settings. */
            public function get(): FeatureProvider {
                return $this->provider;
            }

            /** Leaves unrelated packages disabled. */
            public function __getPackageSettings(): array {
                return [];
            }
        });
        Pages::checkout($provider)->register(MerosPackages::class, 'meros-packages');
        SettingsContainers::checkout($provider)->register(MerosIntegrationSettings::class, 'meros_integration_settings');
        SettingsSections::checkout($provider)->register(MerosIntegrationsGeneral::class, 'meros-integrations-general-section');
        foreach (['checkbox' => Checkbox::class, 'password' => Password::class, 'select' => Select::class, 'text' => Text::class] as $alias => $class) {
            Fields::checkout($provider)->register($class, $alias);
        }

        (new ServiceProvider($this->app))->register();
        $shop = Packages::get('meros_shop');
        self::assertInstanceOf(MerosShop::class, $shop);
        $shop->configure();

        $stripe = Integrations::connect(Stripe::class);
        self::assertSame(['test' => 'Test', 'production' => 'Production'], $stripe->getEnvironments());
        self::assertSame('test', $stripe->getCurrentEnvironment());

        $container = SettingsContainers::checkout($shop)->get('meros_integration_settings_' . $stripe->getName());
        $settings = collect($container->getItems())->keyBy(fn ($setting) => $setting->getName());
        foreach (['test', 'production'] as $environment) {
            foreach (['publishable_key' => 'text', 'secret_key' => 'password', 'webhook_signing_secret' => 'password'] as $name => $type) {
                $setting = $settings->get($name . '_' . $environment);
                self::assertNotNull($setting);
                self::assertSame($type, $setting->getField()->getType());
                self::assertSame($type === 'password', $setting->isEncrypted());
            }
        }
    }
}
