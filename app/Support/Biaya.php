<?php

namespace App\Support;

class Biaya
{
    public const SERVICE = 0.05;   // 5% dari subtotal
    public const PAJAK   = 0.10;   // 10% dari (subtotal + service)

    public static function hitung(float $subtotal): array
    {
        $service = round($subtotal * self::SERVICE, 2);
        $pajak   = round(($subtotal + $service) * self::PAJAK, 2);
        $total   = round($subtotal + $service + $pajak, 2);

        return [
            'subtotal'       => round($subtotal, 2),
            'service'        => $service,
            'pajak'          => $pajak,
            'biaya_tambahan' => round($service + $pajak, 2),
            'total'          => $total,
        ];
    }
}
