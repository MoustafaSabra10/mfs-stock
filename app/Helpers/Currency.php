<?php

namespace App\Helpers;

use App\Models\Setting;

class Currency
{
    private static ?float $rate = null;

    public static function rate(): float
    {
        if (self::$rate === null) {
            self::$rate = (float) Setting::get('lbp_rate', 89500);
        }
        return self::$rate;
    }

    public static function usd(float $amount): string
    {
        return '$ ' . number_format($amount, 2);
    }

    public static function lbp(float $amount): string
    {
        return number_format($amount * self::rate(), 0, '.', ',') . ' L.L';
    }

    /** Returns both currencies stacked */
    public static function both(float $amount): string
    {
        return self::usd($amount) . ' | ' . self::lbp($amount);
    }
}
