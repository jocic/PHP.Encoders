<?php

/**
 * Example 04: Decoding
 *
 * Demonstrates how to define and use a custom encoding table.
 */

require __DIR__ . "/vendor/autoload.php";

use Jocic\Encoders\Base\Base64;

/////////////////////////////////////////////////

$encoder = new Base64();

$encoder->setTable([
    "*", "+", "_", "1", "2", "3", "4", "5", "6",
    "7", "8", "9", "A", "B", "C", "D", "E", "F",
    "G", "H", "I", "J", "K", "L", "M", "N", "O",
    "P", "Q", "R", "S", "T", "U", "V", "W", "X",
    "Y", "Z", "a", "b", "c", "d", "e", "f", "g",
    "h", "i", "j", "k", "l", "m", "n", "o", "p",
    "q", "r", "s", "t", "u", "v", "w", "x", "y",
    "z"
]);

$encoder->setStrict(true);

$encoding = $encoder->encode("The quick brown fox jumps over the lazy dog.");
$decoding = $encoder->decode("J4VZ653pOKBf647mPrRi64NjS_+eRKpkQm+jRaJm65FcNG+gMLdt64FjNms=");

printf("Encoding: %s\n", $encoding);
printf("Decoding: %s\n", $decoding);
