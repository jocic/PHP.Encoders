<?php

/**
 * Example 05: Random Table
 *
 * Demonstrates how to securely randomize a Base64 table and
 * encode a ZLIB compressed plaintext.
 * 
 * Randomized Base64 table acts as a cryptographic key with 64!
 * (1.26886932 × 10^89) possibilities, and ZLIB compression makes
 * your plaintext more resistant to attacks involving frequency analysis.
 */

require __DIR__ . "/vendor/autoload.php";

use Jocic\Encoders\Base\Base64;

/////////////////////////////////////////////////

$encoder = new Base64();

$old_table = $encoder->getTable();
$new_table = [];

$idx_list = [];

printf("\$table = [\n    ");

while (count($new_table) < count($old_table))
{
    $idx = random_int(0, count($old_table) - 1);
    
    if (!isset($idx_list[$idx]))
    {
        $new_table[] = $ch = $old_table[$idx];
        
        $idx_list[$idx] = true;
        
        if ((count($new_table) % 9) == 0)
        {
            printf("\"%s\", \n    ", $ch);
        }
        else
        {
            printf("\"%s\", ", $ch);
        }
    }
}

printf("\n];\n\n");

$encoder->setTable($new_table);

/////////////////////////////////////////////////

$mesage = gzcompress("Hello World!", 9);

$encoding = $encoder->encode($mesage);
$decoding = gzuncompress($encoder->decode($encoding));

printf("Encoding: %s\n", $encoding);
printf("Decoding: %s\n", $decoding);
