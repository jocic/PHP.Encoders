<?php

/*******************************************************************\
|* Author: Djordje Jocic                                           *|
|* Year: 2026                                                      *|
|* License: MIT License (MIT)                                      *|
|* =============================================================== *|
|* Personal Website: http://www.djordjejocic.com/                  *|
|* =============================================================== *|
|* Permission is hereby granted, free of charge, to any person     *|
|* obtaining a copy of this software and associated documentation  *|
|* files (the "Software"), to deal in the Software without         *|
|* restriction, including without limitation the rights to use,    *|
|* copy, modify, merge, publish, distribute, sublicense, and/or    *|
|* sell copies of the Software, and to permit persons to whom the  *|
|* Software is furnished to do so, subject to the following        *|
|* conditions.                                                     *|
|* --------------------------------------------------------------- *|
|* The above copyright notice and this permission notice shall be  *|
|* included in all copies or substantial portions of the Software. *|
|* --------------------------------------------------------------- *|
|* THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, *|
|* EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES *|
|* OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND        *|
|* NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT     *|
|* HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY,    *|
|* WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, RISING     *|
|* FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR   *|
|* OTHER DEALINGS IN THE SOFTWARE.                                 *|
\*******************************************************************/

use PHPUnit\Framework\TestCase;

use Jocic\Encoders\Base64;

/**
 * <i>TestBase64</i> class is used for testing method implementation
 * of the class <i>Base64</i>.
 * 
 * @author    Djordje Jocic <office@djordjejocic.com>
 * @copyright 2026 All Rights Reserved
 * @version   1.0.0
 */
class TestBase64 extends TestCase
{
    /*****************\
    |* DEFAULT STATE *|
    \*****************/
    
    /**
     * Tests the default state of a freshly instantiated object.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testDefaults() : void
    {
        $table = [
            "A", "B", "C", "D", "E", "F", "G", "H", "I",
            "J", "K", "L", "M", "N", "O", "P", "Q", "R",
            "S", "T", "U", "V", "W", "X", "Y", "Z", "a",
            "b", "c", "d", "e", "f", "g", "h", "i", "j",
            "k", "l", "m", "n", "o", "p", "q", "r", "s",
            "t", "u", "v", "w", "x", "y", "z", "0", "1",
            "2", "3", "4", "5", "6", "7", "8", "9", "+",
            "/"
        ];
        
        /////////////////////////////////
        
        $encoder = new Base64();
        
        $this->assertSame($table,
            $encoder->getTable());
    }
    
    /****************\
    |* CORE METHODS *|
    \****************/
    
