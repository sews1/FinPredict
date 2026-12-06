<?php

namespace App\Support;

class Money
{
    /**
     * Format a value as Indonesian Rupiah text.
     */
    public static function format($value): string
    {
        return 'Rp '.number_format((float) $value, 0, ',', '.');
    }

    /**
     * Render an amount as a span that the client-side script can mask
     * (feature: sembunjikan / tampilkan nominal).
     */
    public static function render($value): string
    {
        return '<span class="js-money" data-amount="'.e($value).'">'.e(self::format($value)).'</span>';
    }
}
