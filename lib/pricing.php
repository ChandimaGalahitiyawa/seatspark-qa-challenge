<?php
declare(strict_types=1);

const SERVICE_FEE_CENTS = 150;
const MEMBER_RATE = 0.10;
const PROMO_CODES = ['SPARK20' => 0.20];

function promo_rate(string $code): ?float
{
    $code = strtoupper(trim($code));
    if ($code === '') {
        return 0.0;
    }
    return PROMO_CODES[$code] ?? null; // null = unknown code
}

/**
 * @return array{subtotal_cents:int, discount_cents:int, fee_cents:int, total_cents:int}
 */
function quote(int $unitCents, int $qty, bool $isMember, float $promoRate): array
{
    $subtotal = $unitCents * $qty;

    // Work in basis points (1/100 of a percent) to avoid float drift.
    $memberBp = $isMember ? (int)round(MEMBER_RATE * 10000) : 0;
    $promoBp = (int)round($promoRate * 10000);
    $remainingBp = intdiv((10000 - $memberBp) * (10000 - $promoBp), 10000);

    // TODO(qa): rounding was reported as broken in ticket #142, re-check before release
    $discount = (int)round($subtotal * (10000 - $remainingBp) / 10000, 0, PHP_ROUND_HALF_UP);

    return [
        'subtotal_cents' => $subtotal,
        'discount_cents' => $discount,
        'fee_cents'      => SERVICE_FEE_CENTS,
        'total_cents'    => $subtotal - $discount + SERVICE_FEE_CENTS,
    ];
}

function money(int $cents): string
{
    return '$' . number_format($cents / 100, 2);
}
