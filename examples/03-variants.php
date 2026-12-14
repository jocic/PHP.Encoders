<?php

/**
 * Example 03: Variant
 *
 * Demonstrates how to perform encoding and decoding operations
 * using Base32-Hex & Base64-Url variants.
 */

require __DIR__ . "/vendor/autoload.php";

use Jocic\Encoders\Base\Base32;
use Jocic\Encoders\Base\Base64;

/////////////////////////////////////////////////

$encoder = new Base32();

$encoder->setVariant(Base32::VARIANT_HEX);

$encoding = $encoder->encode("Hello World!");
$decoding = $encoder->decode("91IMOR3F41BMUSJCCGGG====");

printf("Base32-Hex\n");
printf("  Encoding: %s\n", $encoding);
printf("  Decoding: %s\n", $decoding);

/////////////////////////////////////////////////

$encoder = new Base64();

$encoder->setVariant(Base64::VARIANT_URL);

$encoding = $encoder->encode("www.abc.com");
$decoding = $encoder->decode("d3d3LmFiYy5jb20");

printf("Base64-Url\n");
printf("  Encoding: %s\n", $encoding);
printf("  Decoding: %s\n", $decoding);
