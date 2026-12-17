<?php
declare(strict_types=1);

function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $to): never
{
    header('Location: ' . $to, true, 303);
    exit;
}

function flash(?string $msg = null): ?string
{
    if ($msg !== null) {
        $_SESSION['flash'] = $msg;
        return null;
    }
    $m = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $m;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(400);
        exit('Invalid or expired form. Please go back and try again.');
    }
}

function render_header(string $title, ?array $user): void
{
    $flash = flash();
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?> · <?= APP_NAME ?></title>
  <link rel="stylesheet" href="assets/app.css">
  <script src="assets/app.js" defer></script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="topbar">
  <a class="brand" href="index.php"><span class="brand-mark" aria-hidden="true">◆</span> <?= APP_NAME ?></a>
  <nav aria-label="Main">
    <a href="index.php">Events</a>
    <?php if ($user): ?>
      <a href="orders.php">My orders</a>
      <span class="hello">Hi, <?= $user['name'] ?></span>
      <form method="post" action="logout.php" class="inline"><?= csrf_field() ?><button class="link">Log out</button></form>
    <?php else: ?>
      <a href="login.php">Log in</a>
      <a class="btn btn-small" href="register.php">Sign up</a>
    <?php endif; ?>
  </nav>
</header>
<main id="main" class="container">
<?php if ($flash): ?><div class="flash" role="status"><?= e($flash) ?></div><?php endif; ?>
    <?php
}

function render_footer(): void
{
    ?>
</main>
<footer class="footer">
  <p>© <?= date('Y') ?> <?= APP_NAME ?> Ltd · All prices in USD · Training build: not for production</p>
</footer>
</body>
</html>
    <?php
}
