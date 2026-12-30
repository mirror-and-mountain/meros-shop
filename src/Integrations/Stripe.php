<?php

namespace MM\Meros\Shop\Integrations;

use MM\Meros\Contracts\Features\Integrations\Integration;

class Stripe extends Integration {
    /** Lists Test first so new installations default to test credentials. */
    protected function environments(): array {
        return [
            'test' => 'Test',
            'production' => 'Production'
        ];
    }

    /** Adds the credential controls shared by both Stripe environments. */
    protected function configure(): void {
        $this->label('Stripe');
        $this->description('Configure Stripe credentials for Meros Shop.');

        $this->stringSetting('publishable_key', 'Publishable Key', '');
        $this->key('secret_key', 'Secret Key', '');
        $this->key('webhook_signing_secret', 'Webhook Signing Secret', '');
    }
}