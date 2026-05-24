<?php

namespace App\Core;

class Money
{
    private const SYMBOLS = [
        'USD' => '$',
        'EUR' => '€',
        'GBP' => '£',
        'INR' => '₹',
        'AUD' => 'A$',
        'CAD' => 'C$',
    ];

    public static function symbol(?string $currency = null): string
    {
        $currency = $currency ?: setting('currency', Config::get('app.currency', 'USD'));
        return self::SYMBOLS[$currency] ?? ($currency . ' ');
    }

    public static function format(float|int|string $amount, ?string $currency = null): string
    {
        $amount = (float) $amount;
        return self::symbol($currency) . number_format($amount, 2);
    }
}
