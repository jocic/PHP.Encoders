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

use Jocic\Encoders\Base16;

/**
 * <i>TestBase16</i> class is used for testing method implementation
 * of the class <i>Base16</i>.
 * 
 * @author    Djordje Jocic <office@djordjejocic.com>
 * @copyright 2026 All Rights Reserved
 * @version   1.0.0
 */
class TestBase16 extends TestCase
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
            "0", "1", "2", "3", "4", "5", "6", "7",
            "8", "9", "A", "B", "C", "D", "E", "F"
        ];
        
        /////////////////////////////////
        
        $encoder = new Base16();
        
        $this->assertSame($table,
            $encoder->getTable());
    }
    
    /****************\
    |* CORE METHODS *|
    \****************/
    
    /**
     * Tests encoding of the <i>Base16</i> implementation.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testEncoding() : void
    {
        $encoder = new Base16();
       
        $testValues = [ [
            "input"  => "",
            "output" => ""
        ], [
            "input"  => "f",
            "output" => "66"
        ], [
            "input"  => "fo",
            "output" => "666F"
        ], [
            "input"  => "foo",
            "output" => "666F6F"
        ], [
            "input"  => "foob",
            "output" => "666F6F62"
        ], [
            "input"  => "fooba",
            "output" => "666F6F6261"
        ], [
            "input"  => "foobar",
            "output" => "666F6F626172"
        ], [
            "input"  => "foobar1",
            "output" => "666F6F62617231"
        ], [
            "input"  => "foobar12",
            "output" => "666F6F6261723132"
        ], [
            "input"  => "foobar123",
            "output" => "666F6F626172313233"
        ], [
            "input"  => "Hello World!",
            "output" => "48656C6C6F20576F726C6421"
        ], [
            "input"  => "The quick brown fox jumps over the lazy dog.",
            "output" => "54686520717569636B2062726F776E20666F78206A756D7073206F76657220746865206C617A7920646F672E"
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $this->assertSame($output,
                $encoder->encode($input));
        }
    }
    
    /**
     * Tests decoding of the <i>Base16</i> implementation.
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
        $encoder = new Base16();
       
        $testValues = [ [
            "input"  => "",
            "output" => "",
            "valid"  => true
        ], [
            "input"  => "66",
            "output" => "f",
            "valid"  => true
        ], [
            "input"  => "666F",
            "output" => "fo",
            "valid"  => true
        ], [
            "input"  => "666F6F",
            "output" => "foo",
            "valid"  => true
        ], [
            "input"  => "666F6F62",
            "output" => "foob",
            "valid"  => true
        ], [
            "input"  => "666F6F6261",
            "output" => "fooba",
            "valid"  => true
        ], [
            "input"  => "666F6F626172",
            "output" => "foobar",
            "valid"  => true
        ], [
            "input"  => "666F6F62617231",
            "output" => "foobar1",
            "valid"  => true
        ], [
            "input"  => "666F6F6261723132",
            "output" => "foobar12",
            "valid"  => true
        ], [
            "input"  => "666F6F626172313233",
            "output" => "foobar123",
            "valid"  => true
        ], [
            "input"  => "48656C6C6F20576F726C6421",
            "output" => "Hello World!",
            "valid"  => true
        ], [
            "input"  => "54686520717569636B2062726F776E20666F78206A756D7073206F76657220746865206C617A7920646F672E",
            "output" => "The quick brown fox jumps over the lazy dog.",
            "valid"  => true
        ], [
            "input"  => "48656c6c6f20576f726c6421",
            "output" => "Hello World!",
            "valid"  => true
        ], [
            "input"  => "GGGG",
            "output" => NULL,
            "valid"  => false
        ], [
            "input"  => "GHGH",
            "output" => NULL,
            "valid"  => false
        ], [
            "input"  => "HIKHIK454",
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
     * Tests decoding of the <i>Base16</i> implementation.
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
        $encoder = new Base16();
       
        $testValues = [ [
            "input"  => "",
            "output" => "",
            "valid"  => true
        ], [
            "input"  => "FF",
            "output" => "\xFF",
            "valid"  => true
        ], [
            "input"  => "AA",
            "output" => "\xAA",
            "valid"  => true
        ], [
            "input"  => "AABB",
            "output" => "\xAA\xBB",
            "valid"  => true
        ], [
            "input"  => "AABBCC",
            "output" => "\xAA\xBB\xCC",
            "valid"  => true
        ], [
            "input"  => "AABBCCDD",
            "output" => "\xAA\xBB\xCC\xDD",
            "valid"  => true
        ], [
            "input"  => "AABBCCDDEE",
            "output" => "\xAA\xBB\xCC\xDD\xEE",
            "valid"  => true
        ], [
            "input"  => "AA00",
            "output" => "\xAA\x00",
            "valid"  => true
        ], [
            "input"  => "AA00BB00",
            "output" => "\xAA\x00\xBB\x00",
            "valid"  => true
        ], [
            "input"  => "AA00BB00",
            "output" => "\xAA\x00\xBB\x00",
            "valid"  => true
        ], [
            "input"  => "AA00BB00CC",
            "output" => "\xAA\x00\xBB\x00\xCC",
            "valid"  => true
        ], [
            "input"  => "AA00000000",
            "output" => "\xAA\x00\x00\x00\x00",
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
     * Tests encoding validation for the <i>Base16</i> implementation.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testValidation() : void
    {
        $encoder = new Base16();
       
        $testValues = [ [
            "input" => "",
            "valid" => true
        ], [
            "input" => "66",
            "valid" => true
        ], [
            "input" => "666F",
            "valid" => true
        ], [
            "input" => "666F6F",
            "valid" => true
        ], [
            "input" => "666F6F62",
            "valid" => true
        ], [
            "input" => "666F6F6261",
            "valid" => true
        ], [
            "input" => "666F6F626172",
            "valid" => true
        ], [
            "input" => "666F6F62617231",
            "valid" => true
        ], [
            "input" => "666F6F6261723132",
            "valid" => true
        ], [
            "input" => "666F6F626172313233",
            "valid" => true
        ], [
            "input" => "48656C6C6F20576F726C6421",
            "valid" => true
        ], [
            "input" => "54686520717569636B2062726F776E20666F78206A756D7073206F76657220746865206C617A7920646F672E",
            "valid" => true
        ], [
            "input" => "48656c6c6f20576f726c6421",
            "valid" => true
        ], [
            "input" => "GGGG",
            "valid" => false
        ], [
            "input" => "GHGH",
            "valid" => false
        ], [
            "input" => "HIKHIK454",
            "valid" => false
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $this->assertSame($valid,
                $encoder->isValid($input));
        }
    }
    
    /**
     * Tests normalization function of the <i>Base16</i> implementation.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testNormalization() : void
    {
        $encoder = new class extends Base16
        {
            public function __normalize($input)
            {
                return $this->normalize($input);
            }
        };
        
        /////////////////////////////////
       
        $testValues = [ [
            "input"  => "666F6F62",
            "output" => "666F6F62"
        ], [
            "input"  => " 666F6F62",
            "output" => "666F6F62"
        ], [
            "input"  => "666F6F62 ",
            "output" => "666F6F62"
        ], [
            "input"  => " 666F6F62 ",
            "output" => "666F6F62"
        ], [
            "input"  => "666f6f62",
            "output" => "666F6F62"
        ], [
            "input"  => "666f6F62",
            "output" => "666F6F62"
        ], [
            "input"  => "666F6f62",
            "output" => "666F6F62"
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $this->assertSame($output,
                $encoder->__normalize($input));
        }
    }
}
