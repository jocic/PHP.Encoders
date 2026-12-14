<?php

/**
 * Example 01: Encoding
 *
 * Demonstrates how to encode plaintext.
 */

require __DIR__ . "/vendor/autoload.php";

use Jocic\Encoders\Base\Base16;
use Jocic\Encoders\Base\Base32;
use Jocic\Encoders\Base\Base64;

/////////////////////////////////////////////////

$encoder = new Base16();

$encoding = $encoder->encode("Hello World!");

printf("Base16\n");
printf("  Encoding: %s\n", $encoding);

/////////////////////////////////////////////////

$encoder = new Base32();

$encoding = $encoder->encode("Hello World!");

printf("Base16\n");
printf("  Encoding: %s\n", $encoding);

/////////////////////////////////////////////////

$encoder = new Base64();

$encoding = $encoder->encode("Hello World!");

printf("Base64\n");
printf("  Encoding: %s\n", $encoding);
