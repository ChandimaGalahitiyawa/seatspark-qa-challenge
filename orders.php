<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';

$user = require_login();
$mine = array_filter(db_read('orders'), fn($o) => (int)$o['user_id'] === (int)$user['id']);
usort($mine, fn($a, $b) => $b['id'] <=> $a['id']);
$events = array_column(db_read('events'), null, 'id');

render_header('My orders', $user);
?>
<h1>My orders</h1>
<?php if (!$mine): ?>
  <p>You have no orders yet. <a href="index.php">Browse events</a>.</p>
<?php else: ?>
<div class="table-wrap">
<table>
  <caption class="sr-only">Your orders</caption>
  <thead><tr><th scope="col">Order</th><th scope="col">Event</th><th scope="col">Tickets</th><th scope="col">Total</th><th scope="col">Status</th></tr></thead>
  <tbody>
  <?php foreach ($mine as $o): ?>
    <tr>
      <td><a href="order.php?id=<?= (int)$o['id'] ?>">#<?= (int)$o['id'] ?></a></td>
      <td><?= e($events[$o['event_id']]['title'] ?? '—') ?></td>
      <td><?= (int)$o['qty'] ?></td>
      <td><?= money((int)$o['total_cents']) ?></td>
      <td><span class="status status-<?= e($o['status']) ?>"><?= e(status_label($o['status'])) ?></span></td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
<?php render_footer();
