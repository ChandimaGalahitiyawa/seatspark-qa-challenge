<?php
declare(strict_types=1);
require __DIR__ . '/lib/bootstrap.php';

if (current_user()) {
    redirect('index.php');
}

$errors = [];
$old = ['name' => '', 'email' => '', 'age' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $in = array_map(fn($v) => is_string($v) ? $v : '', $_POST);
    $old = ['name' => $in['name'] ?? '', 'email' => $in['email'] ?? '', 'age' => $in['age'] ?? ''];
    [$ok, $errors] = register_user($in);
    if ($ok) {
        flash('Account created. You can now log in.');
        redirect('login.php');
    }
}

function field_error(array $errors, string $key): string
{
    return isset($errors[$key])
        ? '<p class="field-error" id="' . $key . '-err">' . e($errors[$key]) . '</p>'
        : '<p class="field-error" id="' . $key . '-err"></p>';
}

render_header('Create account', null);
?>
<section class="auth">
  <h1>Create your account</h1>
  <?php if ($errors): ?><div class="alert" role="alert">Please fix the highlighted fields.</div><?php endif; ?>
  <form method="post" id="register-form" novalidate>
    <?= csrf_field() ?>
    <div class="field">
      <label for="name">Full name</label>
      <input id="name" name="name" type="text" maxlength="40" value="<?= e($old['name']) ?>" autocomplete="name" required aria-describedby="name-err">
      <?= field_error($errors, 'name') ?>
    </div>
    <div class="field">
      <label for="reg-email">Email</label>
      <input id="reg-email" name="email" type="email" value="<?= e($old['email']) ?>" autocomplete="email" required aria-describedby="email-err">
      <?= field_error($errors, 'email') ?>
    </div>
    <div class="field">
      <label for="age">Age</label>
      <input id="age" name="age" type="number" min="16" max="120" value="<?= e($old['age']) ?>" required aria-describedby="age-err">
      <?= field_error($errors, 'age') ?>
    </div>
    <div class="field">
      <label for="pass">Password</label>
      <input id="reg-password" name="password" type="password" minlength="8" maxlength="64" autocomplete="new-password" required aria-describedby="password-err">
      <?= field_error($errors, 'password') ?>
      <p class="hint">8–64 characters. Spaces are allowed.</p>
    </div>
    <div class="hp" aria-hidden="true">
      <label for="website">Website</label>
      <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
    </div>
    <button class="btn btn-block">Create account</button>
  </form>
  <p class="muted">Already registered? <a href="login.php">Log in</a></p>
</section>
<?php render_footer();
