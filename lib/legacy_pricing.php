<?php
declare(strict_types=1);

/*
 * Pricing module v1 (2025). Kept for reference while finance signs off the
 * migration to lib/pricing.php.
 */

const LEGACY_CODES = [
    'EARLYBIRD' => 0.15,
    'FREEPASS'  => 1.00,
];

function legacy_quote(float $price, int $qty, string $code = ''): float
{
    $rate = LEGACY_CODES[strtoupper($code)] ?? 0;
    $total = $price * $qty * (1 - $rate);
    return floor($total * 100) / 100 + 1.5 * $qty;
}
