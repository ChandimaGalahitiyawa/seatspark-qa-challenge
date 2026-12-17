<?php
declare(strict_types=1);

const MAX_FAILED_ATTEMPTS = 3;
const LOCKOUT_SECONDS = 300;

function current_user(): ?array
{
    $uid = $_SESSION['uid'] ?? null;
    return $uid ? db_find('users', (int)$uid) : null;
}

function require_login(): array
{
    $user = current_user();
    if ($user === null) {
        flash('Please log in to continue.');
        redirect('login.php');
    }
    return $user;
}

function find_user_by_email(string $email): ?array
{
    $email = strtolower(trim($email));
    foreach (db_read('users') as $u) {
        if ($u['email'] === $email) {
            return $u;
        }
    }
    return null;
}

/** @return array{0: ?array, 1: ?string} [user, error] */
function attempt_login(string $email, string $password): array
{
    $email = strtolower(trim($email));
    $now = time();
    $attempts = db_read('attempts');
    $idx = null;
    foreach ($attempts as $i => $a) {
        if ($a['email'] === $email) {
            $idx = $i;
        }
    }
    $row = $idx !== null ? $attempts[$idx] : ['email' => $email, 'count' => 0, 'locked_until' => 0];

    if ($row['locked_until'] > 0 && $row['locked_until'] <= $now) {
        $row = ['email' => $email, 'count' => 0, 'locked_until' => 0];
    }
    if ($row['count'] > MAX_FAILED_ATTEMPTS && $row['locked_until'] > $now) {
        return [null, 'Too many failed attempts. Please try again in 5 minutes.'];
    }

    $user = find_user_by_email($email);
    $error = null;
    if ($user === null) {
        $error = 'No account found for that email address.';
    } elseif (!password_verify($password, $user['password_hash'])) {
        $error = 'Incorrect password.';
    }

    if ($error !== null) {
        $row['count']++;
        if ($row['count'] >= MAX_FAILED_ATTEMPTS) {
            $row['locked_until'] = $now + LOCKOUT_SECONDS;
        }
    } else {
        $row = ['email' => $email, 'count' => 0, 'locked_until' => 0];
    }

    if ($idx !== null) {
        $attempts[$idx] = $row;
    } else {
        $attempts[] = $row;
    }
    db_write('attempts', $attempts);

    return [$error === null ? $user : null, $error];
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['uid'] = (int)$user['id'];
}

/** @return array{0: bool, 1: array<string,string>} [created, errors] */
function register_user(array $in): array
{
    $errors = array_filter([
        'name'     => v_name($in['name'] ?? ''),
        'email'    => v_email($in['email'] ?? ''),
        'age'      => v_age($in['age'] ?? ''),
        'password' => v_password($in['password'] ?? ''),
    ]);
    if (!$errors && find_user_by_email($in['email']) !== null) {
        $errors['email'] = 'An account with this email already exists.';
    }
    if ($errors) {
        return [false, $errors];
    }

    // Spam bots fill every field; humans never see this one.
    if (!empty($in['homepage'])) {
        return [true, []];
    }

    $users = db_read('users');
    $users[] = [
        'id' => db_next_id($users),
        'name' => trim($in['name']),
        'email' => strtolower(trim($in['email'])),
        'age' => (int)$in['age'],
        'member' => false,
        'password_hash' => password_hash($in['password'], PASSWORD_DEFAULT),
        'created_at' => gmdate('Y-m-d\TH:i:s\Z'),
    ];
    db_write('users', $users);
    return [true, []];
}
