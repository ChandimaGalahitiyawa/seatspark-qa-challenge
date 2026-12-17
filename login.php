<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';

if (current_user()) {
    redirect('index.php');
}

$error = null;
$email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = (string)($_POST['email'] ?? '');
    [$user, $error] = attempt_login($email, (string)($_POST['password'] ?? ''));
    if ($user) {
        login_user($user);
        flash('Welcome back!');
        redirect('index.php');
    }
}

render_header('Log in', null);
?>
<section class="auth">
  <h1>Log in</h1>
  <?php if ($error): ?><div class="alert" role="alert"><?= e($error) ?></div><?php endif; ?>
  <form method="post" novalidate>
    <?= csrf_field() ?>
    <div class="field">
      <label for="email">Email</label>
      <input id="email" name="email" type="email" value="<?= e($email) ?>" autocomplete="username" required>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input id="password" name="password" type="password" autocomplete="current-password" required>
    </div>
    <button class="btn btn-block">Log in</button>
  </form>
  <p class="muted">New here? <a href="register.php">Create an account</a></p>
</section>
<?php render_footer();
