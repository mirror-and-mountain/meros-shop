<?php

namespace MM\Meros\Shop\Fields;

use MM\Meros\App\Components\Fields\Number;
use MM\Meros\Shop\Support\CurrencyHelpers;

/**
 * Renders decimal amounts with two places while retaining Number field bounds.
 */
class Currency extends Number {
    /** Accepts a dot or comma and permits extra fractional digits only when they are zero. */
    private const DECIMAL_PATTERN = '-?(?:[0-9]+(?:[.,][0-9]{0,2}0*)?|[.,][0-9]{1,2}0*)';

    /** {@inheritDoc} */
    protected function configure(): void {
        parent::configure();
        $this->type('currency');
        $this->view('meros_shop::forms.fields.currency');
        $this->dataType('number');
        $this->additionalDataTypes(['integer']);
        $this->boundStep = 0.01;
    }

    /** {@inheritDoc} */
    protected function whenConfigured(): void {
        parent::whenConfigured();
        $this->inputType('text');
        $this->attribute('inputmode', 'decimal');
        $this->attribute('pattern', self::DECIMAL_PATTERN);
    }

    /**
     * Adds the shop currency prefix and exposes numeric constraints on the rendered input.
     *
     * @return string
     */
    public function getAttributeString(): string {
        $attributes = $this->attributes;
        foreach (['min', 'max', 'step'] as $name) {
            if (!array_key_exists($name, $attributes)) continue;
            $attributes["data-currency-{$name}"] = $attributes[$name];
            unset($attributes[$name]);
        }

        $currency = CurrencyHelpers::getShopCurrency();
        $symbol = htmlspecialchars(CurrencyHelpers::getCurrencyIcon($currency), ENT_QUOTES | ENT_XML1, 'UTF-8');
        // A background keeps the input itself as the form's layout and validation anchor.
        $icon = rawurlencode('<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16">' .
            '<text x="8" y="12" text-anchor="middle" font-family="system-ui" font-size="14" fill="#767676">' .
            $symbol . '</text></svg>');
        $attributes['style'] = "background-image: url('data:image/svg+xml,{$icon}'); " .
            'background-repeat: no-repeat; background-position: left .5rem center; background-size: 1rem; ' .
            'padding-left: 2rem; ' . ($attributes['style'] ?? '');
        $attributes['aria-description'] = trim($currency . ' ' . ($attributes['aria-description'] ?? ''));

        return $this->attributesToString($attributes);
    }

    /**
     * Normalises a default amount without turning a blank into zero or rounding fractional cents.
     *
     * @param mixed $value
     * @return mixed
     * @throws \InvalidArgumentException If a non-blank default is not a valid amount.
     */
    protected function normaliseValue(mixed $value): mixed {
        if ($value === null || $value === '') return '';

        $formatted = self::formatAmount($value);
        if ($formatted === null) {
            throw new \InvalidArgumentException("Invalid default amount for field '{$this->getName()}'.");
        }

        return parent::normaliseValue($formatted);
    }

    /**
     * Returns the numeric or dynamic default, or null when the field starts blank.
     *
     * @return mixed
     */
    public function getDefaultValue(): mixed {
        return $this->defaultValue === '' ? null : parent::getDefaultValue();
    }

    /**
     * Rejects malformed or sub-cent amounts in form submissions.
     *
     * @param mixed $value The submitted value.
     * @return string|null The validation message, or null for a valid or blank value.
     */
    public function getSubmissionValidationMessage(mixed $value): ?string {
        return $value === null || $value === '' || (is_numeric($value) && self::formatAmount($value) !== null)
            ? null
            : 'Enter a valid currency amount with at most two decimal places.';
    }

    /**
     * Formats a decimal with two places without rounding or adding a currency symbol.
     *
     * @param mixed $value The amount to display.
     * @return string|null The formatted amount, or null when the value is not a valid amount.
     */
    public static function formatAmount(mixed $value): ?string {
        if ((!is_string($value) && !is_int($value) && !is_float($value)) ||
            !preg_match('/\A' . self::DECIMAL_PATTERN . '\z/', (string) $value)) {
            return null;
        }

        $value = str_replace(',', '.', (string) $value);
        if (!is_finite((float) $value)) return null;

        $negative = str_starts_with($value, '-');
        [$whole, $fraction] = array_pad(explode('.', ltrim($value, '-'), 2), 2, '');
        $whole = ltrim($whole, '0');

        return ($negative ? '-' : '') . ($whole === '' ? '0' : $whole) . '.' .
            substr(str_pad($fraction, 2, '0'), 0, 2);
    }
}