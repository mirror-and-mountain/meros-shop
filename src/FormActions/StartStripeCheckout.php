<?php

namespace MM\Meros\Shop\FormActions;

use MM\Meros\Contracts\Features\Automation\FlowAction;
use MM\Meros\Contracts\Features\Automation\FlowActionResponse;

class StartStripeCheckout extends FlowAction {
    public static bool $private = true;
    
    protected function configure(): void {
        $this->name('start_stripe_checkout');
        $this->label('Start Stripe Checkout');
    }

    public function run(array $input): FlowActionResponse {
        return new FlowActionResponse(
            'Test'
        );
    }
}