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

namespace Tests\Base32;

use PHPUnit\Framework\TestCase;

use Jocic\Encoders\Base\Base32;

/**
 * <i>Z</i> class is used for testing method implementation
 * of the <i>Z-Base32</i> variant.
 * 
 * @author    Djordje Jocic <office@djordjejocic.com>
 * @copyright 2026 All Rights Reserved
 * @version   1.0.0
 */
class Z extends TestCase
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
            "y", "b", "n", "d", "r", "f", "g", "8", "e",
            "j", "k", "m", "c", "p", "q", "x", "o", "t",
            "1", "u", "w", "i", "s", "z", "a", "3", "4",
            "5", "h", "7", "6", "9"
        ];
        
        /////////////////////////////////
        
        $encoder = new Base32();
        
        $encoder->setVariant(Base32::VARIANT_Z);
        
        $this->assertSame($table,
            $encoder->getTable());
    }
    
    /****************\
    |* CORE METHODS *|
    \****************/
    
    /**
     * Tests encoding of the <i>Z-Base32</i> implementation.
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
            "output" => "ca"
        ], [
            "input"  => "fo",
            "output" => "c3zo"
        ], [
            "input"  => "foo",
            "output" => "c3zs6"
        ], [
            "input"  => "foob",
            "output" => "c3zs6ao"
        ], [
            "input"  => "fooba",
            "output" => "c3zs6aub"
        ], [
            "input"  => "foobar",
            "output" => "c3zs6aubqe"
        ], [
            "input"  => "foobar1",
            "output" => "c3zs6aubqeao"
        ], [
            "input"  => "foobar12",
            "output" => "c3zs6aubqeaur"
        ], [
            "input"  => "foobar123",
            "output" => "c3zs6aubqeaurca"
        ], [
            "input"  => "Hello World!",
            "output" => "jb1sa5dxrbms6huccooo"
        ], [
            "input"  => "The quick brown fox jumps over the lazy dog.",
            "output" => "ktwgkedtqiwsg43ycj3g675qrbug66bypj4s4hdurbzzc3m1rb4go3jyptozw6jyctzsqmo"
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $encoder->setVariant(Base32::VARIANT_Z);
            
            $this->assertSame($output,
                $encoder->encode($input));
        }
    }
    
    /**
     * Tests decoding of the <i>Z-Base32</i> implementation.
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
            "input"  => "ca",
            "output" => "f",
            "valid"  => true
        ], [
            "input"  => "c3zo",
            "output" => "fo",
            "valid"  => true
        ], [
            "input"  => "c3zs6",
            "output" => "foo",
            "valid"  => true
        ], [
            "input"  => "c3zs6ao",
            "output" => "foob",
            "valid"  => true
        ], [
            "input"  => "c3zs6aub",
            "output" => "fooba",
            "valid"  => true
        ], [
            "input"  => "c3zs6aubqe",
            "output" => "foobar",
            "valid"  => true
        ], [
            "input"  => "c3zs6aubqeao",
            "output" => "foobar1",
            "valid"  => true
        ], [
            "input"  => "c3zs6aubqeaur",
            "output" => "foobar12",
            "valid"  => true
        ], [
            "input"  => "c3zs6aubqeaurca",
            "output" => "foobar123",
            "valid"  => true
        ], [
            "input"  => "jb1sa5dxrbms6huccooo",
            "output" => "Hello World!",
            "valid"  => true
        ], [
            "input"  => "ktwgkedtqiwsg43ycj3g675qrbug66bypj4s4hdurbzzc3m1rb4go3jyptozw6jyctzsqmo",
            "output" => "The quick brown fox jumps over the lazy dog.",
            "valid"  => true
        ], [
            "input"  => "cl",
            "output" => NULL,
            "valid"  => false
        ], [
            "input"  => "c3Zs6a0",
            "output" => NULL,
            "valid"  => false
        ], [
            "input"  => "jb2sa5dxrbms6huccooo",
            "output" => NULL,
            "valid"  => false
        ], [
            "input"  => "jb1sa5dxrbms6huccooo===",
            "output" => NULL,
            "valid"  => false
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            if ($valid)
            {
                $encoder->setVariant(Base32::VARIANT_Z);
                
                $this->assertSame($output,
                    $encoder->decode($input));
            }
            else
            {
                try
                {
                    $encoder->setVariant(Base32::VARIANT_Z);
                    
                    $encoder->decode($input);
                    
                    $this->fail("Exception should've been thrown!");
                }
                catch (\Exception $e)
                {
                    $this->assertSame($e->getMessage(),
                        "Invalid input", $input);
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
        $encoder = new Base32();
       
        $testValues = [ [
            "input"  => "",
            "output" => ""
        ], [
            "input"  => "9h",
            "output" => "\xFF"
        ], [
            "input"  => "ie",
            "output" => "\xAA"
        ], [
            "input"  => "ik7o",
            "output" => "\xAA\xBB"
        ], [
            "input"  => "ik7ha",
            "output" => "\xAA\xBB\xCC"
        ], [
            "input"  => "ik7h3ze",
            "output" => "\xAA\xBB\xCC\xDD"
        ], [
            "input"  => "ik7h3zxq",
            "output" => "\xAA\xBB\xCC\xDD\xEE"
        ], [
            "input"  => "ieyy",
            "output" => "\xAA\x00"
        ], [
            "input"  => "ieymsyy",
            "output" => "\xAA\x00\xBB\x00"
        ], [
            "input"  => "ieymsygc",
            "output" => "\xAA\x00\xBB\x00\xCC"
        ], [
            "input"  => "ieyyyyyy",
            "output" => "\xAA\x00\x00\x00\x00"
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $encoder->setVariant(Base32::VARIANT_Z);
            
            $this->assertSame($output,
                $encoder->decode($input), $input);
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
        $encoder = new Base32();
       
        $testValues = [ [
            "input" => "",
            "valid" => true
        ], [
            "input" => "ca",
            "valid" => true
        ], [
            "input" => "c3zo",
            "valid" => true
        ], [
            "input" => "c3zs6",
            "valid" => true
        ], [
            "input" => "c3zs6ao",
            "valid" => true
        ], [
            "input" => "c3zs6aub",
            "valid" => true
        ], [
            "input" => "c3zs6aubqe",
            "valid" => true
        ], [
            "input" => "c3zs6aubqeao",
            "valid" => true
        ], [
            "input" => "c3zs6aubqeaur",
            "valid" => true
        ], [
            "input" => "c3zs6aubqeaurca",
            "valid" => true
        ], [
            "input" => "jb1sa5dxrbms6huccooo",
            "valid" => true
        ], [
            "input" => "ktwgkedtqiwsg43ycj3g675qrbug66bypj4s4hdurbzzc3m1rb4go3jyptozw6jyctzsqmo",
            "valid" => true
        ], [
            "input" => "cl",
            "valid" => false
        ], [
            "input" => "c3Zs6a0",
            "valid" => false
        ], [
            "input" => "jb2sa5dxrbms6huccooo",
            "valid" => false
        ], [
            "input" => "jb1sa5dxrbms6huccooo===",
            "valid" => false
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $encoder->setVariant(Base32::VARIANT_Z);
            
            $this->assertSame($valid,
                $encoder->isValid($input));
        }
    }
    
    /*****************\
    |* OTHER METHODS *|
    \*****************/
    
    /**
     * Tests normalization function of the <i>Z-Base32</i> implementation.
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
            "input"  => "c3zs6ao",
            "output" => "c3zs6ao"
        ], [
            "input"  => " c3zs6ao",
            "output" => "c3zs6ao"
        ], [
            "input"  => "c3zs6ao ",
            "output" => "c3zs6ao"
        ], [
            "input"  => " c3zs6ao ",
            "output" => "c3zs6ao"
        ], [
            "input"  => "C3ZS6AO",
            "output" => "c3zs6ao"
        ], [
            "input"  => "c3zs6AO",
            "output" => "c3zs6ao"
        ], [
            "input"  => "c3ZS6ao",
            "output" => "c3zs6ao"
        ], [
            "input"  => "C3zs6ao",
            "output" => "c3zs6ao"
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $encoder->setVariant(Base32::VARIANT_Z);
            
            $this->assertSame($output,
                $encoder->__normalize($input));
        }
    }
}
