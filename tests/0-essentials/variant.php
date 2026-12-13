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

use Jocic\Encoders\Variant;

/**
 * <i>TestVariant</i> class is used for testing method implementation
 * of the class <i>Variant</i>.
 * 
 * @author    Djordje Jocic <office@djordjejocic.com>
 * @copyright 2026 All Rights Reserved
 * @version   1.0.0
 */
class TestVariant extends TestCase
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
        $variant = new Variant();
        
        /////////////////////////////////
        
        $this->assertSame([ 0 => "Default" ],
            $variant->getVariants());
        
        $this->assertSame(0,
            $variant->getVariant());
    }
    
    /*********************\
    |* GET & SET METHODS *|
    \*********************/
    
    /**
     * Tests <i>getVariants</i> method.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testVariantsMethod() : void
    {
        $variant = new class extends Variant
        {
            public function inject(array $variants) : self
            {
                $this->variants = $variants;
                
                return $this;
            }
        };
        
        /////////////////////////////////
        
        $testValues = [ [
            "input" => []
        ], [
            "input" => [ 0 => "A" ]
        ], [
            "input" => [ 0 => "A", 1 => "B" ]
        ], [
            "input" => [ 0 => "A", 1 => "B", 2 => "C" ]
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $variant->inject($input);
            
            $this->assertSame($input,
                $variant->getVariants());
        }
    }
    
    /**
     * Tests <i>setVariant</i> & <i>getVariant</i> methods.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testVariantMethods() : void
    {
        $variant = new class extends Variant
        {
            public function inject(array $variants) : self
            {
                $this->variants = $variants;
                
                return $this;
            }
            
            protected function setVariant_0() : void {}
            protected function setVariant_1() : void {}
            protected function setVariant_2() : void {}
        };
        
        /////////////////////////////////
        
        $testValues = [ [
            "variants"  => [ 0 => "A" ],
            "selection" => 0,
            "result"    => true 
        ], [
            "variants"  => [ 0 => "A", 1 => "B" ],
            "selection" => 1,
            "result"    => true 
        ], [
            "variants"  => [ 0 => "A", 1 => "B", 2 => "C" ],
            "selection" => 2,
            "result"    => true 
        ], [
            "variants"  => [],
            "selection" => 1,
            "result"    => false
        ], [
            "variants"  => [ 0 => "A", 1 => "B", 2 => "C" ],
            "selection" => -1,
            "result"    => false 
        ], [
            "variants"  => [ 0 => "A", 1 => "B", 2 => "C" ],
            "selection" => 3,
            "result"    => false 
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $variant->inject($variants);
            
            $this->assertSame($variants,
                $variant->getVariants());
            
            if ($result)
            {
                $variant->setVariant($selection);
                
                $this->assertSame($selection,
                    $variant->getVariant());
            }
            else
            {
                try
                {
                    $variant->setVariant($selection);
                    
                    $this->fail("Exception should've been thrown!");
                    
                }
                catch (\InvalidArgumentException $e)
                {
                    $this->assertSame($e->getMessage(),
                        "Invalid code");
                }
            }
        }
    }
}
