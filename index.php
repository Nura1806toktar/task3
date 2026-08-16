<?php

$x = $_GET['x'] ?? null;
$y = $_GET['y'] ?? null;

if ($x === null || $y === null || !ctype_digit($x) || !ctype_digit($y) || (int)$x <= 0 || (int)$y <= 0) {
    echo 'NaN';
    exit;
}

$x = (int)$x;
$y = (int)$y;

function gcd($a, $b) {
    while ($b != 0) {
        $temp = $b;
        $b = $a % $b;
        $a = $temp;
    }
    return $a;
}

echo intdiv($x, gcd($x, $y)) * $y;