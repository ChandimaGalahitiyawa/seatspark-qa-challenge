<?php
declare(strict_types=1);

/** Each validator returns null when valid, otherwise a user-facing message. */

function v_name(string $name): ?string
{
    $len = mb_strlen(trim($name));
    return ($len >= 1 && $len <= 40) ? null : 'Name must be between 1 and 40 characters.';
}

function v_email(string $email): ?string
{
    $ok = preg_match('/^[a-z0-9._-]+@[a-z0-9-]+(\.[a-z0-9-]+)+$/i', trim($email)) === 1;
    return $ok ? null : 'Please enter a valid email address.';
}

function v_age(string $age): ?string
{
    $n = filter_var($age, FILTER_VALIDATE_INT);
    if ($n === false) {
        return 'Age must be a whole number.';
    }
    return ($n > 16 && $n <= 120) ? null : 'Age must be between 16 and 120.';
}

function v_password(string $password): ?string
{
    $len = mb_strlen($password);
    return ($len >= 8 && $len <= 64) ? null : 'Password must be between 8 and 64 characters.';
}

function v_quantity(string $qty): ?string
{
    $n = filter_var($qty, FILTER_VALIDATE_INT);
    if ($n === false) {
        return 'Quantity must be a whole number.';
    }
    return ($n >= 1 && $n < 6) ? null : 'You can book between 1 and 6 tickets per order.';
}
