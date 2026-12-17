<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';

$user = current_user();
$id = (int)($_GET['id'] ?? 0);
$event = db_find('events', $id);
if ($event === null) {
    http_response_code(404);
    render_header('Not found', $user);
    echo '<h1>Event not found</h1><p><a href="index.php">Back to events</a></p>';
    render_footer();
    exit;
}

$error = null;
$old = ['qty' => '1', 'promo' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $user = require_login();
    $old = ['qty' => (string)($_POST['qty'] ?? ''), 'promo' => (string)($_POST['promo'] ?? '')];
    [$order, $error] = create_order($user, $id, $old['qty'], $old['promo']);
    if ($order) {
        flash('Order created. Complete payment to confirm your seats.');
        redirect('order.php?id=' . $order['id']);
    }
}

$left = $event['capacity'] - $event['sold'];
$soldOut = $event['sold'] >= $event['capacity'];

render_header($event['title'], $user);
?>
<p><a href="index.php">Back to all events</a></p>
<div class="two-col">
  <section>
    <h1><?= e($event['title']) ?></h1>
    <p class="muted"><?= e(date('l j F Y', strtotime($event['date']))) ?> · <?= e($event['venue']) ?>, <?= e($event['city']) ?></p>
    <dl class="facts">
      <dt>Ticket price</dt><dd><?= money((int)$event['price_cents']) ?></dd>
      <dt>Seats left</dt><dd><?= $soldOut ? 'Sold out' : $left ?></dd>
      <dt>Service fee</dt><dd><?= money(SERVICE_FEE_CENTS) ?> per order</dd>
    </dl>
  </section>

  <section class="panel">
    <h2>Book tickets</h2>
    <?php if ($soldOut): ?>
      <p>This event is sold out.</p>
    <?php elseif (!$user): ?>
      <p><a href="login.php">Log in</a> or <a href="register.php">create an account</a> to book.</p>
    <?php else: ?>
      <?php if ($error): ?><div class="alert" role="alert"><?= e($error) ?></div><?php endif; ?>
      <form method="post" id="booking-form" novalidate
            data-price="<?= (int)$event['price_cents'] ?>"
            data-member="<?= $user['member'] ? '1' : '0' ?>"
            data-fee="<?= SERVICE_FEE_CENTS ?>">
        <?= csrf_field() ?>
        <div class="field">
          <label for="qty">Quantity (1–6)</label>
          <input id="qty" name="qty" type="number" min="1" max="6" step="1" value="<?= e($old['qty']) ?>" required aria-describedby="qty-err">
          <p class="field-error" id="qty-err" aria-live="polite"></p>
        </div>
        <div class="field">
          <label for="promo">Promo code <span class="muted">(optional)</span></label>
          <input id="promo" name="promo" type="text" value="<?= e($old['promo']) ?>" autocomplete="off">
        </div>
        <?php if ($user['member']): ?><p class="muted small">Member pricing applied automatically.</p><?php endif; ?>
        <div class="summary" id="price-preview" aria-live="polite"></div>
        <button class="btn btn-block">Continue to payment</button>
      </form>
    <?php endif; ?>
  </section>
</div>
<?php render_footer();
