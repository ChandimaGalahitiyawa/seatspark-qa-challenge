<?php
/**
 * Unit tests written by the dev team before hand-over to QA.
 * Run:  php tests/unit.php
 */
declare(strict_types=1);
require dirname(__DIR__) . '/lib/bootstrap.php';

$pass = 0;
$fail = 0;
function check(string $name, bool $cond): void
{
    global $pass, $fail;
    $cond ? $pass++ : $fail++;
    printf("  %s %s\n", $cond ? "\033[32mPASS\033[0m" : "\033[31mFAIL\033[0m", $name);
}

echo "Validators\n";
check('name: typical name is valid', v_name('Alice Perera') === null);
check('name: empty name is rejected', v_name('   ') !== null);
check('email: simple address is valid', v_email('alice@example.com') === null);
check('email: missing @ is rejected', v_email('alice.example.com') !== null);
check('age: 30 is valid', v_age('30') === null);
check('age: 12 is rejected', v_age('12') !== null);
check('age: text is rejected', v_age('abc') !== null);
check('password: 10 chars is valid', v_password('Secret1234') === null);
check('password: 5 chars is rejected', v_password('abc12') !== null);
check('quantity: 2 is valid', v_quantity('2') === null);
check('quantity: 0 is rejected', v_quantity('0') !== null);

echo "Pricing\n";
check('promo: SPARK20 recognised', promo_rate('SPARK20') === 0.20);
check('promo: lowercase spark20 recognised', promo_rate('spark20') === 0.20);
check('promo: unknown code returns null', promo_rate('NOPE') === null);
$q = quote(2500, 2, false, 0.0);
check('quote: no discount => 50.00 + 1.50 fee', $q['total_cents'] === 5150);
$q = quote(2500, 2, true, 0.0);
check('quote: member 10% => 45.00 + 1.50 fee', $q['total_cents'] === 4650);
$q = quote(2500, 2, false, 0.20);
check('quote: promo 20% => 40.00 + 1.50 fee', $q['total_cents'] === 4150);

echo "Order lifecycle\n";
check('pending can be paid', in_array('pay', allowed_actions('pending'), true));
check('pending can be cancelled', in_array('cancel', allowed_actions('pending'), true));
check('checked_in is terminal', allowed_actions('checked_in') === []);

printf("\n%d passed, %d failed\n", $pass, $fail);
exit($fail ? 1 : 0);
