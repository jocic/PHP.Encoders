<?php

/**
 * Example 04: Custom Table
 *
 * Demonstrates how to define and use a custom encoding table.
 */

require __DIR__ . "/vendor/autoload.php";

use Jocic\Encoders\Base\Base64;

/////////////////////////////////////////////////

$encoder = new Base64();

$encoder->setTable([
    "p", "K", "a", "L", "m", "_", "w", "D", "G",
    "1", "7", "o", "N", "S", "2", "c", "h", "E",
    "d", "C", "4", "z", "n", "Y", "R", "T", "*",
    "g", "v", "q", "Z", "X", "V", "A", "F", "8",
    "J", "s", "u", "l", "k", "i", "t", "M", "I",
    "j", "P", "5", "y", "U", "B", "6", "W", "Q",
    "3", "+", "9", "x", "f", "e", "r", "O", "H",
    "b"
]);

$encoder->setStrict(true);

$encoding = $encoder->encode("The quick brown fox jumps over the lazy dog.");
$decoding = $encoder->decode("zwAsGD_Q*nSMGw1Bg+qPGwT5ZaKtqnQyvBK5quzBGDEkTdKIRYixGwE5TB9=");

printf("Encoding: %s\n", $encoding);
printf("Decoding: %s\n", $decoding);
