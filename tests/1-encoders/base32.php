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

use Jocic\Encoders\Base32;

/**
 * <i>TestBase32</i> class is used for testing method implementation
 * of the class <i>Base32</i>.
 * 
 * @author    Djordje Jocic <office@djordjejocic.com>
 * @copyright 2026 All Rights Reserved
 * @version   1.0.0
 */
class TestBase32 extends TestCase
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
            "S", "T", "U", "V", "W", "X", "Y", "Z", "2",
            "3", "4", "5", "6", "7"
        ];
        
        /////////////////////////////////
        
        $encoder = new Base32();
        
        $this->assertSame($table,
            $encoder->getTable());
    }
    
    /****************\
    |* CORE METHODS *|
    \****************/
    
    /**
     * Tests encoding of the <i>Base32</i> implementation.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testEncoding() : void
    {
        $encoder = new Base32();
       
        $testValues = [ [
            "input"  => "",
            "output" => ""
        ], [
            "input"  => "f",
            "output" => "MY======"
        ], [
            "input"  => "fo",
            "output" => "MZXQ===="
        ], [
            "input"  => "foo",
            "output" => "MZXW6==="
        ], [
            "input"  => "foob",
            "output" => "MZXW6YQ="
        ], [
            "input"  => "fooba",
            "output" => "MZXW6YTB"
        ], [
            "input"  => "foobar",
            "output" => "MZXW6YTBOI======"
        ], [
            "input"  => "foobar1",
            "output" => "MZXW6YTBOIYQ===="
        ], [
            "input"  => "foobar12",
            "output" => "MZXW6YTBOIYTE==="
        ], [
            "input"  => "foobar123",
            "output" => "MZXW6YTBOIYTEMY="
        ], [
            "input"  => "Hello World!",
            "output" => "JBSWY3DPEBLW64TMMQQQ===="
        ], [
            "input"  => "The quick brown fox jumps over the lazy dog.",
            "output" => "KRUGKIDROVUWG2ZAMJZG653OEBTG66BANJ2W24DTEBXXMZLSEB2GQZJANRQXU6JAMRXWOLQ="
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $this->assertSame($output,
                $encoder->encode($input));
        }
    }
    
    /**
     * Tests decoding of the <i>Base32</i> implementation.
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
        $encoder = new Base32();
       
        $testValues = [ [
            "input"  => "",
            "output" => "",
            "valid"  => true
        ], [
            "input"  => "MY======",
            "output" => "f",
            "valid"  => true
        ], [
            "input"  => "MZXQ====",
            "output" => "fo",
            "valid"  => true
        ], [
            "input"  => "MZXW6===",
            "output" => "foo",
            "valid"  => true
        ], [
            "input"  => "MZXW6YQ=",
            "output" => "foob",
            "valid"  => true
        ], [
            "input"  => "MZXW6YTB",
            "output" => "fooba",
            "valid"  => true
        ], [
            "input"  => "MZXW6YTBOI======",
            "output" => "foobar",
            "valid"  => true
        ], [
            "input"  => "MZXW6YTBOIYQ====",
            "output" => "foobar1",
            "valid"  => true
        ], [
            "input"  => "MZXW6YTBOIYTE===",
            "output" => "foobar12",
            "valid"  => true
        ], [
            "input"  => "MZXW6YTBOIYTEMY=",
            "output" => "foobar123",
            "valid"  => true
        ], [
            "input"  => "JBSWY3DPEBLW64TMMQQQ====",
            "output" => "Hello World!",
            "valid"  => true
        ], [
            "input"  => "KRUGKIDROVUWG2ZAMJZG653OEBTG66BANJ2W24DTEBXXMZLSEB2GQZJANRQXU6JAMRXWOLQ=",
            "output" => "The quick brown fox jumps over the lazy dog.",
            "valid"  => true
        ], [
            "input"  => "MY=====",
            "output" => NULL,
            "valid"  => false
        ], [
            "input"  => "MZXW6YQ",
            "output" => NULL,
            "valid"  => false
        ], [
            "input"  => "JBSWY3DPEBLW64TMMQQQ===",
            "output" => NULL,
            "valid"  => false
        ], [
            "input"  => "JBSWY3DPEBL84TMMQQQ====",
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
     * Tests decoding of the <i>Base32</i> implementation.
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
        $encoder = new Base32();
       
        $testValues = [ [
            "input"  => "",
            "output" => "",
            "valid"  => true
        ], [
            "input"  => "74======",
            "output" => "\xFF",
            "valid"  => true
        ], [
            "input"  => "77======",
            "output" => "\xFF",
            "valid"  => true
        ], [
            "input"  => "VI======",
            "output" => "\xAA",
            "valid"  => true
        ], [
            "input"  => "VK5Q====",
            "output" => "\xAA\xBB",
            "valid"  => true
        ], [
            "input"  => "VK54Y===",
            "output" => "\xAA\xBB\xCC",
            "valid"  => true
        ], [
            "input"  => "VK54ZXI=",
            "output" => "\xAA\xBB\xCC\xDD",
            "valid"  => true
        ], [
            "input"  => "VK54ZXPO",
            "output" => "\xAA\xBB\xCC\xDD\xEE",
            "valid"  => true
        ], [
            "input"  => "VIAA====",
            "output" => "\xAA\x00",
            "valid"  => true
        ], [
            "input"  => "VIALWAA=",
            "output" => "\xAA\x00\xBB\x00",
            "valid"  => true
        ], [
            "input"  => "VIALWAA=",
            "output" => "\xAA\x00\xBB\x00",
            "valid"  => true
        ], [
            "input"  => "VIALWAGM",
            "output" => "\xAA\x00\xBB\x00\xCC",
            "valid"  => true
        ], [
            "input"  => "VIAAAAAA",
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
     * Tests encoding validation for the <i>Base32</i> implementation.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testValidation() : void
    {
        $encoder = new Base32();
       
        $testValues = [ [
            "input" => "",
            "valid" => true
        ], [
            "input" => "MY======",
            "valid" => true
        ], [
            "input" => "MZXQ====",
            "valid" => true
        ], [
            "input" => "MZXW6===",
            "valid" => true
        ], [
            "input" => "MZXW6YQ=",
            "valid" => true
        ], [
            "input" => "MZXW6YTB",
            "valid" => true
        ], [
            "input" => "MZXW6YTBOI======",
            "valid" => true
        ], [
            "input" => "MZXW6YTBOIYQ====",
            "valid" => true
        ], [
            "input" => "MZXW6YTBOIYTE===",
            "valid" => true
        ], [
            "input" => "MZXW6YTBOIYTEMY=",
            "valid" => true
        ], [
            "input" => "JBSWY3DPEBLW64TMMQQQ====",
            "valid" => true
        ], [
            "input" => "KRUGKIDROVUWG2ZAMJZG653OEBTG66BANJ2W24DTEBXXMZLSEB2GQZJANRQXU6JAMRXWOLQ=",
            "valid" => true
        ], [
            "input" => "MY=====",
            "valid" => false
        ], [
            "input" => "MZXW6YQ",
            "valid" => false
        ], [
            "input" => "JBSWY3DPEBLW64TMMQQQ===",
            "valid" => false
        ], [
            "input" => "JBSWY3DPEBL84TMMQQQ====",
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
     * Tests normalization function of the <i>Base32</i> implementation.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testNormalization() : void
    {
        $encoder = new class extends Base32
        {
            public function __normalize($input)
            {
                return $this->normalize($input);
            }
        };
        
        /////////////////////////////////
       
        $testValues = [ [
            "input"  => "MY======",
            "output" => "MY======"
        ], [
            "input"  => " MY======",
            "output" => "MY======"
        ], [
            "input"  => "MY====== ",
            "output" => "MY======"
        ], [
            "input"  => " MY====== ",
            "output" => "MY======"
        ], [
            "input"  => "my======",
            "output" => "MY======"
        ], [
            "input"  => "My======",
            "output" => "MY======"
        ], [
            "input"  => "mY======",
            "output" => "MY======"
        ], [
            "input"  => "MZXW6YTBOIYQ====",
            "output" => "MZXW6YTBOIYQ===="
        ], [
            "input"  => "mzXW6yTBoiYQ====",
            "output" => "MZXW6YTBOIYQ===="
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $this->assertSame($output,
                $encoder->__normalize($input));
        }
    }
}
