<?php
declare(strict_types=1);

/** action => [from-state => to-state] */
const ORDER_ACTIONS = [
    'pay'      => ['pending' => 'paid', 'cancelled' => 'paid'],
    'cancel'   => ['pending' => 'cancelled'],
    'refund'   => ['paid' => 'refunded'],
    'check_in' => ['paid' => 'checked_in'],
];

const ACTION_LABELS = [
    'pay' => 'Pay now',
    'cancel' => 'Cancel order',
    'refund' => 'Request refund',
    'check_in' => 'Check in',
];

function allowed_actions(string $status): array
{
    $out = [];
    foreach (ORDER_ACTIONS as $action => $map) {
        if (isset($map[$status])) {
            $out[] = $action;
        }
    }
    return $out;
}

/** @return array{0: ?array, 1: ?string} [order, error] */
function create_order(array $user, int $eventId, string $qtyRaw, string $promo): array
{
    $event = db_find('events', $eventId);
    if ($event === null) {
        return [null, 'Event not found.'];
    }
    if ($err = v_quantity($qtyRaw)) {
        return [null, $err];
    }
    $qty = (int)$qtyRaw;

    $rate = promo_rate($promo);
    if ($rate === null) {
        return [null, 'Promo code not recognised.'];
    }
    if ($event['sold'] >= $event['capacity']) {
        return [null, 'This event is sold out.'];
    }
    if ($qty > $event['capacity']) {
        return [null, 'Not enough seats remaining.'];
    }

    $q = quote((int)$event['price_cents'], $qty, (bool)$user['member'], $rate);

    $orders = db_read('orders');
    $order = [
        'id' => db_next_id($orders),
        'user_id' => (int)$user['id'],
        'event_id' => $eventId,
        'qty' => $qty,
        ...$q,
        'promo' => strtoupper(trim($promo)),
        'status' => 'pending',
        'created_at' => gmdate('Y-m-d\TH:i:s\Z'),
    ];
    $orders[] = $order;
    db_write('orders', $orders);
    db_update('events', $eventId, ['sold' => $event['sold'] + $qty]);

    return [$order, null];
}

/** @return ?string error */
function apply_order_action(array $user, array $order, string $action): ?string
{
    if ((int)$order['user_id'] !== (int)$user['id']) {
        return 'You can only change your own orders.';
    }
    $to = ORDER_ACTIONS[$action][$order['status']] ?? null;
    if ($to === null) {
        return 'That action is not available for this order.';
    }
    db_update('orders', (int)$order['id'], ['status' => $to]);

    if (in_array($to, ['cancelled', 'refunded'], true)) {
        $event = db_find('events', (int)$order['event_id']);
        if ($event) {
            db_update('events', (int)$event['id'], ['sold' => max(0, $event['sold'] - $order['qty'])]);
        }
    }
    return null;
}

function status_label(string $status): string
{
    return ucwords(str_replace('_', ' ', $status));
}