    /**
     * Tests encoding of the <i>Base64</i> implementation.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testEncoding() : void
    {
        $encoder = new Base64();
       
        $testValues = [ [
            "input"  => "",
            "output" => ""
        ], [
            "input"  => "f",
            "output" => "Zg=="
        ], [
            "input"  => "fo",
            "output" => "Zm8="
        ], [
            "input"  => "foo",
            "output" => "Zm9v"
        ], [
            "input"  => "foob",
            "output" => "Zm9vYg=="
        ], [
            "input"  => "fooba",
            "output" => "Zm9vYmE="
        ], [
            "input"  => "foobar",
            "output" => "Zm9vYmFy"
        ], [
            "input"  => "foobar1",
            "output" => "Zm9vYmFyMQ=="
        ], [
            "input"  => "foobar12",
            "output" => "Zm9vYmFyMTI="
        ], [
            "input"  => "foobar123",
            "output" => "Zm9vYmFyMTIz"
        ], [
            "input"  => "Hello World!",
            "output" => "SGVsbG8gV29ybGQh"
        ], [
            "input"  => "The quick brown fox jumps over the lazy dog.",
            "output" => "VGhlIHF1aWNrIGJyb3duIGZveCBqdW1wcyBvdmVyIHRoZSBsYXp5IGRvZy4="
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $this->assertSame($output,
                $encoder->encode($input));
        }
    }
    
    /**
     * Tests decoding of the <i>Base64</i> implementation.
     * 
     * <strong>Test Case:</strong> Text-Based Encodings
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testDecoding_TEXT() : void
    {
        $encoder = new Base64();
       
        $testValues = [ [
            "input"  => "",
            "output" => "",
            "valid"  => true
        ], [
            "input"  => "Zg==",
            "output" => "f",
            "valid"  => true
        ], [
            "input"  => "Zm8=",
            "output" => "fo",
            "valid"  => true
        ], [
            "input"  => "Zm9v",
            "output" => "foo",
            "valid"  => true
        ], [
            "input"  => "Zm9vYg==",
            "output" => "foob",
            "valid"  => true
        ], [
            "input"  => "Zm9vYmE=",
            "output" => "fooba",
            "valid"  => true
        ], [
            "input"  => "Zm9vYmFy",
            "output" => "foobar",
            "valid"  => true
        ], [
            "input"  => "Zm9vYmFyMQ==",
            "output" => "foobar1",
            "valid"  => true
        ], [
            "input"  => "Zm9vYmFyMTI=",
            "output" => "foobar12",
            "valid"  => true
        ], [
            "input"  => "Zm9vYmFyMTIz",
            "output" => "foobar123",
            "valid"  => true
        ], [
            "input"  => "SGVsbG8gV29ybGQh",
            "output" => "Hello World!",
            "valid"  => true
        ], [
            "input"  => "VGhlIHF1aWNrIGJyb3duIGZveCBqdW1wcyBvdmVyIHRoZSBsYXp5IGRvZy4=",
            "output" => "The quick brown fox jumps over the lazy dog.",
            "valid"  => true
        ], [
            "input"  => "Zg=",
            "output" => NULL,
            "valid"  => false
        ], [
            "input"  => "Zg#=",
            "output" => NULL,
            "valid"  => false
        ], [
            "input"  => "Zg",
            "output" => NULL,
            "valid"  => false
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            if ($valid)
            {
                $this->assertSame($output,
                    $encoder->decode($input));
            }
            else
            {
                try
                {
                    $encoder->decode($input);
                    
                    $this->fail("Exception should've been thrown!");
                }
                catch (\Exception $e)
                {
                    $this->assertSame($e->getMessage(),
                        "Invalid input");
                }
            }
        }
    }
    
    /**
     * Tests decoding of the <i>Base64</i> implementation.
     * 
     * <strong>Test Case:</strong> Binary Encodings
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testDecoding_BINARY() : void
    {
        $encoder = new Base64();
       
        $testValues = [ [
            "input"  => "",
            "output" => "",
            "valid"  => true
        ], [
            "input"  => "/w==",
            "output" => "\xFF",
            "valid"  => true
        ], [
            "input"  => "qg==",
            "output" => "\xAA",
            "valid"  => true
        ], [
            "input"  => "qrs=",
            "output" => "\xAA\xBB",
            "valid"  => true
        ], [
            "input"  => "qrvM",
            "output" => "\xAA\xBB\xCC",
            "valid"  => true
        ], [
            "input"  => "qrvM3Q==",
            "output" => "\xAA\xBB\xCC\xDD",
            "valid"  => true
        ], [
            "input"  => "qrvM3e4=",
            "output" => "\xAA\xBB\xCC\xDD\xEE",
            "valid"  => true
        ], [
            "input"  => "qrvM3e7/",
            "output" => "\xAA\xBB\xCC\xDD\xEE\xFF",
            "valid"  => true
        ], [
            "input"  => "qgA=",
            "output" => "\xAA\x00",
            "valid"  => true
        ], [
            "input"  => "qgC7AA==",
            "output" => "\xAA\x00\xBB\x00",
            "valid"  => true
        ], [
            "input"  => "qgC7AMwA",
            "output" => "\xAA\x00\xBB\x00\xCC\x00",
            "valid"  => true
        ], [
            "input"  => "qgAAAAAA",
            "output" => "\xAA\x00\x00\x00\x00\x00",
            "valid"  => true
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            if ($valid)
            {
                $this->assertSame($output,
                    $encoder->decode($input), $input);
            }
            else
            {
                try
                {
                    $encoder->decode($input);
                    
                    $this->fail("Exception should've been thrown!");
                }
                catch (\Exception $e)
                {
                    $this->assertSame($e->getMessage(),
                        "Invalid input");
                }
            }
        }
    }
    
    /*****************\
    |* CHECK METHODS *|
    \*****************/
    
    /**
     * Tests encoding validation for the <i>Base64</i> implementation.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testValidation() : void
    {
        $encoder = new Base64();
       
        $testValues = [ [
            "input" => "",
            "valid" => true
        ], [
            "input" => "Zg==",
            "valid" => true
        ], [
            "input" => "Zm8=",
            "valid" => true
        ], [
            "input" => "Zm9v",
            "valid" => true
        ], [
            "input" => "Zm9vYg==",
            "valid" => true
        ], [
            "input" => "Zm9vYmE=",
            "valid" => true
        ], [
            "input" => "Zm9vYmFy",
            "valid" => true
        ], [
            "input" => "Zm9vYmFyMQ==",
            "valid" => true
        ], [
            "input" => "Zm9vYmFyMTI=",
            "valid" => true
        ], [
            "input" => "Zm9vYmFyMTIz",
            "valid" => true
        ], [
            "input" => "SGVsbG8gV29ybGQh",
            "valid" => true
        ], [
            "input" => "VGhlIHF1aWNrIGJyb3duIGZveCBqdW1wcyBvdmVyIHRoZSBsYXp5IGRvZy4=",
            "valid" => true
        ], [
            "input" => "Zg=",
            "valid" => false
        ], [
            "input" => "Zg#=",
            "valid" => false
        ], [
            "input" => "Zg",
            "valid" => false
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $this->assertSame($valid,
                $encoder->isValid($input));
        }
    }
    
    /*****************\
    |* OTHER METHODS *|
    \*****************/
    
    /**
     * Tests normalization function of the <i>Base64</i> implementation.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testNormalization() : void
    {
        $encoder = new class extends Base64
        {
            public function __normalize($input)
            {
                return $this->normalize($input);
            }
        };
        
        /////////////////////////////////
       
        $testValues = [ [
            "input"  => "Zg==",
            "output" => "Zg=="
        ], [
            "input"  => " Zg==",
            "output" => "Zg=="
        ], [
            "input"  => "Zg== ",
            "output" => "Zg=="
        ], [
            "input"  => " Zg== ",
            "output" => "Zg=="
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $this->assertSame($output,
                $encoder->__normalize($input));
        }
    }
}
