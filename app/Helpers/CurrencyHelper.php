<?php

namespace App\Helpers;

use App\Models\Setting;

class CurrencyHelper
{
    public static function format($amount, $currency = null)
    {
        if (!$currency) {
            $currency = config('app.currency', 'IDR');
        }

        if ($currency === 'USD') {
            return '$' . number_format($amount / 15000, 2);
        }

        return 'Rp ' . number_format($amount, 0, ',', '.');
    }
}
