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

use Jocic\Encoders\Base;

/**
 * <i>TestBase</i> class is used for testing method implementation
 * of the class <i>Base</i>.
 * 
 * @author    Djordje Jocic <office@djordjejocic.com>
 * @copyright 2026 All Rights Reserved
 * @version   1.0.0
 */
class TestBase extends TestCase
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
        $base = new class extends Base
        {
            public function getLookup() : array
            {
                return $this->lookup;
            }
        };
        
        /////////////////////////////////
        
        $this->assertSame([],
            $base->getTable());
        
        $this->assertSame([],
            $base->getLookup());
        
        $this->assertSame("",
            $base->getPadding());
        
        $this->assertSame(true,
            $base->isStrict());
    }
    
    /*********************\
    |* GET & SET METHODS *|
    \*********************/
    
    /**
     * Tests <i>setTable</i> & <i>getTable</i> methods.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testTableMethods() : void
    {
        $base = new class extends Base
        {
            public function getLookup() : array
            {
                return $this->lookup;
            }
        };
        
        /////////////////////////////////
        
        $testValues = [ [
            "input"    => [],
            "output"   => [],
            "lookup"   => [],
            "expected" => true
        ], [
            "input"    => [ "", "", "" ],
            "output"   => NULL,
            "lookup"   => NULL,
            "expected" => false
        ], [
            "input"    => [ "A" ],
            "output"   => [ "A" ],
            "lookup"   => [ "A" => 0 ],
            "expected" => true
        ], [
            "input"    => [ "A", "B", "C" ],
            "output"   => [ "A", "B", "C" ],
            "lookup"   => [ "A" => 0, "B" => 1, "C" => 2 ],
            "expected" => true
        ], [
            "input"    => [ "AA", "BB", "CC" ],
            "output"   => [ "A", "B", "C" ],
            "lookup"   => [ "A" => 0, "B" => 1, "C" => 2 ],
            "expected" => true
        ], [
            "input"    => [ " AB ", " BC ", " CD " ],
            "output"   => [ "A", "B", "C" ],
            "lookup"   => [ "A" => 0, "B" => 1, "C" => 2 ],
            "expected" => true
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            if ($expected === false)
            {
                try
                {
                    $base->setTable($input);
                    
                    $this->fail("Exception should've been thrown!");
                }
                catch (\Exception $e)
                {
                    $this->assertEquals($e->getMessage(),
                        "Missing character");
                }
            }
            else
            {
                $this->assertEquals($base,
                    $base->setTable($input));
                
                $this->assertEquals($output,
                    $base->getTable());
                
                $this->assertEquals($lookup,
                    $base->getLookup());
            }
        }
    }
    
    /**
     * Tests <i>setPadding</i> & <i>getPadding</i> methods.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testPaddingMethods() : void
    {
        $base = new Base();
        
        $testValues = [ [
            "input"  => "",
            "output" => ""
        ], [
            "input"  => "=",
            "output" => "="
        ], [
            "input"  => "==",
            "output" => "="
        ], [
            "input"  => "===",
            "output" => "="
        ], [
            "input"  => "+",
            "output" => "+"
        ], [
            "input"  => "++",
            "output" => "+"
        ], [
            "input"  => "+++",
            "output" => "+"
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $this->assertEquals($base,
                $base->setPadding($input));
            
            $this->assertEquals($output,
                $base->getPadding());
        }
    }
    
    /**
     * Tests <i>setStrict</i> & <i>isStrict</i> methods.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testStrictMethods() : void
    {
        $base = new Base();
        
        $testValues = [ [
            "input"  => true
        ], [
            "input"  => false
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $this->assertEquals($base,
                $base->setStrict($input));
            
            $this->assertEquals($input,
                $base->isStrict());
        }
    }
    
    /****************\
    |* CORE METHODS *|
    \****************/
    
    /**
     * Tests <i>encode</i> & <i>decode</i> methods.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testCodingMethods() : void
    {
        $base = new Base();
        
        $testValues = [ [
            "input"  => "",
            "output" => ""
        ], [
            "input"  => "A",
            "output" => ""
        ], [
            "input"  => "A B",
            "output" => ""
        ], [
            "input"  => "A B C",
            "output" => ""
        ], [
            "input"  => "A B C D",
            "output" => ""
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $this->assertEquals($output,
                $base->encode($input));
                
            $this->assertEquals($output,
                $base->decode($input));
        }
    }
    
    /*****************\
    |* CHECK METHODS *|
    \*****************/
    
    /**
     * Tests <i>isValid</i> methods.
     * 
     * @author    Djordje Jocic <office@djordjejocic.com>
     * @copyright 2026 All Rights Reserved
     * @version   1.0.0
     * 
     * @return void
     */
    public function testValid() : void
    {
        $base = new Base();
        
        $testValues = [ [
            "table"   => [ "A" ],
            "padding" => "",
            "input"   => "AAAA",
            "result"  => true
        ], [
            "table"   => [ "A" ],
            "padding" => "=",
            "input"   => "AAAA==",
            "result"  => true
        ], [
            "table"   => [ "A", "B" ],
            "padding" => "=",
            "input"   => "ABAB==",
            "result"  => true
        ], [
            "table"   => [ "A", "B", "C" ],
            "padding" => "+",
            "input"   => "ABCABC+++++",
            "result"  => true
        ], [
            "table"   => [ "A", "B", "C" ],
            "padding" => "+",
            "input"   => "ABCABC+++-+",
            "result"  => false
        ], [
            "table"   => [ "A", "B", "C" ],
            "padding" => "+",
            "input"   => "ABCDABCD+++++",
            "result"  => false
        ] ];
        
        foreach ($testValues as $testValue)
        {
            extract($testValue);
            
            $this->assertEquals($base,
                $base->setTable($table));
            
            $this->assertEquals($base,
                $base->setPadding($padding));
            
            $this->assertEquals($result,
                $base->isValid($input));
        }
    }
}
