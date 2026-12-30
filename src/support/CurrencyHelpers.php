<?php

namespace MM\Meros\Shop\Support;

use MM\Meros\Shop\Accessor;

class CurrencyHelpers {
    /**
     * The default currency for the shop.
     */
    public const DEFAULT_CURRENCY = 'GBP';

    /**
     * Supported currencies and their codes.
     *
     * @var array
     */
    public static array $supportedCurrencies = [
        'EUR' => 'EUR',
        'GBP' => 'GBP',
        'USD' => 'USD',
    ];

    /**
     * Retrieves the icon for the specified currency.
     *
     * @param string $currency
     *
     * @return string
     */
    public static function getCurrencyIcon(string $currency): string {
        if (!isset(self::$supportedCurrencies[$currency])) {
            throw new \InvalidArgumentException("Unsupported currency: $currency");
        }

        return match ($currency) {
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            default => '',
        };
    }

    /**
     * Retrieves the value of the shop currency setting.
     *
     * @param boolean $refresh
     *
     * @return string
     */
    public static function getShopCurrency(bool $refresh = false): string {
        return Accessor::getShopCurrency($refresh);
    }
}