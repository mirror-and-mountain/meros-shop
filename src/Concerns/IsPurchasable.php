<?php

namespace MM\Meros\Shop\Concerns;

use MM\Meros\Contracts\Features\Components\Form as FormComponent;
use MM\Meros\Contracts\Features\Components\Field;
use MM\Meros\Contracts\Features\Components\FieldGroup;

use MM\Meros\Contracts\Features\Content\Concerns\UsesForms;

trait IsPurchasable {
    final public bool $isPurchasable = true;

    use UsesForms;

    // /**
    //  * Checks whether the purchasable item has a configured form already associated with it.
    //  *
    //  * @return boolean
    //  */
    // abstract public function hasConfiguredForm(): bool;

    final protected function __configureProductForm(): void {
        if ($this->hasConfiguredForm()) {
            throw new \LogicException('Purchasable post types cannot have a configured form already associated with them.');
        }

        $this->hasEditableForm();
        $this->withTemplate('meros-purchase-form', function (FormComponent $form) {
            $form->field('text', function (Field $field) {
                $field->name('first_name');
                $field->label('First Name');
                $field->preventRemove();
                $field->lock();
            });

            $form->field('text', function (Field $field) {
                $field->name('last_name');
                $field->label('Last Name');
                $field->preventRemove();
            });
        });

        $this->withActionsEditor(['start_stripe_checkout']);
    }

    final protected function __configureProductFields(): void {
        $this->fields(function (FieldGroup $group) {
            $group->name('meros_product_fields');
            $group->title('Product Fields');

            $group->field('currency', [
                'name' => 'price',
                'label' => 'Price'
            ]);

            $group->field('text', [
                'name' => 'stripe_product_id',
                'label' => 'Stripe Product ID',
                'readonly' => true
            ]);
        });
    }
}