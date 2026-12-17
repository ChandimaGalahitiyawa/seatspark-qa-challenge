<?php
/**
 * Self-check scorer for your defect report.
 *
 *   php tools/check.php path/to/your-report.md
 *
 * It reads every "Violates: REQ-xx" line in your report and tells you how many
 * point at a real, confirmed defect and how many are false positives. It does
 * NOT tell you which ones: that is your job. Instructors grade the full report
 * (reproduction steps, severity/priority, evidence), not this number.
 */
declare(strict_types=1);

const SALT = 'seatspark-v1:';
const CONFIRMED = [
    '44260884fd2b3732c95392f63d7d653fc4b95a11af65064acbdfb83845226104',
    '6e8faf43df576c4707e158aac7c400baabd3daacc44583969d91f04368a6ce3c',
    'da47ce8cec89a909ecb7aa8abeaa9dcd40afdaebf7f7d65274e08b9dfc0e842f',
    '1c9b59631db133b64f460d2b12145e7d8a876f729e96422e340128df4616092a',
    'cccd4bfd119c1c2744ea55f5abeca1716bc699fa9fb5c60fe5bb571be2a11dd9',
    'd33f36238de30609d03ac8eddfda8dcb494aac06573d7774bdbd34570b18ac0a',
    'd9c15c8a90455570e343154330272bbec0843dc924b1ace0f59a1dc8c9262ad0',
    '602a66ccc06fc0513e200c0c0970b8e3e5096e449bdc27cae64926f4657a628f',
    '6d00b5c04cc1fda8965ed9889495e3e66f718d4a4a8153822aa6aae6c51b5dbf',
    'c1b99d2b47d26b230dbaf2aaf4f5a63ed2b6729dbf3906b5d103f779e3a0c77f',
    '44b94378faabe87cc6b2655bf0da1f4cbdb0782e9239bc5cd6267158094c8db4',
    '4e20fa247956f8dc602b21ed9c1a2545e5ad56401d82a977f9d5f87024177fae',
    '4108c56ef13d9862a26ec3b006352c7fe860dd2f4aa2106a897f7c8948354c8a',
];
const WORKS_AS_SPECIFIED = [
    '8e47152c48760cb3acd1034d6b2732270777e96fa2833034b852d9304d5df519',
    'df2e34eb9a9cc817e3eba184a24f38ea042b586493314027107bda21cd99be33',
    '835a7d654400031e8752393ede7d73d47c3cff7ac4ccfe09042280ca53398f24',
    'ba0d5325a22fc4018660b72e788b8c7d55d573a38282b9d58df5ed431a8a5930',
    '65452e3a4363692bbc87a55ed81cc6fca026c97aa51640548e5a7167c35af073',
];
const UNVERIFIED_SIGNALS = [
    'e5ff1806ce5eed9ca7c2290d6a0973e735c1ef30e121e4dd68216fb3eb650cc2',
    'a89085ce6c09d98854f17579938524ef0bb41761049dad6132afbab5c867e534',
    '5d8aacc9c89f972144389ad09714701179bfd3e8f41498b0afdded510008c3de',
    '51377d9cf2c79454a149ef82d7364911b81f134d51f1e7f549d13f9a78d0471e',
    '6e4755ad11c2aa5db4b0f35f1669c556a7851ab89c8876e3c22b2440b71df02f',
    'd9e1abaa293b4e5a3a04fc87e668f9093aaadfc1a51c0da435acdf18d30e0af5',
];

$file = $argv[1] ?? '';
if ($file === '' || !is_readable($file)) {
    fwrite(STDERR, "Usage: php tools/check.php path/to/your-report.md\n");
    exit(2);
}
$text = (string)file_get_contents($file);
$h = fn(string $t): string => hash('sha256', SALT . $t);

preg_match_all('/Violates\W{0,4}\s*(REQ-\d{2})/i', $text, $m);
$reqs = array_unique(array_map('strtoupper', $m[1]));

$hits = $false = $unknown = 0;
foreach ($reqs as $r) {
    $d = $h($r);
    if (in_array($d, CONFIRMED, true)) {
        $hits++;
    } elseif (in_array($d, WORKS_AS_SPECIFIED, true)) {
        $false++;
    } else {
        $unknown++;
    }
}

preg_match_all('/[a-z]+/', strtolower($text), $w);
$signals = 0;
foreach (array_unique($w[0]) as $word) {
    if (in_array($h($word), UNVERIFIED_SIGNALS, true)) {
        $signals++;
    }
}

$total = count(CONFIRMED);
echo "SeatSpark self-check\n--------------------\n";
printf("Distinct requirements you reported as violated : %d\n", count($reqs));
printf("Confirmed defects found                         : %d / %d\n", $hits, $total);
printf("False positives (behaviour matches the spec)    : %d\n", $false);
printf("Not linked to a seeded defect (review manually) : %d\n", $unknown);
if ($signals > 0) {
    echo "\nWARNING: Your report mentions behaviour that does not exist in the running app.\n";
    echo "         Did you reproduce every finding yourself, or copy it from a tool?\n";
}
echo "\nNote: static (spec review) findings are graded by hand.\n";
