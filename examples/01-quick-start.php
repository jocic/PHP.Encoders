<?php

/**
 * Example 01: Quick Start
 *
 * Demonstrates how to encode and decode the same text.
 */

require __DIR__ . "/vendor/autoload.php";

use Jocic\Encoders\Base\Base16;
use Jocic\Encoders\Base\Base32;
use Jocic\Encoders\Base\Base64;

/////////////////////////////////////////////////

$message = "Hello World!";

$encoders = [
    "Base16" => new Base16(),
    "Base32" => new Base32(),
    "Base64" => new Base64()
];

foreach ($encoders as $name => $encoder) {
    
    $encoding = $encoder->encode($message);
    
    printf("%s\n", $name);
    printf("  %s\n", $encoding);
}
