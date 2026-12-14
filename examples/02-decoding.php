<?php

/**
 * Example 02: Decoding
 *
 * Demonstrates how to decode an encoded message.
 */

require __DIR__ . "/vendor/autoload.php";

use Jocic\Encoders\Base\Base16;
use Jocic\Encoders\Base\Base32;
use Jocic\Encoders\Base\Base64;

/////////////////////////////////////////////////

$encoding = "48656C6C6F20576F726C6421";

$encoder = new Base16();

$decoding = $encoder->decode($encoding);

printf("Base16\n");
printf("  Encoding: %s\n", $encoding);
printf("  Decoding: %s\n", $decoding);

/////////////////////////////////////////////////

$encoding = "JBSWY3DPEBLW64TMMQQQ====";

$encoder = new Base32();

$decoding = $encoder->decode($encoding);

printf("Base32\n");
printf("  Encoding: %s\n", $encoding);
printf("  Decoding: %s\n", $decoding);

/////////////////////////////////////////////////

$encoding = "SGVsbG8gV29ybGQh";

$encoder = new Base64();

$decoding = $encoder->decode($encoding);

printf("Base64\n");
printf("  Encoding: %s\n", $encoding);
printf("  Decoding: %s\n", $decoding);
