<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';

$user = require_login();
$order = db_find('orders', (int)($_GET['id'] ?? 0));
if ($order === null) {
    http_response_code(404);
    render_header('Order not found', $user);
    echo '<h1>Order not found</h1><p><a href="orders.php">Back to my orders</a></p>';
    render_footer();
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $err = apply_order_action($user, $order, (string)($_POST['action'] ?? ''));
    flash($err ?? 'Order updated.');
    redirect('order.php?id=' . (int)$order['id']);
}

$event = db_find('events', (int)$order['event_id']);
$owner = db_find('users', (int)$order['user_id']);

render_header('Order #' . $order['id'], $user);
?>
<p><a href="orders.php">Back to my orders</a></p>
<h1>Order #<?= (int)$order['id'] ?></h1>
<div class="two-col">
  <section class="panel">
    <h2><?= e($event['title'] ?? 'Unknown event') ?></h2>
    <p class="muted"><?= e($event['venue'] ?? '') ?> · <?= e(isset($event['date']) ? date('j M Y', strtotime($event['date'])) : '') ?></p>
    <dl class="facts">
      <dt>Booked by</dt><dd><?= e($owner['name'] ?? '') ?> (<?= e($owner['email'] ?? '') ?>)</dd>
      <dt>Status</dt><dd><span class="status status-<?= e($order['status']) ?>"><?= e(status_label($order['status'])) ?></span></dd>
      <dt>Tickets</dt><dd><?= (int)$order['qty'] ?></dd>
      <dt>Subtotal</dt><dd><?= money((int)$order['subtotal_cents']) ?></dd>
      <dt>Discount<?= $order['promo'] ? ' (' . e($order['promo']) . ')' : '' ?></dt><dd>−<?= money((int)$order['discount_cents']) ?></dd>
      <dt>Service fee</dt><dd><?= money((int)$order['fee_cents']) ?></dd>
      <dt>Total</dt><dd><strong><?= money((int)$order['total_cents']) ?></strong></dd>
    </dl>
  </section>
  <section class="panel">
    <h2>Actions</h2>
    <?php $actions = allowed_actions($order['status']); ?>
    <?php if (!$actions): ?>
      <p class="muted">No further actions are available for this order.</p>
    <?php endif; ?>
    <?php foreach ($actions as $a): ?>
      <form method="post" class="stack">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= e($a) ?>">
        <button class="btn <?= in_array($a, ['cancel', 'refund'], true) ? 'btn-ghost' : '' ?> btn-block"><?= e(ACTION_LABELS[$a]) ?></button>
      </form>
    <?php endforeach; ?>
  </section>
</div>
<?php render_footer();
