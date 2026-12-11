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

use Jocic\Encoders\Base32Hex;

/**
 * <i>TestBase32</i> class is used for testing method implementation
 * of the class <i>Base32</i>.
 * 
 * @author    Djordje Jocic <office@djordjejocic.com>
 * @copyright 2026 All Rights Reserved
 * @version   1.0.0
 */
class TestBase32Hex extends TestCase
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
            "0", "1", "2", "3", "4", "5", "6", "7", "8",
            "9", "A", "B", "C", "D", "E", "F", "G", "H",
            "I", "J", "K", "L", "M", "N", "O", "P", "Q",
            "R", "S", "T", "U", "V"
        ];
        
        /////////////////////////////////
        
        $encoder = new Base32Hex();
        
        $this->assertSame($table,
            $encoder->getTable());
    }
    
    /****************\
    |* CORE METHODS *|
    \****************/
    
    /**
     * Tests encoding of the <i>Base32-Hex</i> implementation.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testEncoding() : void
    {
        $encoder = new Base32Hex();
       
        $testValues = [ [
            "input"  => "",
            "output" => ""
        ], [
            "input"  => "f",
            "output" => "CO======"
        ], [
            "input"  => "fo",
            "output" => "CPNG===="
        ], [
            "input"  => "foo",
            "output" => "CPNMU==="
        ], [
            "input"  => "foob",
            "output" => "CPNMUOG="
        ], [
            "input"  => "fooba",
            "output" => "CPNMUOJ1"
        ], [
            "input"  => "foobar",
            "output" => "CPNMUOJ1E8======"
        ], [
            "input"  => "foobar1",
            "output" => "CPNMUOJ1E8OG===="
        ], [
            "input"  => "foobar12",
            "output" => "CPNMUOJ1E8OJ4==="
        ], [
            "input"  => "foobar123",
            "output" => "CPNMUOJ1E8OJ4CO="
        ], [
            "input"  => "Hello World!",
            "output" => "91IMOR3F41BMUSJCCGGG===="
        ], [
            "input"  => "The quick brown fox jumps over the lazy dog.",
            "output" => "AHK6A83HELKM6QP0C9P6UTRE41J6UU10D9QMQS3J41NNCPBI41Q6GP90DHGNKU90CHNMEBG="
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $this->assertSame($output,
                $encoder->encode($input));
        }
    }
    
    /**
     * Tests decoding of the <i>Base32-Hex</i> implementation.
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
        $encoder = new Base32Hex();
       
        $testValues = [ [
            "input"  => "",
            "output" => "",
            "valid"  => true
        ], [
            "input"  => "CO======",
            "output" => "f",
            "valid"  => true
        ], [
            "input"  => "CPNG====",
            "output" => "fo",
            "valid"  => true
        ], [
            "input"  => "CPNMU===",
            "output" => "foo",
            "valid"  => true
        ], [
            "input"  => "CPNMUOG=",
            "output" => "foob",
            "valid"  => true
        ], [
            "input"  => "CPNMUOJ1",
            "output" => "fooba",
            "valid"  => true
        ], [
            "input"  => "CPNMUOJ1E8======",
            "output" => "foobar",
            "valid"  => true
        ], [
            "input"  => "CPNMUOJ1E8OG====",
            "output" => "foobar1",
            "valid"  => true
        ], [
            "input"  => "CPNMUOJ1E8OJ4===",
            "output" => "foobar12",
            "valid"  => true
        ], [
            "input"  => "CPNMUOJ1E8OJ4CO=",
            "output" => "foobar123",
            "valid"  => true
        ], [
            "input"  => "91IMOR3F41BMUSJCCGGG====",
            "output" => "Hello World!",
            "valid"  => true
        ], [
            "input"  => "AHK6A83HELKM6QP0C9P6UTRE41J6UU10D9QMQS3J41NNCPBI41Q6GP90DHGNKU90CHNMEBG=",
            "output" => "The quick brown fox jumps over the lazy dog.",
            "valid"  => true
        ], [
            "input"  => "CO=====",
            "output" => NULL,
            "valid"  => false
        ], [
            "input"  => "CPNMUOG",
            "output" => NULL,
            "valid"  => false
        ], [
            "input"  => "91IMOR3F41MUSJCCGGG====",
            "output" => NULL,
            "valid"  => false
        ], [
            "input"  => "91IMOR3F41BMUSJCCZGG====",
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
     * Tests decoding of the <i>Base32-Hex</i> implementation.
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
        $encoder = new Base32Hex();
       
        $testValues = [ [
            "input"  => "",
            "output" => "",
            "valid"  => true
        ], [
            "input"  => "VS======",
            "output" => "\xFF",
            "valid"  => true
        ], [
            "input"  => "VV======",
            "output" => "\xFF",
            "valid"  => true
        ], [
            "input"  => "L8======",
            "output" => "\xAA",
            "valid"  => true
        ], [
            "input"  => "LATG====",
            "output" => "\xAA\xBB",
            "valid"  => true
        ], [
            "input"  => "LATSO===",
            "output" => "\xAA\xBB\xCC",
            "valid"  => true
        ], [
            "input"  => "LATSPN8=",
            "output" => "\xAA\xBB\xCC\xDD",
            "valid"  => true
        ], [
            "input"  => "LATSPNFE",
            "output" => "\xAA\xBB\xCC\xDD\xEE",
            "valid"  => true
        ], [
            "input"  => "L800====",
            "output" => "\xAA\x00",
            "valid"  => true
        ], [
            "input"  => "L80BM00=",
            "output" => "\xAA\x00\xBB\x00",
            "valid"  => true
        ], [
            "input"  => "L80BM06C",
            "output" => "\xAA\x00\xBB\x00\xCC",
            "valid"  => true
        ], [
            "input"  => "L8000000",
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
     * Tests encoding validation for the <i>Base32-Hex</i> implementation.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testValidation() : void
    {
        $encoder = new Base32Hex();
       
        $testValues = [ [
            "input" => "",
            "valid" => true
        ], [
            "input" => "CO======",
            "valid" => true
        ], [
            "input" => "CPNG====",
            "valid" => true
        ], [
            "input" => "CPNMU===",
            "valid" => true
        ], [
            "input" => "CPNMUOG=",
            "valid" => true
        ], [
            "input" => "CPNMUOJ1",
            "valid" => true
        ], [
            "input" => "CPNMUOJ1E8======",
            "valid" => true
        ], [
            "input" => "CPNMUOJ1E8OG====",
            "valid" => true
        ], [
            "input" => "CPNMUOJ1E8OJ4===",
            "valid" => true
        ], [
            "input" => "CPNMUOJ1E8OJ4CO=",
            "valid" => true
        ], [
            "input" => "91IMOR3F41BMUSJCCGGG====",
            "valid" => true
        ], [
            "input" => "AHK6A83HELKM6QP0C9P6UTRE41J6UU10D9QMQS3J41NNCPBI41Q6GP90DHGNKU90CHNMEBG=",
            "valid" => true
        ], [
            "input" => "CO=====",
            "valid" => false
        ], [
            "input" => "CPNMUOG",
            "valid" => false
        ], [
            "input" => "91IMOR3F41MUSJCCGGG====",
            "valid" => false
        ], [
            "input" => "91IMOR3F41BMUSJCCZGG====",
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
     * Tests normalization function of the <i>Base32-Hex</i> implementation.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testNormalization() : void
    {
        $encoder = new class extends Base32Hex
        {
            public function __normalize($input)
            {
                return $this->normalize($input);
            }
        };
        
        /////////////////////////////////
       
        $testValues = [ [
            "input"  => "CPNMUOJ1E8======",
            "output" => "CPNMUOJ1E8======"
        ], [
            "input"  => " CPNMUOJ1E8======",
            "output" => "CPNMUOJ1E8======"
        ], [
            "input"  => "CPNMUOJ1E8====== ",
            "output" => "CPNMUOJ1E8======"
        ], [
            "input"  => " CPNMUOJ1E8====== ",
            "output" => "CPNMUOJ1E8======"
        ], [
            "input"  => "cpnmuoj1e8======",
            "output" => "CPNMUOJ1E8======"
        ], [
            "input"  => "cpnMUOJ1E8======",
            "output" => "CPNMUOJ1E8======"
        ], [
            "input"  => "CPNmuoJ1E8======",
            "output" => "CPNMUOJ1E8======"
        ], [
            "input"  => "CPNMUOj1e8======",
            "output" => "CPNMUOJ1E8======"
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $this->assertSame($output,
                $encoder->__normalize($input));
        }
    }
}
